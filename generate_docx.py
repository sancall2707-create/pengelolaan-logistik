from docx import Document
from docx.shared import Pt, Cm, Inches, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml.ns import qn
from docx.oxml import OxmlElement

doc = Document()

# Set default font
style = doc.styles['Normal']
font = style.font
font.name = 'Times New Roman'
font.size = Pt(12)

# Set margins
for section in doc.sections:
    section.top_margin = Cm(4)
    section.bottom_margin = Cm(3)
    section.left_margin = Cm(4)
    section.right_margin = Cm(3)

def add_heading_custom(text, level=1):
    h = doc.add_heading(text, level=level)
    for run in h.runs:
        run.font.name = 'Times New Roman'
        run.font.color.rgb = RGBColor(0, 0, 0)
    return h

def add_paragraph_normal(text, bold=False, spacing_after=Pt(6)):
    p = doc.add_paragraph()
    p.paragraph_format.space_after = spacing_after
    p.paragraph_format.line_spacing = 1.5
    run = p.add_run(text)
    run.font.name = 'Times New Roman'
    run.font.size = Pt(12)
    run.bold = bold
    return p

def add_paragraph_justified(text, first_line_indent=Cm(1.27)):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    p.paragraph_format.space_after = Pt(6)
    p.paragraph_format.line_spacing = 1.5
    if first_line_indent:
        p.paragraph_format.first_line_indent = first_line_indent
    run = p.add_run(text)
    run.font.name = 'Times New Roman'
    run.font.size = Pt(12)
    return p

def add_numbered_item(text, number=None, indent=Cm(1.27)):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    p.paragraph_format.space_after = Pt(3)
    p.paragraph_format.line_spacing = 1.5
    p.paragraph_format.left_indent = indent
    if number:
        run = p.add_run(f"{number}. ")
        run.font.name = 'Times New Roman'
        run.font.size = Pt(12)
    run = p.add_run(text)
    run.font.name = 'Times New Roman'
    run.font.size = Pt(12)
    return p

def add_bullet_item(text, indent=Cm(1.27)):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    p.paragraph_format.space_after = Pt(3)
    p.paragraph_format.line_spacing = 1.5
    p.paragraph_format.left_indent = indent
    run = p.add_run(f"- {text}")
    run.font.name = 'Times New Roman'
    run.font.size = Pt(12)
    return p

def set_cell_shading(cell, color):
    shading_elm = OxmlElement('w:shd')
    shading_elm.set(qn('w:fill'), color)
    shading_elm.set(qn('w:val'), 'clear')
    cell._tc.get_or_add_tcPr().append(shading_elm)

def add_table_with_data(headers, rows, col_widths=None):
    table = doc.add_table(rows=1 + len(rows), cols=len(headers))
    table.style = 'Table Grid'
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    # Header
    for i, h in enumerate(headers):
        cell = table.rows[0].cells[i]
        cell.text = ''
        p = cell.paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        run = p.add_run(h)
        run.font.name = 'Times New Roman'
        run.font.size = Pt(10)
        run.bold = True
        set_cell_shading(cell, 'D9E2F3')
    # Data rows
    for r_idx, row_data in enumerate(rows):
        for c_idx, cell_text in enumerate(row_data):
            cell = table.rows[r_idx + 1].cells[c_idx]
            cell.text = ''
            p = cell.paragraphs[0]
            run = p.add_run(str(cell_text))
            run.font.name = 'Times New Roman'
            run.font.size = Pt(10)
    if col_widths:
        for i, w in enumerate(col_widths):
            for row in table.rows:
                row.cells[i].width = w
    doc.add_paragraph()
    return table

# ============ BAB IV ============
add_heading_custom('BAB IV', level=1)
add_heading_custom('HASIL DAN PEMBAHASAN', level=1)

doc.add_paragraph()
add_heading_custom('4.1 Hasil Penelitian', level=2)

add_paragraph_justified('Berdasarkan analisa dan perancangan yang telah dilakukan pada bab sebelumnya, maka dihasilkan sebuah Aplikasi Pengelolaan Logistik Proyek Konstruksi Pada PT Bumi Karsa Berbasis Web. Aplikasi ini dibangun menggunakan framework Laravel versi 13 dengan bahasa pemrograman PHP 8.3, database MySQL, serta library pendukung seperti Barryvdh DomPDF untuk pembuatan laporan PDF dan Chart.js untuk visualisasi data pada dashboard.')

add_paragraph_justified('Aplikasi ini memiliki dua level pengguna (role) yaitu:')
add_numbered_item('Admin – Memiliki akses penuh untuk mengelola data master (barang dan karyawan), mencatat transaksi stok masuk dan keluar, serta menerbitkan invoice.', 1)
add_numbered_item('Manager – Memiliki akses untuk melihat dashboard, menyetujui atau menolak invoice yang telah diterbitkan, serta melihat laporan.', 2)

