# Dokumentasi Proyek Mampang 3 FC

## Diagram Analisis

- **usecase.png**: Use case diagram (User/Orang Tua, Admin, Pelatih)
- **flowchart.png**: Flowchart alur sistem per peran
- **navigasi-user.png**: Struktur menu untuk orang tua/user
- **navigasi-admin.jpeg**: Struktur menu untuk admin
- **navigasi-pelatih.jpeg**: Struktur menu untuk pelatih

**Catatan**: Diagram berlabel "SSB" (Sekolah Sepak Bola) = sistem ini (Mampang 3 FC). Di UI gunakan istilah "ekskul/klub" sesuai konteks sekolah. Diagram menampilkan "User tanpa login" untuk halaman publik, tapi fitur **data pribadi anak hanya bisa diakses orang tua yang sudah login** (lihat CLAUDE.md & DECISIONS.md).

## Status Dokumentasi

| File | Status | Keterangan |
|------|--------|------------|
| **CLAUDE.md** | ✅ Lengkap | Panduan utama untuk AI agent & developer |
| **DECISIONS.md** | ✅ Updated 27 Nov | 20 keputusan final + sprint planning draft |
| **DESIGN.md** | ✅ Lengkap 27 Nov | Design tokens extracted, pemetaan 73 file desain ke halaman |
| **DATABASE.md** | ✅ Lengkap 27 Nov | 11 tabel + ERD, siap untuk migration |
| **Proposal Web SDN Mampang 3.pdf** | ⚠️ Ada inkonsistensi | Sumber kebutuhan; jika bertentangan dengan docs lain, CLAUDE.md yang berlaku |
| **desain/** | ✅ 73 files | Mockup UI lengkap (admin, pelatih); halaman orang tua belum ada desain |

## Fitur yang Ada di Proposal tapi Belum di Diagram

- ✅ Penilaian keterampilan (passing, dribbling, shooting, ball_control) → sudah ada di DATABASE.md
- ✅ Kelola pertandingan (jadwal, lawan, hasil) → sudah ada di DATABASE.md
- ✅ Halaman profil klub (visi-misi, sejarah, prestasi) → ada di mockup Halaman Awal.png
- ⚠️ Dashboard orang tua → scope jelas di CLAUDE.md, tapi belum ada mockup visual

**Action**: Diagram bisa diupdate nanti (tidak blocking development).

## Halaman yang Belum Ada Desain Visual

Sudah didefinisikan di DESIGN.md tapi belum ada mockup:
1. Dashboard orang tua (`/orangtua/dashboard`)
2. Profil anak untuk orang tua (`/orangtua/anak/{id}`)
3. Riwayat absensi anak (`/orangtua/anak/{id}/absensi`)
4. Perkembangan anak (`/orangtua/anak/{id}/perkembangan`)
5. Halaman jadwal latihan publik (`/jadwal`)
6. Halaman pertandingan publik (`/pertandingan`)
7. Profil pemain publik (`/pemain/{id}`)
8. Dashboard pelatih (`/pelatih/dashboard`)

**Strategi**: Follow pattern dari halaman admin/pelatih yang sudah ada, sesuaikan konten. Konfirmasi dulu sebelum implement.

## Next Steps (Sprint 0: Setup)

Sebelum mulai coding:

1. **Review & Approval**:
   - [ ] Tim review DATABASE.md → approve struktur tabel
   - [ ] Pembina konfirmasi skala penilaian 1-5
   - [ ] Konfirmasi timeline 23 Jan 2027 masih feasible

2. **Technical Setup**:
   - [ ] Buat migration files (urutan di DATABASE.md)
   - [ ] Buat model Eloquent + relationships
   - [ ] Buat seeder dengan data sample
   - [ ] Setup design tokens (Sass variables)
   - [ ] Buat Blade components untuk sidebar, navbar, card, button, dll

3. **Testing Setup**:
   - [ ] Configure PHPUnit
   - [ ] Setup test database
   - [ ] Buat base test classes

Target Sprint 0: Selesai **3 Desember 2026**

## Referensi Cepat

- **Tech Stack**: Laravel 13, PHP 8.4, MySQL 8, Bootstrap 5, Chart.js, Font Awesome 6
- **3 Role**: admin, pelatih, orang_tua
- **Route Prefix**: `/admin`, `/pelatih`, `/orangtua`
- **Warna Primer**: #FF8C42 (Orange)
- **Font**: Inter (body), Bebas Neue (heading)
- **Timeline**: 21 Okt 2026 - 23 Jan 2027 (serah terima)

## Kontak & Koordinasi

Untuk pertanyaan tentang:
- **Fitur & Scope**: Lihat CLAUDE.md
- **Keputusan teknis**: Lihat DECISIONS.md
- **Desain UI**: Lihat DESIGN.md + folder desain/
- **Database**: Lihat DATABASE.md
- **Proposal asli**: Proposal Web SDN Mampang 3.pdf
