# Dashboard overview

Tahap ini mengimplementasikan `/dashboard` dan navbar admin dengan palet pistachio. Referensi kebutuhan: PRD Nutriva v1.4, bagian FR-02/03/04/11/12/14 dan bagian 7. Layout mengikuti referensi visual pengguna: navbar horizontal, area ringkasan, kartu sensor, dan panel informasi. Menu Perangkat, Riwayat, Cuaca, serta ikon peringatan menuju bagian yang sesuai pada halaman ini; belum ada halaman lanjutan baru.

## Batas pengerjaan

Proyek tetap Laravel PHP + Inertia + Vue + Tailwind sesuai implementasi yang telah disetujui pengguna. Akses admin yang sudah ada dipertahankan. PRD juga memuat keputusan Laravel Rust dan akun tanpa role; perubahan runtime maupun autentikasi tersebut tidak dilakukan pada tahap overview ini.

Belum ada endpoint penerimaan ESP32, perintah pompa, konfigurasi, kalibrasi, atau job pengambilan BMKG. Widget membaca data tersimpan; tidak mengambil cuaca langsung dari browser. Saat database belum berisi data, angka, grafik, mode, dan kondisi pompa tidak dibuat-buat. Tidak ada seeder data kebun dalam alur aplikasi normal.

## Pemisahan kode

- `app/Http/Controllers/Admin/OverviewController.php`: menerima request dan mengirim props Inertia.
- `app/Http/Requests/Admin/OverviewRequest.php`: akses admin dan whitelist filter grafik.
- `app/Queries/GetDashboardOverview.php`: query ringkasan dan aturan kualitas data.
- `resources/js/types/dashboard.ts`: kontrak props TypeScript.
- `resources/js/components/dashboard/`: komponen navbar, sensor, tren, perangkat, peringatan, aktivitas, cuaca, panel, dan badge status.
- `resources/js/layouts/admin/AdminLayout.vue`: kerangka halaman admin.
- `resources/js/pages/admin/Overview.vue`: komposisi panel dan pembaruan data.
- `resources/css/dashboard.css`: layout responsif dashboard.

Model, factory, migration, Form Request, query class, dan tes dibuat melalui `php artisan make:*`. Chart ditambahkan lewat CLI shadcn-vue dan menggunakan utility `cn` proyek yang sudah ada. Chart berbasis Unovis dimuat secara terpisah hanya ketika ada nilai untuk digambar; layar kosong dan halaman autentikasi tidak perlu memuat grafik.

## Tabel

| Tabel               | Isi                                                                                             |
| ------------------- | ----------------------------------------------------------------------------------------------- |
| `sites`             | Nama kebun, zona waktu IANA, ADM4                                                               |
| `devices`           | Kebun, kode unik, nama, heartbeat, mode dilaporkan                                              |
| `telemetry`         | Waktu ukur/terima, pH, TDS, faktor EC ke ppm, level, suhu opsional, kualitas, snapshot aktuator |
| `alerts`            | Peringatan kebun/perangkat, tingkat, waktu terjadi dan pulih                                    |
| `actuator_events`   | Status aktuator yang dilaporkan, sumber, waktu kejadian                                         |
| `weather_fetches`   | Kebun, ADM4 saat pengambilan, waktu produksi/pengambilan, hasil sinkronisasi                    |
| `weather_forecasts` | Slot prakiraan dengan waktu mulai/selesai, kondisi, suhu, kelembapan, angin                     |

Setiap tabel memiliki migration tersendiri. Penambahan metadata TDS dan ADM4 menggunakan migration lanjutan, tanpa mengubah migration yang sudah dijalankan. Indeks mendukung histori perangkat, peringatan aktif, dan pencarian prakiraan. Struktur ini menyiapkan sisi pembacaan overview; kontrak penerimaan perangkat dan pelacakan perintah akan dilengkapi pada tahap fitur terkait.

## Perilaku data

- MVP memilih kebun dan perangkat pertama berdasarkan ID. Seluruh panel dibatasi pada kebun/perangkat tersebut. Tidak ada parameter bebas untuk membaca instalasi lain.
- Heartbeat berumur lebih dari 30 detik membuat perangkat offline. Waktu pembacaan dan penerimaan tetap terpisah.
- Data invalid atau nilai di luar rentang fisik tidak ditampilkan sebagai angka valid. Data lama tetap terlihat dengan label umur data. Nilai nol tetap merupakan nilai, bukan empty state.
- Suhu air hanya muncul bila ada pembacaan suhu. Tidak ada target agronomi bawaan atau klaim kondisi tanaman sehat.
- Status pompa berasal dari snapshot telemetri, bukan asumsi dari klik. Status yang belum dilaporkan ditulis belum diketahui. Saat offline, status terakhir diberi keterangan bahwa kondisi saat ini belum terkonfirmasi.
- Grafik hanya menampilkan satu parameter/satuan sekaligus. Agregasi dilakukan di database: per jam untuk 24 jam, per enam jam untuk 7 hari, maksimal 25/29 titik. Bucket kosong/invalid menjadi gap, bukan angka nol. Tren TDS hanya membandingkan pembacaan dengan faktor konversi yang sama dengan pembacaan terbaru; faktor yang belum tercatat ditandai di kartu.
- Peringatan aktif dihitung seluruhnya, tetapi daftar dibatasi empat item; aktivitas dibatasi lima item.
- Cuaca harus cocok dengan ADM4 kebun. Slot kedaluwarsa tidak ditampilkan sebagai prakiraan mendatang. Slot berikutnya diberi label eksplisit. Cache terakhir yang valid dipertahankan ketika sinkronisasi terbaru gagal, dan umur produksi lebih dari 24 jam ditandai lama. Produksi, pengambilan, periode berlaku, zona waktu, serta atribusi BMKG ditampilkan terpisah.
- Pembaruan parsial Inertia setiap lima detik aktif hanya jika perangkat terdaftar, berhenti di tab latar, dan tidak menumpuk request. Tombol Perbarui serta filter memakai props `overview` saja. WebSocket dan ingestion belum termasuk tahap ini.

## Validasi

Tes mencakup akses, filter, data kosong/nol, offline, kualitas invalid, urutan telemetri, gap grafik, batas daftar, pemisahan kebun, faktor TDS, ADM4, slot cuaca kedaluwarsa, produksi lama, dan cache saat sinkronisasi gagal. Pengujian tampilan memakai database SQLite terpisah serta cookie sesi terpisah; data uji tidak dimasukkan ke database aplikasi utama.
