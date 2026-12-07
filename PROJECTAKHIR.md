# Product Requirements Document (PRD)

## SportSpace --- Multi-Venue Sports Facility Booking Platform

**Versi dokumen:** 1.0\
**Status:** Draft siap dieksekusi\
**Tanggal:** 4 Desember 2026\
**Target pengerjaan:** Kurang dari 1 bulan\
**Target MVP:** 21 hari kerja/pengerjaan efektif\
**Jenis produk:** Aplikasi web\
**Platform:** Laravel, PHP, MySQL, Blade, Tailwind CSS, JavaScript

------------------------------------------------------------------------

## 1. Ringkasan Produk

SportSpace adalah platform reservasi fasilitas olahraga berbasis web
yang menghubungkan pelanggan dengan berbagai pemilik tempat olahraga
(mitra) dalam satu platform. Pada versi pertama, kategori olahraga yang
didukung adalah futsal, badminton, dan basket.

Pelanggan dapat mencari venue, melihat detail dan fasilitas, memeriksa
ketersediaan lapangan, membuat reservasi, melakukan transfer manual,
mengunggah bukti pembayaran, serta memantau status reservasi.

Mitra dapat mendaftarkan dan mengelola venue miliknya, mengelola
lapangan, harga, jam operasional, jadwal yang diblokir, informasi
rekening, dan memantau reservasi yang masuk.

Super Admin mengelola pengguna, menyetujui mitra dan venue, memantau
seluruh reservasi, memverifikasi pembayaran, serta melihat ringkasan
aktivitas platform.

### 1.1 Visi Produk

Menyediakan satu platform yang memudahkan masyarakat menemukan dan
memesan fasilitas olahraga, sekaligus membantu pemilik venue mengelola
operasional reservasi secara lebih terstruktur.

### 1.2 Tujuan Produk

1.  Mempermudah pencarian venue olahraga.
2.  Memungkinkan pelanggan melakukan reservasi secara online.
3.  Mengurangi bentrokan jadwal pemesanan.
4.  Membantu mitra mengelola venue, lapangan, harga, dan reservasi.
5.  Menyediakan alur pembayaran manual yang tercatat dan dapat
    diverifikasi.
6.  Menyediakan informasi dan laporan yang relevan bagi pengelola
    platform.

------------------------------------------------------------------------

## 2. Latar Belakang dan Permasalahan

Proses pemesanan lapangan olahraga dapat masih dilakukan melalui telepon
atau pesan instan. Cara tersebut dapat menyulitkan pelanggan untuk
mengetahui ketersediaan jadwal dan menyulitkan pengelola dalam mencatat
reservasi.

Permasalahan yang ingin ditangani SportSpace:

-   Pelanggan perlu menghubungi beberapa tempat untuk mencari lapangan
    yang sesuai.
-   Informasi jenis lapangan, fasilitas, harga, dan jadwal belum selalu
    tersedia dalam satu tempat.
-   Pencatatan manual berisiko menimbulkan jadwal ganda atau informasi
    yang tidak sinkron.
-   Mitra membutuhkan cara terpusat untuk mengelola venue dan reservasi.
-   Bukti pembayaran dan status reservasi perlu dikelola secara tertib.

**Catatan validasi:** permasalahan di atas merupakan hipotesis awal
untuk konteks proyek. Jika memungkinkan, lakukan wawancara singkat
dengan calon pelanggan atau pemilik venue dan sesuaikan bagian latar
belakang laporan dengan temuan nyata. Jangan menyatakan telah melakukan
survei jika belum dilakukan.

------------------------------------------------------------------------

## 3. Target Pengguna dan Hak Akses

SportSpace memiliki tiga role utama.

### 3.1 Super Admin

Pengelola utama platform yang bertanggung jawab atas pengawasan data dan
aktivitas lintas mitra.

Hak akses: - Melihat ringkasan statistik seluruh platform. - Melihat,
mengelola, dan menonaktifkan akun pengguna sesuai kebutuhan. - Meninjau
dan menyetujui atau menolak pendaftaran mitra. - Meninjau dan menyetujui
atau menolak venue yang diajukan mitra. - Melihat seluruh venue,
lapangan, dan reservasi. - Memverifikasi atau menolak bukti
pembayaran. - Melihat laporan reservasi dan transaksi.

### 3.2 Mitra / Venue Owner

Pemilik atau pengelola fasilitas olahraga yang telah disetujui oleh
Super Admin.

