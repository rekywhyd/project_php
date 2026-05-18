Aplikasi CRUD POS Rental PS

Project ini adalah aplikasi PHP sederhana untuk menghubungkan database POS rental PS dengan halaman web. Aplikasi ini dibuat untuk memenuhi Mini Project III pada praktikum Manajemen Basis Data, yaitu membuktikan bahwa database yang sudah dibuat bisa digunakan langsung melalui aplikasi.

Fitur utama yang dibuat adalah CRUD data PS. Pengguna bisa melihat daftar PS, menambah data PS baru, mengubah data PS, dan menghapus data PS. Koneksi database menggunakan PDO dan query yang menerima input sudah menggunakan prepared statement.

Database yang digunakan adalah `pos_rental_ps`.

File SQL yang digunakan adalah `pos_rental_ps.sql`.

Database ini berisi beberapa tabel yang saling berhubungan. Pada aplikasi PHP ini, tabel yang paling utama digunakan adalah tabel `ps`, karena CRUD dilakukan pada data unit PlayStation.

Struktur Tabel Utama

Tabel `ps`

Tabel ini digunakan untuk menyimpan data unit PlayStation yang tersedia untuk disewa.

Kolom utama:

`id_ps`: Digunakan sebagai primary key.
`tipe_ps`: Berisi tipe PlayStation, misalnya PS4 atau PS5.
`tarif_per_jam`: Berisi tarif sewa per jam.
`status`: Berisi status unit PS, misalnya Tersedia.

Tabel `owner`

Tabel ini digunakan untuk menyimpan data pemilik usaha rental.

Kolom utama:

`id_owner`: Digunakan sebagai primary key.
`nama_owner`: Berisi nama owner.
`no_hp`: Berisi nomor HP owner.
`alamat`: Berisi alamat owner.

Tabel `pelanggan`

Tabel ini digunakan untuk menyimpan data pelanggan.

Kolom utama:

`id_pelanggan`: Digunakan sebagai primary key.
`nama_pelanggan`: Berisi nama pelanggan.
`no_hp`: Berisi nomor HP pelanggan.
`alamat`: Berisi alamat pelanggan.

Tabel `transaksi`

Tabel ini digunakan untuk menyimpan data transaksi rental PS.

Kolom utama:

`id_transaksi`: Digunakan sebagai primary key.
`tanggal`: Berisi tanggal transaksi.
`jam_mulai`: Berisi jam mulai rental.
`jam_selesai`: Berisi jam selesai rental.
`durasi`: Berisi lama rental dalam jam.
`total_biaya`: Berisi total biaya rental.
`id_owner`: Terhubung ke tabel `owner`.
`id_pelanggan`: Terhubung ke tabel `pelanggan`.

Tabel `detail_transaksi`

Tabel ini digunakan untuk menyimpan detail PS yang dipakai dalam transaksi.

Kolom utama:

`id_detail`: Digunakan sebagai primary key.
`id_transaksi`: Terhubung ke tabel `transaksi`.
`id_ps`: Terhubung ke tabel `ps`.
`sub_total`: Berisi subtotal biaya rental.

Tabel `pembayaran`

Tabel ini digunakan untuk menyimpan data pembayaran transaksi.

Kolom utama:

`id_pembayaran`: Digunakan sebagai primary key.
`id_transaksi`: Terhubung ke tabel `transaksi`.
`metode_pembayaran`: Berisi metode pembayaran.
`jumlah_bayar`: Berisi jumlah pembayaran.
`status_pembayaran`: Berisi status pembayaran.

Struktur Folder Project

`config`: Berisi file koneksi database.
`public`: Berisi halaman yang diakses oleh pengguna, seperti halaman daftar PS, tambah PS, edit PS, dan hapus PS.
`process`: Berisi file proses untuk menjalankan operasi insert, update, dan delete.
`README.md`: Berisi penjelasan singkat tentang project.

Cara Menjalankan Aplikasi

1. Import file `pos_rental_ps.sql` ke MySQL.
2. Pastikan nama database adalah `pos_rental_ps`.
3. Buka file `config/database.php`.
4. Sesuaikan konfigurasi database dengan MySQL lokal, seperti host, port, username, dan password.
5. Letakkan folder project di folder server lokal, misalnya `htdocs` jika menggunakan XAMPP.
6. Jalankan Apache dan MySQL.
7. Buka aplikasi melalui browser.

Contoh alamat:

`http://localhost/project_php/public/index.php`

Catatan

Aplikasi ini fokus pada CRUD tabel `ps`. Beberapa tabel lain tetap ada di database karena merupakan bagian dari rancangan database POS rental PS, tetapi belum semuanya ditampilkan dalam aplikasi PHP.

Input pada proses tambah dan edit sudah diberi validasi sederhana. Tipe PS dan status tidak boleh kosong, sedangkan tarif per jam harus berupa angka dan lebih dari 0.
