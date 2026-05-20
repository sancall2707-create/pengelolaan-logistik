# BAB IV
# HASIL DAN PEMBAHASAN

## 4.1 Hasil Penelitian

Berdasarkan analisa dan perancangan yang telah dilakukan pada bab sebelumnya, maka dihasilkan sebuah Aplikasi Pengelolaan Logistik Proyek Konstruksi Pada PT Bumi Karsa Berbasis Web. Aplikasi ini dibangun menggunakan framework Laravel versi 13 dengan bahasa pemrograman PHP 8.3, database MySQL, serta library pendukung seperti Barryvdh DomPDF untuk pembuatan laporan PDF dan Chart.js untuk visualisasi data pada dashboard.

Aplikasi ini memiliki dua level pengguna (role) yaitu:
1. **Admin** – Memiliki akses penuh untuk mengelola data master (barang dan karyawan), mencatat transaksi stok masuk dan keluar, serta menerbitkan invoice.
2. **Manager** – Memiliki akses untuk melihat dashboard, menyetujui atau menolak invoice yang telah diterbitkan, serta melihat laporan.

## 4.2 Implementasi Sistem

### 4.2.1 Implementasi Database

Database yang digunakan dalam aplikasi ini terdiri dari 8 (delapan) tabel utama, yaitu:

1. **tbPengguna** – Menyimpan data pengguna sistem (ID Pengguna, Nama, Password, Role)
2. **tbKaryawan** – Menyimpan data karyawan proyek (No. Karyawan, Nama, Jabatan)
3. **tbBarang** – Menyimpan data material/barang logistik (ID Barang, Nama, Satuan, Kategori, Jumlah Stok, Harga Satuan)
4. **tbStokMinimum** – Menyimpan batas minimum stok untuk setiap barang
5. **tbBarangMasuk** – Menyimpan header transaksi stok masuk (ID Stok Masuk, Tanggal, No. Karyawan, Keterangan)
6. **tbDetailBarangMasuk** – Menyimpan detail item pada setiap transaksi stok masuk (ID Barang, Jumlah, Harga Satuan)
7. **tbBarangKeluar** – Menyimpan header transaksi stok keluar (No. Faktur, Tanggal, No. Karyawan, File Memo)
8. **tbDetailBarangKeluar** – Menyimpan detail item pada setiap transaksi stok keluar
9. **tbInvoice** – Menyimpan data invoice yang dihasilkan otomatis dari transaksi stok keluar (No. Invoice, Status, Catatan Manager)

### 4.2.2 Implementasi Antarmuka (Interface)

Berikut adalah tampilan antarmuka dari aplikasi yang telah dibangun:

#### 4.2.2.1 Halaman Landing Page (Beranda)

Halaman landing page merupakan halaman utama yang pertama kali ditampilkan ketika pengguna mengakses website. Halaman ini menampilkan informasi tentang PT Bumi Karsa, fitur-fitur sistem, jenis proyek yang ditangani, serta tombol navigasi untuk masuk ke sistem. Halaman ini bersifat publik dan dapat diakses tanpa login.

Halaman landing page terdiri dari beberapa bagian:
- **Navbar** – Menampilkan logo PT Bumi Karsa dan menu navigasi (Tentang, Fitur Sistem, Proyek, Kontak, Masuk Sistem)
- **Hero Section** – Menampilkan judul sistem, deskripsi singkat, tombol aksi, dan statistik ringkas
- **Tentang** – Informasi profil PT Bumi Karsa dan sejarah perusahaan
- **Fitur Sistem** – Menampilkan 6 fitur unggulan aplikasi
- **Proyek** – Jenis-jenis proyek yang ditangani PT Bumi Karsa
- **Footer** – Informasi pengembang dan hak cipta

#### 4.2.2.2 Halaman Login

Halaman login digunakan untuk proses autentikasi pengguna sebelum mengakses sistem. Pengguna harus memasukkan ID Pengguna dan Password yang valid. Sistem akan memvalidasi kredensial dan mengarahkan pengguna ke halaman dashboard sesuai dengan role yang dimiliki.

