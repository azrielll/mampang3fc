# Database Schema

Dokumen ini berisi rancangan database lengkap untuk sistem Mampang 3 FC.

## ERD (Entity Relationship Diagram)

```
users (Auth + Profile)
  ├─ 1:N → siswa (jika role = orang_tua, via pivot orang_tua_siswa)
  ├─ 1:N → pelatih (jika role = pelatih)
  └─ 1:N → presensi_logs (created_by)

kelompok_usia
  ├─ 1:N → siswa
  └─ 1:N → pelatih

siswa
  ├─ N:1 → kelompok_usia
  ├─ N:M → users (orang_tua, via pivot orang_tua_siswa)
  ├─ 1:N → presensi
  ├─ 1:N → penilaian
  └─ 1:N → prestasi

pelatih
  ├─ N:1 → users
  └─ N:1 → kelompok_usia

jadwal_latihan
  ├─ N:1 → kelompok_usia
  └─ 1:N → presensi

presensi
  ├─ N:1 → siswa
  ├─ N:1 → jadwal_latihan
  └─ N:1 → users (created_by)

penilaian
  ├─ N:1 → siswa
  └─ N:1 → pelatih

prestasi
  └─ N:1 → siswa

informasi (berita/pengumuman)
  └─ N:1 → users (created_by)

pertandingan
  └─ N:1 → users (created_by)
```

## Struktur Tabel

### 1. users
Tabel untuk autentikasi dan data pengguna (admin, pelatih, orang_tua).

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| name | VARCHAR(255) | NOT NULL | Nama lengkap |
| email | VARCHAR(255) | UNIQUE, NOT NULL | Email login |
| password | VARCHAR(255) | NOT NULL | Hashed password |
| role | ENUM('admin', 'pelatih', 'orang_tua') | NOT NULL | Peran pengguna |
| phone | VARCHAR(20) | NULLABLE | Nomor telepon |
| avatar | VARCHAR(255) | NULLABLE | Path foto profil |
| is_active | BOOLEAN | DEFAULT TRUE | Status aktif |
| email_verified_at | TIMESTAMP | NULLABLE | |
| remember_token | VARCHAR(100) | NULLABLE | |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

**Index:**
- PRIMARY: id
- UNIQUE: email
- INDEX: role

---

### 2. kelompok_usia
Kelompok usia siswa (U-10, U-12, dst).

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| nama | VARCHAR(100) | NOT NULL | Contoh: U-10, U-12 |
| keterangan | TEXT | NULLABLE | Deskripsi kelompok |
| is_active | BOOLEAN | DEFAULT TRUE | |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

**Index:**
- PRIMARY: id

---

### 3. siswa
Data siswa/peserta ekskul.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| nis | VARCHAR(20) | UNIQUE, NOT NULL | Nomor Induk Siswa |
| nama | VARCHAR(255) | NOT NULL | Nama lengkap siswa |
| kelas | VARCHAR(10) | NOT NULL | Contoh: 4A, 5B |
| kelompok_usia_id | BIGINT UNSIGNED | FK → kelompok_usia.id | |
| tempat_lahir | VARCHAR(100) | NULLABLE | |
| tanggal_lahir | DATE | NULLABLE | |
| jenis_kelamin | ENUM('laki-laki', 'perempuan') | NOT NULL | |
| alamat | TEXT | NULLABLE | |
| nomor_punggung | INT | NULLABLE | Nomor jersey |
| posisi | VARCHAR(50) | NULLABLE | Contoh: Striker, Defender |
| tinggi_badan | DECIMAL(5,2) | NULLABLE | Dalam cm |
| berat_badan | DECIMAL(5,2) | NULLABLE | Dalam kg |
| foto | VARCHAR(255) | NULLABLE | Path foto siswa |
| status | ENUM('aktif', 'tidak_aktif') | DEFAULT 'aktif' | |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

**Index:**
- PRIMARY: id
- UNIQUE: nis
- INDEX: kelompok_usia_id
- INDEX: status

**Foreign Key:**
- kelompok_usia_id REFERENCES kelompok_usia(id) ON DELETE RESTRICT

---

### 4. orang_tua_siswa
Pivot table: relasi many-to-many antara users (orang_tua) dan siswa.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| user_id | BIGINT UNSIGNED | FK → users.id | Orang tua |
| siswa_id | BIGINT UNSIGNED | FK → siswa.id | Anak |
| hubungan | ENUM('ayah', 'ibu', 'wali') | NOT NULL | |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

**Index:**
- PRIMARY: id
- UNIQUE: (user_id, siswa_id)
- INDEX: user_id
- INDEX: siswa_id

**Foreign Key:**
- user_id REFERENCES users(id) ON DELETE CASCADE
- siswa_id REFERENCES siswa(id) ON DELETE CASCADE

---

### 5. pelatih
Data pelatih.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| user_id | BIGINT UNSIGNED | FK → users.id | Akun pelatih |
| kelompok_usia_id | BIGINT UNSIGNED | FK → kelompok_usia.id, NULLABLE | Kelompok yang ditangani |
| posisi | VARCHAR(100) | NULLABLE | Contoh: Pelatih Kepala, Asisten |
| lisensi | VARCHAR(100) | NULLABLE | Lisensi kepelatihan |
| tahun_mulai | YEAR | NULLABLE | Tahun mulai melatih |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