Hak akses: - Mengelola profil dan informasi mitra. - Mengajukan venue
untuk ditampilkan di platform. - Mengelola venue miliknya. - Menambah
dan mengubah data lapangan. - Mengatur kategori olahraga, harga, jam
operasional, dan hari libur. - Memblokir jadwal lapangan untuk
pemeliharaan atau kebutuhan lain. - Melihat reservasi yang terkait
dengan venue miliknya. - Melihat status pembayaran dan ringkasan
aktivitas venue. - Mengatur instruksi pembayaran atau rekening venue.

Mitra hanya boleh mengakses data yang dimilikinya. Mitra tidak boleh
melihat atau mengubah data privat milik mitra lain.

### 3.3 Customer

Pengguna yang mencari dan memesan fasilitas olahraga.

Hak akses: - Mendaftar, login, dan mengelola profil. - Mencari serta
memfilter venue. - Melihat detail venue dan lapangan. - Memeriksa jadwal
yang tersedia. - Membuat reservasi. - Melihat instruksi transfer. -
Mengunggah bukti pembayaran. - Melihat status dan riwayat reservasi. -
Mengajukan pembatalan sesuai aturan sistem.

------------------------------------------------------------------------

## 4. Ruang Lingkup Produk

### 4.1 Termasuk dalam MVP

-   Website responsif untuk desktop dan perangkat mobile.
-   Autentikasi dan otorisasi tiga role.
-   Pendaftaran mitra dan proses persetujuan oleh admin.
-   Pengelolaan venue dan lapangan.
-   Kategori futsal, badminton, dan basket.
-   Pencarian serta filter dasar.
-   Informasi detail venue dan lapangan.
-   Pengaturan jam operasional dan jadwal yang diblokir.
-   Pemeriksaan ketersediaan jadwal.
-   Reservasi dan perhitungan harga.
-   Pencegahan bentrokan jadwal.
-   Pembayaran transfer manual.
-   Upload dan verifikasi bukti pembayaran.
-   Pengelolaan status reservasi.
-   Dashboard ringkas untuk setiap role.
-   Riwayat reservasi dan laporan dasar.
-   Validasi input dan pembatasan akses data.

### 4.2 Tidak Termasuk dalam MVP

Fitur berikut tidak menjadi syarat penyelesaian versi pertama: - Payment
gateway otomatis. - Pencairan dana dan pembagian komisi otomatis. -
Aplikasi Android atau iOS. - Live chat. - Rating dan ulasan. -
Rekomendasi berbasis AI. - Integrasi Google Maps API. - Integrasi
WhatsApp API. - Sistem membership atau loyalty point. - Multi-cabang
dengan akuntansi kompleks.

------------------------------------------------------------------------

## 5. Daftar Kebutuhan Fungsional

### 5.1 Autentikasi dan Manajemen Akun

**FR-01 --- Registrasi Customer** - Pengunjung dapat membuat akun
customer. - Sistem memvalidasi nama, email, dan password. - Email harus
unik. - Password disimpan dalam bentuk hash, bukan teks biasa.

**FR-02 --- Registrasi Mitra** - Pengunjung dapat mengajukan pendaftaran
sebagai mitra. - Data minimal meliputi nama pemilik, email, nomor
telepon, dan informasi awal usaha. - Status awal pendaftaran adalah
`pending`. - Mitra belum dapat mempublikasikan venue sebelum disetujui
admin.

**FR-03 --- Login dan Logout** - Pengguna dapat login dan logout. -
Sistem mengarahkan pengguna ke dashboard sesuai role. - Halaman
terlindungi tidak dapat diakses tanpa autentikasi.

**FR-04 --- Otorisasi Role** - Sistem membedakan `admin`, `partner`, dan
`customer`. - Hak akses diperiksa di backend melalui middleware/policy
atau mekanisme otorisasi Laravel. - Menyembunyikan tombol di frontend
saja tidak dianggap sebagai pengamanan.

### 5.2 Pengelolaan Venue dan Lapangan

**FR-05 --- Persetujuan Mitra** - Admin dapat melihat data pendaftaran
mitra. - Admin dapat menyetujui atau menolak pendaftaran. - Status dan
catatan keputusan tersimpan.

**FR-06 --- Pengajuan dan Persetujuan Venue** - Mitra dapat membuat data
venue. - Venue baru berstatus `pending` sampai disetujui admin. - Admin
dapat menyetujui atau menolak venue. - Hanya venue berstatus
aktif/approved yang tampil kepada customer.