Fitur pada halaman login:
- Input ID Pengguna dengan ikon user
- Input Password dengan fitur show/hide password
- Validasi form dengan pesan error yang informatif
- Tombol "Masuk ke Sistem"
- Link kembali ke halaman beranda

#### 4.2.2.3 Halaman Dashboard

Halaman dashboard merupakan halaman utama setelah pengguna berhasil login. Dashboard menampilkan ringkasan informasi logistik secara real-time dalam bentuk visual yang mudah dipahami.

Komponen pada halaman dashboard:
- **KPI Cards** – Menampilkan 4 kartu informasi utama:
  - Total Jenis Barang dan total stok keseluruhan
  - Total Stok Masuk bulan ini
  - Total Stok Keluar bulan ini
  - Jumlah item stok kritis dan invoice menunggu persetujuan
- **Grafik Tren 30 Hari** – Grafik garis (line chart) yang menampilkan perbandingan stok masuk dan keluar selama 30 hari terakhir menggunakan Chart.js
- **Status Invoice** – Grafik donat (doughnut chart) yang menampilkan distribusi status invoice (Draft, Diterbitkan, Disetujui)
- **Top 5 Barang Paling Banyak Digunakan** – Grafik batang horizontal (bar chart) yang menampilkan 5 material dengan pengeluaran terbanyak
- **Distribusi per Karyawan** – Grafik pie yang menampilkan distribusi transaksi per karyawan
- **Stok Kritis** – Daftar barang yang stoknya mendekati atau di bawah batas minimum dengan indikator visual

#### 4.2.2.4 Halaman Data Karyawan

Halaman data karyawan digunakan untuk mengelola data karyawan proyek PT Bumi Karsa. Halaman ini hanya dapat diakses oleh pengguna dengan role Admin.

Fitur pada halaman data karyawan:
- Tabel daftar karyawan dengan kolom: No, No. Karyawan, Nama Karyawan, Jabatan, Tanggal Terdaftar, dan Aksi
- Fitur pencarian berdasarkan nama atau nomor karyawan
- Tombol "Tambah Karyawan" untuk menambah data baru
- Tombol Edit dan Hapus pada setiap baris data
- Pagination untuk navigasi data yang banyak
- Konfirmasi sebelum menghapus data

#### 4.2.2.5 Halaman Data Barang

Halaman data barang digunakan untuk mengelola data material logistik proyek konstruksi. Halaman ini menampilkan seluruh data barang beserta status stoknya.

Fitur pada halaman data barang:
- Tabel daftar barang dengan kolom: No, Kode, Nama Material, Kategori, Satuan, Harga Satuan, Stok, Min. Stok, Status, dan Aksi
- Fitur pencarian berdasarkan nama atau kode barang
- Filter berdasarkan kategori barang
- Indikator status stok berwarna:
  - **Hijau (Normal)** – Stok di atas batas minimum
  - **Kuning (Kritis)** – Stok mendekati atau sama dengan batas minimum
  - **Merah (Habis)** – Stok bernilai 0
- Baris data dengan background merah muda untuk barang berstatus kritis
- Form tambah barang dengan field: ID Barang, Nama Barang, Satuan, Kategori, Jumlah Stok Awal, Stok Minimum, dan Harga Satuan
- Form edit barang untuk mengubah data yang sudah ada

Sistem mengelola 19 jenis material konstruksi yang terbagi dalam 7 kategori:
1. Besi & Baja (Besi Beton D10, D12, D16, Besi Hollow)
2. Bahan Bangunan (Semen, Pasir, Kerikil, Bata Merah, Batako)
3. Kayu & Material (Kayu Meranti, Triplek)
4. Cat & Finishing (Cat Eksterior, Cat Interior)
5. Pipa & Sanitasi (Pipa PVC 4 Inch, Pipa PVC 3/4 Inch)
6. Elektrikal (Kabel NYM, Kabel NYY)
7. Keramik & Granit (Keramik 60x60, Keramik Dinding 30x60)

