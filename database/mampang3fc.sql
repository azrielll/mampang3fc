-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Waktu pembuatan: 30 Nov 2026 pada 12.38
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `mampang3fc`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `informasi`
--

CREATE TABLE `informasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `kategori` enum('umum','pertandingan','prestasi','pengumuman') NOT NULL,
  `konten` longtext NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `informasi`
--

INSERT INTO `informasi` (`id`, `judul`, `slug`, `kategori`, `konten`, `gambar`, `is_published`, `published_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Pembukaan Pendaftaran Anggota Baru Mampang 3 FC', 'pembukaan-pendaftaran-anggota-baru-mampang-3-fc', 'pengumuman', 'Mampang 3 FC membuka pendaftaran anggota baru untuk tahun ajaran 2027. Pendaftaran dibuka untuk siswa kelas 1-6 yang memiliki minat di bidang sepak bola. Silakan hubungi pembina ekskul untuk informasi lebih lanjut.', NULL, 1, '2026-11-22 00:13:15', 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(2, 'Jadwal Latihan Rutin Bulan Desember 2026', 'jadwal-latihan-rutin-bulan-desember-2026', 'umum', 'Latihan rutin untuk bulan Desember akan dilaksanakan setiap Rabu dan Jumat pukul 07:00-09:00 di Lapangan Sekolah. Mohon para siswa untuk hadir tepat waktu.', NULL, 1, '2026-11-24 00:13:15', 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(3, 'Turnamen Futsal Antar SD Se-Jakarta Selatan', 'turnamen-futsal-antar-sd-se-jakarta-selatan', 'pertandingan', 'Mampang 3 FC akan mengikuti Turnamen Futsal Antar SD yang akan diselenggarakan pada 15-17 Desember 2026 di GOR Mampang. Dukungan dari orang tua sangat diharapkan.', NULL, 1, '2026-11-25 00:13:15', 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(4, 'Fajar Ramadhan Raih Top Scorer Liga Kecamatan', 'fajar-ramadhan-raih-top-scorer-liga-kecamatan', 'prestasi', 'Selamat kepada Fajar Ramadhan (NIS 2024006) yang berhasil menjadi top scorer pada Liga SD Kecamatan dengan 12 gol. Prestasi yang membanggakan!', NULL, 1, '2026-11-26 00:13:15', 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(5, 'Draft: Rencana Program Kerja Tahun 2027', 'draft-rencana-program-kerja-tahun-2027', 'umum', 'Program kerja untuk tahun 2027 sedang dalam tahap penyusunan. Akan dipublikasikan setelah disetujui oleh kepala sekolah.', NULL, 0, NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_latihan`
--

CREATE TABLE `jadwal_latihan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kelompok_usia_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `materi` text DEFAULT NULL,
  `status` enum('terjadwal','berlangsung','selesai','dibatalkan') NOT NULL DEFAULT 'terjadwal',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jadwal_latihan`
--

