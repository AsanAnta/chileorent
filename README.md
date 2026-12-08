# 🎭 Chileorent

**Marketplace Sewa & Solusi Alih Fungsi Kostum Cosplay Terpercaya**

Chileorent adalah platform web yang menghubungkan cosplayer yang ingin merental kostum dengan para pemilik usaha rental (terutama yang sedang menutup usahanya) dan cosplayer yang ingin memonetisasi/mengalihfungsikan kostum lama mereka agar tidak sekadar menimbun di lemari.

---

## ✨ 6 Pilar Fitur Utama

1. **Marketplace Sewa Kostum Cosplay**: Katalog lengkap anime, game, VTuber, dan serial favorit dengan filter mendalam dan ketersediaan jadwal.
2. **Sistem Nego Fleksibel (Pilihan 0% - 8%)**: Fitur tawar-menawar harga terkontrol khusus alih fungsi kostum dengan toleransi 0% (harga pas) hingga maksimal 8% guna melindungi margin pemilik aset.
3. **Sistem Escrow (Rekening Bersama Otomatis)**: Uang sewa, uang jaminan deposit, dan dana pembelian diamankan di rekening bersama hingga kostum diterima dan diverifikasi dengan baik.
4. **Sistem Alur Alih Fungsi Produk**: 3 skema fleksibel bagi pemilik kostum lama: Jual Putus, Titip Sewa (Konsinyasi), atau Akuisisi Borongan oleh Chileorent (solusi rental tutup).
5. **Pusat Verifikasi & Jaminan Keamanan**: Standarisasi mutu fisik kostum (Grade A/B/C), verifikasi identitas (KYC), serta opsi deposit opsional (khusus penyewa baru).
6. **Sistem Manajemen Rental Pintar Multi-Peran**: Dasbor adaptif untuk Pengelola Luas (Owner & Admin), Penjual (Tracking Alih Fungsi & Nego), dan Perental (Status Sewa & Wishlist).

---

## 📂 Struktur Berkas Proyek

```text
Chileorent/
├── data/
│   └── costumes.json     # Endpoint REST API Data Kostum Cosplay (JSON)
├── api/
│   └── costumes.json     # Endpoint Alias REST API
<<<<<<< HEAD
=======
├── index.php             # Implementasi Week 5: PHP Prosedural & Server-Side Rendering (SSR)
>>>>>>> 5e6fa73 (Pesan commit Anda)
├── index.html            # Beranda Utama (Hero, Highlight Katalog API, Escrow, FAQ)
├── catalog.html          # Katalog Marketplace Sewa (Live Fetch API, Filter & Inspector)
├── detail-kostum.html    # Detail Sewa Kostum (Sinkronisasi Data API & Form Booking)
├── alih-fungsi.html      # Alur Alih Fungsi, Slider Nego 0-8%, Kalkulator Aman & Simulasi
├── dashboard-rental.html # Dasbor Multi-Peran (Pengelola Luas, Penjual, Perental)
├── login.html            # Portal Masuk Pengelola & Member Komunitas
├── register.html         # Pendaftaran Akun Sesuai Peran
├── admin-dashboard.html  # Panel Kontrol Admin (Kurasi Grade A/B/C, Audit Escrow)
├── app.js                # Engine Utama & Modul ChileoAPI (Fetch API Integration)
├── style.css             # Seluruh Aturan Styling CSS & Desain Sistem Responsif
├── .gitignore            # Konfigurasi file yang diabaikan Git
└── README.md             # Dokumentasi Proyek
```

---

## 🚀 Cara Menjalankan Proyek Secara Lokal

### Cara 1: Langsung Buka di Browser
Klik dua kali pada berkas `index.html` dari File Explorer di komputer Anda.

### Cara 2: Menggunakan Local Server (Python)
Buka terminal di dalam folder proyek, lalu jalankan:
```bash
python -m http.server 8000
```
Buka browser dan akses: `http://localhost:8000`

### Cara 3: Menggunakan Live Server (VS Code)
Klik kanan pada `index.html` di VS Code, lalu pilih **"Open with Live Server"**.

<<<<<<< HEAD
=======
### Cara 4: Menggunakan Built-in Web Server PHP (Khusus Week 5)
Buka terminal di folder proyek, lalu jalankan:
```bash
php -S localhost:8000
```
Buka browser dan akses: `http://localhost:8000/index.php` (atau simpan ke folder `htdocs` jika menggunakan XAMPP).

>>>>>>> 5e6fa73 (Pesan commit Anda)
---

## ⚡ Pertemuan 4: Task 01 - Connect to API

