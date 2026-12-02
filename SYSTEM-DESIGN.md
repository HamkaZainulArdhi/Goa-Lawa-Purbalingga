# System Design — Rancangan Sistem Golaga Ticketing Goa Lawa

| Item | Keterangan |
|---|---|
| Produk | Golaga Online Ticketing — Goa Lawa Purbalingga |
| Versi dokumen | 1.0 |
| Tanggal | 11 November 2026 |
| Status | Mengacu pada implementasi MVP Fase 1–3 |
| Sifat | Non-teknis, tetapi cukup rinci untuk dijadikan konteks AI |
| Acuan | `prisma/schema.prisma`, `lib/*`, `app/*`, `PRD.md` |
| Dokumen pendamping | `FLOW-BISNIS-TICKETING.md` (langkah operasional), `UI-STYLE-GUIDE.md` (aturan tampilan) |

---

## 1. Tujuan dan Cara Pakai untuk AI

Dokumen ini menjelaskan **bentuk sistem** Golaga: bagian-bagiannya, hubungannya, aturan yang mengikat, dan batasannya. Ditulis tanpa kode supaya bisa dipahami pemilik produk, tetapi tetap konkret supaya AI tidak menebak saat diminta menambah fitur.

### 1.1 Tiga dokumen, tiga peran

| Dokumen | Menjawab pertanyaan |
|---|---|
| **`SYSTEM-DESIGN.md`** (dokumen ini) | Sistem ini tersusun dari apa, dan aturan apa yang tidak boleh dilanggar? |
| `FLOW-BISNIS-TICKETING.md` | Bagaimana urutan kerja harian dari pesan tiket sampai masuk lokasi? |
| `UI-STYLE-GUIDE.md` | Bagaimana tampilan harus dibuat (warna, ukuran, komponen)? |

**Urutan baca untuk AI:** `SYSTEM-DESIGN` → `FLOW-BISNIS` → `UI-STYLE-GUIDE`.

### 1.2 Kontrak kerja AI

1. **Pahami dulu, baru ubah.** Sebelum menambah fitur, petakan fitur itu ke modul dan entitas yang sudah ada di dokumen ini.
2. **Jangan menambah entitas data baru** tanpa menyebut alasannya dan memperbarui bagian 6.
3. **Jangan melanggar aturan bagian 8.** Aturan itu adalah janji ke pengunjung dan ke pemilik usaha.
4. **Jangan mengubah alur uang** (harga, nominal, verifikasi) tanpa persetujuan eksplisit.
5. **Jika fitur yang diminta bertentangan dengan dokumen ini, tanyakan dulu.**
6. **Tandai mana yang sudah ada dan mana yang masih rencana.** Jangan menulis fitur rencana seolah-olah sudah jadi.
7. **Gunakan istilah yang sama** dengan kamus di bagian 13.

### 1.3 Ringkasan satu paragraf

Golaga adalah sistem penjualan tiket **tanpa akun pelanggan**. Pengunjung memilih produk, mengisi data, lalu menerima halaman pesanan yang dijaga oleh sebuah **tautan rahasia**. Sistem membuat kode QRIS sesuai nominal, pengunjung membayar, lalu **admin memverifikasi** dana yang masuk. Setelah terverifikasi, sistem menerbitkan tiket digital ber-QR unik. Di lokasi, **petugas** memindai QR itu satu kali. Semua langkah penting dicatat dalam jejak audit.

---

## 2. Gambaran Besar Sistem

### 2.1 Tiga lapisan

| Lapisan | Analogi | Isi |
|---|---|---|
| **Permukaan** | Etalase dan loket | Halaman publik, halaman admin, halaman petugas |
| **Otak** | Petugas belakang | Aturan harga, pembuatan pesanan, verifikasi, penerbitan tiket, validasi |
| **Gudang** | Arsip dan buku kas | Database: produk, pesanan, pembayaran, tiket, check-in, audit |