#### 4.2.2.6 Halaman Pencatatan Stok Masuk

Halaman pencatatan stok masuk digunakan untuk mencatat setiap transaksi penerimaan material ke gudang proyek.

Fitur pada halaman stok masuk:
- **Halaman Index** – Menampilkan riwayat seluruh transaksi stok masuk dengan informasi: ID Stok Masuk, Tanggal, Karyawan, Jumlah Item, Total Qty, Total Nilai, Dicatat Oleh, dan Aksi
- Filter berdasarkan rentang tanggal dan pencarian
- **Halaman Input** – Form pencatatan stok masuk baru dengan:
  - ID Stok Masuk yang di-generate otomatis (format: SM-YYYYMMDD-XXX)
  - Input tanggal masuk
  - Dropdown pilih karyawan penerima
  - Input keterangan (opsional)
  - Detail barang masuk (dinamis, dapat menambah banyak baris):
    - Dropdown pilih material
    - Input jumlah
    - Input harga satuan (otomatis terisi dari data barang)
  - Tombol "Tambah Barang" untuk menambah baris detail
  - Tombol "Simpan Stok Masuk"
- Stok barang otomatis bertambah setelah transaksi disimpan
- Fitur edit dan hapus transaksi (stok akan di-rollback otomatis)

#### 4.2.2.7 Halaman Pencatatan Stok Keluar

Halaman pencatatan stok keluar digunakan untuk mencatat setiap transaksi pengeluaran material dari gudang ke lapangan proyek.

Fitur pada halaman stok keluar:
- **Halaman Index** – Menampilkan riwayat seluruh transaksi stok keluar dengan informasi: No. Faktur, Tanggal, Karyawan Penerima, Total Qty, Total Nilai, Memo, Status Invoice, dan Aksi
- Filter berdasarkan rentang tanggal dan pencarian
- **Halaman Input** – Form pencatatan stok keluar baru dengan:
  - No. Faktur yang di-generate otomatis (format: FK-YYYYMMDD-XXX)
  - Input tanggal keluar
  - Dropdown pilih karyawan penerima
  - Upload file memo/surat permintaan (PDF, JPG, PNG – maks. 2 MB)
  - Input keterangan (opsional)
  - Detail barang keluar (dinamis):
    - Dropdown pilih material (menampilkan stok tersedia)
    - Input jumlah (dibatasi sesuai stok tersedia)
    - Input harga satuan (otomatis terisi)
  - Informasi bahwa invoice draft akan dibuat otomatis
- Validasi stok: sistem akan menolak jika jumlah keluar melebihi stok tersedia
- Stok barang otomatis berkurang setelah transaksi disimpan
- Invoice draft otomatis dibuat untuk setiap transaksi stok keluar
- Data tidak dapat diedit/dihapus jika invoice sudah diterbitkan atau disetujui

#### 4.2.2.8 Halaman Manajemen Invoice

Halaman invoice digunakan untuk mengelola dokumen invoice yang dihasilkan secara otomatis dari setiap transaksi stok keluar. Invoice memiliki alur persetujuan (approval workflow).

Alur status invoice:
1. **Draft** – Invoice baru dibuat otomatis saat transaksi stok keluar disimpan
2. **Diterbitkan** – Admin menerbitkan invoice draft untuk diajukan ke manager
3. **Disetujui** – Manager menyetujui invoice yang telah diterbitkan
4. **Ditolak** – Manager menolak invoice dengan catatan alasan penolakan

Fitur pada halaman invoice:
- Tabel daftar invoice dengan kolom: No. Invoice, No. Faktur, Tanggal, Karyawan Penerima, Total Nilai, Status, Diterbitkan Oleh, dan Aksi
- Filter berdasarkan status, rentang tanggal, dan pencarian
- Badge berwarna untuk setiap status (Abu-abu: Draft, Biru: Diterbitkan, Hijau: Disetujui, Merah: Ditolak)
- **Halaman Detail Invoice** – Menampilkan informasi lengkap invoice:
  - Header dengan logo dan identitas PT Bumi Karsa
  - Informasi karyawan penerima dan detail transaksi
  - Tabel detail barang (Kode, Nama Material, Satuan, Jumlah, Harga Satuan, Subtotal)
  - Total nilai pengeluaran
  - Catatan manager (jika ada)