Mengimplementasikan integrasi REST API menggunakan **JavaScript Fetch API** sesuai diagram alur kuliah:

```
[ WEB PAGE ] ──► [ JAVASCRIPT ] ──► [ FETCH API ] ──► [ REST API ] ──► [ JSON RESPONSE ]
(Halaman Web)     (app.js Engine)     (GET Endpoint)    (costumes.json)    (Array of Objects)
```

1. **Web Page**: Halaman web Chileorent (`index.html`, `catalog.html`, `detail-kostum.html`) diakses pengguna.
2. **JavaScript**: Modul `ChileoAPI` pada `app.js` mengeksekusi request HTTP asynchronous.
3. **Fetch API**: Mengirim `GET` request ke endpoint `data/costumes.json`.
<<<<<<< HEAD
   ```javascript
   fetch('data/costumes.json')
       .then(res => {
           if (!res.ok) throw new Error('HTTP error ' + res.status);
           return res.json();
       })
       .then(data => {
           // proses data dan render kartu kostum ke katalog
       })
       .catch(err => {
           console.error('Fetch error:', err);
       });
   ```
4. **REST API Endpoint**: `data/costumes.json` (dan alias `api/costumes.json`) menyediakan resource data kostum cosplay lengkap.
5. **JSON Data**: Data diterima dalam format JSON standar (memuat atribut `id`, `judul`/`title`, `deskripsi`/`description`, `kategori`/`category`, `harga`/`price`, `tanggal`, dll) dan langsung di-render ke antarmuka pengguna.
6. **API Inspector & Modal**: Di halaman `catalog.html`, disediakan banner status koneksi, tombol **"🔄 Uji Fetch API"**, dan tombol **"{ ; } Response JSON"** untuk memeriksa status HTTP, latency, dan payload data mentah secara interaktif.
=======
4. **REST API Endpoint**: `data/costumes.json` (dan alias `api/costumes.json`) menyediakan resource data kostum cosplay lengkap.
5. **JSON Data**: Data diterima dalam format JSON standar dan langsung di-render ke antarmuka pengguna.
6. **API Inspector & Modal**: Di halaman `catalog.html`, disediakan banner status koneksi, tombol **"🔄 Uji Fetch API"**, dan tombol **"{ ; } Response JSON"**.

---

## 🐘 Pertemuan 5: PHP Prosedural (Server-Side Rendering)

Mengimplementasikan rendering halaman dari sisi server (**Server-Side Rendering / SSR**) menggunakan bahasa pemrograman **PHP Prosedural** pada berkas [`index.php`](index.php) sesuai instruksi praktikum:

```
[ BROWSER ] ◄── HTML Siap Tampil ── [ SERVER PHP ]
                                           │
  ┌────────────────────────────────────────┴────────────────────────────────────────┐
  ▼                                        ▼                                        ▼
[ Task 01: Variabel Tema ]     [ Task 02: Olah Data ]               [ Task 03: SSR Grid Cards ]
$nama_aplikasi, $tagline,      - Array multidimensi $program_prioritas  - Loop foreach kartu
$deskripsi, $menu_navigasi     - Conditional badge status & grade       - Penomoran otomatis No. #
                               - Fungsi formatRupiah()                  - Melanjutkan struktur Week 4
```

### Rincian Capaian Tugas:

1. **Task 01: Create PHP Page (Variabel Sesuai Tema)**:
   - Dibuat berkas [`index.php`](index.php) berbasis PHP prosedural.
   - Dideklarasikan variabel identitas & tema platform: `$nama_aplikasi`, `$tagline`, `$slogan_hero`, `$deskripsi_platform`, `$kontak_email`, `$kontak_wa`, `$tahun_aktif`, serta array navigasi `$menu_navigasi`.
   - Variabel diinterpolasi langsung ke dalam elemen halaman web (Navbar, Hero Section, dan Footer).

2. **Task 02: Process Data with PHP (Array Multidimensi, Conditional Status/Badge, Loop Penomoran)**:
   - **Array Multidimensi**: Array asosiatif multidimensi `$program_prioritas` memuat 8 data kostum cosplay dengan rincian lengkap (`id`, `judul`, `seri`, `kategori`, `grade`, `ukuran`, `harga`, `rating`, `status`, `gambar`, `kelengkapan`, dll).
   - **Conditional Status / Badge**:
     - `renderStatusBadge($status)`: Percabangan `if / elseif / else` untuk menghasilkan badge visual status ketersediaan:
       - `Tersedia`: Badge hijau (*Siap Sewa*) dengan indikator titik berkedip.
       - `Disewa`: Badge kuning/amber (*Sedang Disewa*).
       - `Booking`: Badge biru langit (*Dibooking / DP Terkunci*).
       - `Perawatan`: Badge merah/rose (*Dicuci / Perbaikan*).
     - `renderGradeBadge($grade)`: Percabangan kondisi grade mutu fisik kostum (Grade A, B, atau C).
     - `formatRupiah($angka)`: Format mata uang standar Rupiah Indonesia (misal: `Rp 120.000`).
   - **Loop Penomoran**: Variabel `$nomor_urut = 1;` diinkrementasi pada setiap iterasi untuk menampilkan label `No. #1`, `No. #2`, dst. pada setiap kartu.

