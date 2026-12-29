<?php

namespace Tests\Feature;

use App\Models\Informasi;
use App\Models\JadwalLatihan;
use App\Models\JadwalRutin;
use App\Models\KelompokUsia;
use App\Models\Pelatih;
use App\Models\Penilaian;
use App\Models\Pertandingan;
use App\Models\Presensi;
use App\Models\Prestasi;
use App\Models\RiwayatGol;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlackboxTestingTest extends TestCase
{
    use RefreshDatabase;

    private function seedBaseData(): array
    {
        $u10 = KelompokUsia::create(['nama' => 'U-10', 'usia_min' => 8, 'usia_max' => 10]);
        $u12 = KelompokUsia::create(['nama' => 'U-12', 'usia_min' => 11, 'usia_max' => 12]);

        $admin = User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@test.sch.id',
            'password' => Hash::make('Admin1234'),
            'role' => 'admin',
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $pelatihUser = User::factory()->create([
            'name' => 'Pelatih U10',
            'email' => 'pelatih10@test.sch.id',
            'password' => Hash::make('Pelatih123'),
            'role' => 'pelatih',
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $pelatih10 = Pelatih::create([
            'user_id' => $pelatihUser->id,
            'kelompok_usia_id' => $u10->id,
            'posisi' => 'Pelatih',
            'lisensi' => 'D Nasional',
        ]);

        $pelatihUser12 = User::factory()->create([
            'name' => 'Pelatih U12',
            'email' => 'pelatih12@test.sch.id',
            'password' => Hash::make('Pelatih123'),
            'role' => 'pelatih',
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $pelatih12 = Pelatih::create([
            'user_id' => $pelatihUser12->id,
            'kelompok_usia_id' => $u12->id,
            'posisi' => 'Pelatih',
        ]);

        $siswaAktif = Siswa::create([
            'nis' => 'NIS001',
            'nama' => 'Raka Pratama',
            'kelas' => '4A',
            'kelompok_usia_id' => $u10->id,
            'jenis_kelamin' => 'laki-laki',
            'posisi' => 'Penyerang',
            'nomor_punggung' => 9,
            'status' => 'aktif',
        ]);

        $siswaNonaktif = Siswa::create([
            'nis' => 'NIS002',
            'nama' => 'Bima Nonaktif',
            'kelas' => '4B',
            'kelompok_usia_id' => $u10->id,
            'jenis_kelamin' => 'laki-laki',
            'status' => 'tidak_aktif',
        ]);

        $siswaU12 = Siswa::create([
            'nis' => 'NIS003',
            'nama' => 'Dimas U12',
            'kelas' => '6A',
            'kelompok_usia_id' => $u12->id,
            'jenis_kelamin' => 'laki-laki',
            'status' => 'aktif',
        ]);

        return compact('u10', 'u12', 'admin', 'pelatihUser', 'pelatih10', 'pelatihUser12', 'pelatih12', 'siswaAktif', 'siswaNonaktif', 'siswaU12');
    }

    // ==================== 1. MODUL HALAMAN PUBLIK ====================

    public function test_pub_01_home_accessible(): void
    {
        $this->seedBaseData();
        $this->get('/')->assertOk();
    }

    public function test_pub_02_berita_list_and_detail(): void
    {
        $data = $this->seedBaseData();
        $info = Informasi::create([
            'judul' => 'Turnamen Mini Soccer Depok',
            'slug' => 'turnamen-mini-soccer-depok',
            'kategori' => 'pertandingan',
            'konten' => 'Tim Mampang 3 FC mengikuti turnamen.',
            'is_published' => true,
            'published_at' => now(),
            'created_by' => $data['admin']->id,
        ]);

        $this->get('/berita')->assertOk()->assertSee('Turnamen Mini Soccer Depok');
        $this->get('/berita/' . $info->slug)->assertOk()->assertSee('Tim Mampang 3 FC mengikuti turnamen.');
    }

    public function test_pub_03_jadwal_latihan_public(): void
    {
        $this->seedBaseData();
        JadwalRutin::create([
            'hari' => 'RABU',
            'waktu' => '19:00',
            'lokasi' => 'Lapangan SDN Mampang 3',
            'urutan' => 1,
        ]);

        $this->get('/jadwal')->assertOk()->assertSee('RABU')->assertSee('19:00')->assertSee('Lapangan SDN Mampang 3');
        $this->get('/')->assertOk()->assertSee('RABU')->assertSee('Lapangan SDN Mampang 3');
    }

    public function test_admin_can_manage_jadwal_rutin(): void
    {
        $data = $this->seedBaseData();

        $this->actingAs($data['admin'])
            ->post(route('admin.jadwal-rutin.store'), [
                'hari' => 'KAMIS',
                'waktu' => '16:30',
                'lokasi' => 'Lapangan Mampang Utama',
            ])
            ->assertRedirect(route('admin.jadwal.index'));

        $jr = JadwalRutin::where('hari', 'KAMIS')->firstOrFail();

        $this->actingAs($data['admin'])
            ->put(route('admin.jadwal-rutin.update', $jr->id), [
                'hari' => 'JUMAT',
                'waktu' => '17:00',
                'lokasi' => 'Lapangan Silika',
            ])
            ->assertRedirect(route('admin.jadwal.index'));

        $this->assertDatabaseHas('jadwal_rutin', ['id' => $jr->id, 'hari' => 'JUMAT', 'waktu' => '17:00']);

        $this->actingAs($data['admin'])
            ->delete(route('admin.jadwal-rutin.destroy', $jr->id))
            ->assertRedirect(route('admin.jadwal.index'));

        $this->assertDatabaseMissing('jadwal_rutin', ['id' => $jr->id]);
    }

    public function test_pub_04_search_pemain_aktif(): void
    {
        $this->seedBaseData();
        $this->get('/pemain?q=Raka')->assertOk()->assertSee('Raka Pratama');
    }

    public function test_pub_05_profil_pemain_aktif(): void
    {
        $data = $this->seedBaseData();
        $this->get('/pemain/' . $data['siswaAktif']->id)
            ->assertOk()
            ->assertSee('Raka Pratama')
            ->assertSee('NIS001');
    }

    public function test_pub_06_profil_pemain_nonaktif_returns_404(): void
    {
        $data = $this->seedBaseData();
        $this->get('/pemain/' . $data['siswaNonaktif']->id)->assertNotFound();
    }

    // ==================== 2. MODUL AUTENTIKASI & KEAMANAN ====================

    public function test_auth_01_admin_login_success(): void
    {
        $data = $this->seedBaseData();
        $response = $this->post('/login', [
            'email' => $data['admin']->email,
            'password' => 'Admin1234',
        ]);
        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($data['admin']);
    }

    public function test_auth_02_pelatih_login_success(): void
    {
        $data = $this->seedBaseData();
        $response = $this->post('/login', [
            'email' => $data['pelatihUser']->email,
            'password' => 'Pelatih123',
        ]);
        $response->assertRedirect('/pelatih/dashboard');
        $this->assertAuthenticatedAs($data['pelatihUser']);
    }

    public function test_auth_03_login_wrong_password_fails(): void
    {
        $data = $this->seedBaseData();
        $response = $this->post('/login', [
            'email' => $data['admin']->email,
            'password' => 'SalahTotal99',
        ]);
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_auth_04_inactive_account_cannot_login(): void
    {
        $data = $this->seedBaseData();
        $data['pelatihUser']->update(['is_active' => false]);

        $response = $this->post('/login', [
            'email' => $data['pelatihUser']->email,
            'password' => 'Pelatih123',
        ]);
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_auth_05_rate_limiting_blocks_brute_force(): void
    {
        $data = $this->seedBaseData();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $data['admin']->email,
                'password' => 'WrongPass123',
            ]);
        }

        $this->post('/login', [
            'email' => $data['admin']->email,
            'password' => 'WrongPass123',
        ])->assertStatus(429);
    }

    public function test_auth_06_authenticated_user_redirected_from_login(): void
    {
        $data = $this->seedBaseData();
        $this->actingAs($data['admin'])->get('/login')->assertRedirect();
    }

    public function test_auth_07_pelatih_blocked_from_admin_routes(): void
    {
        $data = $this->seedBaseData();
        $this->actingAs($data['pelatihUser'])->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($data['pelatihUser'])->get('/admin/siswa')->assertForbidden();
    }

    public function test_auth_08_guest_redirected_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/pelatih/dashboard')->assertRedirect('/login');
    }

    public function test_auth_09_must_change_password_redirects(): void
    {
        $data = $this->seedBaseData();
        $data['pelatihUser']->update(['must_change_password' => true]);

        $this->actingAs($data['pelatihUser'])
            ->get('/pelatih/dashboard')
            ->assertRedirect(route('pelatih.password.edit'));
    }

    public function test_auth_10_and_11_change_password_validation_and_success(): void
    {
        $data = $this->seedBaseData();
        $data['pelatihUser']->update(['must_change_password' => true]);

        // AUTH-11: weak password fails
        $this->actingAs($data['pelatihUser'])
            ->put(route('pelatih.password.update'), [
                'current_password' => 'Pelatih123',
                'password' => 'abc',
                'password_confirmation' => 'abc',
            ])
            ->assertSessionHasErrors('password');

        // AUTH-10: valid password succeeds
        $this->actingAs($data['pelatihUser'])
            ->put(route('pelatih.password.update'), [
                'current_password' => 'Pelatih123',
                'password' => 'BaruAman123',
                'password_confirmation' => 'BaruAman123',
            ])
            ->assertRedirect(route('pelatih.dashboard'));

        $this->assertFalse((bool) $data['pelatihUser']->fresh()->must_change_password);
    }

    public function test_auth_12_logout_clears_session(): void
    {
        $data = $this->seedBaseData();
        $this->actingAs($data['admin'])
            ->post('/logout')
            ->assertRedirect('/');
        $this->assertGuest();
    }

    // ==================== 3. MODUL ADMIN ====================

    public function test_adm_01_admin_dashboard(): void
    {
        $data = $this->seedBaseData();
        $this->actingAs($data['admin'])->get('/admin/dashboard')->assertOk();
    }

    public function test_adm_02_03_04_siswa_crud_and_photo_validation(): void
    {
        Storage::fake('public');
        $data = $this->seedBaseData();

        // ADM-03: invalid file extension rejected
        $this->actingAs($data['admin'])
            ->post(route('admin.siswa.store'), [
                'nis' => 'NIS999',
                'nama' => 'Test Invalid',
                'kelas' => '5A',
                'kelompok_usia_id' => $data['u10']->id,
                'jenis_kelamin' => 'laki-laki',
                'foto' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
                'status' => 'aktif',
            ])
            ->assertSessionHasErrors('foto');

        // ADM-02: valid photo succeeds
        $photo1 = UploadedFile::fake()->image('siswa1.jpg', 200, 200);
        $this->actingAs($data['admin'])
            ->post(route('admin.siswa.store'), [
                'nis' => 'NIS100',
                'nama' => 'Siswa Foto',
                'kelas' => '5A',
                'kelompok_usia_id' => $data['u10']->id,
                'jenis_kelamin' => 'laki-laki',
                'foto' => $photo1,
                'status' => 'aktif',
            ])
            ->assertRedirect(route('admin.siswa.index'));

        $created = Siswa::where('nis', 'NIS100')->firstOrFail();
        $oldPath = $created->foto;
        Storage::disk('public')->assertExists($oldPath);

        // ADM-04: update replaces old photo, destroy deletes photo
        $photo2 = UploadedFile::fake()->image('siswa2.png', 200, 200);
        $this->actingAs($data['admin'])
            ->put(route('admin.siswa.update', $created->id), [
                'nis' => 'NIS100',
                'nama' => 'Siswa Foto Updated',
                'kelas' => '5A',
                'kelompok_usia_id' => $data['u10']->id,
                'jenis_kelamin' => 'laki-laki',
                'foto' => $photo2,
                'status' => 'aktif',
            ])
            ->assertRedirect(route('admin.siswa.index'));

        Storage::disk('public')->assertMissing($oldPath);
        $newPath = $created->fresh()->foto;
        Storage::disk('public')->assertExists($newPath);

        $this->actingAs($data['admin'])
            ->delete(route('admin.siswa.destroy', $created->id))
            ->assertRedirect(route('admin.siswa.index'));
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_adm_05_06_07_pelatih_crud_and_deactivation(): void
    {
        $data = $this->seedBaseData();

        // ADM-06: weak password rejected
        $this->actingAs($data['admin'])
            ->post(route('admin.pelatih.store'), [
                'name' => 'Pelatih Lemah',
                'email' => 'lemah@test.sch.id',
                'password' => '123456',
                'kelompok_usia_id' => $data['u10']->id,
                'posisi' => 'Asisten',
            ])
            ->assertSessionHasErrors('password');

        // ADM-05: valid pelatih creation
        $this->actingAs($data['admin'])
            ->post(route('admin.pelatih.store'), [
                'name' => 'Pelatih Baru',
                'email' => 'baru@test.sch.id',
                'password' => 'Pelatih99',
                'kelompok_usia_id' => $data['u10']->id,
                'posisi' => 'Asisten',
            ])
            ->assertRedirect(route('admin.pelatih.index'));

        $newUser = User::where('email', 'baru@test.sch.id')->firstOrFail();
        $newPelatih = $newUser->pelatih;

        // ADM-07: deactivate pelatih
        $this->actingAs($data['admin'])
            ->put(route('admin.pelatih.update', $newPelatih->id), [
                'name' => 'Pelatih Baru',
                'email' => 'baru@test.sch.id',
                'kelompok_usia_id' => $data['u10']->id,
                'posisi' => 'Asisten',
                'is_active' => 0,
            ])
            ->assertRedirect(route('admin.pelatih.index'));

        $this->assertFalse((bool) $newUser->fresh()->is_active);
    }

    public function test_adm_08_jadwal_crud(): void
    {
        $data = $this->seedBaseData();

        $this->actingAs($data['admin'])
            ->post(route('admin.jadwal.store'), [
                'kelompok_usia_id' => $data['u10']->id,
                'tanggal' => now()->addDays(3)->toDateString(),
                'waktu_mulai' => '16:00',
                'waktu_selesai' => '18:00',
                'lokasi' => 'Lapangan Silika',
                'materi' => 'Dribbling',
                'status' => 'terjadwal',
            ])
            ->assertRedirect(route('admin.jadwal.index'));

        $jadwal = JadwalLatihan::where('lokasi', 'Lapangan Silika')->firstOrFail();

        $this->actingAs($data['admin'])
            ->put(route('admin.jadwal.update', $jadwal->id), [
                'kelompok_usia_id' => $data['u10']->id,
                'tanggal' => $jadwal->tanggal->toDateString(),
                'waktu_mulai' => '16:00',
                'waktu_selesai' => '18:00',
                'lokasi' => 'Lapangan Silika Updated',
                'materi' => 'Shooting',
                'status' => 'selesai',
            ])
            ->assertRedirect(route('admin.jadwal.index'));

        $this->assertDatabaseHas('jadwal_latihan', ['id' => $jadwal->id, 'lokasi' => 'Lapangan Silika Updated']);

        $this->actingAs($data['admin'])
            ->delete(route('admin.jadwal.destroy', $jadwal->id))
            ->assertRedirect(route('admin.jadwal.index'));
    }

    public function test_adm_09_admin_presensi_store(): void
    {
        $data = $this->seedBaseData();
        $jadwal = JadwalLatihan::create([
            'kelompok_usia_id' => $data['u10']->id,
            'tanggal' => now()->toDateString(),
            'waktu_mulai' => '16:00',
            'waktu_selesai' => '18:00',
            'lokasi' => 'Lapangan Mampang',
            'status' => 'terjadwal',
        ]);

        $this->actingAs($data['admin'])
            ->post(route('admin.presensi.store', $jadwal->id), [
                'presensi' => [
                    $data['siswaAktif']->id => 'hadir',
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('presensi', [
            'siswa_id' => $data['siswaAktif']->id,
            'jadwal_latihan_id' => $jadwal->id,
            'status' => 'hadir',
        ]);
    }

    public function test_adm_10_informasi_duplicate_title_creates_unique_slug(): void
    {
        $data = $this->seedBaseData();

        $this->actingAs($data['admin'])->post(route('admin.informasi.store'), [
            'judul' => 'Latihan Gabungan',
            'kategori' => 'umum',
            'konten' => 'Konten 1',
            'is_published' => 1,
        ])->assertRedirect(route('admin.informasi.index'));

        $this->actingAs($data['admin'])->post(route('admin.informasi.store'), [
            'judul' => 'Latihan Gabungan',
            'kategori' => 'umum',
            'konten' => 'Konten 2',
            'is_published' => 1,
        ])->assertRedirect(route('admin.informasi.index'));

        $this->assertSame(2, Informasi::where('judul', 'Latihan Gabungan')->count());
        $this->assertDatabaseHas('informasi', ['slug' => 'latihan-gabungan']);
        $this->assertDatabaseHas('informasi', ['slug' => 'latihan-gabungan-2']);
    }

    public function test_adm_11_prestasi_pertandingan_riwayat_gol(): void
    {
        $data = $this->seedBaseData();

        $this->actingAs($data['admin'])->post(route('admin.prestasi.store'), [
            'siswa_id' => $data['siswaAktif']->id,
            'nama_prestasi' => 'Juara 1 Depok Cup',
            'tingkat' => 'kota',
            'tanggal' => now()->toDateString(),
        ])->assertRedirect(route('admin.prestasi.index'));

        $this->actingAs($data['admin'])->post(route('admin.pertandingan.store'), [
            'tanggal' => now()->addDays(5)->toDateString(),
            'waktu' => '15:00',
            'lawan' => 'SSB Garuda',
            'lokasi' => 'Depok',
            'jenis' => 'friendly',
            'status' => 'terjadwal',
        ])->assertRedirect(route('admin.pertandingan.index'));

        $this->actingAs($data['admin'])->post(route('admin.riwayat-gol.store'), [
            'siswa_id' => $data['siswaAktif']->id,
            'nama_event' => 'Liga Anak Depok',
            'jumlah_gol' => 4,
            'tanggal' => now()->toDateString(),
        ])->assertRedirect(route('admin.riwayat-gol.index'));

        $this->assertDatabaseHas('prestasi', ['nama_prestasi' => 'Juara 1 Depok Cup']);
        $this->assertDatabaseHas('pertandingan', ['lawan' => 'SSB Garuda']);
        $this->assertDatabaseHas('riwayat_gol', ['nama_event' => 'Liga Anak Depok', 'jumlah_gol' => 4]);
    }

    // ==================== 4. MODUL PELATIH ====================

    public function test_plt_01_pelatih_dashboard(): void
    {
        $data = $this->seedBaseData();
        $this->actingAs($data['pelatihUser'])
            ->get('/pelatih/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Pelatih');
    }

    public function test_plt_02_and_03_pelatih_siswa_list_and_cross_group_protection(): void
    {
        $data = $this->seedBaseData();

        $this->actingAs($data['pelatihUser'])
            ->get('/pelatih/siswa')
            ->assertOk()
            ->assertSee('Raka Pratama')
            ->assertDontSee('Dimas U12');

        $this->actingAs($data['pelatihUser'])
            ->get('/pelatih/siswa/' . $data['siswaAktif']->id)
            ->assertOk();

        // PLT-03: cross group returns 404
        $this->actingAs($data['pelatihUser'])
            ->get('/pelatih/siswa/' . $data['siswaU12']->id)
            ->assertNotFound();
    }

    public function test_plt_04_pelatih_jadwal_only_shows_own_group(): void
    {
        $data = $this->seedBaseData();
        JadwalLatihan::create([
            'kelompok_usia_id' => $data['u10']->id,
            'tanggal' => now()->addDay()->toDateString(),
            'waktu_mulai' => '16:00',
            'waktu_selesai' => '18:00',
            'lokasi' => 'Lapangan U10',
            'status' => 'terjadwal',
        ]);
        JadwalLatihan::create([
            'kelompok_usia_id' => $data['u12']->id,
            'tanggal' => now()->addDay()->toDateString(),
            'waktu_mulai' => '19:00',
            'waktu_selesai' => '20:30',
            'lokasi' => 'Lapangan U12',
            'status' => 'terjadwal',
        ]);

        $this->actingAs($data['pelatihUser'])
            ->get('/pelatih/jadwal')
            ->assertOk()
            ->assertSee('Lapangan U10')
            ->assertDontSee('Lapangan U12');
    }

    public function test_plt_05_and_06_pelatih_presensi_and_cross_group_403(): void
    {
        $data = $this->seedBaseData();
        $jadwal10 = JadwalLatihan::create([
            'kelompok_usia_id' => $data['u10']->id,
            'tanggal' => now()->toDateString(),
            'waktu_mulai' => '16:00',
            'waktu_selesai' => '18:00',
            'lokasi' => 'Lapangan U10',
            'status' => 'terjadwal',
        ]);
        $jadwal12 = JadwalLatihan::create([
            'kelompok_usia_id' => $data['u12']->id,
            'tanggal' => now()->toDateString(),
            'waktu_mulai' => '19:00',
            'waktu_selesai' => '20:30',
            'lokasi' => 'Lapangan U12',
            'status' => 'terjadwal',
        ]);

        // PLT-05: own group succeeds
        $this->actingAs($data['pelatihUser'])
            ->post(route('pelatih.presensi.store', $jadwal10->id), [
                'presensi' => [$data['siswaAktif']->id => 'hadir'],
            ])
            ->assertRedirect(route('pelatih.presensi.index'));

        // PLT-06: other group returns 403
        $this->actingAs($data['pelatihUser'])
            ->get(route('pelatih.presensi.show', $jadwal12->id))
            ->assertForbidden();

        $this->actingAs($data['pelatihUser'])
            ->post(route('pelatih.presensi.store', $jadwal12->id), [
                'presensi' => [$data['siswaU12']->id => 'hadir'],
            ])
            ->assertForbidden();
    }

    public function test_plt_07_and_08_pelatih_penilaian_and_idor_protection(): void
    {
        $data = $this->seedBaseData();

        // PLT-07: store penilaian
        $this->actingAs($data['pelatihUser'])
            ->post(route('pelatih.penilaian.store'), [
                'siswa_id' => $data['siswaAktif']->id,
                'tanggal' => now()->toDateString(),
                'passing' => 4,
                'dribbling' => 5,
                'shooting' => 4,
                'ball_control' => 5,
                'keterangan' => 'Bagus sekali',
            ])
            ->assertRedirect(route('pelatih.penilaian.index'));

        $penilaian = Penilaian::firstOrFail();

        $this->actingAs($data['pelatihUser'])
            ->get(route('pelatih.penilaian.show', $penilaian->id))
            ->assertOk()
            ->assertSee('Raka Pratama');

        // PLT-08: another coach cannot view this penilaian
        $this->actingAs($data['pelatihUser12'])
            ->get(route('pelatih.penilaian.show', $penilaian->id))
            ->assertNotFound();
    }
}