- **Download PDF** – Invoice dapat diunduh dalam format PDF dengan layout profesional yang siap cetak, dilengkapi area tanda tangan
- **Modal Approval** – Manager dapat menyetujui/menolak invoice dengan menambahkan catatan
- Notifikasi badge pada sidebar menampilkan jumlah invoice yang menunggu persetujuan

#### 4.2.2.9 Halaman Laporan

Halaman laporan menyediakan tiga jenis laporan yang dapat dilihat secara online maupun diunduh dalam format PDF.

**a. Laporan Stok Masuk**
- Menampilkan seluruh transaksi penerimaan material berdasarkan rentang tanggal yang dipilih
- Informasi yang ditampilkan: ID Stok Masuk, Tanggal, Karyawan, Detail Material, Total Qty, Total Nilai
- Terdapat baris total di bagian bawah tabel
- Dapat diunduh dalam format PDF (orientasi landscape)

**b. Laporan Stok Keluar**
- Menampilkan seluruh transaksi pengeluaran material berdasarkan rentang tanggal yang dipilih
- Informasi yang ditampilkan: No. Faktur, Tanggal, Karyawan Penerima, Detail Material, Total Qty, Total Nilai
- Terdapat baris total di bagian bawah tabel
- Dapat diunduh dalam format PDF (orientasi landscape)

**c. Rekap Bulanan**
- Menampilkan rekap stok per bulan untuk seluruh material
- Informasi yang ditampilkan: Kode Barang, Nama Material, Satuan, Stok Awal, Masuk, Keluar, Stok Akhir
- Filter berdasarkan bulan (format: YYYY-MM)
- Terdapat baris total di bagian bawah tabel
- Indikator warna hijau untuk stok masuk dan merah untuk stok keluar
- Dapat diunduh dalam format PDF (orientasi portrait)

### 4.2.3 Implementasi Layout dan Navigasi

Aplikasi menggunakan layout sidebar dengan komponen-komponen berikut:
- **Sidebar** – Panel navigasi di sisi kiri yang menampilkan:
  - Logo dan nama perusahaan
  - Informasi pengguna yang sedang login (nama dan role)
  - Menu navigasi yang dikelompokkan berdasarkan kategori:
    - Utama: Dashboard
    - Master Data: Data Karyawan, Data Barang (hanya Admin)
    - Transaksi: Stok Masuk, Stok Keluar (hanya Admin)
    - Invoice & Laporan: Invoice, Laporan (Admin dan Manager)
  - Tombol Logout
- **Topbar** – Panel atas yang menampilkan judul halaman, breadcrumb, dan tanggal hari ini
- **Flash Message** – Notifikasi sukses/error yang muncul setelah aksi berhasil/gagal, otomatis hilang setelah 5 detik
- **Responsive Design** – Layout menyesuaikan ukuran layar dengan sidebar yang dapat di-toggle pada perangkat mobile

## 4.3 Pembahasan

### 4.3.1 Pengujian Sistem

Pengujian sistem dilakukan menggunakan metode Black Box Testing untuk memastikan setiap fungsi pada aplikasi berjalan sesuai dengan yang diharapkan. Berikut adalah hasil pengujian yang dilakukan:

#### Tabel 4.1 Pengujian Halaman Login

| No | Skenario Pengujian | Test Case | Hasil yang Diharapkan | Hasil Pengujian |
|----|-------------------|-----------|----------------------|-----------------|
| 1 | Login dengan data valid | ID: ADM001, Password: admin123 | Berhasil masuk ke dashboard | Sesuai |
| 2 | Login dengan password salah | ID: ADM001, Password: salah123 | Menampilkan pesan error "ID Pengguna atau Password salah" | Sesuai |
| 3 | Login dengan ID kosong | ID: (kosong), Password: admin123 | Menampilkan pesan "ID Pengguna wajib diisi" | Sesuai |
| 4 | Login sebagai Manager | ID: MGR001, Password: manager123 | Berhasil masuk ke dashboard dengan menu terbatas | Sesuai |

