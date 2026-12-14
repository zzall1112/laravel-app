<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentAchievementWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_is_redirected_to_login_from_homepage(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_page_shows_the_student_count_from_the_database(): void
    {
        Student::create([
            'name' => 'Siswa Hitung 1',
            'nis' => 'COUNT-NIS-1',
            'class_name' => 'X IPA 1',
        ]);
        Student::create([
            'name' => 'Siswa Hitung 2',
            'nis' => 'COUNT-NIS-2',
            'class_name' => 'X IPA 1',
        ]);
        $student = Student::where('nis', 'COUNT-NIS-1')->firstOrFail();
        Achievement::create([
            'student_id' => $student->id,
            'title' => 'Prestasi Tervalidasi',
            'category' => 'akademik',
            'level' => 'nasional',
            'achieved_at' => '2026-09-01',
            'status' => 'approved',
        ]);
        Achievement::create([
            'student_id' => $student->id,
            'title' => 'Prestasi Menunggu',
            'category' => 'akademik',
            'level' => 'nasional',
            'achieved_at' => '2026-09-02',
            'status' => 'pending',
        ]);

        $validatedAchievementCount = Achievement::where('status', 'approved')->count();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee(number_format(Student::count(), 0, ',', '.'))
            ->assertSee(number_format($validatedAchievementCount, 0, ',', '.'))
            ->assertViewHas('validatedAchievementCount', $validatedAchievementCount)
            ->assertDontSee('1.280+');
    }

    public function test_active_admin_session_still_opens_dashboard_from_homepage(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_student_can_be_created_edited_listed_and_deleted(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->post(route('students.store'), [
            'name' => 'Siswa Test',
            'nis' => 'TEST-NIS-1',
            'nisn' => 'TEST-NISN-1',
            'class_name' => 'XI IPA 1',
            'is_active' => '1',
        ])->assertRedirect();

        $student = Student::where('nis', 'TEST-NIS-1')->firstOrFail();

        $this->get(route('admin.dashboard', ['search' => 'Siswa Test']))
            ->assertOk()
            ->assertSee('Siswa Test');
        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('TEST-NISN-1');

        $this->put(route('students.update', $student), [
            'name' => 'Siswa Diperbarui',
            'nis' => 'TEST-NIS-1',
            'nisn' => 'TEST-NISN-1',
            'class_name' => 'XI IPA 2',
            'is_active' => '0',
        ])->assertRedirect(route('students.show', $student));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Siswa Diperbarui',
            'is_active' => 0,
        ]);

        $this->delete(route('students.destroy', $student))->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_achievement_submission_review_and_export_work(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $student = Student::create([
            'name' => 'Siswa Prestasi',
            'nis' => 'TEST-NIS-2',
            'nisn' => 'TEST-NISN-2',
            'class_name' => 'XII IPA 1',
            'is_active' => true,
        ]);
        $this->actingAs($admin);

        $this->post(route('achievements.store'), [
            'student_id' => $student->id,
            'title' => 'Olimpiade Uji',
            'organizer' => 'Penyelenggara Uji',
            'category' => 'akademik',
            'level' => 'nasional',
            'award' => 'Juara 1',
            'achieved_at' => '2026-09-01',
            'notes' => 'Catatan pengajuan',
        ])->assertRedirect(route('achievements.index'));

        $achievement = Achievement::where('student_id', $student->id)->firstOrFail();
        $this->assertSame('pending', $achievement->status);

        $this->get(route('achievements.index'))
            ->assertOk()
            ->assertSee('Olimpiade Uji')
            ->assertSee('Menunggu Verifikasi');

        $this->patch(route('achievements.review', $achievement), [
            'status' => 'rejected',
            'rejection_reason' => 'Bukti belum sah.',
            'review_notes' => 'Mohon unggah dokumen yang benar.',
        ])->assertRedirect(route('achievements.index'));

        $this->assertDatabaseHas('achievements', [
            'id' => $achievement->id,
            'status' => 'rejected',
            'reviewed_by' => $admin->id,
            'rejection_reason' => 'Bukti belum sah.',
        ]);
        $this->get(route('achievements.export'))->assertOk();
        $this->delete(route('achievements.destroy', $achievement))->assertRedirect(route('achievements.index'));
        $this->assertDatabaseMissing('achievements', ['id' => $achievement->id]);
    }

    public function test_achievement_rejection_requires_a_reason(): void
    {
        $admin = User::factory()->create();
        $student = Student::create([
            'name' => 'Siswa Validasi',
            'nis' => 'TEST-NIS-3',
            'class_name' => 'X IPA 1',
            'is_active' => true,
        ]);
        $achievement = Achievement::create([
            'student_id' => $student->id,
            'title' => 'Lomba Validasi',
            'category' => 'akademik',
            'level' => 'sekolah',
            'achieved_at' => '2026-09-02',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->patch(route('achievements.review', $achievement), [
            'status' => 'rejected',
        ])->assertSessionHasErrors('rejection_reason');

        $this->assertDatabaseHas('achievements', ['id' => $achievement->id, 'status' => 'pending']);
    }

    public function test_profile_can_be_updated_and_password_changed(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => $user->email,
            'username' => $user->username,
            'phone' => '081234567890',
            'school_name' => 'SMA Contoh',
            'school_address' => 'Jl. Pendidikan No. 1',
        ])->assertRedirect(route('profile.show'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'phone' => '081234567890',
            'school_name' => 'SMA Contoh',
        ]);

        $user->refresh();
        $this->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect(route('profile.show'));

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_student_import_is_atomic_and_student_export_is_csv(): void
    {
        $this->actingAs(User::factory()->create());
        $file = UploadedFile::fake()->createWithContent(
            'students.csv',
            "nis,nisn,name,class_name,status\nTEST-NIS-4,TEST-NISN-4,Siswa Impor,XII IPA 1,aktif\n"
        );

        $this->post(route('students.import'), ['student_csv' => $file])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('students', ['nis' => 'TEST-NIS-4', 'name' => 'Siswa Impor']);

        $this->get(route('students.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_student_import_accepts_excel_semicolon_csv(): void
    {
        $this->actingAs(User::factory()->create());
        $file = UploadedFile::fake()->createWithContent(
            'students.csv',
            "\xEF\xBB\xBFnis;nisn;name;class_name;status\nTEST-NIS-SEMICOLON;TEST-NISN-SEMICOLON;Siswa Excel;XII IPA 3;aktif\n"
        );

        $this->post(route('students.import'), ['student_csv' => $file])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('students', [
            'nis' => 'TEST-NIS-SEMICOLON',
            'name' => 'Siswa Excel',
        ]);
    }

    public function test_student_import_updates_existing_nis(): void
    {
        $this->actingAs(User::factory()->create());
        Student::create([
            'nis' => 'TEST-NIS-UPDATE',
            'nisn' => 'TEST-NISN-OLD',
            'name' => 'Nama Lama',
            'class_name' => 'XI IPA 1',
            'is_active' => true,
        ]);

        $file = UploadedFile::fake()->createWithContent(
            'students.csv',
            "nis,nisn,name,class_name,status\nTEST-NIS-UPDATE,TEST-NISN-NEW,Nama Baru,XII IPA 2,tidak aktif\n"
        );

        $this->post(route('students.import'), ['student_csv' => $file])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('students', [
            'nis' => 'TEST-NIS-UPDATE',
            'nisn' => 'TEST-NISN-NEW',
            'name' => 'Nama Baru',
            'class_name' => 'XII IPA 2',
            'is_active' => false,
        ]);
    }
}
