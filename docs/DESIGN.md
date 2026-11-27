# Peta Desain

Setiap file desain harus dipetakan ke halaman, route, dan pengguna.

## Pemetaan File Desain ke Halaman

| File | Halaman | Route | Pengguna | Status |
|------|---------|-------|----------|--------|
| Halaman Awal.png | Beranda / profil klub | / | Publik | ✅ Ada |
| lihatBerita.png, lihatBeritafilPertan.png, lihatBeritafilUmum.png | Halaman berita & informasi | /berita, /berita/{id} | Publik | ✅ Ada |
| halBerita.png | Detail berita | /berita/{id} | Publik | ✅ Ada |
| Masuk.png | Login | /login | Admin, Pelatih, Orang Tua | ✅ Ada |
| halAdminDashboard.png | Dashboard admin | /admin/dashboard | Admin | ✅ Ada |
| halAdminDatsis.png | Data siswa | /admin/siswa | Admin | ✅ Ada |
| FormTambahSiswa.png | Form tambah/edit siswa | /admin/siswa/create, /admin/siswa/{id}/edit | Admin | ✅ Ada |
| halAdminDatpel.png | Data pelatih | /admin/pelatih | Admin | ✅ Ada |
| FormTambahPelatih.png | Form tambah/edit pelatih | /admin/pelatih/create, /admin/pelatih/{id}/edit | Admin | ✅ Ada |
| halAdminAbsen.png, Absen.png | Kelola absensi | /admin/absensi | Admin | ✅ Ada |
| halAdminJadwal.png | Kelola jadwal latihan | /admin/jadwal | Admin | ✅ Ada |
| FormTambahLatihan.png | Form tambah/edit jadwal | /admin/jadwal/create, /admin/jadwal/{id}/edit | Admin | ✅ Ada |
| halAdminInformasi.png | Kelola informasi/berita | /admin/informasi | Admin | ✅ Ada |
| FormTambahInformasi.png | Form tambah/edit informasi | /admin/informasi/create, /admin/informasi/{id}/edit | Admin | ✅ Ada |
| halAdminPrestasi.png | Kelola prestasi | /admin/prestasi | Admin | ✅ Ada |
| FormTambahPrestasi.png | Form tambah/edit prestasi | /admin/prestasi/create, /admin/prestasi/{id}/edit | Admin | ✅ Ada |
| halAdminAkses.png, hakAksesAbsensi.png, dll | Kelola hak akses | /admin/akses | Admin | ✅ Ada |
| lihatMurid.png, lihatMuridprest.png | Lihat profil & prestasi siswa | /pelatih/siswa/{id} | Pelatih | ✅ Ada |
| FormNilaiLatihan.png | Input penilaian keterampilan | /pelatih/penilaian | Pelatih | ✅ Ada |
| barPenilaian.png | Grafik penilaian | /pelatih/siswa/{id} | Pelatih | ✅ Ada |
| CariSiswaPrestasi.png | Cari siswa berdasarkan prestasi | /admin/siswa, /pelatih/siswa | Admin, Pelatih | ✅ Ada |
| - | Dashboard orang tua | /orangtua/dashboard | Orang Tua | ⚠️ Belum ada desain |
| - | Profil anak (orang tua) | /orangtua/anak/{id} | Orang Tua | ⚠️ Belum ada desain |
| - | Riwayat absensi anak | /orangtua/anak/{id}/absensi | Orang Tua | ⚠️ Belum ada desain |
| - | Perkembangan anak | /orangtua/anak/{id}/perkembangan | Orang Tua | ⚠️ Belum ada desain |
| - | Halaman jadwal latihan publik | /jadwal | Publik | ⚠️ Belum ada desain |
| - | Halaman pertandingan publik | /pertandingan | Publik | ⚠️ Belum ada desain |
| - | Profil pemain publik | /pemain/{id} | Publik | ⚠️ Belum ada desain |
| - | Dashboard pelatih | /pelatih/dashboard | Pelatih | ⚠️ Belum ada desain |

## Design Tokens (Extracted from Mockups)

### Warna
- **Primer (Orange)**: `#FF8C42` - Tombol utama, aksen, highlight
- **Sekunder (Dark)**: `#1A1A1A` - Background sidebar, card header, footer
- **Netral Abu**: `#2D2D2D` - Background card secondary
- **Netral Terang**: `#F5F5F5` - Background utama, background card
- **Putih**: `#FFFFFF` - Background card, text pada dark background
- **Hijau (Success)**: `#28A745` - Badge "Aktif", status "Hadir"
- **Merah (Danger)**: `#DC3545` - Badge "Tidak Aktif", button delete
- **Abu Muda**: `#E0E0E0` - Border, divider
- **Abu Text**: `#6C757D` - Text secondary

