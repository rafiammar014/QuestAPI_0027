# Data MySQL - Praktikum PAM (Pertemuan 11 & 13)

Aplikasi Android berbasis **Jetpack Compose** + **Retrofit** + **Kotlinx Serialization** yang terhubung ke REST API PHP & MySQL untuk melakukan operasi CRUD data siswa (`Read List`, `Create`, `Read Detail`, `Update`, dan `Delete`).

## Fitur Utama

- **Tampil Daftar Siswa (`HomeScreen`)**: Mengambil seluruh data siswa dari `bacaTeman.php` dengan state `Loading`, `Success`, dan `Error` (dilengkapi tombol `Retry`).
- **Tambah Siswa (`EntrySiswaScreen`)**: Menambahkan data siswa baru (`nama`, `alamat`, `telpon`) melalui `insertTM.php` dengan validasi input wajib terisi.
- **Detail Siswa (`DetailsSiswaScreen`)**: Menampilkan rincian satu data siswa berdasarkan `id` dari `baca1Teman.php`, dilengkapi tombol edit (FAB) dan hapus.
- **Edit Siswa (`EditSiswaScreen`)**: Mengisi form otomatis dengan data siswa yang dipilih lalu memperbarui data ke server lewat `editTM.php` (`PUT`).
- **Hapus Siswa (`DeleteConfirmationDialog`)**: Menampilkan dialog konfirmasi sebelum menghapus data melalui `deleteTM.php` (`DELETE`).

## Arsitektur & File Penting

- **API & Repository**:
  - `app/src/main/java/com/example/praktikum11/apiservice/ServiceApiSiswa.kt`
  - `app/src/main/java/com/example/praktikum11/repositori/RepositoryDataSiswa.kt`
  - `app/src/main/java/com/example/praktikum11/repositori/ContainerApp.kt`
- **Model**:
  - `app/src/main/java/com/example/praktikum11/modeldata/DataSiswa.kt`
- **Navigasi & Route**:
  - `app/src/main/java/com/example/praktikum11/uicontroller/PetaNavigasi.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/route/DestinasiNavigasi.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/route/DestinasiHome.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/route/DestinasiEntry.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/route/DestinasiDetail.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/route/DestinasiEdit.kt`
- **ViewModel**:
  - `app/src/main/java/com/example/praktikum11/uicontroller/viewmodel/HomeViewModel.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/viewmodel/EntryViewModel.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/viewmodel/DetailViewModel.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/viewmodel/EditViewModel.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/viewmodel/PenyediaViewModel.kt`
- **View (Compose UI)**:
  - `app/src/main/java/com/example/praktikum11/uicontroller/view/HalamanHome.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/view/HalamanEntry.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/view/HalamanDetail.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/view/HalamanEdit.kt`
  - `app/src/main/java/com/example/praktikum11/uicontroller/view/SiswaTopAppBar.kt`
- **Backend PHP & SQL**:
  - `backend/umyTI/` (`koneks.php`, `bacaTeman.php`, `insertTM.php`, `baca1Teman.php`, `editTM.php`, `deleteTM.php`, `schema.sql`)

## Setup Backend Lokal (XAMPP)

1. Jalankan **Apache** dan **MySQL** di XAMPP.
2. Buat database `umyTI` dan tabel `teman` menggunakan `backend/umyTI/schema.sql`.
3. Salin seluruh file PHP di `backend/umyTI/` ke `C:\xampp\htdocs\umyTI\`.
4. Aplikasi Android mengakses server melalui `http://10.0.2.2/umyTI/` pada Android Emulator.

---

## Screenshot Semua Operasi

### 1. Read List — Halaman Utama (`HomeScreen`)
Menampilkan daftar siswa yang diambil dari server MySQL.

![Halaman Utama Daftar Siswa](docs/screenshots/01_home_list.png)

### 2. Create — Tambah Data Siswa (`EntrySiswaScreen`)
Mengisi form nama, alamat, dan nomor telepon siswa baru lalu menekan **Submit**.

![Form Tambah Data Siswa](docs/screenshots/02_tambah_siswa.png)

### 3. Hasil Create — Data Baru Muncul di Home
Setelah disimpan ke MySQL, data siswa baru (`Andi Pratama`) langsung tampil di daftar siswa.

![Daftar Siswa Setelah Tambah Data](docs/screenshots/03_home_setelah_tambah.png)

### 4. Read Detail — Halaman Detail Siswa (`DetailsSiswaScreen`)
Mengetuk salah satu kartu siswa akan membuka halaman detail dengan tombol **Edit** (FAB) dan **Hapus**.

![Halaman Detail Siswa](docs/screenshots/04_detail_siswa.png)

### 5. Update — Edit Data Siswa (`EditSiswaScreen`)
Form edit otomatis terisi dengan data lama, lalu pengguna mengubah alamat dan menekan **Submit**.

![Form Edit Data Siswa](docs/screenshots/05_edit_siswa.png)

### 6. Hasil Update — Data Diperbarui di Home
Perubahan alamat siswa (`Jl. Malioboro No. 10, Yogyakarta`) tersimpan dan tampil pada daftar siswa.

![Daftar Siswa Setelah Edit Data](docs/screenshots/06_home_setelah_edit.png)

### 7. Delete — Dialog Konfirmasi Hapus (`DeleteConfirmationDialog`)
Menekan tombol **Hapus** pada halaman detail memunculkan dialog konfirmasi sebelum data dihapus.

![Dialog Konfirmasi Hapus Siswa](docs/screenshots/07_konfirmasi_hapus.png)

### 8. Hasil Delete — Data Terhapus dari Daftar
Setelah memilih **Ya**, data terhapus dari database dan daftar siswa kembali diperbarui.

![Daftar Siswa Setelah Hapus Data](docs/screenshots/08_home_setelah_hapus.png)