doc.add_paragraph()
add_heading_custom('4.2 Implementasi Sistem', level=2)
add_heading_custom('4.2.1 Implementasi Database', level=3)

add_paragraph_justified('Database yang digunakan dalam aplikasi ini terdiri dari 9 (sembilan) tabel utama, yaitu:')
add_numbered_item('tbPengguna – Menyimpan data pengguna sistem (ID Pengguna, Nama, Password, Role)', 1)
add_numbered_item('tbKaryawan – Menyimpan data karyawan proyek (No. Karyawan, Nama, Jabatan)', 2)
add_numbered_item('tbBarang – Menyimpan data material/barang logistik (ID Barang, Nama, Satuan, Kategori, Jumlah Stok, Harga Satuan)', 3)
add_numbered_item('tbStokMinimum – Menyimpan batas minimum stok untuk setiap barang', 4)
add_numbered_item('tbBarangMasuk – Menyimpan header transaksi stok masuk (ID Stok Masuk, Tanggal, No. Karyawan, Keterangan)', 5)
add_numbered_item('tbDetailBarangMasuk – Menyimpan detail item pada setiap transaksi stok masuk (ID Barang, Jumlah, Harga Satuan)', 6)
add_numbered_item('tbBarangKeluar – Menyimpan header transaksi stok keluar (No. Faktur, Tanggal, No. Karyawan, File Memo)', 7)
add_numbered_item('tbDetailBarangKeluar – Menyimpan detail item pada setiap transaksi stok keluar', 8)
add_numbered_item('tbInvoice – Menyimpan data invoice yang dihasilkan otomatis dari transaksi stok keluar (No. Invoice, Status, Catatan Manager)', 9)

doc.add_paragraph()
add_heading_custom('4.2.2 Implementasi Antarmuka (Interface)', level=3)
add_paragraph_justified('Berikut adalah tampilan antarmuka dari aplikasi yang telah dibangun:')

doc.add_paragraph()
add_heading_custom('4.2.2.1 Halaman Landing Page (Beranda)', level=4)
add_paragraph_justified('Halaman landing page merupakan halaman utama yang pertama kali ditampilkan ketika pengguna mengakses website. Halaman ini menampilkan informasi tentang PT Bumi Karsa, fitur-fitur sistem, jenis proyek yang ditangani, serta tombol navigasi untuk masuk ke sistem. Halaman ini bersifat publik dan dapat diakses tanpa login.')
add_paragraph_justified('Halaman landing page terdiri dari beberapa bagian:')
add_bullet_item('Navbar – Menampilkan logo PT Bumi Karsa dan menu navigasi (Tentang, Fitur Sistem, Proyek, Kontak, Masuk Sistem)')
add_bullet_item('Hero Section – Menampilkan judul sistem, deskripsi singkat, tombol aksi, dan statistik ringkas')
add_bullet_item('Tentang – Informasi profil PT Bumi Karsa dan sejarah perusahaan')
add_bullet_item('Fitur Sistem – Menampilkan 6 fitur unggulan aplikasi')
add_bullet_item('Proyek – Jenis-jenis proyek yang ditangani PT Bumi Karsa')
add_bullet_item('Footer – Informasi pengembang dan hak cipta')

add_paragraph_normal('Gambar 4.1 Tampilan Halaman Landing Page', bold=True)
doc.add_paragraph()

add_heading_custom('4.2.2.2 Halaman Login', level=4)
add_paragraph_justified('Halaman login digunakan untuk proses autentikasi pengguna sebelum mengakses sistem. Pengguna harus memasukkan ID Pengguna dan Password yang valid. Sistem akan memvalidasi kredensial dan mengarahkan pengguna ke halaman dashboard sesuai dengan role yang dimiliki.')
add_paragraph_justified('Fitur pada halaman login:')
add_bullet_item('Input ID Pengguna dengan ikon user')
add_bullet_item('Input Password dengan fitur show/hide password')
add_bullet_item('Validasi form dengan pesan error yang informatif')
add_bullet_item('Tombol "Masuk ke Sistem"')
add_bullet_item('Link kembali ke halaman beranda')
add_paragraph_normal('Gambar 4.2 Tampilan Halaman Login', bold=True)
doc.add_paragraph()