### Status Absensi
- **Hadir**: Background `#28A745`, Text putih
- **Izin**: Background `#E0E0E0`, Text abu
- **Sakit**: Background `#E0E0E0`, Text abu
- **Alpa**: Background `#E0E0E0`, Text abu

### Tipografi
- **Font Heading**: Bebas Neue / Arial Bold (fallback: system-ui, sans-serif)
- **Font Body**: Inter / Segoe UI / system-ui
- **H1 (Page Title)**: 32px, Bold, Line height 1.2
- **H2 (Section Title)**: 24px, Bold, Line height 1.3
- **H3 (Card Title)**: 18px, SemiBold, Line height 1.4
- **Body Regular**: 16px, Regular, Line height 1.5
- **Body Small**: 14px, Regular, Line height 1.4
- **Caption**: 12px, Regular, Line height 1.3

### Spacing
- **Container padding**: 24px (desktop), 16px (mobile)
- **Card padding**: 20px
- **Section margin**: 48px (desktop), 32px (mobile)
- **Element spacing**: 16px (default gap)

### Border & Shadow
- **Border radius card**: 12px
- **Border radius button**: 8px
- **Border radius input**: 6px
- **Border radius badge**: 4px
- **Card shadow**: `0 2px 8px rgba(0, 0, 0, 0.1)`
- **Button hover shadow**: `0 4px 12px rgba(255, 140, 66, 0.3)`

### Komponen Berulang

#### Sidebar (Admin/Pelatih)
- Width: 280px
- Background: `#1A1A1A`
- Logo di atas
- Menu item dengan icon (Font Awesome)
- Active state: Orange highlight bar + background `#2D2D2D`

#### Top Bar
- Height: 64px
- Background: Putih
- Shadow: `0 2px 4px rgba(0,0,0,0.08)`
- User profile di kanan (foto + nama + dropdown)

#### Navbar Publik
- Background: Transparan overlay di hero, Putih saat scroll
- Menu: Profil, Kegiatan, Jadwal, Berita
- CTA Button: "Masuk" (outline) + "Daftar Sekarang" (orange filled)

#### Button
- **Primary**: Background orange `#FF8C42`, text putih, padding 12px 24px
- **Secondary**: Border orange, text orange, background transparan
- **Success**: Background hijau `#28A745`, text putih
- **Danger**: Background merah `#DC3545`, text putih
- **Icon Button**: Circle/square 40px, center icon

#### Form Input
- Height: 44px
- Border: 1px solid `#E0E0E0`
- Border radius: 6px
- Focus: Border orange, shadow `0 0 0 3px rgba(255, 140, 66, 0.1)`

#### Dropdown
- Border: 1px solid `#E0E0E0`
- Border radius: 6px
- Item hover: Background `#F5F5F5`

#### Table
- Header: Background `#2D2D2D`, text putih, padding 12px
- Row: Border bottom `#E0E0E0`, padding 16px
- Row hover: Background `#F5F5F5`
- Avatar dalam tabel: 40px circle

#### Card
- Background: Putih
- Border radius: 12px
- Padding: 20px
- Shadow: `0 2px 8px rgba(0, 0, 0, 0.1)`

#### Badge Status
- Padding: 4px 12px
- Border radius: 4px
- Font size: 12px
- Font weight: SemiBold

#### Calendar Widget
- Current date highlight: Orange background
- Today: Orange border
- Other month: Abu muda text

#### Chart (Chart.js)
- Line color: Orange `#FF8C42`
- Line width: 3px
- Point radius: 6px
- Grid: `#E0E0E0`

## Logo & Brand Assets
- Logo: Bulat dengan harimau + "MAMPANG 3" text
- Logo putih untuk dark background
- Logo hitam untuk light background
- Favicon: Icon harimau saja

## Responsiveness
- **Desktop**: ≥1200px - Full sidebar + content
- **Tablet**: 768px - 1199px - Collapsible sidebar
- **Mobile**: <768px - Bottom nav atau hamburger menu

## Aturan Implementasi
1. Design tokens didefinisikan dalam CSS Variables atau Sass Variables
2. Gunakan Bootstrap 5 utilities yang sudah disesuaikan dengan tokens
3. Komponen berulang dibuat sebagai Blade components
4. Jangan hardcode warna/spacing di masing-masing halaman
5. Ikuti naming convention Bootstrap untuk consistency
6. Font Awesome 6 untuk semua icons
7. Semua teks UI dalam Bahasa Indonesia

## Catatan
- Halaman orang tua, jadwal publik, pertandingan, dan profil pemain belum ada desain visual
- Untuk halaman yang belum didesain: ikuti pattern dari halaman admin/pelatih dengan penyesuaian konten
- Konfirmasi dulu sebelum membuat halaman yang belum ada desainnya