**FR-07 --- Pengelolaan Venue** - Mitra dapat menambah, melihat,
mengubah, dan mengarsipkan venue miliknya. - Data venue meliputi nama,
deskripsi, alamat, kota/kabupaten, kontak, foto, fasilitas, dan
status. - Mitra hanya dapat mengelola venue yang dimilikinya.

**FR-08 --- Pengelolaan Lapangan** - Mitra dapat menambah, melihat,
mengubah, dan menonaktifkan lapangan di venue miliknya. - Data lapangan
meliputi nama, kategori olahraga, deskripsi, harga per jam, foto, dan
status. - Kategori MVP: futsal, badminton, dan basket.

**FR-09 --- Jam Operasional** - Mitra dapat mengatur jam buka dan tutup
venue. - Sistem tidak menampilkan slot di luar jam operasional. - Hari
libur atau pengecualian operasional dapat dicatat.

**FR-10 --- Blokir Jadwal** - Mitra dapat memblokir waktu tertentu untuk
lapangan miliknya, misalnya pemeliharaan. - Sistem tidak mengizinkan
customer memesan waktu yang diblokir.

### 5.3 Pencarian dan Informasi Venue

**FR-11 --- Daftar Venue** - Customer dapat melihat daftar venue yang
sudah disetujui dan aktif. - Kartu venue menampilkan nama, lokasi
ringkas, kategori olahraga, foto, dan informasi harga mulai dari jika
tersedia.

**FR-12 --- Pencarian dan Filter** - Customer dapat mencari berdasarkan
nama venue atau lokasi. - Customer dapat memfilter kategori olahraga. -
Filter harga/lokasi lanjutan dapat menjadi fitur tambahan jika waktu
memungkinkan.

**FR-13 --- Detail Venue** - Customer dapat melihat alamat, deskripsi,
foto, fasilitas, kontak, dan daftar lapangan. - Customer dapat memilih
lapangan untuk melihat jadwal.

### 5.4 Reservasi

**FR-14 --- Pemeriksaan Jadwal** - Customer memilih lapangan, tanggal,
jam mulai, dan jam selesai. - Sistem memeriksa jam operasional, jadwal
yang diblokir, serta reservasi aktif. - Sistem menampilkan informasi
slot yang tersedia.

**FR-15 --- Pembuatan Reservasi** - Customer yang login dapat membuat
reservasi. - Sistem menyimpan lapangan, tanggal, jam mulai, jam selesai,
pemesan, dan total harga. - Sistem menghasilkan kode booking unik. -
Sistem memeriksa ulang ketersediaan di backend sebelum menyimpan
reservasi.

**FR-16 --- Perhitungan Harga** - Total harga dihitung berdasarkan tarif
per jam dikalikan durasi. - MVP menggunakan durasi dalam kelipatan satu
jam untuk menyederhanakan aturan. - Sistem menampilkan rincian harga
sebelum customer mengonfirmasi reservasi.

**FR-17 --- Pencegahan Bentrokan Jadwal** - Sistem menolak reservasi
yang waktunya beririsan dengan reservasi lain yang masih memblokir
slot. - Pemeriksaan dilakukan di backend, bukan hanya melalui kalender
frontend. - Proses penyimpanan menggunakan database transaction dan
strategi penguncian/constraint yang sesuai agar permintaan bersamaan
tidak membuat double booking. - Reservasi yang sudah dibatalkan atau
kedaluwarsa tidak lagi memblokir slot. - Reservasi yang menunggu
pembayaran tetap memblokir slot selama masa pembayaran berlaku.

**Aturan irisan waktu:** dua reservasi pada lapangan yang sama dan
tanggal yang sama bentrok jika `waktu_mulai_baru < waktu_selesai_lama`
dan `waktu_selesai_baru > waktu_mulai_lama`. Dengan aturan ini,
pemesanan 09.00--11.00 dan 11.00--12.00 dapat berurutan tanpa dianggap
bentrok.

**FR-18 --- Batas Waktu Pembayaran** - Reservasi menunggu pembayaran
selama 30 menit setelah dibuat. - Jika bukti pembayaran tidak diunggah
sampai batas waktu, sistem mengubah status menjadi `expired`. - Slot
kembali tersedia setelah reservasi kedaluwarsa. - Untuk MVP, proses
kedaluwarsa dapat dijalankan melalui Laravel Scheduler/cron. Jika
lingkungan lokal belum mendukung scheduler, admin dapat menjalankan
perintah terjadwal saat pengujian; perilaku dan keterbatasan tersebut
harus didokumentasikan.