add_heading_custom('4.2.2.3 Halaman Dashboard', level=4)
add_paragraph_justified('Halaman dashboard merupakan halaman utama setelah pengguna berhasil login. Dashboard menampilkan ringkasan informasi logistik secara real-time dalam bentuk visual yang mudah dipahami.')
add_paragraph_justified('Komponen pada halaman dashboard:')
add_bullet_item('KPI Cards – Menampilkan 4 kartu informasi utama: Total Jenis Barang, Total Stok Masuk bulan ini, Total Stok Keluar bulan ini, dan Jumlah item stok kritis')
add_bullet_item('Grafik Tren 30 Hari – Grafik garis (line chart) yang menampilkan perbandingan stok masuk dan keluar selama 30 hari terakhir menggunakan Chart.js')
add_bullet_item('Status Invoice – Grafik donat (doughnut chart) yang menampilkan distribusi status invoice (Draft, Diterbitkan, Disetujui)')
add_bullet_item('Top 5 Barang Paling Banyak Digunakan – Grafik batang horizontal (bar chart)')
add_bullet_item('Distribusi per Karyawan – Grafik pie yang menampilkan distribusi transaksi per karyawan')
add_bullet_item('Stok Kritis – Daftar barang yang stoknya mendekati atau di bawah batas minimum')
add_paragraph_normal('Gambar 4.3 Tampilan Halaman Dashboard', bold=True)
doc.add_paragraph()

add_heading_custom('4.2.2.4 Halaman Data Karyawan', level=4)
add_paragraph_justified('Halaman data karyawan digunakan untuk mengelola data karyawan proyek PT Bumi Karsa. Halaman ini hanya dapat diakses oleh pengguna dengan role Admin.')
add_paragraph_justified('Fitur pada halaman data karyawan:')
add_bullet_item('Tabel daftar karyawan dengan kolom: No, No. Karyawan, Nama Karyawan, Jabatan, Tanggal Terdaftar, dan Aksi')
add_bullet_item('Fitur pencarian berdasarkan nama atau nomor karyawan')
add_bullet_item('Tombol "Tambah Karyawan" untuk menambah data baru')
add_bullet_item('Tombol Edit dan Hapus pada setiap baris data')
add_bullet_item('Pagination untuk navigasi data yang banyak')
add_bullet_item('Konfirmasi sebelum menghapus data')
add_paragraph_normal('Gambar 4.4 Tampilan Halaman Data Karyawan', bold=True)
add_paragraph_normal('Gambar 4.5 Tampilan Form Tambah Karyawan', bold=True)
doc.add_paragraph()

add_heading_custom('4.2.2.5 Halaman Data Barang', level=4)
add_paragraph_justified('Halaman data barang digunakan untuk mengelola data material logistik proyek konstruksi. Halaman ini menampilkan seluruh data barang beserta status stoknya.')
add_paragraph_justified('Fitur pada halaman data barang:')
add_bullet_item('Tabel daftar barang dengan kolom: No, Kode, Nama Material, Kategori, Satuan, Harga Satuan, Stok, Min. Stok, Status, dan Aksi')
add_bullet_item('Fitur pencarian berdasarkan nama atau kode barang')
add_bullet_item('Filter berdasarkan kategori barang')
add_bullet_item('Indikator status stok berwarna: Hijau (Normal), Kuning (Kritis), Merah (Habis)')
add_bullet_item('Form tambah barang dengan field: ID Barang, Nama Barang, Satuan, Kategori, Jumlah Stok Awal, Stok Minimum, dan Harga Satuan')
add_paragraph_justified('Sistem mengelola 19 jenis material konstruksi yang terbagi dalam 7 kategori: Besi & Baja, Bahan Bangunan, Kayu & Material, Cat & Finishing, Pipa & Sanitasi, Elektrikal, dan Keramik & Granit.')
add_paragraph_normal('Gambar 4.6 Tampilan Halaman Data Barang', bold=True)
add_paragraph_normal('Gambar 4.7 Tampilan Form Tambah Barang', bold=True)
doc.add_paragraph()

add_heading_custom('4.2.2.6 Halaman Pencatatan Stok Masuk', level=4)
add_paragraph_justified('Halaman pencatatan stok masuk digunakan untuk mencatat setiap transaksi penerimaan material ke gudang proyek.')
add_paragraph_justified('Fitur pada halaman stok masuk:')
add_bullet_item('Halaman Index – Menampilkan riwayat seluruh transaksi stok masuk dengan informasi: ID Stok Masuk, Tanggal, Karyawan, Jumlah Item, Total Qty, Total Nilai, Dicatat Oleh, dan Aksi')
add_bullet_item('Filter berdasarkan rentang tanggal dan pencarian')
add_bullet_item('Halaman Input – Form pencatatan stok masuk baru dengan ID otomatis (format: SM-YYYYMMDD-XXX)')
add_bullet_item('Detail barang masuk dinamis (dapat menambah banyak baris item)')
add_bullet_item('Harga satuan otomatis terisi dari data barang saat memilih material')
add_bullet_item('Stok barang otomatis bertambah setelah transaksi disimpan')
add_bullet_item('Fitur edit dan hapus transaksi (stok akan di-rollback otomatis)')
add_paragraph_normal('Gambar 4.8 Tampilan Halaman Stok Masuk', bold=True)
add_paragraph_normal('Gambar 4.9 Tampilan Form Input Stok Masuk', bold=True)
doc.add_paragraph()