**Index:**
- PRIMARY: id
- UNIQUE: user_id
- INDEX: kelompok_usia_id

**Foreign Key:**
- user_id REFERENCES users(id) ON DELETE CASCADE
- kelompok_usia_id REFERENCES kelompok_usia(id) ON DELETE SET NULL

---

### 6. jadwal_latihan
Jadwal latihan per kelompok.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| kelompok_usia_id | BIGINT UNSIGNED | FK → kelompok_usia.id | |
| tanggal | DATE | NOT NULL | |
| waktu_mulai | TIME | NOT NULL | |
| waktu_selesai | TIME | NOT NULL | |
| lokasi | VARCHAR(255) | NOT NULL | |
| materi | TEXT | NULLABLE | Materi latihan |
| status | ENUM('terjadwal', 'berlangsung', 'selesai', 'dibatalkan') | DEFAULT 'terjadwal' | |
| keterangan | TEXT | NULLABLE | |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

**Index:**
- PRIMARY: id
- INDEX: kelompok_usia_id
- INDEX: tanggal
- INDEX: status

**Foreign Key:**
- kelompok_usia_id REFERENCES kelompok_usia(id) ON DELETE CASCADE

---

### 7. presensi
Presensi siswa per jadwal latihan.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| siswa_id | BIGINT UNSIGNED | FK → siswa.id | |
| jadwal_latihan_id | BIGINT UNSIGNED | FK → jadwal_latihan.id | |
| status | ENUM('hadir', 'izin', 'sakit', 'alpa') | NOT NULL | |
| keterangan | TEXT | NULLABLE | Catatan tambahan |
| created_by | BIGINT UNSIGNED | FK → users.id | Pelatih/admin yang input |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

**Index:**
- PRIMARY: id
- UNIQUE: (siswa_id, jadwal_latihan_id)
- INDEX: siswa_id
- INDEX: jadwal_latihan_id
- INDEX: status

**Foreign Key:**
- siswa_id REFERENCES siswa(id) ON DELETE CASCADE
- jadwal_latihan_id REFERENCES jadwal_latihan(id) ON DELETE CASCADE
- created_by REFERENCES users(id) ON DELETE SET NULL

---

### 8. penilaian
Penilaian keterampilan siswa oleh pelatih.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| siswa_id | BIGINT UNSIGNED | FK → siswa.id | |
| pelatih_id | BIGINT UNSIGNED | FK → pelatih.id | Pelatih yang menilai |
| tanggal | DATE | NOT NULL | |
| passing | INT | NOT NULL | Skala 1-5 |
| dribbling | INT | NOT NULL | Skala 1-5 |
| shooting | INT | NOT NULL | Skala 1-5 |
| ball_control | INT | NOT NULL | Skala 1-5 |
| keterangan | TEXT | NULLABLE | Catatan pelatih |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

**Index:**
- PRIMARY: id
- INDEX: siswa_id
- INDEX: pelatih_id
- INDEX: tanggal

**Foreign Key:**
- siswa_id REFERENCES siswa(id) ON DELETE CASCADE
- pelatih_id REFERENCES pelatih(id) ON DELETE CASCADE

**Validation:**
- passing, dribbling, shooting, ball_control: MIN 1, MAX 5

---

### 9. prestasi
Prestasi siswa (individu atau tim).

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| siswa_id | BIGINT UNSIGNED | FK → siswa.id, NULLABLE | Null jika prestasi tim |
| nama_prestasi | VARCHAR(255) | NOT NULL | |
| tingkat | ENUM('sekolah', 'kecamatan', 'kota', 'provinsi', 'nasional', 'internasional') | NOT NULL | |
| tanggal | DATE | NOT NULL | |
| penyelenggara | VARCHAR(255) | NULLABLE | |
| keterangan | TEXT | NULLABLE | |
| foto | VARCHAR(255) | NULLABLE | Foto/sertifikat |
| created_by | BIGINT UNSIGNED | FK → users.id | Admin yang input |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

**Index:**
- PRIMARY: id
- INDEX: siswa_id
- INDEX: tingkat
- INDEX: tanggal

**Foreign Key:**
- siswa_id REFERENCES siswa(id) ON DELETE CASCADE
- created_by REFERENCES users(id) ON DELETE SET NULL

---

### 10. informasi
Berita, pengumuman, artikel.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| judul | VARCHAR(255) | NOT NULL | |
| slug | VARCHAR(255) | UNIQUE, NOT NULL | |
| kategori | ENUM('umum', 'pertandingan', 'prestasi', 'pengumuman') | NOT NULL | |
| konten | LONGTEXT | NOT NULL | |
| gambar | VARCHAR(255) | NULLABLE | Featured image |
| is_published | BOOLEAN | DEFAULT FALSE | |
| published_at | TIMESTAMP | NULLABLE | |
| created_by | BIGINT UNSIGNED | FK → users.id | Admin penulis |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