**FR-19 --- Riwayat dan Pembatalan** - Customer dapat melihat reservasi
miliknya. - Customer dapat mengajukan pembatalan jika status dan waktu
masih memenuhi aturan. - Reservasi yang telah dikonfirmasi tidak dapat
dibatalkan sepihak melalui perubahan status sederhana; aturan pembatalan
harus diterapkan secara konsisten. - Semua perubahan status penting
dicatat.

### 5.5 Pembayaran Manual

**FR-20 --- Instruksi Pembayaran** - Setiap venue memiliki informasi
rekening/instruksi pembayaran sendiri. - Setelah booking dibuat,
customer melihat nominal, rekening tujuan, nama pemilik rekening, dan
batas waktu pembayaran. - Informasi rekening yang digunakan pada booking
sebaiknya disalin sebagai snapshot agar perubahan rekening venue tidak
mengubah instruksi booking lama.

**FR-21 --- Upload Bukti Transfer** - Customer dapat mengunggah bukti
transfer untuk booking miliknya. - Format file yang diperbolehkan: JPG,
JPEG, PNG, atau WebP. - Ukuran maksimum file ditetapkan, misalnya 2
MB. - File disimpan melalui Laravel Storage dan divalidasi di backend. -
Customer tidak dapat mengunggah bukti untuk booking milik orang lain.

**FR-22 --- Verifikasi Pembayaran** - Admin dapat melihat booking yang
menunggu verifikasi beserta bukti transfer. - Admin dapat menyetujui
atau menolak pembayaran. - Jika disetujui, status pembayaran menjadi
`verified` dan booking menjadi `confirmed`. - Jika ditolak, admin wajib
memberikan alasan. - Customer dapat melihat alasan penolakan dan
mengunggah bukti baru selama masa pembayaran/ketentuan yang berlaku. -
Sistem mencatat admin, waktu, dan keputusan verifikasi.

**Catatan operasional:** karena admin menjadi pihak verifikator pada
MVP, mitra tidak memverifikasi pembayaran melalui sistem. Mitra dapat
melihat status hasil verifikasi.

### 5.6 Dashboard dan Laporan

**FR-23 --- Dashboard Admin** - Menampilkan jumlah customer, mitra,
venue aktif, reservasi, dan pembayaran. - Menampilkan daftar reservasi
terbaru dan pembayaran yang perlu diverifikasi. - Statistik dihitung
dari data database, bukan angka statis.

**FR-24 --- Dashboard Mitra** - Menampilkan jumlah venue/lapangan milik
mitra. - Menampilkan jumlah reservasi dan ringkasan pendapatan dari
venue miliknya. - Menampilkan reservasi terbaru. - Mitra hanya melihat
agregat data miliknya sendiri.

**FR-25 --- Dashboard Customer** - Menampilkan ringkasan booking
aktif. - Menampilkan reservasi yang menunggu pembayaran atau
verifikasi. - Menampilkan riwayat booking terbaru.

**FR-26 --- Laporan Dasar** - Admin dapat memfilter data reservasi
berdasarkan periode dan status. - Mitra dapat melihat laporan reservasi
venue miliknya. - Nilai pendapatan harus didefinisikan berdasarkan
pembayaran yang telah diverifikasi, bukan semua booking yang dibuat. -
Ekspor PDF/Excel merupakan fitur tambahan, bukan syarat MVP.

------------------------------------------------------------------------

## 6. Aturan Bisnis

1.  Satu akun memiliki satu role utama: admin, partner, atau customer.
2.  Pendaftaran mitra harus disetujui admin sebelum mitra dapat
    mempublikasikan venue.
3.  Venue harus disetujui admin sebelum tampil di katalog customer.
4.  Satu mitra dapat memiliki beberapa venue.
5.  Satu venue dapat memiliki beberapa lapangan.
6.  Setiap lapangan memiliki satu kategori olahraga dan tarif per jam.
7.  Reservasi hanya dapat dibuat untuk lapangan aktif pada venue yang
    aktif.
8.  Waktu reservasi harus berada dalam jam operasional dan tidak
    melewati jadwal blokir.
9.  Reservasi tidak boleh memiliki waktu selesai sama dengan atau lebih
    awal dari waktu mulai.
10. Sistem mencegah dua reservasi yang saling beririsan pada lapangan
    dan tanggal yang sama.
11. Reservasi `pending_payment` memblokir slot selama 30 menit.
12. Reservasi yang melewati batas pembayaran berubah menjadi `expired`
    dan melepaskan slot.