add_heading_custom('4.2.2.7 Halaman Pencatatan Stok Keluar', level=4)
add_paragraph_justified('Halaman pencatatan stok keluar digunakan untuk mencatat setiap transaksi pengeluaran material dari gudang ke lapangan proyek.')
add_paragraph_justified('Fitur pada halaman stok keluar:')
add_bullet_item('Halaman Index – Menampilkan riwayat transaksi stok keluar dengan informasi: No. Faktur, Tanggal, Karyawan Penerima, Total Qty, Total Nilai, Memo, Status Invoice, dan Aksi')
add_bullet_item('No. Faktur di-generate otomatis (format: FK-YYYYMMDD-XXX)')
add_bullet_item('Upload file memo/surat permintaan (PDF, JPG, PNG – maks. 2 MB)')
add_bullet_item('Validasi stok: sistem menolak jika jumlah keluar melebihi stok tersedia')
add_bullet_item('Invoice draft otomatis dibuat untuk setiap transaksi stok keluar')
add_bullet_item('Data tidak dapat diedit/dihapus jika invoice sudah diterbitkan atau disetujui (status "Terkunci")')
add_paragraph_normal('Gambar 4.10 Tampilan Halaman Stok Keluar', bold=True)
add_paragraph_normal('Gambar 4.11 Tampilan Form Input Stok Keluar', bold=True)
doc.add_paragraph()

add_heading_custom('4.2.2.8 Halaman Manajemen Invoice', level=4)
add_paragraph_justified('Halaman invoice digunakan untuk mengelola dokumen invoice yang dihasilkan secara otomatis dari setiap transaksi stok keluar. Invoice memiliki alur persetujuan (approval workflow).')
add_paragraph_justified('Alur status invoice:')
add_numbered_item('Draft – Invoice baru dibuat otomatis saat transaksi stok keluar disimpan', 1)
add_numbered_item('Diterbitkan – Admin menerbitkan invoice draft untuk diajukan ke manager', 2)
add_numbered_item('Disetujui – Manager menyetujui invoice yang telah diterbitkan', 3)
add_numbered_item('Ditolak – Manager menolak invoice dengan catatan alasan penolakan', 4)
add_paragraph_justified('Fitur pada halaman invoice:')
add_bullet_item('Tabel daftar invoice dengan filter berdasarkan status, rentang tanggal, dan pencarian')
add_bullet_item('Badge berwarna untuk setiap status (Abu-abu: Draft, Biru: Diterbitkan, Hijau: Disetujui, Merah: Ditolak)')
add_bullet_item('Halaman Detail Invoice – Menampilkan informasi lengkap dengan tabel detail barang')
add_bullet_item('Download PDF – Invoice dapat diunduh dalam format PDF dengan layout profesional dan area tanda tangan')
add_bullet_item('Modal Approval – Manager dapat menyetujui/menolak invoice dengan menambahkan catatan')
add_bullet_item('Notifikasi badge pada sidebar menampilkan jumlah invoice yang menunggu persetujuan')
add_paragraph_normal('Gambar 4.12 Tampilan Halaman Manajemen Invoice', bold=True)
add_paragraph_normal('Gambar 4.13 Tampilan Detail Invoice', bold=True)
add_paragraph_normal('Gambar 4.14 Tampilan Invoice PDF', bold=True)
doc.add_paragraph()

add_heading_custom('4.2.2.9 Halaman Laporan', level=4)
add_paragraph_justified('Halaman laporan menyediakan tiga jenis laporan yang dapat dilihat secara online maupun diunduh dalam format PDF.')
add_paragraph_justified('a. Laporan Stok Masuk', first_line_indent=None)
add_bullet_item('Menampilkan seluruh transaksi penerimaan material berdasarkan rentang tanggal')
add_bullet_item('Informasi: ID Stok Masuk, Tanggal, Karyawan, Detail Material, Total Qty, Total Nilai')
add_bullet_item('Dapat diunduh dalam format PDF (orientasi landscape)')
add_paragraph_justified('b. Laporan Stok Keluar', first_line_indent=None)
add_bullet_item('Menampilkan seluruh transaksi pengeluaran material berdasarkan rentang tanggal')
add_bullet_item('Informasi: No. Faktur, Tanggal, Karyawan Penerima, Detail Material, Total Qty, Total Nilai')
add_bullet_item('Dapat diunduh dalam format PDF (orientasi landscape)')
add_paragraph_justified('c. Rekap Bulanan', first_line_indent=None)
add_bullet_item('Menampilkan rekap stok per bulan untuk seluruh material')
add_bullet_item('Informasi: Kode Barang, Nama Material, Satuan, Stok Awal, Masuk, Keluar, Stok Akhir')
add_bullet_item('Dapat diunduh dalam format PDF (orientasi portrait)')
add_paragraph_normal('Gambar 4.15 Tampilan Halaman Laporan', bold=True)
add_paragraph_normal('Gambar 4.16 Tampilan Laporan Stok Masuk', bold=True)
add_paragraph_normal('Gambar 4.17 Tampilan Laporan Rekap Bulanan', bold=True)
doc.add_paragraph()

