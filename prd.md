# PRODUCT REQUIREMENT DOCUMENT (PRD)

**Nama Projek:** Sistem Pakar Penyaringan (Screening) Kelayakan Calon Karyawan Berdasarkan Kriteria Kompetensi Menggunakan Metode Naive Bayes Classifier  
**Target Tech Stack:** Laravel (Frontend), Python (Backend AI), PostgreSQL (Database)  
**Status Dataset:** Tersedia (Disediakan oleh User)

---

## 1. Ringkasan Eksekutif (Executive Summary)
Sistem ini dirancang untuk mengotomatisasi proses penyaringan awal (*screening*) calon karyawan di suatu perusahaan. Dengan menggunakan metode **Naive Bayes Classifier**, sistem akan menganalisis data kompetensi pelamar (seperti nilai tes teknis, psikotes, wawancara, atau pengalaman) dan mengklasifikasikannya ke dalam kategori **"Layak"** atau **"Tidak Layak"**. Tujuannya adalah mempercepat kerja tim HRD dalam menyaring ratusan hingga ribuan pelamar secara objektif dan berbasis data.

---

## 2. Arsitektur Sistem & Aliran Data
Untuk memisahkan tanggung jawab performa (*separation of concerns*), sistem ini dibagi menjadi dua layer utama yang dihubungkan melalui RESTful API:

1. **Frontend & Web Interface (Laravel):** * Menangani manajemen pengguna (HRD/Admin).
   * Menyediakan antarmuka untuk input data pelamar dan pengelolaan kriteria.
   * Mengirimkan data kompetensi ke backend Python dalam format JSON.
   * Menampilkan visualisasi hasil dan laporan kelayakan.
2. **Backend AI Engine (Python):** * Menggunakan framework ringan (seperti FastAPI atau Flask).
   * Membaca dan memproses dataset yang tersedia untuk melatih (*training*) model Naive Bayes Classifier.
   * Menerima request data pelamar baru dari Laravel, melakukan kalkulasi probabilitas, dan mengembalikan hasil prediksi (Label & Probabilitas) dalam format JSON.
3. **Database (PostgreSQL):** * Menjadi pusat penyimpanan data pengguna, data pelamar, nilai kriteria, histori hasil screening, serta konfigurasi sistem.

---

## 3. Peran Pengguna (User Roles)
Sistem ini membagi hak akses ke dalam 2 peran utama:

* **Admin / Tim HRD:**
  * Mengelola data master kriteria dan bobot kompetensi pelamar.
  * Melakukan pemicuan (*trigger*) proses *re-training* model Naive Bayes di sisi Python jika terdapat pembaruan dataset.
  * Menginputkan data kompetensi calon karyawan (baik manual satu per satu maupun massal via file excel/csv).
  * Melakukan proses *screening* dan melihat hasil rekomendasi sistem.
  * Mengunduh cetak laporan hasil kelayakan.
* **Manajer / Direksi (Viewer):**
  * Mengakses dashboard statistik untuk memantau grafik tren pelamar, persentase kelayakan, dan performa rekrutmen tanpa hak akses untuk mengubah konfigurasi data.

---

## 4. Kebutuhan Fungsional (Functional Requirements)

### 4.1. Modul Manajemen Autentikasi
* Sistem harus menyediakan fitur Login, Logout, dan Manajemen Profil untuk pengguna.
* Autentikasi di sisi Laravel memanfaatkan fitur keamanan bawaan seperti Laravel Breeze atau Laravel Sanctum untuk menjaga keamanan *session*.

### 4.2. Modul Kelola Dataset & Training (Python Engine)
* Python Engine harus mampu membaca file dataset internal yang telah disediakan oleh user (format `.csv` / `.xlsx` atau langsung dari tabel PostgreSQL).
* Menyediakan fitur pemicuan *training* melalui dashboard Laravel, di mana Python akan melatih ulang model Naive Bayes menggunakan dataset terbaru untuk memperbarui nilai probabilitas prior (*prior probability*) dan probabilitas bersyarat (*conditional probability*).

### 4.3. Modul Manajemen Kriteria Kompetensi
* Menyediakan fitur CRUD (Create, Read, Update, Delete) kriteria kompetensi yang dinilai (Contoh: Skor Aptitude Test, Tes Teknis/Coding, Nilai Wawancara, Kemampuan Bahasa Inggris).
* Fitur untuk melakukan diskritisasi data apabila kriteria berupa angka kontinu (Contoh: Skor 0-50 dikelompokkan menjadi "Rendah", 51-75 "Sedang", 76-100 "Tinggi") agar sesuai dengan format input Naive Bayes standar.