13. Bukti pembayaran hanya dapat diunggah oleh customer pemilik booking.
14. Hanya admin yang dapat memverifikasi pembayaran pada MVP.
15. Booking menjadi `confirmed` setelah pembayaran diverifikasi.
16. Mitra hanya dapat mengakses venue, lapangan, dan reservasi yang
    terkait dengan akunnya.
17. Semua harga disimpan sebagai nilai numerik dan total booking
    disimpan sebagai snapshot agar perubahan tarif tidak mengubah
    transaksi lama.
18. Semua tanggal dan waktu disimpan serta ditampilkan dengan zona waktu
    yang konsisten. Untuk implementasi awal gunakan zona waktu
    `Asia/Jakarta`.

------------------------------------------------------------------------

## 7. Status Data

### 7.1 Status Mitra

-   `pending`: menunggu pemeriksaan admin.
-   `approved`: disetujui.
-   `rejected`: ditolak.
-   `suspended`: dinonaktifkan sementara.

### 7.2 Status Venue

-   `pending`: menunggu persetujuan.
-   `approved`: disetujui.
-   `rejected`: ditolak.
-   `inactive`: tidak ditampilkan sementara.

### 7.3 Status Booking

-   `pending_payment`: menunggu pembayaran.
-   `pending_verification`: bukti pembayaran sudah dikirim.
-   `confirmed`: pembayaran disetujui dan booking dikonfirmasi.
-   `rejected`: pembayaran ditolak; customer dapat mengunggah ulang
    sesuai aturan.
-   `expired`: batas waktu pembayaran berakhir.
-   `cancelled`: dibatalkan sesuai aturan.
-   `completed`: reservasi telah selesai.

### 7.4 Status Payment

-   `unpaid`: belum ada bukti pembayaran.
-   `pending_verification`: menunggu pemeriksaan.
-   `verified`: pembayaran disetujui.
-   `rejected`: pembayaran ditolak.

**Penting:** status booking dan payment adalah dua hal berbeda.
Perubahan status keduanya harus dilakukan secara konsisten melalui
service/transaction, bukan tersebar di banyak controller.

------------------------------------------------------------------------

## 8. Kebutuhan Non-Fungsional

### 8.1 Keamanan

-   Password harus di-hash menggunakan mekanisme Laravel.
-   Semua form yang mengubah data harus menggunakan proteksi CSRF.
-   Validasi dilakukan di backend.
-   Otorisasi diterapkan pada route, controller, dan/atau policy.
-   File upload divalidasi berdasarkan tipe dan ukuran.
-   Bukti pembayaran tidak boleh dapat diakses publik tanpa kontrol yang
    sesuai.
-   Data sensitif seperti password dan informasi autentikasi tidak
    ditampilkan di log atau halaman.
-   Query harus membatasi data berdasarkan pemilik/role.

### 8.2 Kegunaan dan Antarmuka

-   Tampilan responsif untuk desktop, tablet, dan mobile.
-   Navigasi konsisten.
-   Form memiliki label dan pesan validasi yang jelas.
-   Tersedia tampilan loading, empty state, success state, dan error
    state.
-   Kontras teks dan tombol cukup terbaca.
-   Desain profesional, konsisten, dan tidak berlebihan.

### 8.3 Kinerja dan Keandalan

-   Gunakan pagination untuk daftar data.
-   Hindari query berulang yang tidak diperlukan.
-   Gunakan database transaction pada proses booking dan verifikasi.
-   Simpan gambar melalui storage, bukan menyimpan file biner langsung
    di database.
-   Error penting dicatat agar mudah ditelusuri.

### 8.4 Kompatibilitas

-   Mendukung browser modern seperti Chrome dan Edge.
-   Tampilan diuji pada ukuran layar desktop dan mobile.
-   Lingkungan pengembangan lokal menggunakan Laragon atau lingkungan
    PHP/Laravel yang sesuai.

------------------------------------------------------------------------

## 9. Rancangan Halaman

### 9.1 Halaman Publik dan Customer

1.  Beranda.
2.  Daftar venue.
3.  Hasil pencarian/filter.
4.  Detail venue.
5.  Detail lapangan dan jadwal.
6.  Form reservasi.
7.  Instruksi pembayaran dan upload bukti.
8.  Login.
9.  Registrasi customer.
10. Registrasi mitra.
11. Dashboard customer.
12. Riwayat dan detail booking.
13. Profil customer.

### 9.2 Halaman Mitra