#### Tabel 4.2 Pengujian Data Karyawan

| No | Skenario Pengujian | Test Case | Hasil yang Diharapkan | Hasil Pengujian |
|----|-------------------|-----------|----------------------|-----------------|
| 1 | Tambah karyawan baru | No: KRY006, Nama: Ahmad, Jabatan: Staff | Data tersimpan dan muncul di tabel | Sesuai |
| 2 | Tambah dengan No. duplikat | No: KRY001 (sudah ada) | Menampilkan pesan "No. Karyawan sudah terdaftar" | Sesuai |
| 3 | Edit data karyawan | Ubah nama karyawan | Data berhasil diperbarui | Sesuai |
| 4 | Hapus data karyawan | Klik hapus dengan konfirmasi | Data berhasil dihapus dari tabel | Sesuai |
| 5 | Cari karyawan | Input kata kunci pencarian | Menampilkan data yang sesuai | Sesuai |

#### Tabel 4.3 Pengujian Data Barang

| No | Skenario Pengujian | Test Case | Hasil yang Diharapkan | Hasil Pengujian |
|----|-------------------|-----------|----------------------|-----------------|
| 1 | Tambah barang baru | Input semua field wajib | Data tersimpan dengan status stok sesuai | Sesuai |
| 2 | Tambah dengan ID duplikat | ID: BRG001 (sudah ada) | Menampilkan pesan "ID Barang sudah digunakan" | Sesuai |
| 3 | Edit data barang | Ubah harga satuan | Data berhasil diperbarui | Sesuai |
| 4 | Hapus data barang | Klik hapus dengan konfirmasi | Data berhasil dihapus | Sesuai |
| 5 | Filter kategori | Pilih kategori "Besi & Baja" | Hanya menampilkan barang kategori tersebut | Sesuai |
| 6 | Indikator stok kritis | Stok di bawah minimum | Badge "Kritis" berwarna kuning muncul | Sesuai |

#### Tabel 4.4 Pengujian Stok Masuk

| No | Skenario Pengujian | Test Case | Hasil yang Diharapkan | Hasil Pengujian |
|----|-------------------|-----------|----------------------|-----------------|
| 1 | Input stok masuk | Pilih karyawan, tambah 2 item barang | Transaksi tersimpan, stok bertambah | Sesuai |
| 2 | ID otomatis | Buka halaman input | ID SM-YYYYMMDD-XXX ter-generate otomatis | Sesuai |
| 3 | Harga otomatis | Pilih barang dari dropdown | Harga satuan terisi otomatis | Sesuai |
| 4 | Tambah baris detail | Klik "Tambah Barang" | Baris baru muncul di form | Sesuai |
| 5 | Hapus transaksi | Klik hapus dengan konfirmasi | Transaksi dihapus, stok dikembalikan | Sesuai |
| 6 | Edit transaksi | Ubah jumlah barang | Stok lama di-rollback, stok baru diterapkan | Sesuai |

#### Tabel 4.5 Pengujian Stok Keluar

| No | Skenario Pengujian | Test Case | Hasil yang Diharapkan | Hasil Pengujian |
|----|-------------------|-----------|----------------------|-----------------|
| 1 | Input stok keluar | Pilih karyawan, tambah item | Transaksi tersimpan, stok berkurang, invoice draft dibuat | Sesuai |
| 2 | Stok tidak mencukupi | Input jumlah melebihi stok | Menampilkan pesan error stok tidak mencukupi | Sesuai |
| 3 | Upload memo | Upload file PDF | File tersimpan dan link "Lihat" muncul | Sesuai |
| 4 | No. Faktur otomatis | Buka halaman input | No. FK-YYYYMMDD-XXX ter-generate otomatis | Sesuai |
| 5 | Data terkunci | Invoice sudah diterbitkan | Tombol edit/hapus tidak muncul, tampil "Terkunci" | Sesuai |