3. **Task 03: Build Dynamic Server-Side Content (SSR Dynamic Grid Cards Melanjutkan Struktur Week 4)**:
   - Kartu kostum dirender secara dinamis langsung dari server PHP menggunakan sintaks perulangan `<?php foreach ($program_prioritas as $kostum): ?> ... <?php endforeach; ?>`.
   - Mengadopsi dan melanjutkan struktur kartu dari Week 4 (gambar dengan penanganan fallback, badge nomor urut, badge grade, badge ukuran, badge status sewa, tag seri & kategori, judul, rating bintang, checklist kelengkapan aksesoris, harga sewa per 3 hari, dan tombol detail booking).

<<<<<<< HEAD
>>>>>>> 5e6fa73 (Pesan commit Anda)
=======
---

## 🧩 Pertemuan 6: PHP Object-Oriented Programming (OOP)

Mengimplementasikan paradigma **Object-Oriented Programming (OOP)** menggunakan PHP pada berkas [`index.php`](index.php) sesuai alur kuliah (`CLASS → OBJECT → METHOD → PHP → GENERATED HTML`):

```
[ CLASS Chileorent ] ──► [ OBJECT $chileorent ] ──► [ METHODS: getProfile(), getPrograms() ] ──► [ GENERATED HTML ]
```

### Rincian Capaian Tugas Pertemuan 6:

1. **Task 01: Create a Class (`CLASS → OBJECT`)**:
   - Dibuat `class Chileorent` yang merepresentasikan data dan entitas platform Chileorent.
   - Memiliki property utama sesuai desain kebutuhan: `$name`, `$period`, `$tagline`, `$profile`, `$programs`, `$pillars`, `$escrowSteps`, dan `$faqs`.
   - Instansiasi object dilakukan melalui `$chileorent = new Chileorent();` dan datanya diakses langsung oleh halaman.

2. **Task 02: Add Properties & Methods (`OBJECT = DATA + BEHAVIOR`)**:
   - **Data (Properties)**: Menyimpan profil platform, periode operasional (`2024 - 2026`), daftar 8 kostum Program Prioritas, 6 Pilar Solusi Cerdas, tahapan Escrow, dan daftar FAQ.
   - **Behavior (Methods)**:
     - `getProfile()`: Mengembalikan data profil lengkap platform, hero, highlight statistik, kontak, dan navigasi.
     - `getPrograms()`: Mengembalikan daftar data Program Prioritas Kostum Cosplay.
     - `getPillars()`: Mengembalikan data 6 Pilar Fitur Utama Chileorent.
     - `getProgramStats()`: Menghitung ringkasan unit berdasarkan status ketersediaan (`total`, `siap_sewa`, `terbooking`, `perawatan`).
     - `getStatusBadge($status)` & `getGradeBadge($grade)`: Mengolah logika tampilan badge status ketersediaan dan grade fisik kostum.
     - `formatRupiah($nominal)`: Memformat harga sewa ke format Rupiah.
     - `getEscrowSteps()` & `getFaqs()`: Mengambil data tahapan rekening bersama dan FAQ.

3. **Task 03: Generate Dynamic Content with Object (`OBJECT → PHP → HTML`)**:
   - Seluruh bagian konten halaman (`Header`, `Hero Profile Card`, `6 Pilar Solusi Cerdas`, `Grid Kartu Program Prioritas`, `Alur Escrow`, `FAQ`, dan `Footer`) dihasilkan secara dinamis dengan memanggil method dari object `$chileorent` tanpa mengubah keselarasan desain halaman.

---

## 🏛️ Pertemuan 7: Model View Controller (MVC)

Mengimplementasikan pola arsitektur **Model View Controller (MVC)** pada aplikasi web Chileorent sesuai diagram perkuliahan (`REQUEST → CONTROLLER → MODEL → VIEW`):

```
                       [ USER ]
                          │
                          ▼ (HTTP Request)
              [ CONTROLLER: ChileorentController ]
                    │                   ▲
       (Calls Data) │                   │ (Returns Data)
                    ▼                   │
            [ MODEL: Chileorent ] ──────┘
                    │
                    ▼ (Passes Data)
          [ VIEW: chileorent-page.php ]
                    │
                    ▼ (Rendered Page)
               [ BROWSER UI ]
```