1.  Dashboard mitra.
2.  Profil mitra.
3.  Daftar venue.
4.  Form tambah/edit venue.
5.  Daftar lapangan.
6.  Form tambah/edit lapangan.
7.  Pengaturan jam operasional.
8.  Pengaturan blokir jadwal.
9.  Informasi rekening.
10. Daftar dan detail reservasi.
11. Laporan reservasi.

### 9.3 Halaman Admin

1.  Dashboard admin.
2.  Manajemen pengguna.
3.  Persetujuan mitra.
4.  Persetujuan venue.
5.  Manajemen kategori olahraga.
6.  Daftar venue dan lapangan.
7.  Manajemen seluruh reservasi.
8.  Antrean verifikasi pembayaran.
9.  Detail pembayaran.
10. Laporan transaksi.

------------------------------------------------------------------------

## 10. Rancangan Entitas Database Awal

Daftar tabel awal yang disarankan:

  Tabel                        Tujuan
  ---------------------------- -----------------------------------------------
  `users`                      Akun dan role pengguna
  `partner_profiles`           Informasi profil mitra dan status persetujuan
  `venues`                     Informasi tempat olahraga
  `venue_images`               Foto tambahan venue jika diperlukan
  `courts`                     Lapangan yang tersedia di venue
  `operating_hours`            Jam operasional venue
  `court_blocks`               Waktu lapangan tidak tersedia
  `bookings`                   Data reservasi
  `payments`                   Data pembayaran dan bukti transfer
  `booking_status_histories`   Riwayat perubahan status booking
  `sport_categories`           Kategori futsal, badminton, basket

Relasi utama: - `users` 1:N `venues` sebagai pemilik. - `users` 1:N
`bookings` sebagai customer. - `venues` 1:N `courts`. - `venues` 1:N
`operating_hours`. - `courts` 1:N `court_blocks`. - `courts` 1:N
`bookings`. - `bookings` 1:0..1 `payments`. - `bookings` 1:N
`booking_status_histories`.

Struktur ini adalah rancangan awal. Detail kolom, foreign key, index,
dan aturan penghapusan ditetapkan saat membuat ERD dan migration.
Gunakan soft delete atau pengarsipan untuk data yang sudah memiliki
transaksi agar riwayat tidak hilang.

------------------------------------------------------------------------

## 11. Alur Utama Sistem

### 11.1 Alur Customer

1.  Customer membuka SportSpace.
2.  Customer mencari venue berdasarkan kategori olahraga atau lokasi.
3.  Customer membuka detail venue dan memilih lapangan.
4.  Customer memilih tanggal dan jam.
5.  Sistem memeriksa ketersediaan.
6.  Jika tersedia, customer mengonfirmasi reservasi.
7.  Sistem menyimpan booking dan menampilkan instruksi pembayaran.
8.  Customer melakukan transfer dan mengunggah bukti.
9.  Admin memverifikasi pembayaran.
10. Customer melihat hasil verifikasi.
11. Setelah penggunaan lapangan, booking ditandai selesai.

### 11.2 Alur Mitra

1.  Pengguna mengajukan pendaftaran mitra.
2.  Admin menyetujui pendaftaran.
3.  Mitra melengkapi profil dan mengajukan venue.
4.  Admin menyetujui venue.
5.  Mitra menambahkan lapangan, harga, jam operasional, dan rekening.
6.  Venue tampil di katalog customer.
7.  Mitra memantau reservasi yang masuk.

### 11.3 Alur Verifikasi Pembayaran

1.  Customer mengunggah bukti transfer.
2.  Booking berubah menjadi `pending_verification`.
3.  Admin membuka antrean verifikasi.
4.  Admin memeriksa bukti dan nominal.
5.  Admin menyetujui atau menolak dengan alasan.
6.  Sistem memperbarui status payment dan booking secara konsisten.
7.  Customer dan mitra dapat melihat status terbaru.

------------------------------------------------------------------------

## 12. Rencana Implementasi 21 Hari