add_heading_custom('4.2.3 Implementasi Layout dan Navigasi', level=3)
add_paragraph_justified('Aplikasi menggunakan layout sidebar dengan komponen-komponen berikut:')
add_bullet_item('Sidebar – Panel navigasi di sisi kiri yang menampilkan logo, informasi pengguna, menu navigasi berdasarkan role, dan tombol logout')
add_bullet_item('Topbar – Panel atas yang menampilkan judul halaman, breadcrumb, dan tanggal hari ini')
add_bullet_item('Flash Message – Notifikasi sukses/error yang muncul setelah aksi, otomatis hilang setelah 5 detik')
add_bullet_item('Responsive Design – Layout menyesuaikan ukuran layar dengan sidebar toggle pada perangkat mobile')
doc.add_paragraph()

# ============ 4.3 PEMBAHASAN ============
add_heading_custom('4.3 Pembahasan', level=2)
add_heading_custom('4.3.1 Pengujian Sistem', level=3)
add_paragraph_justified('Pengujian sistem dilakukan menggunakan metode Black Box Testing untuk memastikan setiap fungsi pada aplikasi berjalan sesuai dengan yang diharapkan. Berikut adalah hasil pengujian yang dilakukan:')

# Tabel 4.1 Login
add_paragraph_normal('Tabel 4.1 Pengujian Halaman Login', bold=True)
add_table_with_data(
    ['No', 'Skenario Pengujian', 'Test Case', 'Hasil yang Diharapkan', 'Hasil'],
    [
        ['1', 'Login dengan data valid', 'ID: ADM001, Pass: admin123', 'Berhasil masuk ke dashboard', 'Sesuai'],
        ['2', 'Login dengan password salah', 'ID: ADM001, Pass: salah123', 'Pesan error "ID Pengguna atau Password salah"', 'Sesuai'],
        ['3', 'Login dengan ID kosong', 'ID: (kosong)', 'Pesan "ID Pengguna wajib diisi"', 'Sesuai'],
        ['4', 'Login sebagai Manager', 'ID: MGR001, Pass: manager123', 'Masuk dashboard dengan menu terbatas', 'Sesuai'],
    ]
)

# Tabel 4.2 Karyawan
add_paragraph_normal('Tabel 4.2 Pengujian Data Karyawan', bold=True)
add_table_with_data(
    ['No', 'Skenario Pengujian', 'Test Case', 'Hasil yang Diharapkan', 'Hasil'],
    [
        ['1', 'Tambah karyawan baru', 'No: KRY006, Nama: Ahmad', 'Data tersimpan di tabel', 'Sesuai'],
        ['2', 'Tambah No. duplikat', 'No: KRY001 (sudah ada)', 'Pesan "No. Karyawan sudah terdaftar"', 'Sesuai'],
        ['3', 'Edit data karyawan', 'Ubah nama karyawan', 'Data berhasil diperbarui', 'Sesuai'],
        ['4', 'Hapus data karyawan', 'Klik hapus + konfirmasi', 'Data berhasil dihapus', 'Sesuai'],
        ['5', 'Cari karyawan', 'Input kata kunci', 'Menampilkan data sesuai', 'Sesuai'],
    ]
)

# Tabel 4.3 Barang
add_paragraph_normal('Tabel 4.3 Pengujian Data Barang', bold=True)
add_table_with_data(
    ['No', 'Skenario Pengujian', 'Test Case', 'Hasil yang Diharapkan', 'Hasil'],
    [
        ['1', 'Tambah barang baru', 'Input semua field wajib', 'Data tersimpan dengan status stok sesuai', 'Sesuai'],
        ['2', 'Tambah ID duplikat', 'ID: BRG001 (sudah ada)', 'Pesan "ID Barang sudah digunakan"', 'Sesuai'],
        ['3', 'Edit data barang', 'Ubah harga satuan', 'Data berhasil diperbarui', 'Sesuai'],
        ['4', 'Hapus data barang', 'Klik hapus + konfirmasi', 'Data berhasil dihapus', 'Sesuai'],
        ['5', 'Filter kategori', 'Pilih "Besi & Baja"', 'Hanya tampil kategori tersebut', 'Sesuai'],
        ['6', 'Indikator stok kritis', 'Stok di bawah minimum', 'Badge "Kritis" kuning muncul', 'Sesuai'],
    ]
)

