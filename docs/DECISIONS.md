# Keputusan Proyek

| # | Keputusan | Alasan | Status |
|---|-----------|--------|--------|
| 1 | Laravel 13 + PHP 8.4 (bukan Laravel 10) | Laravel 10 sudah end-of-life; versi baru masih mendapat update keamanan | ✅ FINAL |
| 2 | Auth bawaan Laravel, tanpa Breeze/Jetstream | Keduanya tidak lagi diperbarui; kebutuhan hanya login admin/pelatih/orang tua | ✅ FINAL |
| 3 | Orang tua WAJIB login untuk melihat data anak; dikaitkan ke anak lewat tabel pivot `orang_tua_siswa` (satu orang tua bisa >1 anak) | Data anak di bawah umur tidak boleh publik (privacy & keamanan) | ✅ FINAL |
| 4 | 3 role: `admin`, `pelatih`, `orang_tua` (sesuai use case & flowchart di docs/analysis/) | Diagram analisis lebih rinci; mencakup semua pengguna sistem | ✅ FINAL |
| 5 | Skala penilaian 1-5 per aspek (passing, dribbling, shooting, ball_control) | Mudah bagi pelatih SD; konsisten dengan skala Likert umum | ⏳ MENUNGGU arahan pembina |
| 6 | Tanpa Laravel Dusk, tanpa Forge | Dusk berat untuk proyek akademik; Forge berbayar (budget Rp0) | ✅ FINAL |
| 7 | Hosting/domain | Belum diputuskan, akan dikoordinasikan dengan sekolah setelah serah terima | 🔓 TERBUKA |
| 8 | Fitur sisa template (peta RW/RT, ABJ, Google Sheets, notifikasi) dikeluarkan | Tidak relevan dengan ekskul sepak bola | ✅ FINAL |
| 9 | Tabel `kelompok_usia` (siswa dan pelatih dikaitkan ke kelompok) | Ada di use case admin & pelatih; satu pelatih handle satu kelompok | ✅ FINAL |
| 10 | Penilaian keterampilan diinput pelatih; pertandingan dikelola admin | Menyatukan proposal dan diagram; sesuai pembagian tugas | ✅ FINAL |
| 11 | Database schema: 11 tabel utama + pivot (lihat DATABASE.md) | Mencakup semua fitur dalam scope | ✅ FINAL |
| 12 | Design tokens extracted dari mockup (warna primer: #FF8C42, font: Inter, dll) | Konsistensi visual; lihat DESIGN.md | ✅ FINAL |
| 13 | Halaman orang tua, jadwal publik, profil pemain belum ada desain visual | Follow pattern admin/pelatih dengan penyesuaian konten | ⚠️ PERLU DESAIN |
| 14 | Timeline serah terima: 23 Januari 2027 (8 minggu dari sekarang) | Sesuai proposal, perlu sprint planning ketat | ⏳ KONFIRMASI PEMBINA |
| 15 | Bootstrap 5 + Chart.js + Font Awesome 6 (semua via npm, bukan CDN) | Offline-ready, version control, best practice | ✅ FINAL |
| 16 | Terminology: "Ekskul Sepak Bola" atau "Mampang 3 FC" di UI, bukan "SSB" | Branding sekolah; diagram berlabel "SSB" hanya placeholder | ✅ FINAL |
| 17 | No soft delete; gunakan kolom `status` atau `is_active` | Simplicity; data historis tetap ada via flag | ✅ FINAL |
| 18 | Email verification opsional (tidak wajib di fase 1) | Akun dibuat oleh admin, bukan registrasi publik | ✅ FINAL |
| 19 | Foto/gambar upload: storage/app/public, symlink ke public/storage | Standard Laravel file storage | ✅ FINAL |
| 21 | Profil pemain publik: pencarian nama di landing page + halaman profil (nama, sekolah, kategori, no punggung, posisi, riwayat gol). Data sensitif (NIS, absensi, nilai) tetap butuh login orang tua | Sesuai permintaan user; align dengan aturan privasi (data terbatas yang disetujui) | ✅ FINAL |

## Inkonsistensi Proposal (Dicatat, Tidak Blocking Development)

⚠️ **Timeline**:
- Proposal menyebut durasi berbeda: ±1 bulan (bab 11.3) vs 2-3 bulan (Lampiran 5) vs 21 Okt 2026 - 23 Jan 2027 (~3 bulan)
- **Keputusan**: Pakai tanggal eksplisit 21 Okt 2026 - 23 Jan 2027; serah terima target **23 Januari 2027**

⚠️ **Administrasi**:
- Tanggal kontrak bernomor 2025 tapi ditandatangani 10 Nov 2026
- Jumlah peran tim berbeda antara struktur organisasi dan tabel SDM
- **Keputusan**: Tidak mempengaruhi development; biarkan proposal apa adanya

⚠️ **Diagram vs Proposal**:
- Diagram use case berlabel "SSB" tapi ada user tanpa login → sudah dikoreksi di CLAUDE.md
- Fitur penilaian & pertandingan ada di proposal, belum di diagram → akan ditambahkan saat revisi diagram (opsional)
- **Keputusan**: DATABASE.md dan DESIGN.md sudah mencakup semua fitur; diagram bisa diupdate nanti (tidak blocking)

## Sprint Planning (Usulan, Perlu Approval)

Berdasarkan timeline 8 minggu (27 Nov 2026 - 23 Jan 2027):

| Sprint | Durasi | Target | Deliverable |
|--------|--------|--------|-------------|
| 0 (Prep) | 27 Nov - 3 Des | Setup & Planning | ✅ DATABASE.md, ✅ DESIGN.md, Migration files, Seeder |
| 1 | 4-10 Des | Auth & Master Data | Login, CRUD users, kelompok, siswa, pelatih |
| 2 | 11-17 Des | Public Pages | Landing, profil klub, berita, jadwal publik |
| 3 | 18-24 Des | Admin Dashboard | Dashboard, kelola jadwal, presensi, prestasi, pertandingan |
| 4 | 25-31 Des | Pelatih Dashboard | Dashboard, input presensi, penilaian, lihat siswa kelompok |
| 5 | 1-7 Jan | Orang Tua Dashboard | Dashboard, lihat data anak, presensi, penilaian |
| 6 | 8-14 Jan | Polish & Testing | Responsiveness, feature tests, bug fixes |
| 7 | 15-21 Jan | Deployment & Docs | User manual, deployment guide, final testing |
| Serah Terima | 23 Jan 2027 | Presentasi & Demo | - |

**Catatan**: Libur Natal (25 Des) dan Tahun Baru (1 Jan) mungkin mempengaruhi progress → perlu buffer.

## Action Items (Yang Perlu Dikonfirmasi)

🔴 **URGENT** (sebelum mulai Sprint 1):
- [ ] Konfirmasi skala penilaian 1-5 dengan pembina (#5)
- [ ] Konfirmasi timeline 23 Jan 2027 masih feasible (#14)
- [ ] Approval DATABASE.md (review struktur tabel)

🟡 **MEDIUM** (sebelum Sprint 2):
- [ ] Desain halaman orang tua, jadwal publik, profil pemain (#13)
- [ ] Finalisasi konten profil klub (visi-misi, sejarah, prestasi tim)

🟢 **LOW** (bisa nanti):
- [ ] Hosting & domain (#7)
- [ ] Update diagram use case (opsional)

## Changelog

- **27 Nov 2026**: Dibuat DATABASE.md, DESIGN.md lengkap; added decision #11-20; sprint planning draft
