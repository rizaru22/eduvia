# EDUVIA

EDUVIA adalah LMS berbasis online course yang dikembangkan di bawah AISAR Labs.

## Stack

- Laravel 13, PHP 8.3+
- MySQL
- Laravel Blade, Livewire
- Bootstrap 5, DataTables, jQuery, Vite

## Menjalankan secara lokal

Pastikan PHP, Composer, Node.js/npm, dan layanan MySQL tersedia. Buat database `eduvia` dan sesuaikan kredensial pada `.env`.

```powershell
composer install
npm install
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Untuk pengembangan aset secara live, jalankan `npm run dev` di terminal kedua.

## Menyiapkan Admin pertama

Setelah migrasi berhasil, isi `EDUVIA_ADMIN_NAME`, `EDUVIA_ADMIN_EMAIL`, dan `EDUVIA_ADMIN_PASSWORD` pada `.env`. Kata sandi minimal 12 karakter. Seeder tidak menampilkan atau mengganti kata sandi akun Admin yang sudah ada.

```powershell
php artisan db:seed --class=AdminUserSeeder
```

Perintah `php artisan db:seed` juga menjalankan seeder Admin melalui `DatabaseSeeder`. Alternatifnya, buat akun lewat prompt tanpa menyimpan kata sandi di `.env`:

```powershell
php artisan eduvia:admin-create
```

Buka `/admin/login` untuk masuk ke dashboard.

## Modul Admin yang tersedia

- Dashboard ringkas: jumlah pengguna, course, session, pendaftaran, course terbaru, dan session mendatang.
- Akun: buat, ubah peran, perbarui kata sandi, dan hapus dengan perlindungan relasi.
- Course: kelola course dan tetapkan satu Pengajar.
- Session: kelola jadwal session course.
- Materi: kelola embed video YouTube dan konten H5P.
- Pendaftaran: lihat pendaftaran dan catatan belajar per pendaftaran.

Gambar rich text menerima JPEG/PNG/WEBP, maksimal 10 gambar dengan ukuran maksimal 5 MB per file. Gambar unggahan disimpan pada storage publik. Embed H5P memakai URL HTTPS dari host yang diizinkan. Host default dapat diubah melalui `EDUVIA_H5P_EMBED_HOSTS` di `.env`.

Pendaftaran Peserta ke session saat ini langsung aktif dan tidak dibatasi kapasitas. Periode pendaftaran dan pembatalan belum ditentukan.
### Undangan akun Pengajar

Admin membuat akun Pengajar dari menu Pengguna. Sistem membuat kata sandi acak yang tidak diketahui Admin, lalu mengirim tautan penetapan kata sandi melalui Laravel password broker. Pengajar menetapkan kata sandi minimal 12 karakter. Admin dapat mengirim ulang undangan dari daftar pengguna; batas pengiriman ulang mengikuti pengaturan throttle password broker Laravel.

Konfigurasi proyek contoh menggunakan `MAIL_MAILER=log`, sehingga email undangan tidak terkirim ke kotak masuk. Atur kanal email/SMTP pada lingkungan aplikasi sebelum menggunakan undangan pada operasional nyata. Login Pengajar tersedia di `/teacher/login`.

### Login Pengajar

Pengajar masuk melalui `GET /teacher/login` menggunakan email undangan dan kata sandi yang sudah ditetapkan. Halaman ini hanya mengautentikasi akun dengan peran `teacher`; dashboard dan pengelolaan data dibatasi ke course milik akun tersebut; Pengajar juga dapat membuat course baru. Admin tetap masuk melalui `/admin/login`.

### Fitur portal Pengajar

Dari portal Pengajar, buka **Course saya → Susun isi** untuk menambahkan dan mengatur satu urutan materi, kuis pilihan ganda, dan tugas. Urutan tersebut ditampilkan kepada Peserta pada session course. Aktivitas baru otomatis ditambahkan ke bagian akhir dan dapat dipindahkan dengan tombol panah. Pengajar dapat melihat percobaan/jawaban kuis per pendaftaran, memeriksa tautan Google Drive/GitHub, memberi umpan balik dan hasil tugas, melihat progres, lalu menetapkan hasil akhir lulus/gagal per pendaftaran session. Semua operasi dibatasi pada course milik Pengajar.

### Alur Peserta

Peserta membuat akun melalui `/register`, masuk melalui `/login`, menjelajahi course/session, mendaftar ke session, membuka materi, menandai materi selesai, mengerjakan kuis pilihan ganda, mengirim tautan tugas Google Drive/GitHub, melihat progres per pendaftaran, dan melihat hasil akhir dari Pengajar. Jawaban kuis, tautan/ulasan tugas, dan status akhir disimpan untuk pendaftaran session terkait. Nilai kuis dihitung sebagai persentase jawaban benar; status lulus/gagal tetap ditetapkan Pengajar. Batas percobaan, passing grade, dan kebijakan revisi tugas belum ditentukan.

### Login dengan Google

EDUVIA memakai Laravel Socialite untuk OAuth Google. Di Google Cloud Console, buat OAuth Client ID bertipe **Web application**, lalu masukkan callback persis seperti nilai `GOOGLE_REDIRECT_URI` (default lokal `http://localhost:8000/auth/google/callback`). Untuk lingkungan produksi, daftarkan callback HTTPS sesuai domain EDUVIA.

Isi `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI` pada `.env` lokal, lalu jalankan `php artisan config:clear`. Simpan client secret hanya di `.env`/secret manager dan jangan kirim ke repositori. Tombol Google muncul di halaman masuk dan daftar setelah Client ID dan Secret tersedia.

Email yang diberikan Google harus terverifikasi. Jika email cocok dengan akun EDUVIA yang sudah ada, Google ditautkan ke akun tersebut dan peran yang sudah ada dipertahankan. Email Google yang belum memiliki akun EDUVIA membuat akun Peserta baru. OAuth error atau pembatalan akan mengembalikan pengguna ke halaman login.


# eduvia
