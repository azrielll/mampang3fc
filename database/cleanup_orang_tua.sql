-- Script untuk menghapus data user orang_tua dari database
-- Jalankan script ini setelah melakukan backup database

-- Hapus data dari tabel pivot orang_tua_siswa terlebih dahulu (foreign key)
DELETE FROM orang_tua_siswa WHERE user_id IN (3, 4, 5);

-- Hapus user dengan role 'orang_tua'
DELETE FROM users WHERE role = 'orang_tua';

-- Verifikasi hasil
SELECT COUNT(*) as total_users_tersisa FROM users;
SELECT COUNT(*) as total_orang_tua_siswa_tersisa FROM orang_tua_siswa;

-- Expected result:
-- total_users_tersisa = 2 (1 admin + 1 pelatih)
-- total_orang_tua_siswa_tersisa = 0