### 2.2 Diagram besar

```mermaid
flowchart LR
    subgraph Pengunjung
        P1[Katalog]
        P2[Halaman pesanan]
        P3[Tiket digital]
    end

    subgraph Sistem
        S1[Otak ticketing<br/>harga, pesanan, QRIS]
        S2[Penerbit tiket<br/>QR unik + PDF]
        S3[Validator check-in]
        S4[Pencatat audit]
    end

    subgraph Pengelola
        A1[Admin]
        O1[Petugas]
    end

    DB[(Gudang data)]

    P1 --> S1
    P2 --> S1
    S1 --> DB
    A1 -->|verifikasi pembayaran| S1
    S1 --> S2
    S2 --> P3
    P3 -->|QR dipindai| S3
    O1 --> S3
    S3 --> DB
    A1 --> S4
    O1 --> S4
    S1 --> S4
    S4 --> DB
```

### 2.3 Siapa yang mengerjakan apa

| Pekerjaan | Dikerjakan oleh |
|---|---|
| Menampilkan katalog | Halaman publik |
| Menghitung harga | Otak ticketing (server), **bukan** browser |
| Membuat kode QRIS | Otak ticketing |
| Memverifikasi pembayaran | **Admin**, manual |
| Menerbitkan tiket | Otak ticketing, dipicu verifikasi |
| Membuat PDF | Penerbit tiket |
| Memvalidasi kunjungan | Validator check-in |
| Mencatat aktivitas | Pencatat audit |

---

## 3. Aktor dan Hak Akses

### 3.1 Empat aktor

| Aktor | Masuk lewat | Peran di sistem | Batas |
|---|---|---|---|
| **Pengunjung** | Tanpa akun | Melihat katalog, memesan, membayar, mengunduh tiket | Hanya bisa membuka pesanan miliknya lewat tautan rahasia |
| **Admin** | Halaman masuk | Mengelola produk, memverifikasi pembayaran, memperpanjang/membatalkan pesanan, melihat finance dan audit | Semua modul |
| **Petugas** | Halaman masuk | Memindai tiket dan mencatat kunjungan | Tidak bisa finance, audit, verifikasi, atau kelola produk |
| **Sistem** | Berjalan otomatis | Menghitung, membuat, menerbitkan, mencatat | Tidak punya kehendak sendiri; hanya menjalankan aturan |

### 3.2 Matriks izin

| Kemampuan | Pengunjung | Petugas | Admin |
|---|---|---|---|
| Lihat katalog & detail produk | ✅ | ✅ | ✅ |
| Buat pesanan | ✅ | ✅ | ✅ |
| Buka pesanan lewat tautan rahasia | ✅ | ✅ | ✅ |
| Unduh tiket digital | ✅ | ✅ | ✅ |
| Masuk ke area pengelola | ❌ | ✅ | ✅ |
| Lihat daftar produk | ❌ | ✅ | ✅ |
| Tambah / ubah / nonaktifkan produk | ❌ | ❌ | ✅ |
| Lihat daftar pesanan | ❌ | ✅ | ✅ |
| Verifikasi pembayaran | ❌ | ❌ | ✅ |
| Perpanjang pesanan | ❌ | ❌ | ✅ |
| Batalkan pesanan | ❌ | ❌ | ✅ |
| Lihat daftar tiket | ❌ | ✅ | ✅ |
| Validasi kunjungan (check-in) | ❌ | ✅ | ✅ |
| Lihat riwayat kunjungan | ❌ | ✅ | ✅ |
| Dashboard finance | ❌ | ❌ | ✅ |
| Ekspor laporan | ❌ | ❌ | ✅ |
| Audit log | ❌ | ❌ | ✅ |

### 3.3 Cara sistem mengenali orang