### 📂 Struktur Berkas MVC (Sesuai Diagram Slide):

```text
Chileorent/
├── Model/
│   └── Chileorent.php          # Model Data & Aturan Bisnis (Kostum, Profil, Pilar, Escrow)
├── Controller/
│   └── ChileorentController.php# Controller (index, show, process)
├── View/
│   └── chileorent-page.php     # View Presentasi HTML Responsif
└── index.php                   # Front Controller & Router Utama
```

### Rincian Capaian Tugas Pertemuan 7:

1. **Task 01: Design the MVC Structure**:
   - Memisahkan struktur aplikasi secara tegas ke dalam direktori `Model/`, `View/`, dan `Controller/`.
   - **Model (`Model/Chileorent.php`)**: Bertanggung jawab penuh atas data dan logika bisnis platform (daftar kostum program prioritas, 6 pilar, alur escrow, kriteria grade A/B/C, dan data profil). Bersih dari kode HTML.
   - **View (`View/chileorent-page.php`)**: Bertanggung jawab menampilkan antarmuka web (UI) kepada pengguna dari data yang dipasok oleh Controller tanpa duplikasi logika.
   - **Controller (`Controller/ChileorentController.php`)**: Bertindak sebagai penghubung dan pengatur alur kerja antara Request pengguna, Model, dan View.

2. **Task 02: Build the Controller (`REQUEST → CONTROLLER`)**:
   - Menerima request HTTP dari pengguna (`$_GET['action']`, `$_GET['id']`, atau form filter pencarian).
   - Memiliki method wajib sesuai materi slide:
     - `index()`: Memanggil data lengkap dari Model dan merender tampilan utama.
     - `show($id)`: Menangani request untuk menampilkan rincian kostum tertentu berdasarkan ID (misal: `index.php?action=show&id=c1`).
     - `process($request)`: Menangani pengolahan data masukan/filter pengguna (kata kunci karakter & status ketersediaan) dan memberikan data hasil ke View.
   - Menginstansiasi Model dan meneruskan data yang telah diolah ke View menggunakan fungsi perenderan modular.

3. **Task 03: Connect Model, Controller & View (`MODEL → CONTROLLER → VIEW`)**:
   - **Data berasal dari Model**:
     - `name`: Chileorent
     - `period`: 2024 - 2026
     - `programs`: 8 Program Prioritas Kostum Cosplay (Sousou no Frieren, Raiden Shogun, Kafka, Gojo Satoru, Houshou Marine, Kamen Rider Geats, Hu Tao, Anya Forger).
   - **Controller memproses data**: Method controller (`index()`, `show()`, `process()`) menyusun data dan mengontrol alur proses bisnis.
   - **Data dikirim ke View**: Controller mengekstrak array data dan memanggil view `View/chileorent-page.php`.
   - **View menampilkan data**: Tampilan antarmuka menampilkan seluruh elemen katalog, pilar, dan status ketersediaan secara dinamis.
   - **Tidak ada error**: Seluruh berkas lulus validasi sintaks PHP dan pengujian fungsional berjalan lancar.

---

## 🗄️ Pertemuan 9: Database, Eloquent Model & CRUD Program Management

Mengimplementasikan integrasi struktur database, ORM Eloquent, dan pengelolaan CRUD (Create, Read, Update, Delete) pada platform Chileorent sesuai instruksi perkuliahan:

```
[ USER ] ──► [ ROUTE / LARAVEL ] ──► [ CONTROLLER ] ──► [ MODEL / ELOQUENT ] ──► [ DATABASE ]
   ▲                                                                                  │
   └────────────────────────── [ VIEW: TABLE / FORMS ] ◄── [ DATA PERSISTEN ] ────────┘
```

### 📂 Struktur Berkas Pertemuan 9:

```text
Chileorent/
├── database/
│   ├── migrations/
│   │   └── 2026_11_17_000000_create_programs_table.php  # Task 01: Migration Tabel programs
│   ├── programs.sql                                      # Skema SQL MySQL & Data Awal
├── app/
│   ├── Models/
│   │   └── Program.php                                  # Task 02: Model Eloquent ($fillable)
│   └── Http/Controllers/
│       └── ProgramController.php                        # Task 03: Controller CRUD (index, create, store, edit, update, destroy)
├── routes/
│   └── web.php                                          # Task 02 & 03: Route Eloquent Test & CRUD
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                            # Layout Master Tema Chileorent
│       └── programs/
│           ├── index.blade.php                          # View Task 03: Tabel Program Management
│           ├── create.blade.php                         # View Task 03: Form Tambah Program
│           └── edit.blade.php                           # View Task 03: Form Edit Program
├── View/
│   └── programs-crud.php                                # Runner Antarmuka CRUD Native Interaktif
└── data/
    └── programs.json                                    # Storage Database Persisten Aktif
```