#### Tabel 4.6 Pengujian Invoice

| No | Skenario Pengujian | Test Case | Hasil yang Diharapkan | Hasil Pengujian |
|----|-------------------|-----------|----------------------|-----------------|
| 1 | Invoice otomatis | Simpan stok keluar | Invoice draft otomatis terbuat | Sesuai |
| 2 | Terbitkan invoice (Admin) | Klik tombol "Terbitkan" | Status berubah dari Draft ke Diterbitkan | Sesuai |
| 3 | Setujui invoice (Manager) | Login manager, klik "Setujui" | Status berubah ke Disetujui, tanggal tercatat | Sesuai |
| 4 | Tolak invoice (Manager) | Login manager, klik "Tolak" + catatan | Status berubah ke Ditolak, catatan tersimpan | Sesuai |
| 5 | Download PDF | Klik tombol PDF | File PDF terunduh dengan format profesional | Sesuai |
| 6 | Filter status | Pilih status "Diterbitkan" | Hanya menampilkan invoice berstatus tersebut | Sesuai |

#### Tabel 4.7 Pengujian Laporan

| No | Skenario Pengujian | Test Case | Hasil yang Diharapkan | Hasil Pengujian |
|----|-------------------|-----------|----------------------|-----------------|
| 1 | Laporan stok masuk | Pilih rentang tanggal | Menampilkan data sesuai periode | Sesuai |
| 2 | Laporan stok keluar | Pilih rentang tanggal | Menampilkan data sesuai periode | Sesuai |
| 3 | Rekap bulanan | Pilih bulan | Menampilkan stok awal, masuk, keluar, stok akhir | Sesuai |
| 4 | Download PDF stok masuk | Klik "Download PDF" | File PDF terunduh (landscape) | Sesuai |
| 5 | Download PDF rekap | Klik "Download PDF" | File PDF terunduh (portrait) | Sesuai |

#### Tabel 4.8 Pengujian Hak Akses (Role-Based Access)

| No | Skenario Pengujian | Test Case | Hasil yang Diharapkan | Hasil Pengujian |
|----|-------------------|-----------|----------------------|-----------------|
| 1 | Admin akses data karyawan | Login admin, buka menu karyawan | Halaman dapat diakses | Sesuai |
| 2 | Manager akses data karyawan | Login manager, akses URL karyawan | Menampilkan error 403 (Akses tidak diizinkan) | Sesuai |
| 3 | Admin terbitkan invoice | Login admin, klik terbitkan | Invoice berhasil diterbitkan | Sesuai |
| 4 | Manager setujui invoice | Login manager, klik setujui | Invoice berhasil disetujui | Sesuai |
| 5 | Admin setujui invoice | Login admin, akses URL setujui | Menampilkan error 403 | Sesuai |
| 6 | Akses tanpa login | Buka URL dashboard langsung | Redirect ke halaman login | Sesuai |

### 4.3.2 Kelebihan Sistem

Berdasarkan hasil implementasi dan pengujian, aplikasi yang dibangun memiliki beberapa kelebihan sebagai berikut:

1. **Pencatatan Otomatis** – Sistem secara otomatis menghitung dan memperbarui jumlah stok barang setiap kali terjadi transaksi masuk atau keluar, sehingga mengurangi kesalahan perhitungan manual (human error).

2. **Invoice Otomatis dengan Approval Workflow** – Setiap transaksi stok keluar secara otomatis menghasilkan invoice draft yang kemudian dapat diterbitkan oleh admin dan disetujui/ditolak oleh manager, menciptakan alur kerja yang terstruktur dan terdokumentasi.

3. **Notifikasi Stok Kritis** – Sistem memberikan peringatan visual ketika stok material mendekati atau di bawah batas minimum yang telah ditentukan, sehingga manager dapat segera mengambil keputusan untuk pengadaan material.