Rencana berikut merupakan target kerja yang perlu disesuaikan dengan jam
belajar, kondisi perangkat, dan kompleksitas aktual.

  -----------------------------------------------------------------------
  Hari                    Fokus                   Hasil yang harus
                                                  tersedia
  ----------------------- ----------------------- -----------------------
  1                       Analisis kebutuhan dan  PRD, daftar fitur,
                          finalisasi scope        asumsi

  2                       Flowchart, use case,    Dokumen perancangan
                          ERD                     

  3                       Setup Laravel,          Proyek dapat dijalankan
                          database, layout dasar  

  4--5                    UI publik               Beranda, daftar dan
                                                  detail venue

  6--7                    UI autentikasi dan      Login/register dan
                          dashboard dasar         kerangka dashboard

  8--9                    Role dan otorisasi      Admin, mitra, customer
                                                  terpisah

  10--11                  Modul mitra, venue, dan CRUD dan persetujuan
                          lapangan                

  12                      Jam operasional dan     Pengaturan ketersediaan
                          blokir jadwal           

  13--14                  Pencarian dan jadwal    Katalog, filter,
                                                  pemeriksaan slot

  15--16                  Booking dan pencegahan  Reservasi tersimpan dan
                          bentrok                 aman

  17                      Pembayaran manual       Upload dan verifikasi
                                                  bukti

  18                      Dashboard dan laporan   Data statistik dinamis
                          dasar                   

  19                      Pengujian fungsional    Hasil pengujian dan
                          dan keamanan            perbaikan

  20                      Perbaikan UI,           Aplikasi lebih stabil
                          responsivitas, dan      
                          dokumentasi             

  21                      Persiapan demo dan      Demo, slide, dan
                          presentasi              laporan
  -----------------------------------------------------------------------

### Prioritas jika waktu mulai terbatas

1.  Autentikasi dan role.
2.  Venue dan lapangan.
3.  Jadwal dan reservasi tanpa bentrok.
4.  Upload dan verifikasi pembayaran.
5.  Dashboard dasar.
6.  Penyempurnaan UI dan fitur tambahan.

Jangan mengorbankan validasi booking dan pembatasan akses demi mengejar
fitur dekoratif.

------------------------------------------------------------------------

## 13. Kriteria Penerimaan (Acceptance Criteria)

MVP dianggap layak didemonstrasikan jika kondisi berikut terpenuhi:

-   [ ] Customer dapat registrasi, login, dan logout.
-   [ ] Mitra dapat mendaftar dan menunggu persetujuan admin.
-   [ ] Admin dapat menyetujui atau menolak mitra.
-   [ ] Mitra yang disetujui dapat mengajukan venue.
-   [ ] Admin dapat menyetujui venue.
-   [ ] Mitra dapat mengelola lapangan miliknya.
-   [ ] Customer dapat melihat venue yang sudah disetujui.
-   [ ] Customer dapat mencari dan memfilter kategori olahraga.
-   [ ] Customer dapat melihat detail venue dan lapangan.
-   [ ] Customer dapat memeriksa jadwal yang tersedia.
-   [ ] Customer dapat membuat reservasi.
-   [ ] Sistem menolak jadwal yang bertabrakan.
-   [ ] Sistem menghitung total harga dengan benar.
-   [ ] Customer dapat melihat instruksi pembayaran.
-   [ ] Customer dapat mengunggah bukti transfer.
-   [ ] Admin dapat menyetujui atau menolak pembayaran.
-   [ ] Status booking berubah sesuai hasil verifikasi.
-   [ ] Mitra hanya dapat melihat dan mengelola data miliknya.
-   [ ] Customer hanya dapat melihat booking miliknya.
-   [ ] Dashboard menampilkan data nyata dari database.
-   [ ] Tampilan dapat digunakan pada desktop dan mobile.
-   [ ] Tidak ada error kritis pada alur utama.

------------------------------------------------------------------------

## 14. Skenario Pengujian Minimum

  -----------------------------------------------------------------------
  ID                      Skenario                Hasil yang diharapkan
  ----------------------- ----------------------- -----------------------
  TC-01                   Customer registrasi     Akun berhasil dibuat
                          dengan email baru       

  TC-02                   Registrasi menggunakan  Ditolak dengan validasi
                          email yang sudah        
                          terdaftar               

  TC-03                   Customer membuka        Akses ditolak
                          dashboard admin         

  TC-04                   Mitra mengakses venue   Akses ditolak
                          milik mitra lain        

  TC-05                   Admin menyetujui        Status mitra menjadi
                          pendaftaran mitra       approved

  TC-06                   Mitra mengajukan venue  Venue menunggu
                                                  persetujuan

  TC-07                   Customer booking slot   Booking berhasil dibuat
                          kosong                  

  TC-08                   Customer booking slot   Booking ditolak
                          yang beririsan          

  TC-09                   Dua request booking     Maksimal satu booking
                          masuk pada slot sama    berhasil
                          hampir bersamaan        

  TC-10                   Customer mengunggah     Upload ditolak
                          file bukti dengan       
                          format tidak diizinkan  

  TC-11                   Customer mengunggah     Status menunggu
                          bukti pembayaran valid  verifikasi

  TC-12                   Admin menyetujui        Booking menjadi
                          pembayaran              confirmed

  TC-13                   Admin menolak           Status rejected dan
                          pembayaran              alasan tercatat

  TC-14                   Booking melewati batas  Status expired dan slot
                          pembayaran              tersedia lagi

  TC-15                   Dashboard mitra dibuka  Hanya data milik mitra
                                                  tersebut yang tampil
  -----------------------------------------------------------------------