---

### Rincian Capaian & Checklist Tugas Pertemuan 9:

#### 1. Task 01: Create Database Structure
- [x] **Migration berhasil dibuat**: `database/migrations/2026_11_17_000000_create_programs_table.php`.
- [x] **Table programs berhasil didefinisikan**: Melalui blueprint `Schema::create('programs', ...)`.
- [x] **Kolom `id` tersedia**: `$table->id();` (Primary key auto-increment).
- [x] **Kolom `nama` tersedia**: `$table->string('nama');` (Nama program prioritas kostum/layanan).
- [x] **Kolom `deskripsi` tersedia**: `$table->text('deskripsi');` (Uraian rincian program).
- [x] **Timestamps tersedia**: `$table->timestamps();` (`created_at` dan `updated_at`).
- [x] **Tidak ada error migration**: Disediakan pula berkas `database/programs.sql` siap import ke MySQL/phpMyAdmin.

#### 2. Task 02: Build Program Model
- [x] **Model Program dibuat**: `app/Models/Program.php`.
- [x] **Model extends Model**: Meng-extend class inti `Illuminate\Database\Eloquent\Model`.
- [x] **`$fillable` dibuat**: Berisi `['nama', 'deskripsi']` untuk mengizinkan operasi *mass-assignment*.
- [x] **`Program::all()` berhasil**: Mengambil seluruh data program secara terstruktur.
- [x] **`Program::find($id)` berhasil**: Mengambil satu objek program berdasarkan ID spesifik.
- [x] **`Program::create()` berhasil**: Menyimpan record baru ke tabel database.
- [x] **Data masuk database**: Terintegrasi ke database persisten.

#### 3. Task 03: Build Program CRUD (Program Management)
- [x] **Create berhasil**: Form penambahan program baru dengan validasi dan tombol *Simpan*.
- [x] **Read berhasil**: Tabel responsif menampilkan nomor urut dinamis, nama program, deskripsi, dan tombol aksi.
- [x] **Update berhasil**: Form perbaikan program dengan data lama yang terisi otomatis (*pre-filled*) dan tombol *Update*.
- [x] **Delete berhasil**: Penghapusan baris data dengan dialog konfirmasi aman.
- [x] **Data tersimpan di database**: Seluruh perubahan tersimpan permanen di database/storage persisten.
- [x] **Data ditampilkan kembali**: Setelah operasi Create/Update/Delete, halaman otomatis menampilkan data terbaru dengan notifikasi sukses.
- [x] **Tidak menggunakan data hard-code**: 100% data diambil dinamis dari layer data/database.
- [x] **Tampilan tetap Chileorent**: Mengusung desain bersih, modern, dan identitas warna ungu/indigo tema Chileorent.
- [x] **Commit & Push**: Seluruh perubahan siap dicommit dan dipush ke repositori remote GitHub.

---

## ⚡ Pertemuan 10: Controller, Validation & RESTful Program API

Mengimplementasikan pemindahan alur CRUD penuh ke `ProgramController`, penguatan validasi Request (HTTP 200 vs 422), serta pembangunan endpoint RESTful API terstandarisasi untuk resource `programs`.

```
[ CLIENT / POSTMAN ] ──► [ HTTP REQUEST ] ──► [ API ROUTE: routes/api.php ]
                                                       │
                                                       ▼
[ VIEW / JSON ] ◄── [ ELOQUENT / DB ] ◄── [ VALIDATION ] ◄── [ ProgramController ]
```

### 📂 Struktur Berkas Pertemuan 10:

```text
Chileorent/
├── app/
│   └── Http/Controllers/
│       └── ProgramController.php                        # Task 01 & 02: Controller CRUD & Validasi Request
├── routes/
│   ├── web.php                                          # Rute Web Program Management
│   └── api.php                                          # Task 03: Rute RESTful API (Route::apiResource)
├── api/
│   └── programs.php                                     # Task 03: Live Standalone RESTful API Runner
├── View/
│   └── programs-crud.php                                # Runner Antarmuka CRUD & Interactive API Tester
└── data/
    └── programs.json                                    # Storage Data Persisten Real-time
```

---

### Rincian Capaian & Checklist Tugas Pertemuan 10:

#### 1. Task 01: Move CRUD into Controller
- [x] **Controller dibuat**: `app/Http/Controllers/ProgramController.php`.
- [x] **`index()` berhasil**: Mengambil seluruh data program dari database (READ).
- [x] **`create()` berhasil**: Menampilkan antarmuka form input program (FORM).
- [x] **`store(Request $request)` berhasil**: Menerima request input dan menyimpan data baru (CREATE).
- [x] **`edit($id)` berhasil**: Mengambil satu data lama berdasarkan ID dan menampilkannya di form (FORM EDIT).
- [x] **`update(Request $request, $id)` berhasil**: Menyimpan perubahan data program ke database (UPDATE).
- [x] **`destroy($id)` berhasil**: Menghapus data program dari database (DELETE).

#### 2. Task 02: Add Request & Validation
- [x] **Validasi pada Create & Update**: Diterapkan pada method `store()` dan `update()`:
  ```php
  $request->validate([
      'nama'      => 'required|max:100',
      'deskripsi' => 'required'
  ]);
  ```
- [x] **Pengujian Input Valid (HTTP 200)**: Data sesuai aturan berhasil disimpan dan mengembalikan payload response sukses.
- [x] **Pengujian Input Kosong (HTTP 422)**: Menghasilkan pesan error spesifik:
  - `nama`: *"Nama wajib diisi."*
  - `deskripsi`: *"Deskripsi wajib diisi."*
- [x] **Pengujian Input Terlalu Panjang (HTTP 422)**: Nama melebihi 100 karakter ditolak dengan pesan:
  - `nama`: *"Nama maksimal 100 karakter."*

#### 3. Task 03: Build RESTful Program API
- [x] **Konfigurasi Rute API**: `routes/api.php` menggunakan `Route::apiResource('programs', ProgramController::class)`.
- [x] **Endpoint API Lengkap**:
  - `GET /api/programs`: Mengambil semua data program dalam format JSON.
  - `POST /api/programs`: Membuat data program baru dengan validasi otomatis.
  - `GET /api/programs/{id}`: Mengambil detail satu program spesifik berdasarkan ID.
  - `PUT /api/programs/{id}`: Memperbarui data program berdasarkan ID.
  - `DELETE /api/programs/{id}`: Menghapus program dari database.
- [x] **Format Respon JSON Standar**: Mengembalikan struktur data terstandarisasi `{ "data": [...] }` dan `{ "message": "Berhasil", "data": {...} }`.
- [x] **Pengujian API Interaktif**: Disediakan simulasi Postman/Insomnia langsung di halaman [View/programs-crud.php](View/programs-crud.php) dan dapat diuji melalui [api/programs.php](api/programs.php).


---

## 🔒 Pertemuan 11: Web Programming - Auth & JWT Security

Mengimplementasikan sistem otentikasi stateless menggunakan **JSON Web Token (JWT)** dengan enkripsi **HMAC-SHA256 (HS256)**, meliputi pembuatan endpoint Login, pengamanan seluruh RESTful API Program menggunakan **JWT Middleware**, serta pengujian menyeluruh (5 skenario standar Postman / Insomnia).

```text
[ CLIENT / POSTMAN ] 
        │
        ├──► 1. POST /api/login (email, password) ──► [ VERIFY USER ] ──► [ GENERATE JWT ] ──► Return access_token
        │
        └──► 2. GET /api/programs [Authorization: Bearer <token>]
                     │
                     ▼
             [ JWT MIDDLEWARE ] ── Valid? ──► YES ──► [ ProgramController / Database ] ──► HTTP 200 OK
                     │
                     └──► NO (Tanpa token / Invalid) ──► HTTP 401 UNAUTHORIZED
```

### 📂 Struktur Berkas Tambahan & Pembaruan Pertemuan 11:

```text
Chileorent/
├── app/
│   ├── Helpers/
│   │   └── JwtHelper.php                   # Helper Core: Encode, Decode, HMAC-SHA256 Signature, Auth & Bearer Extractor
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          # Task 01: Controller Login JWT (POST /api/login)
│   │   │   └── ProgramController.php       # Controller CRUD Resource Program
│   │   └── Middleware/
│   │       └── JwtMiddleware.php           # Task 02: Middleware Penangkal Request Tanpa/Invalid Token (HTTP 401)
├── Model/
│   └── JwtService.php                      # Model/Service Wrapper untuk operasional JWT di MVC
├── data/
│   └── users.json                          # Penyimpanan Kredensial Pengguna (user@example.com / password)
├── routes/
│   └── api.php                             # Rute API: Public /login & Protected apiResource('programs')
├── api/
│   ├── login.php                           # Task 01: Standalone Runner Endpoint POST /api/login
│   └── programs.php                        # Task 02: RESTful Endpoint Terproteksi JWT Middleware
└── View/
    └── programs-crud.php                   # Task 03: UI Studio Pengujian JWT & 5 Skenario Postman/Insomnia
```