# Tabel 4.4 Stok Masuk
add_paragraph_normal('Tabel 4.4 Pengujian Stok Masuk', bold=True)
add_table_with_data(
    ['No', 'Skenario Pengujian', 'Test Case', 'Hasil yang Diharapkan', 'Hasil'],
    [
        ['1', 'Input stok masuk', 'Pilih karyawan, tambah 2 item', 'Transaksi tersimpan, stok bertambah', 'Sesuai'],
        ['2', 'ID otomatis', 'Buka halaman input', 'ID SM-YYYYMMDD-XXX ter-generate', 'Sesuai'],
        ['3', 'Harga otomatis', 'Pilih barang dari dropdown', 'Harga satuan terisi otomatis', 'Sesuai'],
        ['4', 'Tambah baris detail', 'Klik "Tambah Barang"', 'Baris baru muncul di form', 'Sesuai'],
        ['5', 'Hapus transaksi', 'Klik hapus + konfirmasi', 'Transaksi dihapus, stok dikembalikan', 'Sesuai'],
        ['6', 'Edit transaksi', 'Ubah jumlah barang', 'Stok lama rollback, stok baru diterapkan', 'Sesuai'],
    ]
)

# Tabel 4.5 Stok Keluar
add_paragraph_normal('Tabel 4.5 Pengujian Stok Keluar', bold=True)
add_table_with_data(
    ['No', 'Skenario Pengujian', 'Test Case', 'Hasil yang Diharapkan', 'Hasil'],
    [
        ['1', 'Input stok keluar', 'Pilih karyawan, tambah item', 'Tersimpan, stok berkurang, invoice dibuat', 'Sesuai'],
        ['2', 'Stok tidak mencukupi', 'Jumlah melebihi stok', 'Pesan error stok tidak mencukupi', 'Sesuai'],
        ['3', 'Upload memo', 'Upload file PDF', 'File tersimpan, link "Lihat" muncul', 'Sesuai'],
        ['4', 'No. Faktur otomatis', 'Buka halaman input', 'FK-YYYYMMDD-XXX ter-generate', 'Sesuai'],
        ['5', 'Data terkunci', 'Invoice sudah diterbitkan', 'Tombol edit/hapus hilang', 'Sesuai'],
    ]
)

# Tabel 4.6 Invoice
add_paragraph_normal('Tabel 4.6 Pengujian Invoice', bold=True)
add_table_with_data(
    ['No', 'Skenario Pengujian', 'Test Case', 'Hasil yang Diharapkan', 'Hasil'],
    [
        ['1', 'Invoice otomatis', 'Simpan stok keluar', 'Invoice draft otomatis terbuat', 'Sesuai'],
        ['2', 'Terbitkan (Admin)', 'Klik "Terbitkan"', 'Status: Draft -> Diterbitkan', 'Sesuai'],
        ['3', 'Setujui (Manager)', 'Login manager, klik "Setujui"', 'Status: Disetujui, tanggal tercatat', 'Sesuai'],
        ['4', 'Tolak (Manager)', 'Klik "Tolak" + catatan', 'Status: Ditolak, catatan tersimpan', 'Sesuai'],
        ['5', 'Download PDF', 'Klik tombol PDF', 'File PDF terunduh', 'Sesuai'],
        ['6', 'Filter status', 'Pilih "Diterbitkan"', 'Hanya tampil status tersebut', 'Sesuai'],
    ]
)

# Tabel 4.7 Laporan
add_paragraph_normal('Tabel 4.7 Pengujian Laporan', bold=True)
add_table_with_data(
    ['No', 'Skenario Pengujian', 'Test Case', 'Hasil yang Diharapkan', 'Hasil'],
    [
        ['1', 'Laporan stok masuk', 'Pilih rentang tanggal', 'Data sesuai periode', 'Sesuai'],
        ['2', 'Laporan stok keluar', 'Pilih rentang tanggal', 'Data sesuai periode', 'Sesuai'],
        ['3', 'Rekap bulanan', 'Pilih bulan', 'Stok awal, masuk, keluar, akhir', 'Sesuai'],
        ['4', 'Download PDF stok masuk', 'Klik "Download PDF"', 'PDF terunduh (landscape)', 'Sesuai'],
        ['5', 'Download PDF rekap', 'Klik "Download PDF"', 'PDF terunduh (portrait)', 'Sesuai'],
    ]
)