**Index:**
- PRIMARY: id
- UNIQUE: slug
- INDEX: kategori
- INDEX: is_published
- INDEX: published_at

**Foreign Key:**
- created_by REFERENCES users(id) ON DELETE SET NULL

---

### 11. pertandingan
Jadwal dan hasil pertandingan.

| Field | Type | Constraint | Keterangan |
|-------|------|------------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| tanggal | DATE | NOT NULL | |
| waktu | TIME | NOT NULL | |
| lawan | VARCHAR(255) | NOT NULL | Nama tim lawan |
| lokasi | VARCHAR(255) | NOT NULL | |
| jenis | ENUM('friendly', 'liga', 'turnamen') | NOT NULL | |
| status | ENUM('terjadwal', 'berlangsung', 'selesai', 'dibatalkan') | DEFAULT 'terjadwal' | |
| skor_mampang3 | INT | NULLABLE | Skor tim kita |
| skor_lawan | INT | NULLABLE | Skor tim lawan |
| hasil | ENUM('menang', 'kalah', 'seri') | NULLABLE | |
| keterangan | TEXT | NULLABLE | |
| created_by | BIGINT UNSIGNED | FK → users.id | Admin yang input |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

**Index:**
- PRIMARY: id
- INDEX: tanggal
- INDEX: status

**Foreign Key:**
- created_by REFERENCES users(id) ON DELETE SET NULL

---

## Seeder Data

### Default Users
```
Admin:
- email: admin@mampang3fc.sch.id
- password: password (hashed)
- role: admin

Pelatih:
- email: pelatih1@mampang3fc.sch.id
- password: password
- role: pelatih

Orang Tua:
- email: orangtua1@example.com
- password: password
- role: orang_tua
```

### Kelompok Usia
- U-8 (Usia 8 tahun ke bawah)
- U-10 (Usia 10 tahun ke bawah)
- U-12 (Usia 12 tahun ke bawah)

### Sample Siswa
- Minimal 10 siswa dengan data lengkap
- Distribusi merata di kelompok usia
- Gunakan nama samaran (Faker)

### Sample Data Lain
- 5 jadwal latihan (past, current, future)
- 20 record presensi
- 10 penilaian
- 5 prestasi
- 5 informasi (berbagai kategori)
- 3 pertandingan

## Aturan & Constraint

1. **Soft Delete**: Tidak dipakai. Gunakan kolom `status` atau `is_active`.
2. **Timestamps**: Semua tabel punya `created_at` dan `updated_at`.
3. **Enum Values**: Harus konsisten, lowercase, underscore untuk spasi.
4. **Foreign Key**: 
   - ON DELETE CASCADE untuk data child yang tidak bermakna tanpa parent
   - ON DELETE SET NULL untuk referensi yang boleh kosong
   - ON DELETE RESTRICT untuk data master yang tidak boleh dihapus jika masih dipakai
5. **Naming Convention**:
   - Table: plural, lowercase, underscore
   - Column: lowercase, underscore
   - Foreign key: `{table_singular}_id`
6. **Index**: Tambahkan index pada kolom yang sering di-query (WHERE, JOIN, ORDER BY).

## Migration Order

Urutan pembuatan migration (untuk menghindari FK error):

1. users
2. kelompok_usia
3. siswa
4. orang_tua_siswa (pivot)
5. pelatih
6. jadwal_latihan
7. presensi
8. penilaian
9. prestasi
10. informasi
11. pertandingan

## Query Optimization Notes

### Frequently Used Queries
- **Dashboard Admin**: Count siswa, pelatih, jadwal hari ini, % kehadiran
- **Dashboard Pelatih**: Siswa di kelompok yang ditangani, jadwal, rekap presensi
- **Dashboard Orang Tua**: Data anak (via pivot), presensi anak, penilaian anak
- **Presensi**: Group by status, filter by kelompok & tanggal
- **Penilaian**: Avg per aspek, trend overtime (Chart.js)

### Suggested Eager Loading
- Siswa: `with(['kelompok_usia', 'orang_tua'])`
- Presensi: `with(['siswa', 'jadwal_latihan.kelompok_usia'])`
- Penilaian: `with(['siswa', 'pelatih.user'])`

## Security Notes

1. Data siswa adalah data sensitif anak di bawah umur:
   - NIS, nilai, presensi TIDAK ditampilkan di halaman publik
   - Orang tua hanya bisa akses data anaknya (policy via pivot)
   - Pelatih hanya bisa akses siswa di kelompoknya
2. Password harus di-hash dengan bcrypt (default Laravel)
3. Email verification opsional (bisa diaktifkan nanti)
4. Rate limiting untuk login
5. CSRF protection untuk semua form

## TODO After Schema Approval

- [ ] Buat migration files
- [ ] Buat model Eloquent dengan relationships
- [ ] Buat seeder dengan data sample
- [ ] Buat Policy untuk authorization
- [ ] Test migration & seeder di local
- [ ] Review dengan tim sebelum lanjut ke controller
