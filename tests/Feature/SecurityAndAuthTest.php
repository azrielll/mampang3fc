<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SecurityAndAuthTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(string $role = 'pelatih', array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Test ' . ucfirst($role),
            'email' => 'test_' . $role . '_' . uniqid() . '@example.com',
            'password' => 'Password123',
            'role' => $role,
            'is_active' => true,
        ], $overrides));
    }

    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = $this->makeUser('admin');

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'Password123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_pelatih_can_login_and_is_redirected_to_pelatih_dashboard(): void
    {
        $pelatih = $this->makeUser('pelatih');

        $response = $this->post('/login', [
            'email' => $pelatih->email,
            'password' => 'Password123',
        ]);

        $response->assertRedirect('/pelatih/dashboard');
        $this->assertAuthenticatedAs($pelatih);
    }

    public function test_login_with_wrong_password_fails(): void
    {
        $user = $this->makeUser('pelatih');

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'salah-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = $this->makeUser('pelatih', ['is_active' => false]);

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_successful_login_is_logged(): void
    {
        $user = $this->makeUser('admin');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ]);

        $this->assertDatabaseHas('login_logs', [
            'email' => $user->email,
            'status' => 'success',
        ]);
    }

    public function test_account_locks_after_five_failed_attempts(): void
    {
        $user = $this->makeUser('pelatih');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ]);
        }

        $user->refresh();

        $this->assertSame(5, $user->failed_login_attempts);
        $this->assertNotNull($user->locked_until);
        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_pelatih_cannot_access_admin_dashboard(): void
    {
        $pelatih = $this->makeUser('pelatih');

        $this->actingAs($pelatih)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_public_pages_are_accessible(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
    }

    public function test_public_student_profile_loads_with_prestasi(): void
    {
        $kelompok = \App\Models\KelompokUsia::create([
            'nama' => 'U-10 Test',
            'keterangan' => 'Test',
            'is_active' => true,
        ]);

        $siswa = \App\Models\Siswa::create([
            'nis' => 'T' . uniqid(),
            'nama' => 'Siswa Test',
            'kelas' => '4A',
            'kelompok_usia_id' => $kelompok->id,
            'jenis_kelamin' => 'laki-laki',
            'status' => 'aktif',
        ]);

        \App\Models\Prestasi::create([
            'siswa_id' => $siswa->id,
            'nama_prestasi' => 'Juara 1 Test',
            'tingkat' => 'sekolah',
            'tanggal' => now()->toDateString(),
        ]);

        $response = $this->get('/pemain/' . $siswa->id);

        $response->assertStatus(200);
        $response->assertSee('Siswa Test');
        $response->assertSee('Juara 1 Test');
    }

    public function test_user_with_default_password_is_redirected_to_password_page(): void
    {
        $pelatih = $this->makeUser('pelatih', ['must_change_password' => true]);

        $response = $this->post('/login', [
            'email' => $pelatih->email,
            'password' => 'Password123',
        ]);

        $response->assertRedirect('/pelatih/password');
        $this->assertAuthenticatedAs($pelatih);
    }

    public function test_user_with_default_password_cannot_access_dashboard(): void
    {
        $admin = $this->makeUser('admin', ['must_change_password' => true]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertRedirect('/admin/password');
    }

    public function test_pelatih_can_change_password_and_flag_is_cleared(): void
    {
        $pelatih = $this->makeUser('pelatih', ['must_change_password' => true]);

        $response = $this->actingAs($pelatih)->put('/pelatih/password', [
            'current_password' => 'Password123',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ]);

        $response->assertRedirect('/pelatih/dashboard');

        $pelatih->refresh();
        $this->assertFalse($pelatih->must_change_password);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('NewPassword123', $pelatih->password));
    }
}