# Tabel 4.8 Hak Akses
add_paragraph_normal('Tabel 4.8 Pengujian Hak Akses (Role-Based Access)', bold=True)
add_table_with_data(
    ['No', 'Skenario Pengujian', 'Test Case', 'Hasil yang Diharapkan', 'Hasil'],
    [
        ['1', 'Admin akses karyawan', 'Login admin, buka karyawan', 'Halaman dapat diakses', 'Sesuai'],
        ['2', 'Manager akses karyawan', 'Login manager, akses URL', 'Error 403 (Akses tidak diizinkan)', 'Sesuai'],
        ['3', 'Admin terbitkan invoice', 'Login admin, klik terbitkan', 'Invoice berhasil diterbitkan', 'Sesuai'],
        ['4', 'Manager setujui invoice', 'Login manager, klik setujui', 'Invoice berhasil disetujui', 'Sesuai'],
        ['5', 'Admin setujui invoice', 'Login admin, akses URL setujui', 'Error 403', 'Sesuai'],
        ['6', 'Akses tanpa login', 'Buka URL dashboard langsung', 'Redirect ke halaman login', 'Sesuai'],
    ]
)

# 4.3.2 Kelebihan Sistem
add_heading_custom('4.3.2 Kelebihan Sistem', level=3)
add_paragraph_justified('Berdasarkan hasil implementasi dan pengujian, aplikasi yang dibangun memiliki beberapa kelebihan sebagai berikut:')
add_numbered_item('Pencatatan Otomatis – Sistem secara otomatis menghitung dan memperbarui jumlah stok barang setiap kali terjadi transaksi masuk atau keluar, sehingga mengurangi kesalahan perhitungan manual (human error).', 1)
add_numbered_item('Invoice Otomatis dengan Approval Workflow – Setiap transaksi stok keluar secara otomatis menghasilkan invoice draft yang kemudian dapat diterbitkan oleh admin dan disetujui/ditolak oleh manager, menciptakan alur kerja yang terstruktur dan terdokumentasi.', 2)
add_numbered_item('Notifikasi Stok Kritis – Sistem memberikan peringatan visual ketika stok material mendekati atau di bawah batas minimum yang telah ditentukan, sehingga manager dapat segera mengambil keputusan untuk pengadaan material.', 3)
add_numbered_item('Dashboard Analisis Visual – Dashboard menyajikan data dalam bentuk grafik interaktif (line chart, bar chart, pie chart, doughnut chart) yang memudahkan manager dalam memantau kondisi logistik secara keseluruhan.', 4)
add_numbered_item('Laporan PDF – Sistem dapat menghasilkan laporan dalam format PDF yang siap cetak, meliputi laporan stok masuk, stok keluar, dan rekap bulanan.', 5)
add_numbered_item('Responsive Design – Tampilan aplikasi menyesuaikan ukuran layar sehingga dapat diakses melalui desktop maupun perangkat mobile.', 6)
add_numbered_item('Keamanan Data – Sistem menerapkan autentikasi dan otorisasi berbasis role, sehingga setiap pengguna hanya dapat mengakses fitur sesuai dengan hak aksesnya.', 7)
add_numbered_item('Validasi Data – Setiap input data divalidasi oleh sistem untuk memastikan data yang tersimpan akurat dan konsisten.', 8)

doc.add_paragraph()

# 4.3.3 Spesifikasi Teknis
add_heading_custom('4.3.3 Spesifikasi Teknis Sistem', level=3)
add_paragraph_justified('Berikut adalah spesifikasi teknis dari aplikasi yang telah dibangun:')

add_paragraph_normal('Tabel 4.9 Spesifikasi Perangkat Lunak', bold=True)
add_table_with_data(
    ['No', 'Komponen', 'Teknologi', 'Versi'],
    [
        ['1', 'Framework Backend', 'Laravel', '13.x'],
        ['2', 'Bahasa Pemrograman', 'PHP', '8.3'],
        ['3', 'Database', 'MySQL', '8.x'],
        ['4', 'Template Engine', 'Blade (Laravel)', '-'],
        ['5', 'Library PDF', 'Barryvdh DomPDF', '3.1'],
        ['6', 'Library Chart', 'Chart.js', '4.4.0'],
        ['7', 'Icon Library', 'Font Awesome', '6.5.0'],
        ['8', 'Font', 'Google Fonts (Inter)', '-'],
        ['9', 'Code Editor', 'Visual Studio Code', '-'],
        ['10', 'Web Server', 'Laragon (Apache)', '-'],
    ]
)

add_paragraph_normal('Tabel 4.10 Spesifikasi Perangkat Keras (Minimum)', bold=True)
add_table_with_data(
    ['No', 'Komponen', 'Spesifikasi'],
    [
        ['1', 'Processor', 'Intel Core i3 atau setara'],
        ['2', 'RAM', '4 GB'],
        ['3', 'Hard Disk', '256 GB'],
        ['4', 'Monitor', 'Resolusi 1366 x 768'],
        ['5', 'Koneksi Internet', 'Untuk akses online'],
    ]
)

