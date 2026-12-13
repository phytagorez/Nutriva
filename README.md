# Nutriva

Web pengelolaan IoT selada hidroponik menggunakan Laravel, Inertia, Vue, TypeScript, Tailwind, dan shadcn-vue.

Tahap pertama mencakup login admin / pemilik dan pemulihan kata sandi melalui email. Dashboard overview dan navbar admin sudah tersedia. Ringkasan membaca data tersimpan dan menampilkan empty state saat data belum ada. API perangkat, kontrol, dan halaman lanjutan belum diimplementasikan. Detail ada di [dokumentasi overview](docs/dashboard-overview.md).

## Menjalankan secara lokal

Dependensi proyek ini sudah terpasang. Untuk checkout baru, jalankan `composer install` dan `npm ci`, salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`.

```sh
php artisan migrate
php artisan admin:create
composer run dev
```

Buka http://127.0.0.1:8000/login. Perintah `admin:create` meminta nama, email, kata sandi minimal 12 karakter, dan konfirmasi kata sandi. Kata sandi disembunyikan saat diketik dan disimpan menggunakan hash Laravel. Email dinormalisasi menjadi huruf kecil. Akun dengan email yang sudah ada tidak ditimpa.

Tidak ada akun atau kata sandi admin bawaan. `DatabaseSeeder` tidak membuat akun dengan kredensial contoh. Akun yang sebelumnya ada tidak otomatis dipromosikan menjadi admin.

Untuk menjalankan frontend hasil build tanpa Vite dev server:

```sh
npm run build
php artisan serve
```

## Struktur

```text
app/
  Actions/Auth/AuthenticateAdmin.php          # Pemeriksaan kredensial dan role
  Console/Commands/CreateAdmin.php            # Provisioning pemilik lewat terminal
  Http/Controllers/Admin/OverviewController.php
  Http/Middleware/EnsureUserIsAdmin.php        # Otorisasi pada request yang dilindungi
  Models/User.php                             # Data pengguna dan pemeriksaan role
  Providers/FortifyServiceProvider.php        # Integrasi autentikasi bawaan
  UserRole.php                               # Enum role, saat ini hanya admin
database/
  migrations/                                # Perubahan skema yang dapat di-rollback
resources/js/
  components/auth/AdminLoginForm.vue          # Form login
  components/auth/ForgotPasswordForm.vue      # Permintaan tautan reset
  components/auth/ResetPasswordForm.vue       # Penyimpanan kata sandi baru
  components/brand/NutrivaBrand.vue            # Identitas merek bersama
  components/ui/                              # Komponen shadcn-vue
  layouts/admin/AdminAuthLayout.vue           # Layout halaman masuk admin
  layouts/admin/AdminLayout.vue               # Layout setelah autentikasi
  pages/admin/auth/Login.vue                  # Komposisi halaman login
  pages/admin/auth/ForgotPassword.vue         # Halaman lupa kata sandi
  pages/admin/auth/ResetPassword.vue          # Halaman kata sandi baru
  pages/admin/Overview.vue                    # Dashboard overview
routes/
  web.php                                    # Halaman masuk dan akses admin
  settings.php                               # Rute pengaturan bawaan starter