- **Pengelola** mengenali diri dengan email dan kata sandi. Setelah berhasil, sistem memberi "gelang tanda pengenal" berupa kuki sesi yang tidak bisa dibaca JavaScript.
- **Masa berlaku gelang**: 8 jam, atau 7 hari bila memilih "ingat saya".
- **Pengunjung** tidak punya gelang. Mereka memegang **tautan rahasia** ke pesanannya.
- **Pemeriksaan izin dilakukan dua kali**: saat halaman dibuka dan saat data diminta. Ini mencegah orang membuka pintu belakang secara langsung.

---

## 4. Peta Modul

Sistem terdiri dari **8 modul**. Setiap modul punya satu tanggung jawab utama.

| # | Modul | Tanggung jawab | Bisa diakses | Data yang disentuh |
|---|---|---|---|---|
| 1 | **Autentikasi & Sesi** | Memastikan hanya orang berhak yang masuk | Semua pengelola | AdminUser |
| 2 | **Katalog** | Menampilkan dan mengelola produk | Publik (baca), Admin (tulis) | Product |
| 3 | **Pesanan** | Membuat dan merawat pesanan | Publik (buat/baca), Admin (kelola) | Booking, BookingItem |
| 4 | **Pembayaran** | Membuat QRIS dan mencatat verifikasi | Publik (lihat), Admin (verifikasi) | Payment, PaymentWebhookEvent |
| 5 | **Tiket** | Menerbitkan tiket dan PDF | Admin (lihat), Publik (unduh) | Ticket |
| 6 | **Check-in** | Memvalidasi kunjungan | Petugas, Admin | CheckIn, Ticket |
| 7 | **Finance** | Merangkum uang masuk dan penjualan | Admin | Booking, Payment, Ticket |
| 8 | **Audit** | Mencatat jejak aktivitas penting | Admin | AuditLog |

### 4.1 Ketergantungan antar modul

```mermaid
flowchart TD
    Auth[1. Autentikasi] --> Katalog[2. Katalog]
    Katalog --> Pesanan[3. Pesanan]
    Pesanan --> Bayar[4. Pembayaran]
    Bayar --> Tiket[5. Tiket]
    Tiket --> Checkin[6. Check-in]
    Bayar --> Finance[7. Finance]
    Tiket --> Finance
    Auth --> Audit[8. Audit]
    Pesanan --> Audit
    Bayar --> Audit
    Checkin --> Audit
```

**Arti:** pesanan tidak bisa ada tanpa produk; tiket tidak bisa ada tanpa pembayaran lunas; finance membaca hasil pembayaran dan tiket; audit mengamati semuanya.

### 4.2 Modul yang belum ada

| Modul | Status | Catatan |
|---|---|---|
| Refund / pengembalian dana | ❌ Belum | Status `REFUNDED` sudah disiapkan, alur belum |
| Notifikasi (WhatsApp/email) | ❌ Belum | Tiket hanya diakses lewat tautan |
| Akun pelanggan | ❌ Belum | Sengaja dihindari agar tanpa registrasi |
| Kuota harian | ❌ Belum | Belum ada pembatas kapasitas per tanggal |
| Webhook pembayaran | ⚠️ Setengah | Tempat penampung data sudah ada, pintu masuknya belum |

---

## 5. Alur Data Utama

### 5.1 Perjalanan satu pesanan

```mermaid
sequenceDiagram
    autonumber
    actor P as Pengunjung
    participant W as Permukaan (web)
    participant O as Otak ticketing
    participant G as Gudang data
    actor A as Admin

    P->>W: Pilih produk, isi data, tentukan tanggal
    W->>O: Kirim permintaan pesanan
    O->>G: Ambil harga & produk terbaru
    O->>O: Hitung total dari harga server
    O->>G: Simpan pesanan + salinan harga
    O->>O: Buat QRIS sesuai total
    O-->>W: Tautan rahasia + kode QRIS
    W-->>P: Tampilkan halaman pesanan
    P->>P: Bayar QRIS di aplikasi bank/e-wallet
    A->>G: Cocokkan mutasi bank
    A->>O: Verifikasi (nominal + referensi bank)
    O->>G: Tandai lunas + terbitkan tiket
    O-->>P: Tiket digital tersedia di tautan yang sama
    P->>W: Unduh PDF / tunjukkan QR
```

