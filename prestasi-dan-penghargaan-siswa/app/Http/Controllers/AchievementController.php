<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AchievementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Achievement::query()->with('student');
        $this->applyFilters($query, $request);

        $achievements = $query->latest('achieved_at')->paginate(10)->withQueryString();
        $counts = Achievement::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.achievements', [
            'achievements' => $achievements,
            'counts' => $counts,
            'filters' => $request->only(['search', 'status', 'category', 'level']),
        ]);
    }

    public function create(Request $request): View
    {
        $achievement = new Achievement();
        $achievement->student_id = $request->integer('student_id') ?: null;

        return view('admin.achievement-form', [
            'achievement' => $achievement,
            'students' => Student::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['certificate_path'] = $request->file('certificate')?->store('certificates', 'public');

        $achievement = Achievement::create($data);

        return redirect()->route('achievements.index')->with('status', 'Prestasi berhasil ditambahkan dan menunggu verifikasi.');
    }

    public function edit(Achievement $achievement): View
    {
        return view('admin.achievement-form', [
            'achievement' => $achievement->load('student'),
            'students' => Student::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Achievement $achievement): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($request->hasFile('certificate')) {
            if ($achievement->certificate_path) {
                Storage::disk('public')->delete($achievement->certificate_path);
            }
            $data['certificate_path'] = $request->file('certificate')->store('certificates', 'public');
        }

        $data['status'] = 'pending';
        $data['reviewed_by'] = null;
        $data['reviewed_at'] = null;
        $data['rejection_reason'] = null;
        $achievement->update($data);

        return redirect()->route('achievements.index')->with('status', 'Prestasi diperbarui dan dikembalikan ke antrean verifikasi.');
    }

    public function review(Request $request, Achievement $achievement): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'revision', 'rejected'])],
            'review_notes' => ['nullable', 'string', 'max:5000'],
            'rejection_reason' => [
                Rule::requiredIf(in_array($request->input('status'), ['revision', 'rejected'], true)),
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'rejection_reason.required' => 'Alasan revisi atau penolakan wajib diisi.',
        ]);

        $achievement->update([
            'status' => $data['status'],
            'review_notes' => $data['review_notes'] ?? null,
            'rejection_reason' => $data['rejection_reason'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('achievements.index')->with('status', 'Status prestasi berhasil diperbarui.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        if ($achievement->certificate_path) {
            Storage::disk('public')->delete($achievement->certificate_path);
        }
        $achievement->delete();

        return redirect()->route('achievements.index')->with('status', 'Data prestasi berhasil dihapus.');
    }

    public function certificate(Achievement $achievement): BinaryFileResponse
    {
        abort_unless(
            $achievement->certificate_path
            && Storage::disk('public')->exists($achievement->certificate_path),
            404,
            'Sertifikat tidak ditemukan.'
        );

        return response()->file(
            Storage::disk('public')->path($achievement->certificate_path)
        );
    }

    public function export(Request $request): StreamedResponse
    {
        $query = Achievement::query()->with('student');
        $this->applyFilters($query, $request);
        $achievements = $query->latest('achieved_at')->get();

        return response()->streamDownload(function () use ($achievements) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Siswa', 'NIS', 'Judul', 'Penyelenggara', 'Kategori', 'Tingkat', 'Penghargaan', 'Tanggal', 'Status', 'Catatan']);

            foreach ($achievements as $achievement) {
                fputcsv($output, [
                    $achievement->student->name,
                    $achievement->student->nis,
                    $achievement->title,
                    $achievement->organizer,
                    $achievement->category,
                    $achievement->level,
                    $achievement->award,
                    $achievement->achieved_at->format('Y-m-d'),
                    $achievement->status,
                    $achievement->notes,
                ]);
            }

            fclose($output);
        }, 'laporan-prestasi.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'title' => ['required', 'string', 'max:255'],
            'organizer' => ['nullable', 'string', 'max:255'],
            'category' => ['required', Rule::in(Achievement::CATEGORIES)],
            'level' => ['required', Rule::in(Achievement::LEVELS)],
            'award' => ['nullable', 'string', 'max:255'],
            'achieved_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'certificate' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);
    }

    private function applyFilters($query, Request $request): void
    {
        $query
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim()->toString();
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhereHas('student', function ($studentQuery) use ($search) {
                            $studentQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('nis', 'like', "%{$search}%")
                                ->orWhere('nisn', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->input('category')))
            ->when($request->filled('level'), fn ($query) => $query->where('level', $request->input('level')));
    }
}
