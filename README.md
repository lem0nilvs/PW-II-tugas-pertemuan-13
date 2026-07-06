# Tugas Pertemuan 13 - Auto Generate Kode Anggota, Export Excel, dan Advanced Search & Filter

Project ini merupakan pengembangan dari aplikasi CRUD Anggota pada Laravel dengan penambahan fitur auto-generate kode anggota, export data ke Excel, serta fitur pencarian dan filter data lanjutan.

---

## Tugas 1 - Auto Generate Kode Anggota

Fitur yang ditambahkan:

- Kode anggota dibuat otomatis saat menambah data baru.
- Format kode anggota:
```
AGT-[TAHUN]-[NOMOR_URUT]
```
- Nomor urut otomatis mengikuti data terakhir pada tahun berjalan.
- Input kode anggota dibuat readonly agar tidak dapat diubah manual.

### Hasil Implementasi

**Screenshot - Auto Generate Kode Anggota pada Form Tambah**
![AutoGenerate](screenshot/AutoGenerateKodeAnggota.png)

---

## Tugas 2 - Export Anggota ke Excel

Fitur yang ditambahkan:

- Tombol **Export Excel** pada halaman daftar anggota.
- Menggunakan package Laravel Excel (maatwebsite/excel).
- Data diekspor ke file Excel (.xlsx).
- Data yang diekspor meliputi:
- Kode Anggota
- Nama
- Email
- Telepon
- Alamat
- Tanggal Lahir
- Jenis Kelamin
- Pekerjaan
- Status
- Tanggal Daftar

### Hasil Implementasi

**Screenshot 1 - Tombol Export Excel**
![ExportExcel](screenshot/ExportAnggota.png)

**Screenshot 2 - File Excel Berhasil Diunduh**
![ExportExcel](screenshot/FileExportAnggota.png)

**Screenshot 3 - Isi Data Excel**
![ExportExcel](screenshot/HasilExportAnggota.png)

---

## Tugas 3 - Advanced Search & Filter

Fitur yang ditambahkan:

- Pencarian data berdasarkan nama, email, atau telepon.
- Filter berdasarkan:
- Jenis Kelamin
- Status Anggota
- Pekerjaan
- Tombol **Reset** untuk mengembalikan data ke kondisi awal.
- Statistik hasil pencarian:
- Total anggota
- Anggota aktif
- Anggota nonaktif

### Hasil Implementasi

**Screenshot 1 - Form Search & Filter**
![SearchFilter](screenshot/search&filter.png)

**Screenshot 2 - Hasil Pencarian Data**
![SearchFilter](screenshot/SearchAnggota.png)

**Screenshot 3 - Hasil Filter berdasar Jenis Kelamin**
![SearchFilter](screenshot/resultFilterAnggota.png)

---

## Author

Nama : Rahmawati Azizah Afriliani  
NIM : 60324025  
Mata Kuliah : Pemrograman Web 2