---

### 📋 Rincian Capaian & Checklist Tugas Pertemuan 11:

#### 1. Task 01: Implement JWT Login
- [x] **Endpoint `POST /api/login`**: Menerima payload JSON atau form-data:
  ```json
  {
    "email": "user@example.com",
    "password": "password"
  }
  ```
- [x] **Verify User in Database**: Memeriksa keberadaan email dan mencocokkan password pada data pengguna (`data/users.json`).
- [x] **Generate JWT Token**: Menggunakan standar RFC 7519 dengan algoritma `HS256` (HMAC-SHA256):
  - **Header**: `{"alg": "HS256", "typ": "JWT"}`
  - **Payload**: `{"sub": 1, "email": "user@example.com", "name": "...", "iat": ..., "exp": ...}`
  - **Signature**: `hash_hmac('sha256', header.payload, secretKey)`
- [x] **Return JSON Response**:
  ```json
  {
    "access_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "token_type": "bearer",
    "user": {
      "id": 1,
      "name": "Mahasiswa Tester",
      "email": "user@example.com"
    }
  }
  ```
- [x] **Pengujian Skenario Task 01**:
  - `Email benar & Password benar` -> **HTTP 200 OK** + token diperoleh.
  - `Password salah` -> **HTTP 401 Unauthorized** (`{"message": "Password salah."}`).
  - `User tidak ditemukan` -> **HTTP 401 Unauthorized** (`{"message": "User tidak ditemukan."}`).

---

#### 2. Task 02: Protect Program API
- [x] **JWT Middleware (`app/Http/Middleware/JwtMiddleware.php`)**: Mencegat request sebelum masuk ke `ProgramController`.
- [x] **Rute API Terproteksi (`routes/api.php`)**:
  ```php
  Route::post('/login', [AuthController::class, 'login']);

  Route::middleware([JwtMiddleware::class])->group(function () {
      Route::apiResource('programs', ProgramController::class);
  });
  ```
- [x] **Verifikasi Header Authorization**: Mendeteksi header `Authorization: Bearer <token>`.
- [x] **Target Verifikasi Task 02**:
  - **Tanpa token** -> Ditolak: **HTTP 401 Unauthorized** (`{"message": "Unauthorized"}`).
  - **Token invalid / expired** -> Ditolak: **HTTP 401 Unauthorized** (`{"message": "Token invalid"}`).
  - **Token valid** -> Diterima: **HTTP 200 OK** (Diteruskan ke proses controller/database).
- [x] **Proteksi Seluruh Method**: Melindungi `GET`, `POST`, `PUT`, `DELETE` pada resource `/api/programs`.

---

#### 3. Task 03: Test JWT Authentication (Postman / Insomnia Simulation)
- [x] **01 LOGIN**: Mengirim `POST /api/login` dengan kredensial valid -> Menghasilkan HTTP 200 OK dan JWT `access_token`.
- [x] **02 COPY TOKEN**: Menyalin `access_token` ke clipboard dan mengaktifkannya sebagai token sesi pengujian.
- [x] **03 GET /api/programs WITH TOKEN**: Mengirim request dengan header `Authorization: Bearer <token>` -> Menghasilkan HTTP 200 OK `{"data": [...]}`.
- [x] **04 REMOVE TOKEN**: Mengirim request tanpa header Authorization -> Menghasilkan HTTP 401 Unauthorized `{"message": "Unauthorized"}`.
- [x] **05 INVALID TOKEN**: Mengirim request dengan header `Authorization: Bearer invalidtoken` -> Menghasilkan HTTP 401 Unauthorized `{"message": "Token invalid"}`.
- [x] **Live Web Testing Studio**: Dilengkapi simulator interaktif visual di [View/programs-crud.php](View/programs-crud.php) dengan visualisasi token, status pill, latency counter, dan output response console.

---

### 🧪 Panduan Pengujian via cURL / Terminal:

```bash
# 1. Login untuk mendapatkan Token
curl -X POST http://localhost/chileorent/api/login.php \
     -H "Content-Type: application/json" \
     -d '{"email":"user@example.com","password":"password"}'

# 2. Akses Program API DENGAN Token (200 OK)
curl -X GET http://localhost/chileorent/api/programs.php \
     -H "Authorization: Bearer <TOKEN_DARI_LANGKAH_1>"

# 3. Akses Program API TANPA Token (401 Unauthorized)
curl -X GET http://localhost/chileorent/api/programs.php

# 4. Akses Program API dengan INVALID Token (401 Token invalid)
curl -X GET http://localhost/chileorent/api/programs.php \
     -H "Authorization: Bearer tokenpalsu123"
```