### 5.2 Perjalanan saat datang

```mermaid
flowchart TD
    A[Pengunjung datang] --> B[Tunjukkan QR tiket]
    B --> C[Petugas memindai]
    C --> D{Token dikenal?}
    D -->|Tidak| X[Tolak: tiket tidak ditemukan]
    D -->|Ya| E{Pesanan lunas?}
    E -->|Tidak| X2[Tolak: belum lunas]
    E -->|Ya| F{Sudah dipakai?}
    F -->|Ya| X3[Tolak: sudah dipakai]
    F -->|Tidak| G{Tanggal sesuai?}
    G -->|Tidak| X4[Tolak: bukan tanggal kunjungan]
    G -->|Ya| H[Catat kunjungan]
    H --> I[Tampilkan nama & produk]
```

### 5.3 Perjalanan uang ke laporan

1. Pembayaran diverifikasi → tercatat waktu lunas.
2. Tiket terbit → tercatat jumlah tiket.
3. Finance membaca pesanan **lunas** dalam periode → menghitung pendapatan.
4. Rincian produk dihitung dari salinan nama & harga saat pesanan dibuat.
5. Ekspor mengubah ringkasan itu menjadi berkas XLSX/CSV.

---

## 6. Rancangan Data

Sistem menyimpan **9 jenis catatan**. Bayangkan semuanya sebagai buku besar dengan kolom dan keterkaitan.

### 6.1 Daftar entitas

| # | Entitas | Analogi | Isi penting |
|---|---|---|---|
| 1 | **AdminUser** | Daftar pegawai | Nama, email, kata sandi terenkripsi, peran (admin/petugas), status aktif |
| 2 | **Product** | Katalog barang | Nama, alamat URL, jenis (tiket/paket), deskripsi, harga, ketentuan, aktif/tidak |
| 3 | **Booking** | Kuitansi pesanan | Nomor pesanan, data pemesan, tanggal kunjungan, total, status, batas bayar, token rahasia |
| 4 | **BookingItem** | Baris di kuitansi | Salinan nama, jenis, dan harga produk saat dipesan, jumlah, subtotal |
| 5 | **Payment** | Catatan pembayaran | Nominal, status, kode QRIS, batas waktu, siapa yang memverifikasi, catatan |
| 6 | **PaymentWebhookEvent** | Kotak surat bank | Pesan masuk dari penyedia pembayaran (belum dipakai) |
| 7 | **Ticket** | Lembar tiket | Nomor tiket, token QR, status, tanggal kunjungan, urutan |
| 8 | **CheckIn** | Buku tamu | Tiket mana, kapan masuk, siapa petugasnya |
| 9 | **AuditLog** | Buku catatan harian | Siapa, melakukan apa, pada data apa, kapan |

### 6.2 Hubungan antar catatan

```mermaid
erDiagram
    AdminUser ||--o{ Payment : "memverifikasi"
    AdminUser ||--o{ CheckIn : "menjaga pintu"
    AdminUser ||--o{ AuditLog : "menghasilkan"

    Product ||--o{ BookingItem : "dipesan sebagai"

    Booking ||--|{ BookingItem : "berisi"
    Booking ||--o{ Payment : "dibayar lewat"
    Booking ||--o{ Ticket : "menerbitkan"

    BookingItem ||--o{ Ticket : "menjadi"

    Payment ||--o{ PaymentWebhookEvent : "menerima kabar"

    Ticket ||--o| CheckIn : "dipakai sekali"
```

### 6.3 Aturan data yang dijaga

