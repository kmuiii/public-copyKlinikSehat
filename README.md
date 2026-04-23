# Paket 3 - SISTEM RESERVASI KLINIK (KlinikSehat)

Program `KlinikSehat` ini dibuat sebagai bagian dari tugas mata kuliah Pemrograman Web II. Program ini merupakan implementasi dari penggunaan Framework Laravel 13 untuk membangun sebuah aplikasi web full-stack. Program ini telah mengimplementasikan MVC dimana terbagi menjadi Models, Views, dan Controllers. Selain itu juga terbagi menjadi 3 Role yaitu Admin, Dokter, dan Pasien. Masing-masing role memiliki fitur yang berbeda-beda sesuai dengan kebutuhan. Role Admin dapat menambahkan dokter dan spesialisasi, Role Dokter dapat melihat jadwal dan mengisi rekam medis, dan Role Pasien dapat melakukan booking appointment.

## Deskripsi Studi Kasus
Klinik Pratama di Purwokerto memiliki 5 Dokter dengan spesialisasi berbeda. Pendaftaran pasien masih menual dengan nomor antrian kertas, sehingga sering terjadi overbooking dan antrian tidak tertata.

## Gambaran Relasi Antar Model
![Relasi Antar Model](storage/app/public/image.png)

## Fitur yang Terimplementasi
1. Autentikasi (Admin, Dokter, Pasien) dengan Breeze
2. CRUD Spesialisasi & Dokter (profil, bio, foto)
3. CRUD Jadwal Dokter (hari, jam mulai, jam selesai, kuota pasien/sesi)
4. Booking Appointment: pasien pilih dokter pilih tanggal → pilih sesi jadwal
5. Halaman antrian hari ini (realtime, bisa di-refresh)
6. Input rekam medis oleh dokter setelah pasien diperiksa
7. Riwayat kunjungan pasien (pasien hanya bisa lihat miliknya)
8. Laporan kunjungan per dokter (export PDF)
9. Validasi: kuota sesi sudah penuh booking ditolak
10. Validasi: pasien tidak boleh double-booking di tanggal yang sama pada dokter yang sama
11. Validasi: jadwal dokter tidak boleh overlap (misal jadwal 09:00-12:00 tidak bisa dibuat jika sudah ada 10:00-11:00 di hari yang sama)
12. Dokter hanya bisa melihat & mengisi rekam medis untuk pasien yang appointment-nya di dokter tsb
13. Status appointment: 'booked', 'checked_in', 'examined', 'done', 'no_show', 'cancelled'
14. auto generate nomor antrian per dokter per tanggal (A-001, A-002, ...) reset setiap hari

## Demo
Link Demo: https://youtu.be/Vb5aSWa35gU