---

## 🖼️ Pertemuan 12: File Upload, Validation & Storage Display (Terintegrasi pada Program Management)

Mengintegrasikan seluruh Task 01–04 ke dalam **satu fitur yang sama (Program Management)**, mulai dari penambahan kolom database `image`, unggah file `multipart/form-data`, validasi ketat gambar & ukuran, hingga penampilan gambar dari `storage/programs/`.

- **Task 01 (Database)**:
  - Migration [2026_12_01_000000_add_image_to_programs_table.php](database/migrations/2026_12_01_000000_add_image_to_programs_table.php) menambah kolom `image` (nullable) ke tabel `programs`.
  - [app/Models/Program.php](app/Models/Program.php) menambahkan `'image'` ke `$fillable`, dan [Model/Chileorent.php](Model/Chileorent.php) menyinkronkannya ke `data/programs.json`.
- **Task 02 (Upload)**:
  - Form tambah & edit di [View/programs-crud.php](View/programs-crud.php), [create.blade.php](resources/views/programs/create.blade.php), dan [edit.blade.php](resources/views/programs/edit.blade.php) menggunakan `enctype="multipart/form-data"` dan `<input type="file" name="image">`.
  - Controller menyimpan file melalui [app/Http/Controllers/ProgramController.php](app/Http/Controllers/ProgramController.php) (`$file->store('programs', 'public')`) dan [app/Helpers/ProgramImageHelper.php](app/Helpers/ProgramImageHelper.php) ke `storage/programs/`.
- **Task 03 (Validation)**:
  - Validasi `required|image|max:2048` (menolak request tanpa file saat create, file non-gambar, dan ukuran > 2048 KB) dengan pesan error spesifik yang jelas di web form maupun JSON HTTP 422 pada [api/programs.php](api/programs.php).
- **Task 04 (Display)**:
  - Menampilkan gambar program dari database melalui URL publik `storage/<path>` di [View/programs-crud.php](View/programs-crud.php) dan `asset('storage/' . $program->image)` di [index.blade.php](resources/views/programs/index.blade.php).


---

## 🌐 Sprint 11: Integrasi Frontend dengan REST API (CORS, Fetch API, CRUD & JWT)

Menghubungkan frontend Chileorent ([programs.html](programs.html) & [programs-api.js](programs-api.js)) yang berjalan di `http://localhost:3000` dengan Backend Program API di `http://localhost:8000` dalam satu aplikasi terpadu.

### 📂 Komponen Sprint 11:
- **Task 01 · CORS**:
  - [config/cors.php](config/cors.php) mengizinkan origin `http://localhost:3000` (dan `127.0.0.1:3000`, `localhost:8000`).
  - [app/Helpers/CorsHelper.php](app/Helpers/CorsHelper.php) menerapkan header `Access-Control-Allow-Origin` & menangani preflight `OPTIONS` pada [api/login.php](api/login.php) dan [api/programs.php](api/programs.php).
  - [router.php](router.php), [.htaccess](.htaccess), dan [index.php](index.php) mendukung clean RESTful endpoint `/api/login`, `/api/programs`, dan `/api/programs/{id}`.
- **Task 02 · Consume Program API**:
  - [programs-api.js](programs-api.js) memanggil `GET http://localhost:8000/api/programs` via Fetch API dan merender data JSON secara dinamis dengan `renderProgramList(data.data)` di [programs.html](programs.html).
- **Task 03 · Connect CRUD to Frontend & JWT**:
  - Login JWT (`POST /api/login`), Create (`POST /api/programs` + upload gambar), Read (`GET /api/programs` & `GET /api/programs/{id}`), Update (`PUT /api/programs/{id}`), dan Delete (`DELETE /api/programs/{id}`) terintegrasi penuh beserta penanganan respon sukses & error (`401`, `422`, CORS).

### ▶️ Cara Menjalankan Dual-Origin (`localhost:3000` -> `localhost:8000`):
1. **Terminal 1 (Backend API - Port 8000)**:
   ```powershell
   php -S localhost:8000 router.php
   ```
2. **Terminal 2 (Frontend - Port 3000)**:
   ```powershell
   python -m http.server 3000
   ```
3. Buka **`http://localhost:3000/programs.html`**, login dengan `user@example.com` / `password`, lalu uji Create, Read, Update, dan Delete langsung ke API `http://localhost:8000`.
