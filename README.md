# Ruang Baca — Prototipe UTS

Aplikasi perpustakaan e-book interaktif dengan HTML, CSS, JavaScript, PHP 8 OOP tanpa framework, dan penyimpanan file JSON.

## Menjalankan aplikasi

1. Pastikan PHP 8.1+ tersedia di terminal.
2. Dari folder proyek, jalankan `php seed.php` untuk membuat data contoh dan akun admin.
3. Jalankan server lokal: `php -S localhost:8000 -t public`.
4. Buka `http://localhost:8000`.

**Akun admin demo:** `admin@ruangbaca.test` / `admin12345`. Admin dibuat oleh `seed.php`, bukan melalui formulir daftar member.

Data JSON dibuat otomatis di `data/` dan tetap ada setelah server dimatikan. Jangan letakkan file data atau kode backend di dalam folder `public/`.

## Panduan simulasi untuk dosen

Setelah server berjalan, buka `http://localhost:8000`. Data katalog contoh dan akun admin tersedia setelah menjalankan `php seed.php`.

### Simulasi login Admin

1. Buka `http://localhost:8000/login.php`.
2. Pada pilihan **Masuk sebagai**, pilih **Admin**.
3. Masukkan email `admin@ruangbaca.test` dan kata sandi `admin12345`, lalu klik **Masuk**.
4. Aplikasi mengarahkan Admin ke dashboard. Di sana Admin dapat melihat statistik dan transaksi serta menambah, mengedit, atau menghapus buku.
5. Untuk menguji upload sampul, tambahkan buku dan pilih file JPG (maksimal 5 MB).

### Simulasi daftar dan login Member/Customer

1. Keluar dari akun Admin jika masih login, lalu buka `http://localhost:8000/register.php` atau klik **Daftar gratis**.
2. Isi nama, email yang belum pernah didaftarkan, dan kata sandi minimal 8 karakter; klik **Buat akun**.
3. Pendaftaran langsung membuat akun Member dan membawa pengguna ke katalog. Akun tersimpan di `data/users.json`.
4. Untuk mencoba login Member, klik **Keluar**, buka halaman Masuk, pilih **Customer / Member**, lalu gunakan email dan kata sandi yang baru didaftarkan.
5. Setelah login, Member dapat mencari buku, memilih **Pinjam**, melihat buku yang belum dikembalikan pada menu **Peminjaman**, lalu mengembalikannya. Buku yang sudah dikembalikan tampil pada menu **Riwayat**.

**Catatan demo:** `seed.php` menambahkan data contoh hanya jika katalog masih kosong dan membuat akun Admin hanya jika email Admin demo belum ada. Jangan menjalankan ulang seed dengan opsi reset atau menghapus data saat ingin mempertahankan akun dan transaksi yang sudah didemonstrasikan.

## Fitur

- Katalog e-book dengan pencarian langsung dan filter kategori.
- Registrasi/login member, sesi, password hashing, dan proteksi CSRF pada formulir mutasi.
- Simulasi pinjam dan pengembalian dengan batas waktu dan denda keterlambatan.
- Riwayat pinjaman member dan dashboard admin (statistik, tambah/edit/hapus koleksi, transaksi terbaru).
- Halaman Peminjaman menampilkan hanya buku yang belum dikembalikan; Riwayat hanya menampilkan buku yang sudah dikembalikan.
- Sampul buku dapat diunggah sebagai JPG melalui dashboard admin (maksimal 5 MB).
- E-book yang masih dipinjam tidak dapat dihapus sampai dikembalikan; riwayat transaksi buku yang sudah dihapus tetap disimpan.
- Dashboard admin dan member menggunakan tema pastel responsif dengan sidebar dan pencarian katalog di topbar.
- Validasi form HTML dan validasi server-side.

## Struktur OOP

- `Contracts/`: kontrak `Storable` dan `Borrowable`.
- `Models/`: `Media` sebagai abstraksi, `Ebook`/`EbookPremium`, `User`/`Member`/`Admin`, dan `Transaction`.
- `Repositories/`: repository JSON generik dan repository spesifik.
- `Services/`: autentikasi dan alur peminjaman/pengembalian.
- `Views/`: layout header/footer bersama.
- `public/`: satu-satunya document root untuk browser.
- `seed.php`: data katalog awal dan admin demo.

Polimorfisme ditunjukkan pada lama peminjaman/denda `Ebook` dan `EbookPremium`; kelas premium dapat dipilih admin ketika menambah katalog (14 hari, denda simulasi Rp500/hari, dibanding reguler 7 hari dan Rp1.000/hari).

## Catatan prototipe

Penyimpanan JSON dan transaksi file cocok untuk demonstrasi lokal, bukan penggunaan produksi multi-pengguna. Gunakan HTTPS, kredensial admin unik, pembatasan akses folder `data/`, dan database transaksional untuk deployment nyata.