### 4.4. Modul Proses Screening (Sistem Pakar)
* **Single Input:** Form entri manual bagi HRD untuk memasukkan data kompetensi satu calon karyawan.
* **Bulk Input:** Fitur unggah berkas massal (Excel/CSV) yang berisi data nilai banyak calon karyawan untuk proses *screening* sekaligus demi efisiensi waktu.
* **Proses Klasifikasi:** Saat tombol "Proses" ditekan, Laravel melakukan HTTP POST request ke Python. Python menghitung probabilitas Bayes, membandingkan nilai kelas "Layak" vs "Tidak Layak", lalu mengembalikan hasil prediksi tertinggi.

### 4.5. Modul Laporan & Visualisasi Hasil
* Menampilkan tabel komprehensif berisi: Nama Pelamar, Skor per Kriteria, Kelas Keputusan (Layak / Tidak Layak), dan Nilai Probabilitas Skor Akhir.
* Menyediakan fitur filter data berdasarkan tanggal *screening* atau status kelayakan.
* Menyediakan fungsi ekspor data laporan ke dalam format PDF dan Excel untuk keperluan rapat internal.

---

## 5. Kebutuhan Non-Fungsional (Non-Functional Requirements)

### 5.1. Performa & Skalabilitas (Performance)
* Waktu respons (*response time*) API Python dalam melakukan kalkulasi prediksi Naive Bayes harus di bawah 2 detik per pelamar.
* Komunikasi data antara Laravel dan Python wajib menggunakan format JSON standar yang ringan.

### 5.2. Keamanan (Security)
* Endpoint API yang disediakan oleh Python harus dilindungi menggunakan mekanisme pengamanan token seperti API Key statis atau Bearer Token, sehingga tidak bisa diakses sembarangan dari luar sistem Laravel.
* Penyimpanan password pengguna di PostgreSQL wajib menggunakan algoritma enkripsi aman (Bcrypt) yang dikelola oleh Laravel.

### 5.3. Antarmuka Pengguna (UI/UX)
* Desain dashboard harus bersih, profesional, dan mudah dipahami oleh tim HRD menggunakan komponen UI modern (Tailwind CSS atau Bootstrap).
* Layout web wajib responsif agar tetap presisi saat dibuka melalui perangkat desktop, laptop, maupun tablet.

---

## 6. Skema Data Utama (Database Schema - PostgreSQL)

Berikut adalah struktur tabel basis data inti yang diimplementasikan pada PostgreSQL:

1. **`users`**
   * `id` (Primary Key, Serial)
   * `name` (Varchar)
   * `email` (Varchar, Unique)
   * `password` (Varchar)
   * `role` (Enum: 'admin_hrd', 'manager')
   * `timestamps`

2. **`criterias`**
   * `id` (Primary Key, Serial)
   * `code` (Varchar, Unique) - Contoh: C01, C02
   * `criteria_name` (Varchar) - Contoh: Tes Koding
   * `weight` (Float)

3. **`applicants`**
   * `id` (Primary Key, Serial)
   * `registration_number` (Varchar, Unique)
   * `name` (Varchar)
   * `email` (Varchar)
   * `phone` (Varchar)
   * `timestamps`

4. **`applicant_scores`**
   * `id` (Primary Key, Serial)
   * `applicant_id` (Foreign Key -> `applicants.id`, Cascade)
   * `criteria_id` (Foreign Key -> `criterias.id`)
   * `score_value` (Varchar/Float) - Menyimpan nilai mentah atau label kategori nilai

5. **`screening_results`**
   * `id` (Primary Key, Serial)
   * `applicant_id` (Foreign Key -> `applicants.id`, Cascade)
   * `final_result` (Enum: 'Layak', 'Tidak Layak')
   * `probability_score` (Float) - Nilai probabilitas kemenangan kelas hasil klasifikasi
   * `processed_at` (Timestamp)

---

## 7. Alur Integrasi API (Laravel <-> Python)

Aliran pertukaran data saat proses *screening* berjalan diilustrasikan sebagai berikut:

```
[ Laravel Frontend (Web UI) ]
            |
            | (1) Mengirim HTTP POST (JSON Data Kompetensi)
            v
[ Python API Engine (FastAPI/Flask) ]
            |
            | (2) Memuat Model Naive Bayes & Melakukan Kalkulasi
            v
   [ Hasil Prediksi Didapat ]
            |
            | (3) Mengembalikan HTTP Response 200 OK (JSON Result)
            v
[ Laravel Frontend (Web UI) ]
            |
            +---> (4) Menyimpan data hasil ke PostgreSQL
            +---> (5) Menampilkan status "Layak" / "Tidak Layak" ke Layar HRD