| Aturan | Arti sederhana |
|---|---|
| Nomor pesanan unik | Tidak ada dua pesanan dengan nomor sama |
| Nomor tiket unik | Tidak ada dua tiket dengan nomor sama |
| Token QR unik | Satu token hanya untuk satu tiket |
| Token akses pesanan unik | Satu tautan rahasia hanya untuk satu pesanan |
| Referensi bank unik | Satu bukti transfer tidak bisa dipakai dua kali |
| Satu tiket satu check-in | Buku tamu tidak bisa mencatat tiket yang sama dua kali |
| Urutan tiket unik per baris pesanan | Tidak ada dua tiket bernomor urut sama dalam satu baris |
| Produk tidak boleh dihapus jika sudah dipesan | Katalog lama tetap utuh untuk arsip |

### 6.4 Istilah manusia vs nama di sistem

| Istilah manusia | Nama di sistem |
|---|---|
| Pegawai / pengelola | `AdminUser` |
| Katalog / produk | `Product` |
| Pesanan / kuitansi | `Booking` |
| Baris pesanan | `BookingItem` |
| Pembayaran | `Payment` |
| Kabar dari bank | `PaymentWebhookEvent` |
| Tiket digital | `Ticket` |
| Buku tamu | `CheckIn` |
| Buku catatan harian | `AuditLog` |

---

## 7. Peta Halaman dan Rute

### 7.1 Halaman publik (tanpa masuk)

| Alamat | Halaman | Tujuan |
|---|---|---|
| `/` | Beranda | Memperkenalkan layanan dan menampilkan produk populer |
| `/tickets` | Daftar tiket & paket | Melihat semua produk aktif |
| `/tickets/[slug]` | Detail produk | Melihat rincian dan memesan |
| `/booking/[token]` | Halaman pesanan | Melihat status, QRIS, tiket, dan unduhan |
| `/signin` | Masuk pengelola | Pintu masuk admin/petugas |

### 7.2 Halaman pengelola (perlu masuk)

| Alamat | Halaman | Bisa diakses |
|---|---|---|
| `/admin` | Dashboard | Petugas, Admin |
| `/admin/products` | Kelola produk | Petugas (lihat), Admin (ubah) |
| `/admin/bookings` | Daftar & detail pesanan | Petugas, Admin |
| `/admin/tickets` | Daftar tiket | Petugas, Admin |
| `/admin/check-in` | Pemindai & riwayat kunjungan | Petugas, Admin |
| `/admin/finance` | Laporan keuangan | **Admin saja** |
| `/admin/audit` | Jejak aktivitas | **Admin saja** |

### 7.3 Pintu data (API)

Ada **26 pintu data**. Pola alamatnya mencerminkan modul:

| Kelompok | Contoh alamat | Fungsi |
|---|---|---|
| Publik | `/api/products`, `/api/bookings` | Katalog dan pembuatan pesanan |
| Pesanan tamu | `/api/bookings/[token]` | Buka, segarkan, unduh PDF |
| Check-in | `/api/check-in` | Validasi tiket |
| Masuk/keluar | `/api/auth/login`, `/api/auth/logout`, `/api/auth/session` | Sesi pengelola |
| Admin produk | `/api/admin/products`, `/api/admin/products/[id]` | Kelola katalog |
| Admin pesanan | `/api/admin/bookings`, `.../[id]/verify`, `.../[id]/extend`, `.../[id]/cancel` | Verifikasi, perpanjang, batalkan |
| Admin tiket & check-in | `/api/admin/tickets`, `/api/admin/check-ins` | Daftar dan riwayat |
| Admin finance | `/api/admin/finance/overview`, `/series`, `/products`, `/transactions`, `/export` | Laporan |
| Admin audit | `/api/admin/audit` | Jejak aktivitas |

**Aturan pintu data:** setiap pintu memeriksa identitas dan peran sebelum menjawab. Pintu yang salah alamat tetap tertutup.