```

Controller, middleware, action, enum, migration, command, dan tes baru dibuat melalui generator `php artisan make:*`. Endpoint login/logout dan validasi request tetap memakai controller serta Form Request Fortify; tidak ada implementasi autentikasi kedua. Route helper TypeScript di `resources/js/routes` dan `resources/js/actions` dihasilkan oleh Wayfinder saat build, bukan diedit manual.

Komponen UI, halaman, dan layout dipisahkan. Abstraksi tambahan seperti repository atau service generik belum diperlukan untuk alur login ini.

## Database dan akses

- Identitas akun berada di `users`, dengan email unik dan kata sandi yang di-hash. Migration baru hanya menambahkan `users.role`; nilainya nullable tanpa pemberian akses otomatis.
- Role aplikasi direpresentasikan oleh enum `UserRole`. Satu role belum membutuhkan tabel role dan pivot permission. Field `role` tidak boleh diisi lewat mass assignment profil.
- Tabel autentikasi dan infrastruktur bawaan (`password_reset_tokens`, `sessions`, `cache`, `jobs`, dan `passkeys`) tetap terpisah menurut kegunaannya. Migration starter yang sudah diterapkan tidak ditulis ulang. Migration fitur berikutnya dibuat per tabel.
- Registrasi publik GET/POST `/register` dinonaktifkan. Login email/kata sandi menerima akun admin saja; halaman admin dan pengaturan juga memeriksa role di server.
- Fortify menangani session, remember me, logout, validasi, dan pembatasan percobaan masuk. Proteksi CSRF menggunakan middleware Laravel.
- Fitur reset kata sandi, verifikasi email, 2FA, dan passkey dari starter tetap tersedia. Pengiriman email sungguhan memerlukan konfigurasi mail di `.env`; halaman lupa kata sandi dan kata sandi baru memakai layout Nutriva. Halaman verifikasi email, 2FA, dan passkey masih bawaan starter.

Logo dan maskot di `public/images/brand` berasal dari aset yang diberikan pemilik proyek.

## Pemeriksaan

Layout autentikasi memakai CSS di `resources/css/auth.css`. Palet mobile dan desktop sama; tampilan beralih ke dua kolom mulai lebar 56rem. Ukuran kartu, ilustrasi, dan jarak memakai `clamp()`, `min()`, `svh`, serta grid yang dapat menyusut. Tinggi mengikuti isi dan halaman dapat digulir pada layar pendek. Input tetap berukuran teks 16px untuk menghindari pembesaran otomatis pada ponsel.

Navigasi login dan lupa kata sandi berganti langsung tanpa View Transitions, snapshot, atau animasi masuk. Layout dan ilustrasi tetap terpasang. Panel mobile memiliki tinggi minimum yang sama agar kedua halaman tidak menggeser posisi kartu. Komponen halaman login dan lupa kata sandi dimuat lebih awal setelah layout terpasang. `AuthLink` mem-prefetch halaman tujuan saat dipasang, dengan cache 15 detik dan tag `auth-pages`; form login, permintaan reset, dan penyimpanan kata sandi membatalkan cache bertag tersebut setelah berhasil. Tautan reset yang memuat token tidak di-prefetch. Fokus otomatis hanya diterapkan pada perangkat dengan pointer presisi tanpa menggulir halaman.

Checkbox Ingat saya menggunakan state Vue eksplisit dan area label minimal 44px. Saat aktif, field mengirim `remember=1`; pengujian backend memverifikasi cookie login persisten hanya diberikan ketika opsi ini dipilih.

```sh
npm run build
npm run types:check
npm run check
vendor/bin/pint --test
vendor/bin/phpstan analyse --no-progress
php artisan test
```

Jalankan build sebelum tes jika belum ada manifest Vite. Tes menggunakan SQLite dalam memori dan `RefreshDatabase`, sehingga tidak memakai data kebun lokal. Pengujian mencakup login, logout, rate limit, penolakan akses akun tanpa role, registrasi tertutup, serta provisioning admin dan penolakan data yang tidak valid.

## Pemulihan kata sandi

Buka `/forgot-password`, masukkan email akun, lalu gunakan tautan dari email untuk membuka formulir kata sandi baru. Token berlaku 60 menit, hanya dapat dipakai sekali, dan permintaan ulang dibatasi satu kali per 60 detik per akun. Kata sandi baru wajib dikonfirmasi dan mengikuti validasi Laravel yang sudah digunakan aplikasi.

Konfigurasi lokal saat implementasi menggunakan `MAIL_MAILER=log`. Email dicatat di `storage/logs/laravel.log`, belum dikirim ke kotak masuk. Untuk pengiriman sungguhan, atur `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, kredensial SMTP, dan alamat pengirim di `.env` sesuai penyedia email. Pastikan `APP_URL` adalah alamat aplikasi yang dapat dibuka penerima; tautan email dibuat berdasarkan alamat tersebut. Setelah mengubah konfigurasi, jalankan `php artisan config:clear`. Jangan bagikan token reset atau isi log email.

Pengujian email menggunakan `Notification::fake()` dan akun pengujian di SQLite dalam memori. Tes memverifikasi tautan dan terjemahan email, normalisasi email, validasi, pembatasan permintaan ulang, konfirmasi kata sandi, token kedaluwarsa, token sekali pakai, serta login memakai kata sandi baru.