4. **Dashboard Analisis Visual** – Dashboard menyajikan data dalam bentuk grafik interaktif (line chart, bar chart, pie chart, doughnut chart) yang memudahkan manager dalam memantau kondisi logistik secara keseluruhan.

5. **Laporan PDF** – Sistem dapat menghasilkan laporan dalam format PDF yang siap cetak, meliputi laporan stok masuk, stok keluar, dan rekap bulanan.

6. **Responsive Design** – Tampilan aplikasi menyesuaikan ukuran layar sehingga dapat diakses melalui desktop maupun perangkat mobile.

7. **Keamanan Data** – Sistem menerapkan autentikasi dan otorisasi berbasis role, sehingga setiap pengguna hanya dapat mengakses fitur sesuai dengan hak aksesnya.

8. **Validasi Data** – Setiap input data divalidasi oleh sistem untuk memastikan data yang tersimpan akurat dan konsisten (misalnya: validasi stok mencukupi sebelum transaksi keluar).

### 4.3.3 Spesifikasi Teknis Sistem

Berikut adalah spesifikasi teknis dari aplikasi yang telah dibangun:

#### Tabel 4.9 Spesifikasi Perangkat Lunak

| No | Komponen | Teknologi | Versi |
|----|----------|-----------|-------|
| 1 | Framework Backend | Laravel | 13.x |
| 2 | Bahasa Pemrograman | PHP | 8.3 |
| 3 | Database | MySQL | 8.x |
| 4 | Template Engine | Blade (Laravel) | - |
| 5 | Library PDF | Barryvdh DomPDF | 3.1 |
| 6 | Library Chart | Chart.js | 4.4.0 |
| 7 | Icon Library | Font Awesome | 6.5.0 |
| 8 | Font | Google Fonts (Inter) | - |
| 9 | Code Editor | Visual Studio Code | - |
| 10 | Web Server | Laragon (Apache) | - |

#### Tabel 4.10 Spesifikasi Perangkat Keras (Minimum)

| No | Komponen | Spesifikasi |
|----|----------|-------------|
| 1 | Processor | Intel Core i3 atau setara |
| 2 | RAM | 4 GB |
| 3 | Hard Disk | 256 GB |
| 4 | Monitor | Resolusi 1366 x 768 |
| 5 | Koneksi Internet | Untuk akses online |

---

# BAB V
# KESIMPULAN DAN SARAN

## 5.1 Kesimpulan

Berdasarkan hasil penelitian dan pembahasan yang telah dilakukan dalam merancang dan membangun Aplikasi Pengelolaan Logistik Proyek Konstruksi Pada PT Bumi Karsa Berbasis Web, maka dapat diambil kesimpulan sebagai berikut:

1. Telah berhasil dirancang dan dibangun sebuah aplikasi berbasis web yang dapat mencatat kegiatan transaksi logistik proyek konstruksi, meliputi pencatatan stok barang masuk dan stok barang keluar secara digital. Aplikasi ini menggantikan proses pencatatan manual yang sebelumnya rawan terjadi kesalahan (human error) dan kehilangan dokumen.

2. Aplikasi yang dibangun mampu menghasilkan informasi berupa laporan stok barang, pengeluaran barang, dan pemasukan barang dalam bentuk laporan digital maupun PDF yang dapat dicetak. Laporan tersebut meliputi laporan stok masuk per periode, laporan stok keluar per periode, dan rekap bulanan yang menampilkan stok awal, masuk, keluar, dan stok akhir untuk setiap material.

3. Sistem invoice digital dengan alur persetujuan (approval workflow) dari Admin ke Manager membantu menciptakan proses dokumentasi yang terstruktur dan akuntabel untuk setiap pengeluaran material proyek.

4. Fitur dashboard dengan visualisasi data berupa grafik interaktif memudahkan manager dalam memantau kondisi logistik secara real-time, termasuk tren penggunaan material, distribusi per karyawan, dan peringatan stok kritis.

5. Penerapan sistem role-based access control (Admin dan Manager) memastikan keamanan data dan pembagian tanggung jawab yang jelas dalam pengelolaan logistik proyek.