---

## 8. Aturan Sistem yang Tidak Boleh Dilanggar

Bagian ini adalah **janji sistem**. Melanggarnya berarti merusak kepercayaan dan keuangan.

### 8.1 Uang

| # | Aturan | Alasan |
|---|---|---|
| U1 | Harga selalu diambil dari katalog di server | Browser bisa dimanipulasi |
| U2 | Nominal QRIS dikunci dari total pesanan | Mencegah pembayaran kurang |
| U3 | Verifikasi hanya jika nominal **sama persis** | Mencegah pembayaran sebagian dianggap lunas |
| U4 | Satu referensi bank hanya untuk satu pembayaran | Mencegah bukti transfer dipakai berulang |
| U5 | Status lunas hanya dari verifikasi admin yang sah | QR/tanda terima bukan bukti dana masuk |
| U6 | Salinan harga disimpan saat pesanan dibuat | Riwayat tidak berubah saat harga katalog naik |

### 8.2 Tiket

| # | Aturan | Alasan |
|---|---|---|
| T1 | Tiket hanya terbit setelah pesanan **lunas** | Tiket adalah bukti bayar |
| T2 | Jumlah tiket = jumlah yang dibeli | Mencegah tiket lebih/kurang |
| T3 | Penerbitan bersifat idempoten | Verifikasi ganda tidak menggandakan tiket |
| T4 | Token QR disimpan dalam bentuk samaran (hash) | Bocornya data tidak langsung memberi tiket palsu |
| T5 | QR tidak memuat data pribadi | Melindungi privasi pengunjung |
| T6 | Mengunduh PDF tidak membuat tiket baru | Unduhan bukan penerbitan |

### 8.3 Kunjungan

| # | Aturan | Alasan |
|---|---|---|
| K1 | Check-in hanya untuk pesanan lunas | Mencegah masuk tanpa bayar |
| K2 | Check-in hanya pada tanggal kunjungan (zona Asia/Jakarta) | Mencegah tiket dipakai di hari lain |
| K3 | Satu tiket hanya tercatat sekali | Mencegah masuk ganda |
| K4 | Dua pemindaian bersamaan: satu berhasil, satu ditolak | Menjaga keadilan di pintu masuk |
| K5 | Tiket batal atau sudah dipakai selalu ditolak | Kejelasan status |

### 8.4 Pesanan dan akses

| # | Aturan | Alasan |
|---|---|---|
| P1 | Tautan rahasia adalah kunci pesanan | Tanpa akun, ini satu-satunya pengaman |
| P2 | Nomor pesanan saja tidak cukup membuka halaman | Mencegah orang lain mengintip |
| P3 | Pesanan kedaluwarsa tidak bisa diverifikasi sebelum diperpanjang | Mencegah kebingungan status |
| P4 | Pesanan batal tidak bisa dihidupkan kembali | Riwayat harus jujur |
| P5 | Satu pesanan hanya satu jenis produk | Batasan MVP |
| P6 | Area finance dan audit hanya untuk admin | Pemisahan tugas |

### 8.5 Jejak dan keamanan

| # | Aturan | Alasan |
|---|---|---|
| A1 | Aksi penting dicatat di audit | Bisa ditelusuri bila ada masalah |
| A2 | Kata sandi disimpan dalam bentuk terenkripsi | Tidak bisa dibaca siapa pun |
| A3 | Kuki sesi tidak bisa dibaca JavaScript | Mengurangi risiko pencurian sesi |
| A4 | Permintaan berulang dibatasi | Mencegah penyalahgunaan |
| A5 | Pesan kesalahan tidak membocorkan detail internal | Keamanan informasi |

---

## 9. Integrasi dan Ketergantungan

### 9.1 Yang sudah tersambung

