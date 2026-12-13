<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $students = Student::query()
            ->withCount('achievements')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim()->toString();
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('class'), function ($query) use ($request) {
                $grade = $request->input('class');
                $query->where(function ($query) use ($grade) {
                    $query->where('class_name', 'like', $grade.' %')
                        ->orWhere('class_name', 'like', $grade.'-%');
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.dashboard', compact('students'));
    }

    public function create(): View
    {
        $student = new Student();
        $student->is_active = true;

        return view('admin.student-form', compact('student'));
    }

    public function store(Request $request): RedirectResponse
    {
        $student = Student::create($this->validatedData($request));

        return redirect()->route('students.show', $student)->with('status', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Student $student): View
    {
        $student->load(['achievements' => fn ($query) => $query->latest('achieved_at')]);

        return view('admin.student-detail', compact('student'));
    }

    public function edit(Student $student): View
    {
        return view('admin.student-form', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->update($this->validatedData($request, $student));

        return redirect()->route('students.show', $student)->with('status', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        foreach ($student->achievements()->whereNotNull('certificate_path')->pluck('certificate_path') as $certificatePath) {
            Storage::disk('public')->delete($certificatePath);
        }

        $student->delete();

        return redirect()->route('admin.dashboard')->with('status', 'Data siswa dan prestasinya berhasil dihapus.');
    }

    public function export(): StreamedResponse
    {
        $students = Student::query()->withCount('achievements')->orderBy('name')->get();

        return response()->streamDownload(function () use ($students) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['nis', 'nisn', 'name', 'class_name', 'status', 'achievement_count']);

            foreach ($students as $student) {
                fputcsv($output, [
                    $student->nis,
                    $student->nisn,
                    $student->name,
                    $student->class_name,
                    $student->is_active ? 'aktif' : 'tidak aktif',
                    $student->achievements_count,
                ]);
            }

            fclose($output);
        }, 'data-siswa.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_csv' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);

        $handle = fopen($validated['student_csv']->getRealPath(), 'r');
        if ($handle === false) {
            throw ValidationException::withMessages(['student_csv' => 'Berkas CSV tidak dapat dibaca.']);
        }

        try {
            $delimiter = $this->detectCsvDelimiter($handle);
            $headers = fgetcsv($handle, 0, $delimiter, '"', '\\');
            if (!$headers) {
                throw ValidationException::withMessages(['student_csv' => 'Berkas CSV kosong.']);
            }

            $headers = array_map(fn ($header) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $header))), $headers);
            $requiredHeaders = ['nis', 'name', 'class_name'];
            if (array_diff($requiredHeaders, $headers)) {
                throw ValidationException::withMessages([
                    'student_csv' => 'CSV wajib memiliki kolom nis, name, class_name. Kolom nisn dan status bersifat opsional.',
                ]);
            }

            $imported = 0;
            $rowNumber = 1;
            DB::transaction(function () use ($handle, $headers, $delimiter, &$imported, &$rowNumber) {
                while (($values = fgetcsv($handle, 0, $delimiter, '"', '\\')) !== false) {
                    $rowNumber++;
                    if ($values === [null] || count(array_filter($values, fn ($value) => trim((string) $value) !== '')) === 0) {
                        continue;
                    }

                    if (count($values) !== count($headers)) {
                        throw ValidationException::withMessages(['student_csv' => "Jumlah kolom pada baris {$rowNumber} tidak sesuai header CSV."]);
                    }

                    $row = array_combine($headers, $values);
                    $row['nis'] = trim((string) $row['nis']);
                    $row['nisn'] = trim((string) ($row['nisn'] ?? '')) ?: null;
                    $row['name'] = trim((string) $row['name']);
                    $row['class_name'] = trim((string) $row['class_name']);
                    $status = strtolower(trim((string) ($row['status'] ?? 'aktif')));
                    if (!in_array($status, ['aktif', 'active', '1', 'ya', 'tidak aktif', 'inactive', '0', 'tidak'], true)) {
                        throw ValidationException::withMessages(['student_csv' => "Status pada baris {$rowNumber} tidak valid. Gunakan aktif atau tidak aktif."]);
                    }
                    $row['is_active'] = in_array($status, ['aktif', 'active', '1', 'ya'], true);
                    $existingStudent = $row['nis'] !== ''
                        ? Student::query()->where('nis', $row['nis'])->first()
                        : null;

                    $validator = Validator::make($row, [
                        'nis' => ['required', 'string', 'max:32', Rule::unique('students', 'nis')->ignore($existingStudent?->id)],
                        'nisn' => ['nullable', 'string', 'max:32', Rule::unique('students', 'nisn')->ignore($existingStudent?->id)],
                        'name' => ['required', 'string', 'max:255'],
                        'class_name' => ['required', 'string', 'max:80'],
                        'is_active' => ['required', 'boolean'],
                    ]);

                    if ($validator->fails()) {
                        throw ValidationException::withMessages([
                            'student_csv' => "Baris {$rowNumber}: ".$validator->errors()->first(),
                        ]);
                    }

                    Student::updateOrCreate(
                        ['nis' => $row['nis']],
                        $validator->validated()
                    );
                    $imported++;

                    if ($imported > 1000) {
                        throw ValidationException::withMessages(['student_csv' => 'Maksimal 1.000 siswa dapat diimpor dalam satu kali unggahan.']);
                    }
                }
            });
        } finally {
            fclose($handle);
        }

        return redirect()->route('admin.dashboard')->with('status', "{$imported} data siswa berhasil diimpor.");
    }

    private function detectCsvDelimiter($handle): string
    {
        $position = ftell($handle);
        $line = fgets($handle);
        if ($position !== false) {
            rewind($handle);
        }

        $requiredHeaders = ['nis', 'name', 'class_name'];
        $bestDelimiter = ',';
        $bestScore = -1;

        foreach ([',', ';', "\t"] as $delimiter) {
            $headers = $line === false ? [] : str_getcsv($line, $delimiter, '"', '\\');
            $headers = array_map(
                fn ($header) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $header))),
                $headers
            );

            $score = count(array_intersect($requiredHeaders, $headers)) * 100 + count($headers);
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestDelimiter = $delimiter;
            }
        }

        return $bestDelimiter;
    }

    private function validatedData(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'max:32', Rule::unique('students', 'nis')->ignore($student?->id)],
            'nisn' => ['nullable', 'string', 'max:32', Rule::unique('students', 'nisn')->ignore($student?->id)],
            'class_name' => ['required', 'string', 'max:80'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
