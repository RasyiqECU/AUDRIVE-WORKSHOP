# AUDrive — Manual Book Pengguna

Panduan memakai setiap menu AUDrive dan apa yang harus diisi di tiap kotak isian.
Kondisi aplikasi per **1 Desember 2026**.

Cara membaca tabel isian: **Wajib** `✔` = harus diisi, `-` = boleh dikosongkan.
Nama tombol ditulis **tebal**, sama seperti di layar.

## Daftar isi

1. [Menjalankan aplikasi](#1-menjalankan-aplikasi)
2. [Hal yang berlaku untuk semua pengguna](#2-hal-yang-berlaku-untuk-semua-pengguna)
3. [Pengunjung (belum login)](#3-pengunjung-belum-login)
4. [Customer](#4-customer)
5. [Sales](#5-sales)
6. [Cashier](#6-cashier)
7. [Inventory](#7-inventory)
8. [Kepala Mekanik](#8-kepala-mekanik)
9. [Manager](#9-manager)
10. [Owner](#10-owner)
11. [Super Admin](#11-super-admin)
12. [Alur lintas role](#12-alur-lintas-role)
13. [Arti status](#13-arti-status)
14. [Masalah umum](#14-masalah-umum)
15. [Keterbatasan yang perlu diketahui](#15-keterbatasan-yang-perlu-diketahui)

---

## 1. Menjalankan aplikasi

1. Klik dua kali `start-audrive.bat`. MySQL, Apache, web, Vite, queue, scheduler, dan AI service menyala.
2. Tunggu sekitar 20 detik, lalu buka `http://localhost:8000`.
3. Selesai bekerja, klik dua kali `stop-audrive.bat`.

### Akun demo (password semua: `password`)

| Role | Email | Halaman login |
|---|---|---|
| Super Admin | `superadmin@gmail.com` | `/internal/login` |
| Manager | `manager@gmail.com` | `/internal/login` |
| Owner | `owner@gmail.com` | `/internal/login` |
| Kepala Mekanik | `mekanik1@gmail.com`, `mekanik2@gmail.com` | `/internal/login` |
| Sales | `sales@gmail.com` | `/internal/login` |
| Cashier | `kasir@gmail.com` | `/internal/login` |
| Inventory | `inventory@gmail.com` | `/internal/login` |
| Customer | `customer1@gmail.com` s/d `customer5@gmail.com` | `/login` |

---

## 2. Hal yang berlaku untuk semua pengguna

### Login

Customer dan staf memakai **form yang berbeda**.

- **Customer:** dari website publik, buka Login (`/login`).
- **Staf & Owner:** ketik `http://localhost:8000/internal/login`. Tidak ada tautannya di website.

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Email / Email Internal | ✔ | Email akun |
| Password / Kata Sandi | ✔ | Password akun |

Tombol: **Masuk** (customer) atau **Masuk ke Portal Internal**.
Lima kali salah membuat login diblokir sementara. Akun yang dinonaktifkan ditolak.

**Logout:** customer kembali ke Beranda; staf kembali ke form login internal.

### Lupa password

Di form login pilih tautan lupa password → isi **Email** → **Kirim Link Reset**.
Pada halaman dari link tersebut isi **Email**, **Password Baru**, **Konfirmasi Password Baru** → **Reset Password**.
Selama `MAIL_MAILER=log`, email tidak keluar; isinya (termasuk link reset) masuk ke `storage/logs/laravel.log`.

### Profil dan password (`/profile`)

Dibuka dengan mengklik nama Anda di pojok.

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Nama Lengkap | ✔ | Nama Anda |
| Email | ✔ | Email untuk login |
| Nomor Telepon | ✔ | Nomor HP/WA |
| Tanggal Lahir, Alamat, Kota, Provinsi | - | Data diri |

Tombol **Simpan Perubahan**.

| Kolom ganti password | Wajib | Diisi apa |
|---|---|---|
| Password Saat Ini | ✔ | Password lama |
| Password Baru | ✔ | Password baru |
| Konfirmasi Password | ✔ | Ulangi password baru |

Tombol **Update Password**.

### Notifikasi staf

Ikon lonceng di bagian atas panel internal. Klik notifikasi untuk membuka halaman terkait, atau tandai semua sudah dibaca. Owner tidak memiliki notifikasi.

---

## 3. Pengunjung (belum login)

| Halaman | Isi |
|---|---|
| Beranda `/` | Halaman depan |
| Tentang `/about` | Profil perusahaan |
| Marketplace `/marketplace` | Daftar mobil (bisa dilihat tanpa login; membeli harus login) |
| Spare Part `/spare-parts` | Katalog suku cadang |
| Bengkel `/workshop` | Informasi layanan bengkel |
| Kontak `/contact` | Kirim pesan ke Sales |

### Daftar akun (`/register`, hanya untuk customer)

| Kolom | Wajib | Diisi apa | Contoh |
|---|---|---|---|
| Nama Lengkap | ✔ | Nama sesuai identitas | Dewi Lestari |
| Email | ✔ | Email yang belum terdaftar | dewi@contoh.com |
| Nomor Telepon | ✔ | Nomor HP/WA yang belum terdaftar | 081234567890 |
| Password | ✔ | Minimal 8 karakter | |
| Konfirmasi Password | ✔ | Sama dengan Password | |

Tombol **Daftar**.

### Form Kontak (`/contact`)

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Nama Lengkap | ✔ | Nama Anda |
| Nomor WhatsApp / HP | ✔ | Nomor yang bisa dihubungi |
| Alamat Email | ✔ | Email Anda |
| Kategori Keperluan | - | Pembelian Mobil, Booking Servis & Maintenance, Pemesanan Spare Part, Konsultasi AI Sound Diagnostic, atau Keperluan Lainnya |
| Pesan / Detail Kendaraan | - | Pertanyaan Anda |

Pesan masuk ke menu **Pesan Customer** milik Sales.

---

## 4. Customer

Menu: Dashboard, Kendaraan Saya, Reminder, Loyalty Point, Pesanan & Pembayaran, Tagihan & Invoice, AI Sound Scan, Servis & Work Order, Klaim Garansi, Marketplace, Jual Mobil Saya, Spare Part, Tiket Support, Voucher & Promo, Notifikasi, Profil.

### 4.1 Dashboard (`/customer`)

Ringkasan kendaraan, servis berjalan, poin, dan aktivitas terakhir.

### 4.2 Kendaraan Saya (`/customer/vehicles`)

Daftarkan mobil Anda sebelum booking servis.

1. Klik **Tambah Kendaraan**.
2. Isi tabel di bawah.
3. Klik **Simpan Kendaraan**.

| Kolom | Wajib | Diisi apa | Aturan | Contoh |
|---|---|---|---|---|
| Merk / Brand | ✔ | Merek mobil | maks 50 huruf | Porsche |
| Model / Tipe | ✔ | Tipe mobil | maks 50 huruf | 911 Carrera |
| Tahun Pembuatan | ✔ | Tahun mobil | 1950 s/d tahun depan | 2022 |
| Nomor Polisi | - | Plat nomor | maks 15 | B 1234 AUD |
| Warna Kendaraan | - | Warna | maks 30 | Putih |
| Nomor Rangka (VIN) | - | Nomor rangka | maks 17, tidak boleh dobel | |
| Catatan Tambahan | - | Modifikasi, kondisi khusus | maks 500 | Knalpot aftermarket |

Mobil bisa diedit atau dihapus dari daftar.

### 4.3 Reminder (`/customer/reminders`)

Pengingat servis, STNK, dan garansi per kendaraan. **Abaikan Notifikasi** untuk menyembunyikan satu pengingat.

### 4.4 Loyalty Point (`/customer/loyalty`)

Saldo poin, tingkat member, dan riwayat. Untuk menukar poin, klik tombol tukar pada voucher yang tersedia. Tombol tidak aktif bila poin kurang.

### 4.5 Marketplace dan membeli mobil (`/marketplace`)

**Mencari mobil**

| Kolom filter | Diisi apa |
|---|---|
| Cari Model / Tipe Mobil | Kata kunci, misal "Porsche 911" |
| Merek | Pilih merek |
| Kondisi | Baru & Bekas, Baru, atau Bekas |
| Transmisi | Automatic atau Manual |
| Urutkan | Terbaru, harga, kilometer, atau tahun |

Klik **Terapkan Filter**, lalu pilih mobil untuk melihat detail, foto, dan inspeksi. Tombol WhatsApp membuka percakapan.

**Test drive (opsional)** — kotak *Jadwalkan Test Drive* di halaman mobil.

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Tanggal Test Drive | ✔ | Paling cepat besok |
| Waktu | ✔ | Slot 09:00–16:00 (12:00–13:00 istirahat) |
| Catatan Tambahan | - | Permintaan khusus |

Status menunggu sampai Sales mengonfirmasi.

**Cara A — Booking dengan booking fee** (tombol **Booking Sekarang**)

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Cara bayar | ✔ | Bayar transfer online, atau Bayar di kasir |
| Pengambilan | ✔ | Ambil sendiri, atau Antar towing (ada biaya tambahan) |
| Alamat pengantaran | ✔ bila towing | Alamat lengkap |

Setelah itu Anda masuk halaman pembayaran. Mobil baru **terkunci setelah booking fee diterima**. Pelunasan harus dilakukan sebelum batas waktu.

**Cara B — Pesan pada harga tayang** (tombol **Beli / Pesan Mobil Sekarang**)

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Catatan / Preferensi Pembeli | - | Rencana pembayaran atau pengambilan, maks 500 huruf |

Tidak ada kolom harga: pesanan memakai harga yang tertera. Pesanan menunggu persetujuan Sales; setelah disetujui, bayar penuh di kasir. Pesanan yang belum diputuskan kedaluwarsa dalam 7 hari. Daftar pesanan Anda ada di `/marketplace/offers`, bisa dibatalkan dari sana.

### 4.6 Jual Mobil Saya — titip jual (`/sell`)

Hanya untuk mobil **bekas**.

| Kolom | Wajib | Diisi apa | Aturan | Contoh |
|---|---|---|---|---|
| Merek | ✔ | Merek mobil | maks 50 | BMW |
| Model / Tipe | ✔ | Tipe | maks 50 | M4 |
| Tahun | ✔ | Tahun mobil | 1990 s/d tahun depan | 2020 |
| Transmisi | ✔ | Automatic, Manual, CVT | | Automatic |
| Kilometer | ✔ | Jarak tempuh | angka | 25000 |
| Warna | - | Warna | | Hitam |
| Harga yang Anda minta (Rp) | ✔ | Harga harapan, tanpa titik | minimal 1.000.000 | 1500000000 |
| Kekurangan kondisi | ✔ | Baret, penyok, kerusakan | | Baret bumper depan |
| Penambahan / modifikasi | - | Aksesori, modifikasi | | Velg forged |
| Sisa garansi | ✔ | Status garansi, atau "tidak ada" | maks 255 | Tidak ada |
| Catatan lain | - | Informasi tambahan | | |
| Foto | - | Foto mobil | maks 5 foto, masing-masing 2 MB | |

Klik **Kirim Pengajuan Titip Jual**. Unit diinspeksi, lalu Manager menyetujui harga dan komisi sebelum tayang. **Tarik Unit** bisa dipakai selama belum dipesan pembeli.

### 4.7 Spare Part (`/spare-parts`)

**Mencari**

| Kolom | Diisi apa |
|---|---|
| Cari Nama Part / Kode SKU / Merek | Kata kunci |
| Kategori | Pilih kategori |
| Kompatibilitas Mobil | Merek mobil Anda |
| Urutkan | Nama atau harga |

Klik **Cari Spare Part** → buka produk → atur **Jumlah (Qty)** → **Masukkan ke Keranjang**.

**Keranjang (`/cart`):** ubah jumlah, atau tombol ✕ untuk menghapus.

**Checkout (`/checkout`)**

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Metode pengiriman | ✔ | Kirim ke alamat (ada ongkir), atau Ambil sendiri |
| Alamat Penerima / Catatan Kurir | ✔ bila dikirim | Nama penerima, no. HP, alamat lengkap, kode pos |
| Cara pembayaran | ✔ | Transfer online, atau Bayar di kasir |

Klik **Konfirmasi & Buat Tagihan Pesanan**. Stok langsung dikunci untuk Anda sampai batas waktu bayar. Pembayaran harus penuh (tidak ada DP).

### 4.8 Mengunggah bukti transfer

Berlaku untuk spare part, booking atau pelunasan mobil, dan tagihan servis. Transfer dulu ke rekening yang tertera.

| Kolom | Wajib | Diisi apa | Aturan |
|---|---|---|---|
| Nama pengirim | ✔ | Nama pemilik rekening pengirim | maks 100 |
| Bank tujuan | ✔ | Rekening AUDrive yang Anda transfer | pilih dari daftar |
| Nominal yang ditransfer | ✔ | Jumlah transfer, tanpa titik | sudah terisi otomatis; jangan kurang dari tagihan |
| Foto bukti | ✔ | Foto atau tangkapan layar | JPG/PNG/WEBP, maks 2 MB |

Klik **Kirim Bukti Transfer**. Cashier memeriksa. Bila ditolak, alasan ditampilkan dan Anda bisa mengunggah ulang.

### 4.9 Pesanan & Pembayaran (`/orders`)

Semua pesanan spare part, tagihan servis, dan pembelian mobil beserta statusnya. Tombol yang muncul: **Unggah Bukti Transfer** / **Cara Bayar**, **Lihat Servis**, dan cetak invoice di halaman detail.

### 4.10 Tagihan & Invoice (`/customer/invoices`)

| Kolom filter | Diisi apa |
|---|---|
| Cari Invoice / Order | Nomor invoice atau pesanan |
| Status Pembayaran | Semua, Lunas, Menunggu Pembayaran |
| Kategori Transaksi | Semua, Mobil, Servis, Suku Cadang |

Buka invoice untuk melihat rincian, mengunduh PDF, atau mencetak.

### 4.11 Servis & Work Order (`/workshop/my-bookings`)

**Booking baru** (**Booking Servis**, `/workshop/book`)

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Pilih Kendaraan Anda | ✔ | Kendaraan yang sudah didaftarkan |
| Jenis Servis | ✔ | Servis Berkala, Perbaikan Mesin & Transmisi, Body Repair, Servis AC & Elektrikal, Inspeksi Menyeluruh |
| Tanggal Kedatangan | ✔ | Tanggal Anda datang |
| Jam Kedatangan | ✔ | 08:00–16:00 (tanpa 12:00) |
| Keluhan atau Catatan Tambahan | - | Gejala yang dirasakan, maks 500 huruf |

Klik **Konfirmasi Booking Servis**.

**Memantau pengerjaan:** buka work order untuk melihat status dan linimasa.

**Bila ada usulan suku cadang,** pilih salah satu:

- **Beli di Bengkel** — part dari bengkel, masuk tagihan.
- **Bawa Sendiri** — hanya jasa pasang yang ditagih, part tidak bergaransi.
- **Tidak Usah Ganti** — pekerjaan lanjut tanpa part.

**Membayar:** setelah lolos QC tagihan terbit. Bayar di kasir, atau **Bayar Transfer Online** lalu unggah bukti. Riwayat servis ada di `/workshop/history`.

### 4.12 AI Sound Scan (`/customer/ai-scan`)

1. Klik **Scan Baru**.
2. Isi form, lalu **Mulai Analisis**.

| Kolom | Wajib | Diisi apa | Aturan |
|---|---|---|---|
| Kendaraan | - | Mobil yang direkam | |
| File Audio | ✔ | Rekaman suara mesin | WAV, MP3, M4A; maks 20 MB |

Rekam dekat mesin, di tempat sepi, beberapa detik atau lebih. Status berubah dari menunggu menjadi selesai, perlu review, atau gagal (rekam ulang). Hasil AI adalah perkiraan, bukan pengganti pemeriksaan mekanik.

### 4.13 Klaim Garansi (`/customer/warranty`)

Hanya untuk **memantau**. Klaim dibuat oleh Sales saat Anda datang membawa nomor nota. Garansi servis 30 hari / 1.000 km; mobil AUDrive 6 bulan / 5.000 km sejak serah terima.

### 4.14 Tiket Support (`/customer/tickets`)

1. Klik **Buat Tiket Baru**.

| Kolom | Wajib | Diisi apa | Contoh |
|---|---|---|---|
| Subjek Masalah | ✔ | Judul singkat | Pertanyaan garansi transmisi |
| Tingkat Prioritas | ✔ | Rendah, Sedang, Tinggi, Mendesak | Sedang |
| Deskripsi Kendala | ✔ | Kronologi, gejala, atau pertanyaan | |

2. Klik **Kirim Tiket**.
3. Untuk membalas, buka tiket, tulis di kotak balasan, lalu **Kirim Balasan**.

### 4.15 Voucher & Promo (`/customer/vouchers`)

- **Klaim Voucher** untuk voucher gratis.
- Voucher berpoin: **Tukar ... poin**, yang membawa Anda ke halaman Loyalty.
- Promo berjalan ada di `/customer/promotions`.

Catatan: saat ini **belum ada kolom kode voucher** di checkout maupun kasir (lihat bagian 15).

### 4.16 Notifikasi (`/customer/notifications`)

**Tandai Dibaca** per notifikasi, atau **Tandai Semua Sudah Dibaca**.

### 4.17 Ulasan (`/customer/reviews`)

Tombol **Tulis Ulasan**.

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Rating Layanan | ✔ | 1 sampai 5 bintang |
| Komentar & Ulasan | ✔ | Pengalaman Anda, maks 1000 huruf |

Klik **Kirim Ulasan**.

---

## 5. Sales

Menu: Dashboard, Unit Supercar, Pesanan Masuk, Jadwal Test Drive, Voucher & Promo, Titip Jual, Serah Terima Mobil, Booking Servis, Work Order & Antrean, Konfirmasi Part, Klaim Garansi, Pesan Customer, Tiket Layanan, Ajukan Approval, Laporan Penjualan.

### 5.1 Dashboard

Penjualan mobil bulan ini, unit siap jual, dan pesanan menunggu.

### 5.2 Unit Supercar

**Filter:** kotak cari (merek, model, kode unit) dan status → **Filter**.

**Tambah unit**

| Kolom | Wajib | Diisi apa | Contoh |
|---|---|---|---|
| Merk / Brand | ✔ | Merek | Lamborghini |
| Model / Seri | ✔ | Model | Huracán STO |
| Tahun Pembuatan | ✔ | Minimal 1950 | 2023 |
| Transmisi | ✔ | Automatic, Manual, CVT | Automatic |
| Jarak Tempuh (KM) | ✔ | 0 untuk unit baru | 1200 |
| Warna Utama | - | Warna | Kuning |
| Harga Beli (Modal) | - | Modal, tanpa titik | 4000000000 |
| Harga Jual (Listing) | ✔ | Harga tayang | 4500000000 |
| Status Unit | ✔ | Tersedia, Dipesan, Terjual | Tersedia |
| Kondisi | ✔ | Bekas atau Baru | Bekas |
| Kekurangan | - | Cacat yang ada | |
| Penambahan | - | Aksesori, modifikasi | |
| Deskripsi & Kelengkapan | - | Spesifikasi | |
| Foto-Foto Unit | - | JPG/PNG/WEBP, bisa banyak | |

Klik **Simpan Unit Mobil**.

**Di halaman detail unit**

- **+ Unggah Foto**, **Utama** (foto sampul), **Hapus** (foto).
- **Ubah Status** → pilih → **Update**.
- **Jadikan Featured** / **Hapus Featured** untuk unit unggulan.
- Tombol edit untuk mengubah data. Menghapus unit hanya Super Admin.

### 5.3 Pesanan Masuk

Pesanan dari tombol "Beli / Pesan Mobil" milik customer.

1. Buka pesanan.
2. **Setujui Pesanan (Approve)** → mobil berstatus Dipesan dan tagihan dibuat; Cashier menagih.
3. Atau **Tolak Pesanan**:

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Alasan Penolakan | - | Alasan yang jelas untuk customer |

### 5.4 Jadwal Test Drive

**Filter:** cari (nama, email, unit) dan status.
Tombol di daftar: **Konfirmasi**, **Selesai**, **Batal**.
Di halaman detail:

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Perbarui Status | ✔ | Menunggu, Dikonfirmasi, Selesai, Dibatalkan |
| Catatan Tambahan Sales | - | Hasil telepon, rute |

Klik **Simpan Perubahan Status**.

### 5.5 Voucher & Promo

Sales **hanya melihat** daftar voucher dan promo untuk diinformasikan ke customer. Menambah dan mengubah dilakukan Super Admin (bagian 11).

### 5.6 Titip Jual

Sales melihat pengajuan dan memasarkan unit yang sudah disetujui Manager. Inspeksi dilakukan Kepala Mekanik, persetujuan oleh Manager.

### 5.7 Serah Terima Mobil

Daftar mobil yang **sudah lunas** tetapi belum diserahkan. Setelah mobil diambil atau dikirim, klik **Sudah Diambil** atau **Sudah Dikirim**. Sales yang mengklik tercatat sebagai penanggung jawab omzet.

### 5.8 Booking Servis

**Konfirmasi atau batalkan:** buka booking → pilih status (Pending, Confirmed, Cancelled) → **Update Status**.

**Walk-in (customer datang langsung):** tombol booking baru di halaman Booking Servis.

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Customer | - | Pilih customer lama, atau "+ Customer baru" |
| Nama | ✔ bila baru | Nama customer |
| Email | ✔ bila baru | Email belum terdaftar |
| No. HP / WA | ✔ bila baru | Nomor belum terdaftar |
| Kendaraan | - | Pilih mobil lama, atau "+ Kendaraan baru" |
| Merek, Model, Tahun | ✔ bila kendaraan baru | Data mobil |
| Plat Nomor | - | Nomor polisi |
| Jenis Layanan | ✔ | Jenis servis |
| Keluhan | - | Keluhan customer |

Klik **Simpan Booking**.

**Check-in (saat mobil diterima)**

| Kolom | Wajib | Diisi apa | Contoh |
|---|---|---|---|
| Kilometer saat ini | ✔ | Angka odometer | 15230 |
| Kondisi bodi / baret | ✔ | Catat semua cacat | Baret pintu kanan |
| Barang berharga di dalam mobil | - | Barang yang ditinggal | STNK, e-toll |

Klik **Check-in**. Setelah itu Kepala Mekanik membuat Work Order.

### 5.9 Work Order & Antrean

Melihat perkembangan pengerjaan. Setelah selesai **dan lunas**, buka work order lalu klik **Serahkan ke Pelanggan**.

### 5.10 Konfirmasi Part

Daftar suku cadang tambahan yang sudah dicek Inventory dan menunggu keputusan customer.

1. Hubungi customer (rincian biaya bisa dikirim lewat WhatsApp dari halaman ini).
2. Catat keputusannya:

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Pilihan customer | ✔ | Beli di bengkel, Bawa sendiri, atau Tidak usah ganti |
| Jasa pasang | - | Biaya pasang, **diisi bila bawa sendiri** |
| Catatan | - | Alasan bila tidak diganti, maks 255 huruf |

3. Klik **Catat**.

Bila stok tidak cukup, pilihan "Beli di bengkel" ditolak; tunggu restok atau pilih yang lain.

### 5.11 Klaim Garansi

**Membuat klaim**

1. Isi **nomor nota** (kode Work Order, kode pesanan, atau nomor invoice) → **Cek**.
2. Lengkapi:

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Item yang diklaim | ✔ untuk servis | Jasa atau part yang bermasalah (part bawaan customer tidak bisa dipilih) |
| Kilometer saat serah terima | ✔ bila diminta | Dari nota lama |
| Kilometer saat ini | ✔ | Odometer sekarang |
| Keluhan | ✔ | Gejala yang muncul |

3. Klik **Buat Klaim**.

Ditolak bila lewat masa garansi atau kilometer, transaksi belum lunas/diserahkan, mobil titip jual, atau masih ada klaim berjalan.

### 5.12 Pesan Customer

Pesan dari form Kontak.
**Filter:** cari, status (Baru, Sudah Dibaca, Telah Dibalas), topik.

| Kolom balasan | Wajib | Diisi apa |
|---|---|---|
| Teks Jawaban / Respon Sales | ✔ | Jawaban Anda |

Klik **Simpan Tanggapan Sales**. Jawaban **disimpan di sistem**; hubungi juga customer lewat WhatsApp/telepon. **Hapus Pesan** untuk membuang.

### 5.13 Tiket Layanan

**Filter:** cari (kode, judul, customer), status (Open, In Progress, Resolved, Closed), prioritas (Low, Medium, High).

**Mengatur tiket**

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Status | ✔ | Open, In Progress, Resolved, Closed |
| Tugaskan Ke | - | Staf yang menangani |

Klik **Simpan Perubahan**.

**Membalas**

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Pesan balasan | ✔ | Solusi atau instruksi |
| Ubah Status Setelah Membalas | - | Tetap, In Progress, Resolved, Closed |

Klik **Kirim Balasan ke Customer**.

### 5.14 Ajukan Approval

Untuk Sales: **pengajuan diskon**. Cara mengisi ada di [bagian 6.7](#67-ajukan-approval).

### 5.15 Laporan Penjualan

Menampilkan penjualan yang **Anda tangani** (menerima pesanan atau melakukan serah terima), termasuk tabel *Omzet per Sales*. Pilih periode atau tanggal → **Filter**; ada tombol cetak.

---

## 6. Cashier

Menu: Dashboard, Booking Servis, Work Order & Antrean, POS Kasir, Verifikasi Pembayaran, Invoice & Bukti Bayar, Ajukan Approval, Laporan Shift.

### 6.1 Dashboard

Tagihan menunggu dan transaksi hari ini.

### 6.2 Booking Servis

Buka booking → pilih Confirmed atau Cancelled → **Update Status**. Booking yang sudah punya Work Order tidak bisa diubah.

### 6.3 Work Order & Antrean

Melihat antrean. Setelah lunas, **Serahkan ke Pelanggan**.

### 6.4 POS Kasir

Tab: **Tagihan Servis (WO)**, **Penjualan Spare Part**, **Penjualan Mobil**, serta daftar pesanan online yang dibayar di kasir dan pembayaran titip jual.

**A. Membayar tagihan servis** — pilih work order yang lolos QC (**Pilih Bayar**).

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Metode Pembayaran | ✔ | Tunai, Kartu Debit/Kredit, Bank Transfer, QRIS/E-Wallet |
| Uang Diterima | ✔ bila tunai | Uang dari customer |

Klik **Konfirmasi Pembayaran Work Order**.

**B. Menjual spare part langsung** — tambahkan barang, atur jumlah (maksimal sesuai stok), pilih pelanggan bila ada.

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Pelanggan | - | Customer terdaftar (mendapat poin) |
| Jumlah per barang | ✔ | Minimal 1 |
| Metode Pembayaran | ✔ | Seperti di atas |
| Uang Diterima | ✔ bila tunai | Untuk menghitung kembalian |

Klik **Bayar Sekarang**.

**C. Pembelian mobil**
- Booking yang belum membayar fee: pilih metode → **Terima Booking Fee** (mobil terkunci).
- Pelunasan atau bayar penuh: **Pilih Bayar** → metode → **Konfirmasi Pembayaran Mobil**.

**D. Pesanan spare part online (bayar di kasir):** pilih metode → **Tandai Lunas**.

**E. Titip jual:** setelah unit lunas terjual, serahkan uang ke pemilik lalu klik **Sudah Dibayar**.

Diskon tidak bisa diketik di kasir; ajukan lewat menu Ajukan Approval. Setiap transaksi punya struk yang bisa dicetak.

### 6.5 Verifikasi Pembayaran

Bukti transfer yang diunggah customer.

1. Klik gambar bukti untuk memperbesar.
2. Cocokkan dengan mutasi rekening.
3. Benar: **Approve Payment**.
4. Salah: isi alasan lalu **Reject Payment**.

| Kolom | Wajib | Diisi apa | Contoh |
|---|---|---|---|
| Alasan | ✔ saat menolak | Alasan yang jelas, maks 255 | Nominal kurang Rp 50.000 |

Nominal yang kurang dari tagihan tidak bisa di-approve.

### 6.6 Invoice & Bukti Bayar

| Kolom filter | Diisi apa |
|---|---|
| Cari | Nomor invoice, kode pesanan, atau nama |
| Status | Semua, Lunas, Belum Lunas |
| Kategori | Mobil, Servis, Suku Cadang, POS |
| Dari / sampai tanggal | Rentang tanggal |

Buka invoice untuk melihat, mengunduh PDF, atau mencetak.

### 6.7 Ajukan Approval

Pilih **Tipe Pengajuan**; kolom yang muncul mengikuti tipenya.

| Tipe (siapa) | Kolom | Wajib | Diisi apa |
|---|---|---|---|
| Diskon (Sales, Cashier) | Pesanan Terdampak | ✔ | Pesanan yang belum lunas |
| | Nominal Diskon | ✔ | Tidak melebihi total pesanan |
| Refund (Cashier) | Pembayaran yang Direfund | ✔ | Pembayaran yang berhasil |
| | Nominal Refund | ✔ | Tidak melebihi pembayaran |
| Perubahan harga (Inventory) | Spare Part | ✔ | Part yang harganya diubah |
| | Harga Baru | ✔ | Harga baru |
| Penyesuaian stok (Inventory) | Spare Part | ✔ | Part yang dihitung |
| | Stok Riil | ✔ | Hasil hitung fisik |
| Semua tipe | Alasan / Catatan Pengajuan | ✔ | Maks 500 huruf |

Klik **Kirim Pengajuan ke Manager**. Perubahan baru berlaku setelah disetujui. Anda tidak bisa menyetujui pengajuan sendiri.

Refund sebagian: pesanan tetap lunas dan omzet berkurang. Refund penuh: pesanan berstatus Dikembalikan; stok, poin, dan status mobil tidak dikembalikan otomatis.

### 6.8 Laporan Shift

Uang yang Anda terima atau verifikasi.

| Kolom filter | Diisi apa |
|---|---|
| Preset | Hari Ini, Minggu Ini, Bulan Ini, Bulan Lalu, Tahun Ini, Semua |
| Cari No. Order / Customer | Kata kunci |
| Divisi Transaksi | Mobil, Servis, Suku Cadang, POS |
| Metode Bayar | Tunai, Transfer, Kartu, QRIS |
| Mulai / Sampai Tanggal | Rentang |

Klik **Filter**; **Cetak Laporan Formal** untuk mencetak.

---

## 7. Inventory

Menu: Dashboard, Katalog Spare Part, Siapkan Pesanan, Klaim Garansi, Usulan Part Bengkel, Stok & Movement, Purchase Order, Ajukan Approval, Laporan Inventori.

### 7.1 Dashboard

Nilai stok, jumlah SKU, dan stok menipis.

### 7.2 Katalog Spare Part

Cari nama/SKU dan kategori → **Filter**.

| Kolom (tambah part) | Wajib | Diisi apa | Contoh |
|---|---|---|---|
| SKU / Part Number | ✔ | Kode unik | AUD-BRK-001 |
| Nama Spare Part | ✔ | Nama barang | Kampas Rem Depan |
| Kategori | ✔ | Pilih kategori | Rem |
| Merk / Brand | - | Merek | Brembo |
| Harga Jual Satuan | ✔ | Tanpa titik | 1500000 |
| Stok Awal | ✔ | Jumlah fisik | 10 |
| Batas Minimum Stok | ✔ | Peringatan restok | 3 |
| Deskripsi & Catatan | - | Spesifikasi | |
| Foto | - | JPG/PNG/WEBP | |

Klik **Simpan Spare Part**. Part bisa diedit atau dihapus.

### 7.3 Siapkan Pesanan

Pesanan online yang sudah lunas.

1. Siapkan barang → **Barang Sudah Siap** (customer diberi tahu).
2. Setelah diserahkan → **Sudah Diambil** atau **Sudah Dikirim**.

### 7.4 Klaim Garansi

Untuk klaim yang disetujui Manager, keluarkan part pengganti:

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Suku cadang pengganti | ✔ | Part yang dikeluarkan |
| Jumlah | ✔ | Minimal 1 |

Klik **Keluarkan (Garansi)**. Hanya bisa sebelum pekerjaan masuk QC.

### 7.5 Usulan Part Bengkel

Usulan dari Kepala Mekanik. Periksa stok fisik dan harga.

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Jasa pasang bila bawa sendiri | - | Biaya pasang jika customer membawa part sendiri |

Klik **Stok & Harga Sudah Dicek**. Setelah itu Sales atau customer memutuskan.

### 7.6 Stok & Movement

Daftar stok dengan filter (cari, kategori, level stok). Per part:
- tautan riwayat untuk melihat keluar-masuk barang;
- **edit** untuk mengubah data, termasuk **Jumlah Stok Saat Ini**, lalu **Perbarui Spare Part**.

Perubahan stok karena selisih hitung sebaiknya diajukan lewat Ajukan Approval agar tercatat.

### 7.7 Purchase Order

**Filter** menurut status. **Membuat PO:**

| Kolom | Wajib | Diisi apa | Contoh |
|---|---|---|---|
| Nama Supplier | ✔ | Nama pemasok | PT Brembo Indonesia |
| Catatan PO | - | Instruksi | |
| Pilih Spare Part | ✔ | Barang yang dipesan | |
| Jumlah Order (Qty) | ✔ | Minimal 1 | 20 |
| Harga Beli Satuan | ✔ | Harga dari pemasok | 900000 |

Klik **Simpan Purchase Order**. Buka PO untuk melihat rincian.

> **Penting:** halaman PO saat ini **tidak memiliki tombol Kirim, Terima, atau Batalkan**. PO yang dibuat tetap Draft dan stok tidak bertambah. Sampai diperbaiki, tambah stok barang yang datang lewat Stok & Movement → edit.

### 7.8 Ajukan Approval

Perubahan harga dan penyesuaian stok. Lihat [bagian 6.7](#67-ajukan-approval).

### 7.9 Laporan Inventori

| Kolom filter | Diisi apa |
|---|---|
| Cari Nama / Part Number / SKU | Kata kunci |
| Kategori | Kategori part |
| Status Ketersediaan | Semua, Stok Kritis, Habis, Stok Aman |

---

## 8. Kepala Mekanik

Menu: Dashboard, Titip Jual, Booking Servis, Work Order Saya, Klaim Garansi, AI Sound Scan, Katalog Spare Part.

### 8.1 Dashboard

Work order yang ditugaskan kepada Anda.

### 8.2 Titip Jual — inspeksi

Buka pengajuan berstatus inspeksi.

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Hasil | ✔ | Layak, Layak bersyarat, Tidak layak |
| Catatan kondisi | ✔ | Temuan inspeksi |
| Estimasi biaya perbaikan | ✔ | 0 bila tidak ada |

Klik **Simpan Inspeksi**. Manager lalu memutuskan.

### 8.3 Booking Servis

Pada booking yang sudah check-in, buat Work Order:

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Kepala Mekanik | ✔ | Yang mengerjakan |
| Estimasi selesai | ✔ | Tanggal & jam setelah sekarang |

Klik **Buat Work Order**.

### 8.4 Work Order Saya

Filter status → **Filter**, lalu buka work order.

1. **Mulai Pengerjaan**.
2. Tambah jasa:

| Kolom | Wajib | Diisi apa | Contoh |
|---|---|---|---|
| Deskripsi Jasa | ✔ | Pekerjaan | Tune-up |
| Qty | ✔ | Minimal 1 | 1 |
| Biaya | ✔ | Harga per satuan | 1500000 |

Klik **Tambah Jasa**.

3. Bila perlu part:

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Spare Part | ✔ | Part yang dibutuhkan |
| Jumlah Qty | ✔ | Minimal 1 |

Klik **Kirim Usulan**. Part belum masuk tagihan sampai Inventory mengecek dan customer memutuskan. Selama menunggu muncul **Menunggu Konfirmasi Part** dan QC tidak bisa diajukan.

4. **Ajukan Quality Control**.
5. Periksa hasil: **Lolos QC & Selesaikan** (tagihan terbit) atau **Gagal QC, Kembalikan**.

Mekanik ditentukan saat Work Order dibuat dan tidak bisa diganti. Jam **Mulai** dan **Selesai** tampil di bawah judul. Item yang salah bisa dihapus dengan **Hapus**. Anda hanya melihat work order milik sendiri dan yang belum ditugaskan.

### 8.5 Klaim Garansi — diagnosa

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Hasil pengecekan | ✔ | Cacat produk/pemasangan, atau Kelalaian pemakaian |
| Hasil diagnosa | ✔ | Penjelasan temuan |

Klik **Simpan Diagnosa**. Bila Manager menyetujui, Work Order garansi (Rp 0) dibuat.

### 8.6 AI Sound Scan

Filter status dan kelas. Buka scan, dengarkan audio, lalu:

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Koreksi Diagnosa | - | Pilih bila hasil AI keliru |
| Urgensi Hasil Koreksi | - | Aman, Perlu Dipantau, Segera ke Bengkel, Darurat |
| Review / Temuan Kepala Mekanik | ✔ | Temuan Anda |
| Catatan Tambahan | - | Rekomendasi |

Klik **Simpan & Konfirmasi Review**.

### 8.7 Katalog Spare Part

Hanya melihat daftar dan stok.

---

## 9. Manager

Menu: Dashboard, Titip Jual, Klaim Garansi, Pusat Approval, Laporan Performa, Audit Trail. Manager hanya menyetujui dan membaca laporan.

### 9.1 Dashboard

Pengajuan dan klaim yang menunggu keputusan.

### 9.2 Titip Jual — persetujuan

Setelah inspeksi:

| Kolom | Wajib | Diisi apa | Aturan |
|---|---|---|---|
| Harga minimum | ✔ | Batas bawah harga | minimal 1.000.000 |
| Harga tayang | ✔ | Harga di marketplace | tidak di bawah harga minimum |
| Komisi PT | ✔ | Pendapatan AUDrive | di bawah harga minimum |
| Biaya servis dipotong | ✔ | Biaya perbaikan dari hasil jual | di bawah harga minimum |
| Garansi penjual sudah diverifikasi | - | Centang bila sudah dicek | |

Klik **Setujui & Tayangkan**. Untuk menolak, isi **Alasan penolakan** → **Tolak**. Unit yang dinyatakan tidak layak tidak bisa disetujui.

### 9.3 Klaim Garansi — keputusan

**Approve Klaim**, atau isi alasan lalu **Tolak** (alasan wajib bila ditolak).

### 9.4 Pusat Approval

Filter status (Pending, Approved, Rejected) dan tipe. Buka pengajuan.

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Catatan Persetujuan | - | Dasar keputusan, maks 500 |
| Alasan Penolakan | ✔ saat menolak | Maks 500 |

Tombol **Setujui Pengajuan** atau **Tolak Pengajuan**. Persetujuan langsung mengubah data (diskon, refund, harga, stok).

### 9.5 Laporan Performa

Tab: Ikhtisar Utama, Penjualan Supercar, Servis & Workshop, Suku Cadang & Stok, Finansial & Kasir.

| Kolom filter | Diisi apa |
|---|---|
| Preset periode | Hari Ini sampai Semua |
| Mulai / Sampai Tanggal | Rentang |
| Cari | Kode pesanan, WO, plat, customer, SKU |
| Status / Divisi / Metode / Mekanik / Kategori | Sesuai tab |

Tombol cetak tersedia di tiap tab. Periode omzet mengikuti **tanggal lunas**.

### 9.6 Audit Trail

| Kolom filter | Diisi apa |
|---|---|
| Cari Deskripsi / Target / IP | Kata kunci |
| Filter Aksi | Jenis aksi |
| Filter Pelaksana | Pengguna |

Klik **Terapkan Filter**. **Cetak Laporan Audit** untuk mencetak.

---

## 10. Owner

### 10.1 Executive Dashboard

Satu-satunya menu: omzet, penjualan per divisi, pengeluaran, grafik, dan transaksi.

| Kolom | Diisi apa |
|---|---|
| Tombol periode | Hari Ini, Kemarin, 7 Hari, Bulan Ini, Bulan Lalu, Tahun Ini, Tahun Lalu |
| Tanggal awal & akhir | Rentang sendiri → **Terapkan** |

**Cetak Laporan A4 / PDF** untuk mencetak.

Laporan rinci bisa dibuka lewat `/admin/reports`. Catatan: pengeluaran hanya dari purchase order yang diterima; pembelian mobil tidak tercatat, jadi selisihnya bukan laba.

---

## 11. Super Admin

Bisa membuka semua menu (28). Selain menu role lain di atas:

### 11.1 Voucher & Promo — membuat dan mengubah

**Voucher**

| Kolom | Wajib | Diisi apa | Aturan | Contoh |
|---|---|---|---|---|
| Kode Voucher | ✔ | Kode unik | maks 50 | SERVIS100 |
| Tipe Potongan | ✔ | Nominal Tetap atau Persentase | | Nominal |
| Besar Potongan | ✔ | Rupiah atau persen | minimal 1 | 100000 |
| Biaya Tukar Poin | - | 0 = bukan hadiah poin | | 100 |
| Minimal Belanja / Servis | - | 0 = tanpa minimum | | 1000000 |
| Batas Kuota | ✔ | Jumlah maksimal dipakai | minimal 1 | 100 |
| Tanggal Kadaluarsa | - | Kapan berakhir | setelah hari ini | |
| Deskripsi & Syarat | - | Ketentuan | maks 1000 | |

Klik **Simpan Voucher Baru**. Voucher bisa diaktifkan/dinonaktifkan.

**Promo**

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Judul / Nama Kampanye | ✔ | Nama promo |
| Tipe Potongan | ✔ | Nominal atau Persentase |
| Besar Potongan | ✔ | Minimal 1 |
| Kategori / Layanan yang Berlaku | - | Maks 30 huruf |
| Tanggal Mulai Tayang | ✔ | Mulai |
| Tanggal Selesai | ✔ | Berakhir |
| Detail & Syarat | - | Ketentuan |

Klik **Publikasikan Promo**.

### 11.2 Program Loyalitas

Cari customer → **Cari**. Koreksi poin:

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Aksi | ✔ | Tambah (bonus) atau Potong |
| Jumlah | ✔ | Minimal 1 |
| Alasan / Keterangan | ✔ | Dasar koreksi |

Klik **Kirim**. Riwayat poin bisa difilter menurut kata kunci dan jenis transaksi.

### 11.3 Database Pelanggan

Daftar customer, kendaraan, dan riwayatnya. Edit data:

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Nama Lengkap Klien | ✔ | Nama |
| Nomor Telepon / WhatsApp | - | Nomor |
| Kota, Provinsi, Alamat | - | Domisili |
| Loyalty Points | - | Saldo poin |

Klik **Simpan Perubahan**.

### 11.4 Manajemen Pengguna

**Filter:** cari nama/email, role, status. **Panduan Hak Akses** menjelaskan wewenang tiap role.

| Kolom (tambah pengguna) | Wajib | Diisi apa | Aturan |
|---|---|---|---|
| Nama Lengkap | ✔ | Nama | |
| Email | ✔ | Email login | belum terdaftar |
| No. Telepon / WhatsApp | - | Nomor | |
| Role / Peran | ✔ | Salah satu dari 8 role | |
| Password | ✔ | Password awal | minimal 8 |
| Konfirmasi Password | ✔ | Ulangi | |

Klik **Simpan Pengguna**. Akun bisa diedit atau dinonaktifkan.

### 11.5 Konfigurasi Sistem

**Identitas & tampilan**

| Kolom | Wajib | Diisi apa |
|---|---|---|
| Logo Aplikasi | - | PNG/JPG/WEBP/SVG/GIF |
| Nama Aplikasi | ✔ | Maks 100 |
| Tagline / Slogan | - | Maks 200 |
| Deskripsi Ringkas | - | Maks 500 |
| Latar halaman (login, dashboard, bengkel, marketplace, spare part, tentang, kontak, beranda) | - | GIF/JPG/PNG/WEBP/MP4 |

Klik **Simpan Semua Perubahan**. Ada tombol **Reset** per gambar dan **Reset Semua ke Default**.

**Pembayaran & Pengiriman**

| Kolom | Wajib | Diisi apa | Aturan | Contoh |
|---|---|---|---|---|
| Rekening tujuan transfer | ✔ | Satu rekening per baris: `Bank | Nomor | Atas Nama` | | `BCA | 1234567890 | PT AUDrive` |
| Ongkos kirim | ✔ | Biaya kirim spare part | minimal 0 | 50000 |
| Batas waktu bayar (jam) | ✔ | Lewat batas = kedaluwarsa | 1–168 | 24 |
| Booking fee mobil | ✔ | Nominal DP mobil | minimal 0 | 5000000 |
| Batas pelunasan (hari) | ✔ | Setelah booking fee | 1–90 | 7 |
| Biaya towing | ✔ | Antar mobil | minimal 0 | 1500000 |

Klik **Simpan Pengaturan Pembayaran**. **Ganti rekening contoh dengan rekening asli sebelum dipakai.**

---

## 12. Alur lintas role

### Servis mobil

| # | Siapa | Lakukan |
|---|---|---|
| 1 | Customer | Daftarkan kendaraan, booking servis (atau Sales input walk-in) |
| 2 | Cashier/Sales | Konfirmasi booking |
| 3 | Sales | Check-in |
| 4 | Kepala Mekanik | Buat Work Order, Mulai Pengerjaan, Tambah Jasa |
| 5 | Kepala Mekanik | Kirim Usulan part (bila perlu) |
| 6 | Inventory | Stok & Harga Sudah Dicek |
| 7 | Sales/Customer | Catat keputusan |
| 8 | Kepala Mekanik | Ajukan QC, Lolos QC |
| 9 | Cashier | Terima pembayaran (atau verifikasi transfer) |
| 10 | Sales/Cashier | Serahkan ke Pelanggan |

### Beli mobil

| # | Siapa | Lakukan |
|---|---|---|
| 1 | Customer | Test drive (opsional) |
| 2 | Customer | Booking Sekarang, atau Beli / Pesan Mobil |
| 3 | Sales | Setujui pesanan (untuk jalur pesan) |
| 4 | Cashier | Terima booking fee / verifikasi transfer, lalu pelunasan |
| 5 | Sales | Serah Terima Mobil |

### Titip jual

Customer ajukan → Kepala Mekanik inspeksi → Manager setujui → tayang → pembeli membeli → Sales serah terima → Cashier bayar pemilik (harga − diskon − komisi − biaya servis).

### Klaim garansi

Sales buat klaim → Kepala Mekanik diagnosa → Manager putuskan → Inventory keluarkan part → Kepala Mekanik perbaiki & QC → Cashier nota Rp 0 → serah terima.

---

## 13. Arti status

| Objek | Status | Arti |
|---|---|---|
| Pembayaran | Menunggu Upload | Customer belum mengirim bukti |
| | Menunggu Verifikasi | Menunggu Cashier |
| | Ditolak | Unggah ulang bukti |
| Pesanan | Menunggu | Belum lunas |
| | Dibayar | Lunas |
| | Kedaluwarsa | Lewat batas bayar, stok/unit dibuka lagi |
| | Dikembalikan | Refund penuh |
| Work Order | Antrean | Belum dikerjakan |
| | Dikerjakan | Sedang dikerjakan |
| | Menunggu Konfirmasi Part | Menunggu keputusan part |
| | Quality Control | Sedang diperiksa |
| | Selesai | Lolos QC, tagihan terbit |
| | Diserahkan | Mobil sudah diambil |
| Mobil | Tersedia / Dipesan / Terjual | Status unit |
| | Inspeksi | Titip jual menunggu diperiksa |

---

## 14. Masalah umum

| Gejala | Penyebab dan solusi |
|---|---|
| Halaman tidak terbuka | Jalankan `start-audrive.bat`; tunggu 20 detik |
| Tampilan berantakan | Jalankan `stop-audrive.bat` lalu start lagi |
| AI scan tetap menunggu | Jendela queue atau AI service tidak berjalan |
| Pesanan tidak kedaluwarsa | Scheduler tidak berjalan |
| Foto tidak tampil | Jalankan `php artisan storage:link` |
| Akses ditolak (403) | Menu tersebut bukan hak role Anda |
| Login staf ditolak | Pakai `/internal/login`; customer pakai `/login` |
| Tombol serahkan tidak berhasil | Tagihan belum lunas |
| QC tidak bisa diajukan | Masih ada usulan part menunggu |

---

## 15. Keterbatasan yang perlu diketahui

Hal berikut adalah kondisi aplikasi saat manual ini ditulis:

1. **Purchase Order** tidak punya tombol Kirim, Terima, dan Batalkan.
2. **Inspeksi unit showroom** belum punya form di halaman unit; form inspeksi hanya ada untuk titip jual.
3. **Voucher dan promo** bisa dibuat dan diklaim, tetapi belum ada kolom untuk memakainya saat checkout atau di kasir.
4. **Permintaan estimasi harga part** (`/quote-request`) menampilkan pesan berhasil tetapi tidak menyimpan apa pun.
5. **Pesan mobil** dilakukan pada harga tayang; tidak ada kolom tawar harga di website.
6. Di halaman mobil tertulis unit langsung "Dipesan" setelah pesanan dikirim, padahal unit baru dikunci setelah Sales menyetujui.
7. **Email dan WhatsApp** baru benar-benar terkirim setelah `MAIL_*` / `WHATSAPP_*` diisi di `.env` (lihat `.env.example`). Akun dan nomor demo tidak pernah dikirimi.
8. Balasan di **Pesan Customer** hanya tersimpan di sistem.
9. Spare part tidak mendukung DP atau cicilan.