| Integrasi | Fungsi | Sifat ketergantungan |
|---|---|---|
| **Database MySQL/MariaDB** | Menyimpan semua catatan | **Wajib** — tanpa ini sistem tidak hidup |
| **Pustaka QRIS** | Mengubah QRIS statis menjadi QRIS bernominal | **Wajib untuk pembayaran QR** |
| **Pembuat PDF** | Mengubah data tiket menjadi berkas PDF | Penting, tidak memblokir status |
| **Penyimpanan kuki** | Mengingat sesi pengelola | Wajib untuk area admin |
| **Jam Asia/Jakarta** | Menentukan tanggal kunjungan dan kedaluwarsa | Wajib untuk keadilan tanggal |

### 9.2 Yang belum tersambung

| Integrasi | Dampak saat ini | Rencana |
|---|---|---|
| Penyedia pembayaran otomatis | Verifikasi manual oleh admin | Bisa ditambah lewat pintu webhook |
| WhatsApp/email | Pengunjung harus menyimpan tautan sendiri | Bisa ditambah sebagai pengirim tiket |
| Akun pelanggan | Tidak ada riwayat pembelian | Sengaja ditunda |
| Penyimpanan rate limit terpusat | Batas hanya berlaku per server | Perlu bila server lebih dari satu |
| Pemantauan kesalahan | Hanya catatan di konsol | Perlu untuk produksi |

### 9.3 Ketergantungan yang mudah dilupakan

- **Zona waktu**: semua perbandingan tanggal memakai Asia/Jakarta, bukan waktu server.
- **Mata uang**: rupiah, bilangan bulat, tanpa desimal.
- **Nomor pesanan & tiket** mengandung tanggal, sehingga jam sistem harus benar.
- **QRIS statis merchant** harus diisi di pengaturan lingkungan. Bila kosong, pesanan tetap dibuat tetapi pembayaran manual.

---

## 10. Batasan Non-Fungsional

### 10.1 Keamanan

| Aspek | Ketentuan |
|---|---|
| Kata sandi | Disimpan terenkripsi, tidak pernah ditampilkan kembali |
| Sesi | Kuki terlindungi, berlaku 8 jam / 7 hari |
| Peran | Diperiksa di halaman dan di pintu data |
| Token | Acak, panjang, disimpan dalam bentuk samaran |
| Data pribadi | Hanya nama, kontak, email opsional; tidak masuk QR |
| Audit | Mencatat aktor, aksi, data, waktu, alamat jaringan |
| Pembatasan | Permintaan berulang dibatasi per alamat jaringan |

### 10.2 Kinerja

| Aspek | Ketentuan |
|---|---|
| Daftar panjang | Selalu berhalaman |
| Pencarian | Berdasarkan nomor, nama, atau kontak |
| Indeks data | Disiapkan untuk status, tanggal, dan relasi yang sering dicari |
| Laporan | Dihitung dari pesanan lunas dalam periode, bukan seluruh riwayat |
| Ekspor | Dibatasi periode agar tidak membebani |

### 10.3 Keandalan

| Aspek | Ketentuan |
|---|---|
| Penerbitan tiket | Dalam satu transaksi; gagal berarti tidak ada perubahan setengah jadi |
| Kedaluwarsa | Diperiksa saat sistem dipakai (bukan penjadwal terpisah) |
| Unduhan PDF | Gagal unduh tidak mengubah status apa pun |
| Kesalahan | Dikembalikan sebagai pesan ramah, bukan jejak teknis |

### 10.4 Aksesibilitas dan bahasa

- Bahasa antarmuka: Indonesia.
- Kontras, fokus, dan ukuran target mengikuti `UI-STYLE-GUIDE.md`.
- Status selalu disertai teks, tidak hanya warna.
- Format uang `Rp50.000`, tanggal `11 November 2026`, waktu `14.30 WIB`.

### 10.5 Kapasitas