## 5.2 Saran

Berdasarkan hasil penelitian yang telah dilakukan, penulis memberikan beberapa saran untuk pengembangan sistem di masa yang akan datang:

1. **Penambahan Fitur Notifikasi Real-Time** – Disarankan untuk menambahkan fitur notifikasi push atau email otomatis kepada manager ketika stok material mencapai batas kritis atau ketika ada invoice baru yang perlu disetujui, sehingga respon dapat lebih cepat.

2. **Integrasi dengan Sistem Pengadaan** – Aplikasi dapat dikembangkan lebih lanjut dengan menambahkan modul pengadaan barang (purchase order) yang terintegrasi langsung dengan data stok minimum, sehingga proses pengadaan material dapat dilakukan secara otomatis.

3. **Penambahan Fitur Multi-Proyek** – Saat ini aplikasi hanya mengelola satu proyek. Disarankan untuk mengembangkan fitur multi-proyek agar PT Bumi Karsa dapat mengelola logistik dari beberapa proyek sekaligus dalam satu sistem terpadu.

4. **Penambahan Fitur Barcode/QR Code** – Untuk mempercepat proses pencatatan barang masuk dan keluar, disarankan untuk menambahkan fitur pemindaian barcode atau QR code pada setiap material.

5. **Backup Data Otomatis** – Disarankan untuk menambahkan fitur backup database secara otomatis dan berkala untuk mencegah kehilangan data akibat kerusakan sistem atau bencana.

6. **Penambahan Level Pengguna** – Dapat ditambahkan role baru seperti "Kepala Gudang" atau "Supervisor Lapangan" dengan hak akses yang lebih spesifik sesuai dengan struktur organisasi proyek.

7. **Audit Trail** – Disarankan untuk menambahkan fitur pencatatan log aktivitas (audit trail) yang mencatat setiap perubahan data beserta siapa yang melakukan dan kapan dilakukan, untuk meningkatkan akuntabilitas sistem.

8. **Aplikasi Mobile** – Untuk kemudahan akses di lapangan, disarankan untuk mengembangkan versi mobile application (Android/iOS) yang terintegrasi dengan sistem web ini.

---

## DAFTAR TABEL BAB IV

- Tabel 4.1 Pengujian Halaman Login
- Tabel 4.2 Pengujian Data Karyawan
- Tabel 4.3 Pengujian Data Barang
- Tabel 4.4 Pengujian Stok Masuk
- Tabel 4.5 Pengujian Stok Keluar
- Tabel 4.6 Pengujian Invoice
- Tabel 4.7 Pengujian Laporan
- Tabel 4.8 Pengujian Hak Akses (Role-Based Access)
- Tabel 4.9 Spesifikasi Perangkat Lunak
- Tabel 4.10 Spesifikasi Perangkat Keras (Minimum)

## DAFTAR GAMBAR BAB IV

- Gambar 4.1 Tampilan Halaman Landing Page
- Gambar 4.2 Tampilan Halaman Login
- Gambar 4.3 Tampilan Halaman Dashboard
- Gambar 4.4 Tampilan Halaman Data Karyawan
- Gambar 4.5 Tampilan Form Tambah Karyawan
- Gambar 4.6 Tampilan Halaman Data Barang
- Gambar 4.7 Tampilan Form Tambah Barang
- Gambar 4.8 Tampilan Halaman Stok Masuk
- Gambar 4.9 Tampilan Form Input Stok Masuk
- Gambar 4.10 Tampilan Halaman Stok Keluar
- Gambar 4.11 Tampilan Form Input Stok Keluar
- Gambar 4.12 Tampilan Halaman Manajemen Invoice
- Gambar 4.13 Tampilan Detail Invoice
- Gambar 4.14 Tampilan Invoice PDF
- Gambar 4.15 Tampilan Halaman Laporan
- Gambar 4.16 Tampilan Laporan Stok Masuk
- Gambar 4.17 Tampilan Laporan Rekap Bulanan
