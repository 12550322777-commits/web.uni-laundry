SISTEM INFORMASI MANAJEMEN PELAYANAN LAUNDRY - UNI LAUNDRY
Dibuat berdasarkan makalah kelompok: Analisis dan Perancangan Sistem Informasi Manajemen Pelayanan Laundry Berbasis Web pada Uni Laundry.

KEBUTUHAN
- XAMPP (Apache dan MySQL)
- Browser
- VS Code (opsional, untuk mengedit kode)

CARA MENJALANKAN
1. Ekstrak folder uni_laundry_web ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, pilih file sql/uni_laundry.sql, lalu klik Import/Go.
5. Buka http://localhost/uni_laundry_web/login.php

AKUN DEMO (password semua: password)
Admin   : admin@unilaundry.test
Pelanggan: pelanggan@unilaundry.test
Pemilik : pemilik@unilaundry.test

FITUR
- Login dengan tiga peran: admin, pelanggan, pemilik.
- Data pelanggan (admin/pemilik).
- Pengelolaan jenis layanan dan tarif.
- Input transaksi, pencatatan item dan kondisi pakaian, hitung total otomatis.
- Pembaruan status laundry.
- Konfirmasi pembayaran tunai/QRIS oleh admin.
- Pelanggan melihat riwayat dan status pesanan.
- Pengaduan pakaian hilang, rusak, atau tertukar dan pelacakan tiket.
- Laporan transaksi dan pendapatan berdasarkan rentang tanggal.

CATATAN PENTING
- Sistem ini adalah prototipe implementasi untuk tugas kuliah, bukan sistem produksi.
- Sesuai batasan makalah, pembayaran masih dicatat/dikonfirmasi di lokasi; belum memakai payment gateway.
- QRIS merupakan metode pembayaran yang dicatat, bukan integrasi QRIS otomatis.
- Notifikasi otomatis WhatsApp/email, unggah foto bukti pengaduan, QR code aktual, dan layanan antar-jemput belum diimplementasikan.
- Harga awal layanan merupakan data contoh dan harus disesuaikan dengan tarif Uni Laundry hasil wawancara.
- Ubah password akun demo dan konfigurasi keamanan sebelum digunakan sungguhan.