INSERT INTO `jadwal_latihan` (`id`, `kelompok_usia_id`, `tanggal`, `waktu_mulai`, `waktu_selesai`, `lokasi`, `materi`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 2, '2026-11-20', '07:00:00', '09:00:00', 'Lapangan Sekolah', 'Latihan fisik dan passing', 'selesai', NULL, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(2, 2, '2026-11-22', '07:00:00', '09:00:00', 'Lapangan Sekolah', 'Dribbling dan shooting', 'selesai', NULL, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(3, 2, '2026-11-27', '07:00:00', '09:00:00', 'Lapangan Sekolah', 'Mini game dan strategi', 'berlangsung', NULL, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(4, 2, '2026-11-29', '07:00:00', '09:00:00', 'Lapangan Sekolah', 'Ball control dan heading', 'terjadwal', NULL, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(5, 3, '2026-11-28', '15:00:00', '17:00:00', 'Lapangan Sekolah', 'Tactical training', 'terjadwal', NULL, '2026-11-27 00:13:15', '2026-11-27 00:13:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelompok_usia`
--

CREATE TABLE `kelompok_usia` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kelompok_usia`
--

INSERT INTO `kelompok_usia` (`id`, `nama`, `keterangan`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'U-8', 'Usia 8 tahun ke bawah', 1, '2026-11-27 00:13:13', '2026-11-27 00:13:13'),
(2, 'U-10', 'Usia 10 tahun ke bawah', 1, '2026-11-27 00:13:13', '2026-11-27 00:13:13'),
(3, 'U-12', 'Usia 12 tahun ke bawah', 1, '2026-11-27 00:13:13', '2026-11-27 00:13:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_27_063510_create_kelompok_usia_table', 1),
(5, '2026_11_27_063511_create_siswa_table', 1),
(6, '2026_11_27_063512_create_orang_tua_siswa_table', 1),
(7, '2026_11_27_063513_create_pelatih_table', 1),
(8, '2026_11_27_063514_create_jadwal_latihan_table', 1),
(9, '2026_11_27_063526_create_penilaian_table', 1),
(10, '2026_11_27_063527_create_presensi_table', 1),
(11, '2026_11_27_063528_create_prestasi_table', 1),
(12, '2026_11_27_063529_create_informasi_table', 1),
(13, '2026_11_27_063530_create_pertandingan_table', 1),
(14, '2026_11_27_084745_create_riwayat_gol_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orang_tua_siswa`
--

CREATE TABLE `orang_tua_siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `hubungan` enum('ayah','ibu','wali') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `orang_tua_siswa`
--

INSERT INTO `orang_tua_siswa` (`id`, `user_id`, `siswa_id`, `hubungan`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'ayah', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(2, 3, 2, 'ayah', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(3, 4, 4, 'ibu', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(4, 4, 5, 'ibu', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(5, 5, 7, 'wali', '2026-11-27 00:13:15', '2026-11-27 00:13:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelatih`
--

CREATE TABLE `pelatih` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kelompok_usia_id` bigint(20) UNSIGNED DEFAULT NULL,
  `posisi` varchar(100) DEFAULT NULL,
  `lisensi` varchar(100) DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pelatih`
--

INSERT INTO `pelatih` (`id`, `user_id`, `kelompok_usia_id`, `posisi`, `lisensi`, `tahun_mulai`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 'Pelatih Kepala', 'Lisensi C', '2023', '2026-11-27 00:13:15', '2026-11-27 00:13:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penilaian`
--

CREATE TABLE `penilaian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `pelatih_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `passing` int(11) NOT NULL,
  `dribbling` int(11) NOT NULL,
  `shooting` int(11) NOT NULL,
  `ball_control` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penilaian`
--

INSERT INTO `penilaian` (`id`, `siswa_id`, `pelatih_id`, `tanggal`, `passing`, `dribbling`, `shooting`, `ball_control`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 4, 1, '2026-11-15', 3, 5, 2, 4, 'Penilaian bulan November', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(2, 4, 1, '2026-11-25', 3, 5, 4, 5, 'Penilaian akhir November', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(3, 5, 1, '2026-11-15', 3, 4, 4, 3, 'Penilaian bulan November', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(4, 5, 1, '2026-11-25', 3, 4, 5, 5, 'Penilaian akhir November', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(5, 6, 1, '2026-11-15', 4, 4, 2, 4, 'Penilaian bulan November', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(6, 6, 1, '2026-11-25', 5, 3, 4, 3, 'Penilaian akhir November', '2026-11-27 00:13:15', '2026-11-27 00:13:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pertandingan`
--

CREATE TABLE `pertandingan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `lawan` varchar(255) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `jenis` enum('friendly','liga','turnamen') NOT NULL,
  `status` enum('terjadwal','berlangsung','selesai','dibatalkan') NOT NULL DEFAULT 'terjadwal',
  `skor_mampang3` int(11) DEFAULT NULL,
  `skor_lawan` int(11) DEFAULT NULL,
  `hasil` enum('menang','kalah','seri') DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pertandingan`
--

INSERT INTO `pertandingan` (`id`, `tanggal`, `waktu`, `lawan`, `lokasi`, `jenis`, `status`, `skor_mampang3`, `skor_lawan`, `hasil`, `keterangan`, `created_by`, `created_at`, `updated_at`) VALUES
(1, '2026-11-15', '09:00:00', 'SD Negeri Mampang 2', 'Lapangan SD Mampang 3', 'friendly', 'selesai', 3, 2, 'menang', NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(2, '2026-11-22', '10:00:00', 'SD Al-Azhar Jakarta', 'GOR Mampang', 'turnamen', 'selesai', 1, 1, 'seri', 'Turnamen Futsal Antar SD', 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(3, '2026-12-05', '14:00:00', 'SD Pembangunan Jaya', 'Lapangan SD Pembangunan', 'liga', 'terjadwal', NULL, NULL, NULL, NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `presensi`
--

CREATE TABLE `presensi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `jadwal_latihan_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('hadir','izin','sakit','alpa') NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `presensi`
--

INSERT INTO `presensi` (`id`, `siswa_id`, `jadwal_latihan_id`, `status`, `keterangan`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 'hadir', NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(2, 5, 1, 'hadir', NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(3, 6, 1, 'izin', NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(4, 4, 2, 'hadir', NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(5, 5, 2, 'sakit', NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(6, 6, 2, 'hadir', NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `prestasi`
--

CREATE TABLE `prestasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_prestasi` varchar(255) NOT NULL,
  `tingkat` enum('sekolah','kecamatan','kota','provinsi','nasional','internasional') NOT NULL,
  `tanggal` date NOT NULL,
  `penyelenggara` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `prestasi`
--

INSERT INTO `prestasi` (`id`, `siswa_id`, `nama_prestasi`, `tingkat`, `tanggal`, `penyelenggara`, `keterangan`, `foto`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 6, 'Juara 1 Top Scorer Liga SD Kecamatan', 'kecamatan', '2026-10-15', 'OSIS SD se-Kecamatan', NULL, NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(2, 9, 'Pemain Terbaik Turnamen Independen Cup', 'kota', '2026-11-01', 'Independen FC', NULL, NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(3, NULL, 'Juara 2 Kompetisi Futsal Antar SD', 'kecamatan', '2026-09-20', 'Dinas Pendidikan Kecamatan', 'Prestasi Tim', NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(4, NULL, 'Juara 3 Liga SD Jakarta Selatan', 'kota', '2026-08-10', 'PSSI Jakarta Selatan', 'Prestasi Tim', NULL, 1, '2026-11-27 00:13:15', '2026-11-27 00:13:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_gol`
--

CREATE TABLE `riwayat_gol` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `nama_event` varchar(255) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `jumlah_gol` int(11) NOT NULL DEFAULT 0,
  `tanggal` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `riwayat_gol`
--

INSERT INTO `riwayat_gol` (`id`, `siswa_id`, `nama_event`, `kategori`, `jumlah_gol`, `tanggal`, `created_at`, `updated_at`) VALUES
(1, 1, 'MLSC Tangerang Series 2 2024', 'KU 12', 1, NULL, '2026-11-27 01:49:03', '2026-11-27 01:49:03'),
(2, 1, 'MLSC Tangerang Series 1 2024', 'KU 12', 2, NULL, '2026-11-27 01:49:03', '2026-11-27 01:49:03'),
(3, 1, 'Liga Pelajar Jakarta 2024', 'KU 12', 3, NULL, '2026-11-27 01:49:03', '2026-11-27 01:49:03'),
(4, 2, 'MLSC Tangerang Series 2 2024', 'KU 12', 1, NULL, '2026-11-27 01:49:03', '2026-11-27 01:49:03'),
(5, 3, 'MLSC Tangerang Series 2 2024', 'KU 12', 3, NULL, '2026-11-27 01:49:03', '2026-11-27 01:49:03'),
(6, 4, 'MLSC Tangerang Series 2 2024', 'KU 12', 0, NULL, '2026-11-27 01:49:03', '2026-11-27 01:49:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('bRyB1ZjCRzu0GKM5vTMjIzRNkQguuarVPxf5n9PO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJEdkhtQTZadUw0SnRvaElWZkdKUUtPY1h4eXhtZmcxcGFHeGh4VHlLIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifX0=', 1796023848),
('KwcIAOCs3jvvoSUUcswtdg4wRziMcQXkswZzmTc0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJBdGdYYjQ5TzM3dkhVYklzMHROejVvelNJN0htSjQxeVdUZ3o5WDVPIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifX0=', 1795943117),
('yPb1EAwzYiO1vwpqxx0CaJUYJyRuwGQbUu8BoQzz', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJybEQ2SGx3a2tUT2ttMFphR3RodkduRng4dkRFTktobUhVRjlhRzAzIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvaW5mb3JtYXNpIiwicm91dGUiOiJhZG1pbi5pbmZvcm1hc2kuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiJlMTk0YTlhMDgyZWUyYWUzMWRkMTA3YzMxNjVhYTEzMjk3NWM4NTQ2ZmE1MWZmNTA2MTlhMTM1NDRjMzc4N2NlIn0=', 1795987629);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nis` varchar(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kelas` varchar(10) NOT NULL,
  `kelompok_usia_id` bigint(20) UNSIGNED NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('laki-laki','perempuan') NOT NULL,
  `alamat` text DEFAULT NULL,
  `nomor_punggung` int(11) DEFAULT NULL,
  `posisi` varchar(50) DEFAULT NULL,
  `tinggi_badan` decimal(5,2) DEFAULT NULL,
  `berat_badan` decimal(5,2) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('aktif','tidak_aktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nama`, `kelas`, `kelompok_usia_id`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `nomor_punggung`, `posisi`, `tinggi_badan`, `berat_badan`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(1, '2024001', 'Ahmad Fadli', '2A', 1, NULL, NULL, 'laki-laki', NULL, 10, 'Striker', NULL, NULL, NULL, 'aktif', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(2, '2024002', 'Budi Santoso', '2B', 1, NULL, NULL, 'laki-laki', NULL, 5, 'Defender', NULL, NULL, NULL, 'aktif', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(3, '2024003', 'Citra Dewi', '2A', 1, NULL, NULL, 'perempuan', NULL, 7, 'Midfielder', NULL, NULL, NULL, 'aktif', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(4, '2024004', 'Dedi Kurniawan', '4A', 2, NULL, NULL, 'laki-laki', NULL, 1, 'Goalkeeper', NULL, NULL, NULL, 'aktif', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(5, '2024005', 'Eka Putri', '4B', 2, NULL, NULL, 'perempuan', NULL, 11, 'Winger', NULL, NULL, NULL, 'aktif', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(6, '2024006', 'Fajar Ramadhan', '4A', 2, NULL, NULL, 'laki-laki', NULL, 9, 'Striker', NULL, NULL, NULL, 'aktif', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(7, '2024007', 'Gilang Saputra', '6A', 3, NULL, NULL, 'laki-laki', NULL, 4, 'Defender', NULL, NULL, NULL, 'aktif', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(8, '2024008', 'Hana Maulida', '6B', 3, NULL, NULL, 'perempuan', NULL, 8, 'Midfielder', NULL, NULL, NULL, 'aktif', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(9, '2024009', 'Irfan Hakim', '6A', 3, NULL, NULL, 'laki-laki', NULL, 10, 'Striker', NULL, NULL, NULL, 'aktif', '2026-11-27 00:13:15', '2026-11-27 00:13:15'),
(10, '2024010', 'Joko Susilo', '6B', 3, NULL, NULL, 'laki-laki', NULL, 11, 'Winger', NULL, NULL, NULL, 'aktif', '2026-11-27 00:13:15', '2026-11-27 00:13:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pelatih','orang_tua') NOT NULL DEFAULT 'orang_tua',
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `avatar`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Mampang 3 FC', 'admin@mampang3fc.sch.id', NULL, '$2y$12$xAbELH0r40rxRfrTiwOc6up/F1fLlKAOuXUdszreTXeJaBJ0seXem', 'admin', '081234567890', NULL, 1, NULL, '2026-11-27 00:13:14', '2026-11-27 00:13:14'),
(2, 'Pelatih Andi', 'pelatih1@mampang3fc.sch.id', NULL, '$2y$12$c7TuCDf2NEWR/clde7YF.OjfKy.QRfvHHc6pEVxjR0QRcy7ILY7EO', 'pelatih', '081234567891', NULL, 1, NULL, '2026-11-27 00:13:14', '2026-11-27 00:13:14'),
(3, 'Orang Tua 1', 'orangtua1@example.com', NULL, '$2y$12$u2YOwDt7k0GvfjoAEPICNOqHEEnCr3PYP/t6X32fs1H5d.QpEIiGK', 'orang_tua', '081234567891', NULL, 1, NULL, '2026-11-27 00:13:14', '2026-11-27 00:13:14'),
(4, 'Orang Tua 2', 'orangtua2@example.com', NULL, '$2y$12$YeI2lTKfkElvsV4RKwP1QeSn/kobO99jbZZFA/6KPQm16CO9Mayj6', 'orang_tua', '081234567892', NULL, 1, NULL, '2026-11-27 00:13:14', '2026-11-27 00:13:14'),
(5, 'Orang Tua 3', 'orangtua3@example.com', NULL, '$2y$12$XMmA4iuo6dQDoOSaKWhgpOYtbDecFQC2miTYhDysqeZSdYnQmnPIa', 'orang_tua', '081234567893', NULL, 1, NULL, '2026-11-27 00:13:15', '2026-11-27 00:13:15');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `informasi`
--
ALTER TABLE `informasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `informasi_slug_unique` (`slug`),
  ADD KEY `informasi_created_by_foreign` (`created_by`),
  ADD KEY `informasi_kategori_index` (`kategori`),
  ADD KEY `informasi_is_published_index` (`is_published`),
  ADD KEY `informasi_published_at_index` (`published_at`);

--
-- Indeks untuk tabel `jadwal_latihan`
--
ALTER TABLE `jadwal_latihan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jadwal_latihan_kelompok_usia_id_index` (`kelompok_usia_id`),
  ADD KEY `jadwal_latihan_tanggal_index` (`tanggal`),
  ADD KEY `jadwal_latihan_status_index` (`status`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kelompok_usia`
--
ALTER TABLE `kelompok_usia`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orang_tua_siswa`
--
ALTER TABLE `orang_tua_siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orang_tua_siswa_user_id_siswa_id_unique` (`user_id`,`siswa_id`),
  ADD KEY `orang_tua_siswa_user_id_index` (`user_id`),
  ADD KEY `orang_tua_siswa_siswa_id_index` (`siswa_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pelatih`
--
ALTER TABLE `pelatih`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pelatih_user_id_unique` (`user_id`),
  ADD KEY `pelatih_kelompok_usia_id_index` (`kelompok_usia_id`);

--
-- Indeks untuk tabel `penilaian`
--
ALTER TABLE `penilaian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penilaian_siswa_id_index` (`siswa_id`),
  ADD KEY `penilaian_pelatih_id_index` (`pelatih_id`),
  ADD KEY `penilaian_tanggal_index` (`tanggal`);

--
-- Indeks untuk tabel `pertandingan`
--
ALTER TABLE `pertandingan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pertandingan_created_by_foreign` (`created_by`),
  ADD KEY `pertandingan_tanggal_index` (`tanggal`),
  ADD KEY `pertandingan_status_index` (`status`);

--
-- Indeks untuk tabel `presensi`
--
ALTER TABLE `presensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `presensi_siswa_id_jadwal_latihan_id_unique` (`siswa_id`,`jadwal_latihan_id`),
  ADD KEY `presensi_created_by_foreign` (`created_by`),
  ADD KEY `presensi_siswa_id_index` (`siswa_id`),
  ADD KEY `presensi_jadwal_latihan_id_index` (`jadwal_latihan_id`),
  ADD KEY `presensi_status_index` (`status`);

--
-- Indeks untuk tabel `prestasi`
--
ALTER TABLE `prestasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prestasi_created_by_foreign` (`created_by`),
  ADD KEY `prestasi_siswa_id_index` (`siswa_id`),
  ADD KEY `prestasi_tingkat_index` (`tingkat`),
  ADD KEY `prestasi_tanggal_index` (`tanggal`);

--
-- Indeks untuk tabel `riwayat_gol`
--
ALTER TABLE `riwayat_gol`
  ADD PRIMARY KEY (`id`),
  ADD KEY `riwayat_gol_siswa_id_index` (`siswa_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `siswa_nis_unique` (`nis`),
  ADD KEY `siswa_kelompok_usia_id_index` (`kelompok_usia_id`),
  ADD KEY `siswa_status_index` (`status`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `informasi`
--
ALTER TABLE `informasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `jadwal_latihan`
--
ALTER TABLE `jadwal_latihan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kelompok_usia`
--
ALTER TABLE `kelompok_usia`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `orang_tua_siswa`
--
ALTER TABLE `orang_tua_siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pelatih`
--
ALTER TABLE `pelatih`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `penilaian`
--
ALTER TABLE `penilaian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pertandingan`
--
ALTER TABLE `pertandingan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `presensi`
--
ALTER TABLE `presensi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `prestasi`
--
ALTER TABLE `prestasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `riwayat_gol`
--
ALTER TABLE `riwayat_gol`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `informasi`
--
ALTER TABLE `informasi`
  ADD CONSTRAINT `informasi_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `jadwal_latihan`
--
ALTER TABLE `jadwal_latihan`
  ADD CONSTRAINT `jadwal_latihan_kelompok_usia_id_foreign` FOREIGN KEY (`kelompok_usia_id`) REFERENCES `kelompok_usia` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orang_tua_siswa`
--
ALTER TABLE `orang_tua_siswa`
  ADD CONSTRAINT `orang_tua_siswa_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orang_tua_siswa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pelatih`
--
ALTER TABLE `pelatih`
  ADD CONSTRAINT `pelatih_kelompok_usia_id_foreign` FOREIGN KEY (`kelompok_usia_id`) REFERENCES `kelompok_usia` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pelatih_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penilaian`
--
ALTER TABLE `penilaian`
  ADD CONSTRAINT `penilaian_pelatih_id_foreign` FOREIGN KEY (`pelatih_id`) REFERENCES `pelatih` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penilaian_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pertandingan`
--
ALTER TABLE `pertandingan`
  ADD CONSTRAINT `pertandingan_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `presensi`
--
ALTER TABLE `presensi`
  ADD CONSTRAINT `presensi_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `presensi_jadwal_latihan_id_foreign` FOREIGN KEY (`jadwal_latihan_id`) REFERENCES `jadwal_latihan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `presensi_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `prestasi`
--
ALTER TABLE `prestasi`
  ADD CONSTRAINT `prestasi_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `prestasi_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `riwayat_gol`
--
ALTER TABLE `riwayat_gol`
  ADD CONSTRAINT `riwayat_gol_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_kelompok_usia_id_foreign` FOREIGN KEY (`kelompok_usia_id`) REFERENCES `kelompok_usia` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