------------------------------------------------------------------------

## 15. Risiko dan Mitigasi

  -----------------------------------------------------------------------
  Risiko                              Mitigasi
  ----------------------------------- -----------------------------------
  Scope terlalu besar untuk satu      Prioritaskan MVP dan tunda fitur
  bulan                               tambahan

  Double booking                      Validasi backend, transaction, dan
                                      strategi locking

  Kebocoran data antar mitra          Policy/otorisasi dan query
                                      berdasarkan owner

  Upload file berbahaya               Validasi MIME, ekstensi, ukuran,
                                      dan storage

  Status booking tidak konsisten      Kelola perubahan melalui service
                                      dan database transaction

  Scheduler tidak berjalan di lokal   Dokumentasikan konfigurasi dan
                                      sediakan cara pengujian kedaluwarsa

  UI selesai tetapi backend belum     Integrasikan dan uji setiap modul
  siap                                secara bertahap

  Waktu debugging tidak cukup         Uji setiap fitur segera setelah
                                      selesai
  -----------------------------------------------------------------------

------------------------------------------------------------------------

## 16. Asumsi dan Keputusan yang Perlu Divalidasi

Agar implementasi tidak tertahan, PRD menggunakan asumsi awal berikut:

1.  Target wilayah operasional awal adalah satu wilayah/kabupaten
    terlebih dahulu, tetapi sistem dapat menyimpan venue dari lokasi
    lain.
2.  Kategori olahraga MVP hanya futsal, badminton, dan basket.
3.  Durasi booking menggunakan kelipatan satu jam.
4.  Pembayaran menggunakan transfer manual ke rekening yang diatur per
    venue.
5.  Super Admin menjadi satu-satunya verifikator pembayaran.
6.  Batas waktu pembayaran awal adalah 30 menit.
7.  Tidak ada payment gateway pada MVP.
8.  Tidak ada komisi platform atau settlement otomatis.
9.  Venue dan mitra memerlukan persetujuan admin sebelum aktif.
10. Proyek dikembangkan sebagai aplikasi web Laravel monolith.

Jika ada asumsi yang perlu diubah, catat perubahan dan dampaknya sebelum
mengubah kode.

------------------------------------------------------------------------

## 17. Persiapan Hari Pertama

Urutan pekerjaan saat mulai eksekusi:

1.  Baca ulang PRD dan pastikan scope MVP tidak berubah.
2.  Pastikan versi PHP, Composer, Node.js, dan MySQL sesuai dengan versi
    Laravel yang dipilih.
3.  Buat project Laravel dan pastikan dapat dijalankan.
4.  Buat repository Git dan commit awal.
5.  Buat ERD berdasarkan tabel dan relasi pada PRD.
6.  Buat use case diagram untuk tiga role.
7.  Buat daftar route dan struktur navigasi.
8.  Mulai desain wireframe halaman utama dan dashboard.
9.  Catat setiap keputusan teknis dan perubahan kebutuhan.

### Definition of Done untuk setiap modul

Sebuah modul dianggap selesai jika: - UI sudah terhubung dengan
backend. - Validasi frontend dan backend berjalan. - Hak akses sudah
diuji. - Data tersimpan dan dibaca dengan benar. - Empty state, error
state, dan success state tersedia. - Skenario pengujian utama lulus. -
Perubahan sudah di-commit ke Git.

------------------------------------------------------------------------

## 18. Kesimpulan

SportSpace versi 1.0 berfokus pada proses inti marketplace reservasi
fasilitas olahraga: pengelolaan mitra dan venue, pencarian lapangan,
ketersediaan jadwal, reservasi, pembayaran manual, dan verifikasi admin.

Keberhasilan proyek tidak diukur dari banyaknya fitur, melainkan dari
alur utama yang berjalan konsisten, keamanan akses antar-role,
pencegahan jadwal bentrok, kemudahan penggunaan, serta kemampuan
pengembang menjelaskan rancangan dan implementasinya.

**Dokumen ini menjadi acuan awal pengembangan SportSpace. Setiap
perubahan scope harus dicatat agar target MVP tetap realistis untuk
diselesaikan dalam waktu kurang dari satu bulan.**
