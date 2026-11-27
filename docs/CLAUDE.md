# Proyek: Sistem Informasi Manajemen & Analisis Ekskul Sepak Bola SDN Mampang 3 (Mampang 3 FC)

## Tujuan
Website yang berfungsi sebagai (1) company profile digital Mampang 3 FC dan
(2) pusat pengelolaan kegiatan ekskul. Masalah yang diselesaikan: jadwal latihan,
agenda liga, dan pengumuman via WhatsApp sering tertimbun; klub belum punya media resmi.
Pengguna: 3 peran: Admin, Pelatih, Orang Tua/Pengunjung (lihat docs/analysis/).
Konteks: proyek akademik mahasiswa Informatika Gunadarma, Rp0 untuk sekolah.
Target serah terima: 23 Januari 2027.

## Tech Stack (jangan diganti tanpa persetujuan)
- Backend: Laravel 13, PHP 8.4, Composer
- Database: MySQL 8 (semua tabel lewat migration + seeder)
- Auth: sistem autentikasi bawaan Laravel (Auth facade, session). JANGAN pasang
  Breeze/Jetstream/starter kit lain. Tidak ada registrasi publik.
- Frontend: Blade + Bootstrap 5 + Font Awesome 6 (semua via npm, bukan CDN)
- Aset: Vite, npm
- Grafik: Chart.js (data presensi dan penilaian)
- Test: PHPUnit (feature test). Laravel Dusk TIDAK dipakai kecuali diminta.
- Git: commit kecil per fitur

## Perintah
- `composer install` / `npm install`  : pasang dependensi
- `cp .env.example .env && php artisan key:generate`
- `php artisan migrate --seed`         : buat tabel + data contoh
- `php artisan serve` dan `npm run dev` : jalankan lokal
- `php artisan test`                   : jalankan test (wajib hijau sebelum commit)

## Peran & fitur dalam scope
Role di tabel users: `admin`, `pelatih`, `orang_tua`. Route dipisah: /admin, /pelatih, /orangtua.

**Publik (tanpa login):** profil klub, sejarah, visi-misi, prestasi tim, program kerja,
profil pelatih, profil pemain (data terbatas), statistik tim, jadwal latihan,
informasi/berita/pengumuman, jadwal & hasil pertandingan.

**Orang tua (wajib login, hanya data ANAKNYA):** profil dan data anak, riwayat absensi,
nilai keterampilan & perkembangan, prestasi anak.

**Pelatih (login, hanya kelompok yang ditangani):** lihat data siswa kelompoknya, lihat jadwal,
input/kelola absensi per sesi (Hadir/Izin/Sakit/Alpa), rekap kehadiran,
input penilaian keterampilan (passing, dribbling, shooting, ball control),
pantau perkembangan & aktivitas siswa.

**Admin (login, akses penuh):** kelola data siswa dan pelatih, kelola akun & hak akses,
kelola kelompok usia, kelola jadwal & lokasi latihan, kelola informasi/berita/prestasi,
kelola pertandingan (jadwal, lawan, hasil), lihat seluruh absensi,
dashboard & statistik (grafik Chart.js).

Semua login memakai halaman login yang sama; setelah login diarahkan sesuai role.
Cari siswa berdasarkan nama/kelas.

## Di luar scope (JANGAN dibuat)
- Peta interaktif RW/RT, grafik ABJ, integrasi Google Sheets, notifikasi, fitur "tindak lanjut"
  (sisa template proyek lain di proposal)
- Aplikasi mobile native, pembayaran, chat
- Fitur tambahan apa pun: tanyakan dulu

## Aturan keras
- Hak akses ketat per role (middleware + Policy). Pelatih hanya boleh mengakses siswa di kelompok yang ditanganinya. Orang tua hanya boleh melihat data anaknya sendiri.
- Data peserta adalah data anak di bawah umur: JANGAN tampilkan NIS, nilai, atau presensi
  di halaman publik. Profil pemain publik hanya data yang disetujui (nama, posisi, foto, nomor punggung, kategori, riwayat gol).
- Selama pengembangan pakai data contoh/disamarkan (seeder). Jangan commit data nyata,
  kredensial, atau file .env.
- Validasi input dengan FormRequest. Gunakan Eloquent, hindari SQL mentah.
- Controller tipis; logika rekap/grafik di Service class.
- Sistem tidak menggantikan penilaian pelatih; hanya mencatat dan menampilkan.
- Tanyakan sebelum mengubah migration yang sudah dijalankan atau skema tabel.
- Semua teks UI bahasa Indonesia.

## Desain
- Diagram di docs/analysis/ berlabel "SSB" = sistem ini (Mampang 3 FC); gunakan istilah "ekskul/klub" di UI, bukan "SSB".
- Sumber kebenaran visual: folder `docs/design/` (lihat `docs/design/DESIGN.md`).
- Ikuti desain untuk layout, warna, tipografi. Jika bertentangan dengan fitur di scope, tanya.
- Warna dan font didefinisikan sekali (CSS variables / variabel Sass Bootstrap), jangan hardcode per halaman.
- Responsif: wajib rapi di HP.

## Dokumen rujukan
- `docs/analysis/` : use case, flowchart, struktur navigasi per peran (usecase.png, flowchart.png, navigasi-*.png/jpeg)
- `docs/DECISIONS.md` : keputusan yang sudah final (baca sebelum bertanya)
- `docs/DATABASE.md`  : rancangan tabel (dibuat di tahap 2, harus disetujui dulu)
- `docs/proposal.pdf` : sumber kebutuhan. Jika proposal dan file ini berbeda, file ini yang berlaku.

## Alur kerja agent
1. Untuk tugas non-trivial: jelaskan rencana dan file yang akan diubah SEBELUM menulis kode.
2. Satu fitur kecil per langkah, lalu commit.
3. Jalankan `php artisan test` sebelum menyatakan selesai.
4. Setelah UI selesai, bandingkan dengan screenshot di docs/design/ dan sebutkan perbedaannya.
5. Jika ragu soal scope, tanya. Jangan menebak.