| Parameter | Nilai bawaan | Dapat diubah |
|---|---|---|
| Masa bayar | 15 menit | Ya |
| Maksimal tiket per pesanan | 10 | Ya |
| Jarak maksimal tanggal kunjungan | 90 hari | Ya |
| Batas sesi | 8 jam / 7 hari | Tidak tanpa ubah kode |

---

## 11. Keputusan Rancangan dan Alasannya

| Keputusan | Alasan | Konsekuensi |
|---|---|---|
| **Tanpa akun pelanggan**, pakai tautan rahasia | Menghilangkan hambatan registrasi; cocok untuk wisata sekali datang | Pengunjung harus menyimpan tautan; tidak ada riwayat pembelian |
| **Verifikasi pembayaran manual** | Belum ada kerja sama penyedia pembayaran; lebih aman daripada menganggap lunas otomatis | Admin harus rajin mencocokkan mutasi bank |
| **QRIS dinamis dari QRIS statis** | Memakai merchant yang sudah ada tanpa integrasi baru | Nominal harus divalidasi ketat |
| **Salinan harga saat pesanan** | Laporan dan kuitansi lama tetap benar | Perubahan harga tidak berlaku surut |
| **Token disimpan sebagai hash** | Bila data bocor, token tidak bisa langsung dipakai | Token asli hanya muncul sekali saat dibuat |
| **Satu produk per pesanan** | Menyederhanakan MVP dan validasi | Belum bisa keranjang belanja |
| **Kedaluwarsa diperiksa saat dipakai** | Tidak perlu penjadwal terpisah | Status bisa telat berubah bila sistem lama tidak diakses |
| **Rate limit di memori** | Cukup untuk satu server | Tidak akurat bila server lebih dari satu |
| **Pemisahan admin/petugas** | Prinsip tugas yang terpisah | Petugas tidak bisa menutup celah keuangan |
| **Audit menyeluruh** | Operasional uang butuh jejak | Menambah sedikit beban penyimpanan |

### 11.1 Yang sengaja **tidak** dilakukan

- Tidak menyimpan data kartu atau kredensial bank.
- Tidak menganggap notifikasi QRIS sebagai bukti lunas.
- Tidak menghapus produk yang sudah pernah dipesan.
- Tidak mengizinkan pembatalan pesanan yang sudah lunas lewat menu biasa.
- Tidak menampilkan data pribadi di dalam kode QR.

---

## 12. Yang Belum Ada dan Rencana

### 12.1 Kesenjangan yang diketahui

| # | Kesenjangan | Dampak | Prioritas |
|---|---|---|---|
| 1 | Verifikasi pembayaran masih manual | Beban admin, risiko human error | Tinggi |
| 2 | Belum ada webhook pembayaran | Tidak bisa otomatis | Tinggi |
| 3 | Belum ada refund | Pengembalian dana tidak tercatat rapi | Sedang |
| 4 | Belum ada pengiriman tiket via WhatsApp/email | Pengunjung bisa kehilangan tautan | Sedang |
| 5 | Filter kategori finance belum konsisten | Angka ringkasan bisa menyesatkan | Sedang |
| 6 | Aturan Paket Rombongan (min. 20) bentrok dengan batas maksimal 10 | Pesanan rombongan tidak bisa dibuat | Sedang |
| 7 | Belum ada kuota harian | Risiko kelebihan pengunjung | Sedang |
| 8 | Label urutan pada PDF tiket tunggal perlu diperbaiki | Membingungkan pengunjung | Rendah |
| 9 | Rate limit hanya di memori | Tidak akurat di banyak server | Rendah |
| 10 | Belum ada tes otomatis alur kritis | Regresi tidak terdeteksi | Tinggi |
| 11 | `.env.example` belum ikut tersimpan | Orang baru sulit menyiapkan lingkungan | Rendah |
| 12 | Belum ada pemantauan kesalahan produksi | Masalah sulit diketahui lebih awal | Sedang |
