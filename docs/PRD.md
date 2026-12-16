# PRD Portal Institusi Politeknik Negeri Banjarmasin

## 1. Latar Belakang dan Tujuan

Portal Institusi Politeknik Negeri Banjarmasin merupakan website resmi yang dikembangkan sebagai pusat informasi kampus. Website ini bertujuan untuk memudahkan calon mahasiswa, mahasiswa, orang tua, dan masyarakat dalam memperoleh informasi mengenai profil kampus, program pendidikan, fasilitas, berita, serta berbagai kegiatan akademik dan nonakademik.

## 2. Pengguna

- **Pengunjung:** calon mahasiswa, mahasiswa, alumni, orang tua, dan masyarakat umum.
- **Editor:** bertugas mengelola berita, pengumuman, serta informasi kegiatan kampus.
- **Admin:** bertugas mengelola seluruh konten website dan akun pengguna.

## 3. Fitur Publik

- Beranda yang menampilkan hero slider, sambutan pimpinan, berita terbaru, pengumuman, dan testimoni.
- Profil kampus yang berisi sejarah, visi, dan misi Politeknik Negeri Banjarmasin.
- Informasi program studi dan jurusan.
- Informasi fasilitas dan sarana prasarana kampus.
- Daftar dan detail berita serta fitur pencarian berita.
- Footer yang berisi alamat kampus dan tautan sistem informasi.

## 4. Fitur Admin

- Login dan dashboard admin.
- CRUD hero slider.
- CRUD sambutan pimpinan.
- CRUD profil, visi, dan misi.
- CRUD berita dan pengumuman.
- CRUD program studi.
- CRUD fasilitas kampus.
- CRUD testimoni.
- CRUD tautan sistem informasi.
- CRUD pengguna.

## 5. Hak Akses

- **Admin:** memiliki akses untuk mengelola seluruh fitur dan pengguna.
- **Editor:** memiliki akses untuk mengelola berita dan pengumuman.

## 6. Data

- `users`
- `posts`
- `pages`
- `study_programs`
- `facilities`
- `hero_slides`
- `testimonials`
- `site_links`

## 7. Kebutuhan Non-Fungsional

- Website responsif dan dapat digunakan melalui komputer maupun perangkat mobile.
- Memiliki validasi data pada sisi server.
- Menggunakan perlindungan CSRF.
- Password pengguna disimpan dalam bentuk hash.
- Menggunakan paginasi untuk daftar data.
- Setiap berita memiliki slug yang unik.
- Memiliki navigasi yang mudah dipahami.

## 8. Teknologi

Laravel 13, Blade, Tailwind CSS, Alpine.js, dan MySQL sebagai database lokal.

Kode harus dapat digunakan pada PostgreSQL dengan memanfaatkan Eloquent dan menghindari penggunaan SQL khusus MySQL.

## 9. Di Luar Lingkup

- Sistem Penerimaan Mahasiswa Baru (PMB) secara online.
- Sistem Informasi Akademik (SIAKAD).
- Sistem pembayaran uang kuliah.
- Pengelolaan nilai dan KRS mahasiswa.

## 10. Kriteria Selesai

- Konten yang ditambahkan atau diperbarui oleh admin dapat ditampilkan pada halaman publik.
- Pengunjung dapat melihat informasi profil, program studi, fasilitas, berita, dan pengumuman.
- Editor tidak dapat mengakses halaman manajemen pengguna dan mendapatkan respons 403.
- Website dapat ditampilkan dengan baik pada ukuran layar 360 px dan 1366 px.

## 11. Fitur Khas Institusi

**Galeri Prestasi dan Kegiatan Mahasiswa**

Fitur ini menjadi ciri khas Portal Institusi Politeknik Negeri Banjarmasin yang menyediakan informasi mengenai berbagai prestasi dan kegiatan mahasiswa, baik di bidang akademik maupun nonakademik.

Fitur ini memiliki beberapa fungsi:
- Menampilkan dokumentasi kegiatan mahasiswa di lingkungan kampus.
- Menampilkan informasi prestasi mahasiswa dalam kompetisi atau perlombaan.
- Menyediakan foto, judul kegiatan atau prestasi, tanggal, dan deskripsi.
- Memungkinkan admin dan editor menambahkan, mengubah, serta menghapus informasi kegiatan dan prestasi mahasiswa.

**Kriteria Keberhasilan:**
- Pengunjung dapat melihat galeri kegiatan dan prestasi mahasiswa.
- Admin dan editor dapat mengelola konten galeri melalui dashboard.
- Informasi yang ditambahkan dapat ditampilkan pada halaman publik.