# ============ BAB V ============
doc.add_page_break()
add_heading_custom('BAB V', level=1)
add_heading_custom('KESIMPULAN DAN SARAN', level=1)

doc.add_paragraph()
add_heading_custom('5.1 Kesimpulan', level=2)
add_paragraph_justified('Berdasarkan hasil penelitian dan pembahasan yang telah dilakukan dalam merancang dan membangun Aplikasi Pengelolaan Logistik Proyek Konstruksi Pada PT Bumi Karsa Berbasis Web, maka dapat diambil kesimpulan sebagai berikut:')

add_numbered_item('Telah berhasil dirancang dan dibangun sebuah aplikasi berbasis web yang dapat mencatat kegiatan transaksi logistik proyek konstruksi, meliputi pencatatan stok barang masuk dan stok barang keluar secara digital. Aplikasi ini menggantikan proses pencatatan manual yang sebelumnya rawan terjadi kesalahan (human error) dan kehilangan dokumen.', 1)
add_numbered_item('Aplikasi yang dibangun mampu menghasilkan informasi berupa laporan stok barang, pengeluaran barang, dan pemasukan barang dalam bentuk laporan digital maupun PDF yang dapat dicetak. Laporan tersebut meliputi laporan stok masuk per periode, laporan stok keluar per periode, dan rekap bulanan yang menampilkan stok awal, masuk, keluar, dan stok akhir untuk setiap material.', 2)
add_numbered_item('Sistem invoice digital dengan alur persetujuan (approval workflow) dari Admin ke Manager membantu menciptakan proses dokumentasi yang terstruktur dan akuntabel untuk setiap pengeluaran material proyek.', 3)
add_numbered_item('Fitur dashboard dengan visualisasi data berupa grafik interaktif memudahkan manager dalam memantau kondisi logistik secara real-time, termasuk tren penggunaan material, distribusi per karyawan, dan peringatan stok kritis.', 4)
add_numbered_item('Penerapan sistem role-based access control (Admin dan Manager) memastikan keamanan data dan pembagian tanggung jawab yang jelas dalam pengelolaan logistik proyek.', 5)

doc.add_paragraph()
add_heading_custom('5.2 Saran', level=2)
add_paragraph_justified('Berdasarkan hasil penelitian yang telah dilakukan, penulis memberikan beberapa saran untuk pengembangan sistem di masa yang akan datang:')

add_numbered_item('Penambahan Fitur Notifikasi Real-Time – Disarankan untuk menambahkan fitur notifikasi push atau email otomatis kepada manager ketika stok material mencapai batas kritis atau ketika ada invoice baru yang perlu disetujui, sehingga respon dapat lebih cepat.', 1)
add_numbered_item('Integrasi dengan Sistem Pengadaan – Aplikasi dapat dikembangkan lebih lanjut dengan menambahkan modul pengadaan barang (purchase order) yang terintegrasi langsung dengan data stok minimum, sehingga proses pengadaan material dapat dilakukan secara otomatis.', 2)
add_numbered_item('Penambahan Fitur Multi-Proyek – Saat ini aplikasi hanya mengelola satu proyek. Disarankan untuk mengembangkan fitur multi-proyek agar PT Bumi Karsa dapat mengelola logistik dari beberapa proyek sekaligus dalam satu sistem terpadu.', 3)
add_numbered_item('Penambahan Fitur Barcode/QR Code – Untuk mempercepat proses pencatatan barang masuk dan keluar, disarankan untuk menambahkan fitur pemindaian barcode atau QR code pada setiap material.', 4)
add_numbered_item('Backup Data Otomatis – Disarankan untuk menambahkan fitur backup database secara otomatis dan berkala untuk mencegah kehilangan data akibat kerusakan sistem atau bencana.', 5)
add_numbered_item('Penambahan Level Pengguna – Dapat ditambahkan role baru seperti "Kepala Gudang" atau "Supervisor Lapangan" dengan hak akses yang lebih spesifik sesuai dengan struktur organisasi proyek.', 6)
add_numbered_item('Audit Trail – Disarankan untuk menambahkan fitur pencatatan log aktivitas (audit trail) yang mencatat setiap perubahan data beserta siapa yang melakukan dan kapan dilakukan, untuk meningkatkan akuntabilitas sistem.', 7)
add_numbered_item('Aplikasi Mobile – Untuk kemudahan akses di lapangan, disarankan untuk mengembangkan versi mobile application (Android/iOS) yang terintegrasi dengan sistem web ini.', 8)

# Save document
doc.save(r'c:\laragon\www\pengelolaan-logistik\BAB4-BAB5.docx')
print("File BAB4-BAB5.docx berhasil dibuat!")
