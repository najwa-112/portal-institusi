# Dokumentasi Desain — Portal Institusi Politeknik Negeri Banjarmasin (Poliban)

Dokumen ini disusun berdasarkan **Poliban Portal — Design System** (`assets/canvas_node_node_11985372963373693077`) dan metadata proyek **portal-institusi** (`projects/13877553926830144527`) dari Google Stitch.

---

## 1. Gambaran Umum

Sistem desain **Poliban Portal** dirancang untuk mencerminkan identitas resmi, modern, bersih, dan terpercaya **Politeknik Negeri Banjarmasin (Poliban)**. Antarmuka melayani calon mahasiswa, mahasiswa aktif, dosen, mitra industri, serta administrator konten kampus.

Gaya visual mengadopsi pendekatan **Corporate / Modern** yang terstruktur:
- Tata letak grid yang rapi dengan ruang putih (*whitespace*) yang lega untuk keterbacaan optimal.
- Hierarki tipografi yang tegas antara judul bergaya display (*Alata*) dan teks antarmuka/isi (*Instrument Sans*).
- Kombinasi **Biru Tua** sebagai identitas institusional utama dan **Kuning Emas** sebagai aksen penanda prestasi, sorotan, dan tindakan prioritas.

---

## 2. Daftar Halaman (Screens) di Google Stitch

Seluruh screen menggunakan target perangkat `DESKTOP` dengan lebar kanvas `1280px`:

| No | Judul Halaman | Screen ID | Dimensi (px) | File HTML Target |
| --- | --- | --- | --- | --- |
| 1 | `1. Beranda Portal Poliban` | `node_5025734424653496853` | `1280 × 3039` | `html/01-beranda-portal-poliban.html` |
| 2 | `2. Profil Kampus (Sejarah, Visi & Misi)` | `node_11474791372730774031` | `1280 × 1727` | `html/02-profil-kampus.html` |
| 3 | `3a. Daftar Berita Kampus` | `node_16380550267916955528` | `1280 × 1518` | `html/03a-daftar-berita-kampus.html` |
| 4 | `3b. Detail Berita Kampus` | `node_5481173630995677761` | `1280 × 1289` | `html/03b-detail-berita-kampus.html` |
| 5 | `4. Program Studi & Fasilitas Kampus` | `node_8569237896210358609` | `1280 × 1024` | `html/04-program-studi-dan-fasilitas.html` |
| 6 | `5. Galeri Prestasi & Kegiatan Mahasiswa` | `node_5642600786237486016` | `1280 × 1024` | `html/05-galeri-prestasi-dan-kegiatan.html` |
| 7 | `6. Login Admin Portal` | `node_14294435836016827434` | `1280 × 1024` | `html/06-login-admin-portal.html` |
| 8 | `7. Dashboard Admin` | `node_13602207416997411240` | `1280 × 1024` | `html/07-dashboard-admin.html` |
| 9 | `8. Kelola Konten Admin (Tabel & Formulir)` | `node_3095588262578859488` | `1280 × 1024` | `html/08-kelola-konten-admin.html` |

---

## 3. Palet Warna (*Colors*)

Palet warna berpusat pada **Biru Tua** (`#00173B` / `#0F2C59`) sebagai warna utama institusi dan **Kuning Emas** (`#F6BE2C`) sebagai warna aksen.

### 3.1 Warna Aksen & Semantik Global

| Token | Hex | Pasangan Teks (`on-*`) | Hex Pasangan | Kegunaan |
| --- | --- | --- | --- | --- |
| `accent` | `#F6BE2C` | `on-accent` | `#251A00` | Lencana prestasi, garis aksen aktif, sorotan pengumuman, tombol CTA aksen |
| `accent-container` | `#FFEFD4` | `on-accent-container` | `#3F2E00` | Latar kontainer lencana status / sorotan hangat |
| `success` | `#166534` | `on-success` | `#FFFFFF` | Indikator keberhasilan |
| `success-container` | `#DCFCE7` | `on-success-container` | `#14532D` | Latar lencana status `Terbit` / berhasil |
| `warning` | `#977100` | `on-warning` | `#060606` | Indikator peringatan |
| `warning-container` | `#FEF3C7` | `on-warning-container` | `#451A03` | Latar lencana status `Draf` / peringatan |

### 3.2 Skema Warna Terang (*Light Theme*)

| Token | Hex | Keterangan |
| --- | --- | --- |
| `primary` | `#00173B` | Navbar, footer, tajuk utama, tombol primer, sidebar admin |
| `on-primary` | `#FFFFFF` | Teks/ikon di atas `primary` |
| `primary-container` | `#0F2C59` | Variasi container primer, hover tombol primer, placeholder visual |
| `on-primary-container` | `#D8E2FF` | Teks/ikon di atas `primary-container` |
| `secondary` | `#565E73` | Aksi dan elemen pendukung sekunder |
| `on-secondary` | `#FFFFFF` | Teks di atas `secondary` |
| `secondary-container` | `#DAE2FB` | Latar highlight baris terpilih / chip sekunder |
| `on-secondary-container` | `#131B2D` | Teks di atas `secondary-container` |
| `tertiary` | `#785A00` | Teks metadata aksen / kategori |
| `on-tertiary` | `#FFFFFF` | Teks di atas `tertiary` |
| `tertiary-container` | `#FFDF9D` | Hover tombol aksen / container tersier |
| `on-tertiary-container` | `#251A00` | Teks di atas `tertiary-container` |
| `error` | `#BA1A1A` | Status kesalahan & validasi gagal |
| `on-error` | `#FFFFFF` | Teks di atas `error` |
| `error-container` | `#FFDAD6` | Latar pesan kesalahan |
| `on-error-container` | `#93000A` | Teks di atas `error-container` |
| `background` | `#FAF9FD` | Latar utama halaman |
| `on-background` | `#1A1B1F` | Teks utama di atas latar halaman |
| `surface` | `#FAF9FD` | Latar permukaan dasar |
| `surface-dim` | `#DBD9DE` | Permukaan redup |
| `surface-bright` | `#FAF9FD` | Permukaan terang |
| `surface-container-lowest` | `#FFFFFF` | Permukaan kartu, input, dan tabel utama |
| `surface-container-low` | `#F4F3F7` | Header tabel, latar hover lembut |
| `surface-container` | `#EFEDF2` | Permukaan panel standar |
| `surface-container-high` | `#E9E7EC` | Latar elemen nonaktif / kontainer tinggi |
| `surface-container-highest` | `#E3E2E6` | Kontainer tingkat tertinggi |
| `on-surface` | `#1A1B1F` | Teks utama di atas permukaan |
| `surface-variant` | `#E0E2EC` | Variasi permukaan |
| `on-surface-variant` | `#44474F` | Teks sekunder, label kolom tabel, placeholder, ikon input |
| `outline` | `#747780` | Garis batas kontras sedang |
| `outline-variant` | `#C4C6D0` | Garis tepi halus (`1px`) pada kartu, input, dan pembagi tabel |
| `inverse-surface` | `#2F3034` | Permukaan kontras terbalik (mis. tooltip) |
| `inverse-on-surface` | `#F1F0F5` | Teks di atas `inverse-surface` |
| `inverse-primary` | `#AEC7FD` | Aksen primer pada permukaan terbalik |

### 3.3 Skema Warna Gelap (*Dark Theme*)

| Token | Hex | Pasangan / Catatan |
| --- | --- | --- |
| `primary` | `#AEC7FD` | `on-primary`: `#132F5D` |
| `primary-container` | `#0F2C59` | `on-primary-container`: `#D8E2FF` |
| `secondary` | `#BEC6DE` | `on-secondary`: `#283043` |
| `secondary-container` | `#40495D` | `on-secondary-container`: `#DAE2FB` |
| `tertiary` | `#F6BE2C` | `on-tertiary`: `#3F2E00` |
| `tertiary-container` | `#3B2A00` | `on-tertiary-container`: `#FFDF9D` |
| `error` | `#FFB4AB` | `on-error`: `#690005` |
| `error-container` | `#93000A` | `on-error-container`: `#FFDAD6` |
| `background` / `surface` / `surface-dim` | `#121316` | `on-background` / `on-surface`: `#E3E2E6` |
| `surface-bright` | `#38393D` | — |
| `surface-container-lowest` | `#0D0E11` | — |
| `surface-container-low` | `#1A1B1F` | — |
| `surface-container` | `#1E1F23` | — |
| `surface-container-high` | `#292A2D` | — |
| `surface-container-highest` | `#343538` | — |
| `surface-variant` | `#44474F` | `on-surface-variant`: `#C4C6D0` |
| `outline` | `#8E909A` | `outline-variant`: `#44474F` |
| `inverse-surface` | `#E3E2E6` | `inverse-on-surface`: `#2F3034`, `inverse-primary`: `#465E8E` |

---

## 4. Tipografi (*Typography*)

Sistem desain memadukan tiga jenis huruf:
1. **Alata** — Untuk judul dan tajuk (*display* & *headline*) agar berkarakter tegas dan modern.
2. **Instrument Sans** — Untuk judul kecil (*title*), teks isi (*body*), label formulir, tombol, dan tabel demi keterbacaan tinggi di desktop maupun mobile.
3. **Source Code Pro** — Untuk kode program studi, NIP/NIM, dan metadata teknis (*monospace*).

| Token | Font Family | Ukuran | Berat (*Weight*) | Line Height | Letter Spacing |
| --- | --- | --- | --- | --- | --- |
| `display-lg` | `Alata` | `48px` | `400` | `56px` | `-0.5px` |
| `display-lg-mobile` | `Alata` | `32px` | `400` | `38px` | `-0.25px` |
| `display-md` | `Alata` | `36px` | `400` | `44px` | `-0.25px` |
| `display-md-mobile` | `Alata` | `28px` | `400` | `34px` | `0px` |
| `headline-lg` | `Alata` | `30px` | `400` | `38px` | `0px` |
| `headline-md` | `Alata` | `24px` | `400` | `32px` | `0px` |
| `headline-sm` | `Alata` | `20px` | `400` | `28px` | `0px` |
| `title-lg` | `Instrument Sans` | `18px` | `600` | `26px` | `0px` |
| `title-md` | `Instrument Sans` | `16px` | `600` | `24px` | `0px` |
| `title-sm` | `Instrument Sans` | `14px` | `600` | `20px` | `0.1px` |
| `body-lg` | `Instrument Sans` | `16px` | `400` | `26px` | `0px` |
| `body-md` | `Instrument Sans` | `14px` | `400` | `22px` | `0px` |
| `body-sm` | `Instrument Sans` | `12px` | `400` | `18px` | `0.1px` |
| `label-lg` | `Instrument Sans` | `14px` | `600` | `20px` | `0.1px` |
| `label-md` | `Instrument Sans` | `12px` | `600` | `16px` | `0.2px` |
| `label-sm` | `Instrument Sans` | `11px` | `600` | `14px` | `0.3px` |
| `mono-md` | `Source Code Pro` | `13px` | `500` | `20px` | `0px` |

---

## 5. Jarak & Tata Letak (*Layout & Spacing*)

### 5.1 Grid & Struktur Halaman
- **Portal Publik:** Menggunakan **Fixed-Max-Width Grid** dengan lebar maksimum `1280px`, margin halaman horizontal `24px` di desktop dan `16px` di mobile, berbasis kelipatan `8px`.
- **Panel Admin:** Menggunakan tata letak **Sidebar Persisten** selebar `260px` pada desktop yang beralih menjadi laci navigasi (*drawer*) pada layar mobile/tablet.

### 5.2 Skala Jarak (*Spacing Tokens*)

| Token | Nilai | Kegunaan Umum |
| --- | --- | --- |
| `gutter-xs` | `4px` | Jarak mikro antar ikon dan label |
| `gutter-sm` | `8px` | Jarak antar elemen rapat dalam satu grup |
| `gutter-md` | `16px` | Margin horizontal mobile & padding internal standar |
| `gutter-lg` | `24px` | Gap antar kartu grid (`gap-6`) & margin horizontal desktop |
| `gutter-xl` | `32px` | Pemisah blok konten utama |
| `section` | `64px` | Jarak vertikal antar *section* halaman |
| `page-margin` | `24px` | Margin horizontal halaman desktop |

### 5.3 Elevasi, Kedalaman & Bentuk (*Elevation & Shapes*)
- **Elevasi (*Tonal Layers*):** Hierarki visual dibangun melalui lapisan permukaan (`surface` `#FAF9FD` → `surface-container-low` `#F4F3F7` → `surface-container-lowest` `#FFFFFF`) dengan garis tepi halus `1px` (`outline-variant` `#C4C6D0`). Bayangan lembut (*ambient shadow*) dibatasi hanya untuk elemen mengambang (dropdown menu, modal, hero card).
- **Radius Sudut (*Border Radius*):**
  - `sm`: `4px`
  - `DEFAULT`: `8px` (input field, tombol)
  - `md`: `12px` (kartu konten, kontainer tabel)
  - `lg`: `16px` (panel utama, modal)
  - `xl`: `24px`
  - `full`: `9999px` (lencana status, chip filter)

### 5.4 Gerak & Mikro-interaksi (*Motion*)
- `state-change`: `120ms`, `ease-out` (perubahan hover tombol/kartu).
- `surface-enter`: `250ms`, `cubic-bezier(0.2, 0, 0, 1)` (transisi slide hero dan panel tab).
- `surface-exit`: `150ms`, `cubic-bezier(0.3, 0, 1, 1)`.
- Menghormati preferensi aksesibilitas `prefers-reduced-motion`.

---

## 6. Komponen Antarmuka (*UI Components*)

Berdasarkan spesifikasi Design System (`components/*.html`) dan dukungan ikon **Material Symbols Outlined**:

1. **Badge (`badge`)**
   - `badge-numeric`: Pil bulat `min-w-[22px] h-[22px] rounded-full bg-accent text-on-accent` dengan `tabular-nums`.
   - `badge-status`: Pil kategori (mis. `Nasional`) dengan `bg-accent-container text-on-accent-container`.
   - `badge-success`: Status terbit (`Terbit`) dengan `bg-success-container text-on-success-container`.
   - `badge-warning`: Status draf (`Draf`) dengan `bg-warning-container text-on-warning-container`.
   - `badge-dot`: Penanda titik `w-2.5 h-2.5 rounded-full bg-accent`.

2. **Button (`button`)**
   - `button-primary`: `bg-light-primary text-light-on-primary px-5 py-2.5 rounded`, hover `bg-light-primary-container`, focus outline `2px`.
   - `button-accent`: CTA aksen `bg-accent text-on-accent`, hover `bg-light-tertiary-container`.
   - `button-secondary`: Outline `border border-light-outline-variant bg-light-surface-container-lowest text-light-primary`, hover `bg-light-surface-container-low`.
   - `button-primary-disabled`: `bg-light-surface-container-high text-light-on-surface-variant opacity-60 cursor-not-allowed`.
   - `button-icon`: Tombol ikon persegi `w-10 h-10 rounded border border-light-outline-variant`.
   - `button-with-icon`: Tombol primer dengan ikon Material Symbols `18px` (`gap-2`).

3. **Card (`card`)**
   - `card-elevated`: Kartu berita/artikel dengan area media atas (`h-44 bg-light-primary-container`), metadata kategori & tanggal (`label-md text-light-tertiary`), judul (`title-lg`), dan ringkasan (`body-md`) di atas `bg-light-surface-container-lowest border border-light-outline-variant rounded-md`.
   - `card-action`: Kartu pengumuman dengan header judul/subjudul, deskripsi, dan footer aksi (`border-t border-light-outline-variant`) berisi tombol primer.
   - `card-interactive` & `card-interactive-2`: Kartu tautan/aksi dengan efek hover `hover:border-light-primary hover:bg-light-surface-container-low`.

4. **Input Field (`input-field`)**
   - `input-field-text`: Label `label-md`, input `rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md`, focus `border-light-primary ring-1 ring-light-primary`, serta teks bantuan (`body-sm`).
   - `input-field-icon`: Input dengan ikon kiri Material Symbols `20px` (`pl-10 pr-3.5`).

5. **Table (`table`)**
   - `table-standard`: Kontainer `bg-light-surface-container-lowest border border-light-outline-variant rounded-md`, header `bg-light-surface-container-low`, baris pemisah `divide-y divide-light-outline-variant`, `tabular-nums` pada kolom tanggal/angka.
   - `table-interactive`: Mendukung atribut `aria-sort` pada header kolom yang dapat diurutkan.
   - `table-selectable`: Mendukung checkbox pilih semua dan sorotan baris terpilih (`bg-light-secondary-container/40`).

---

## 7. Strategi Konten & Suara (*Voice & Content*)

- **Nada suara:** Resmi, informatif, modern, dan ramah bagi sivitas akademika maupun masyarakat umum.
- **Kapitalisasi:** *Title Case* untuk judul halaman, nama program studi, dan item menu utama; *Sentence case* untuk paragraf berita, deskripsi fasilitas, dan label formulir.
- **Label tombol:** Frasa kata kerja aktif berbahasa Indonesia (misalnya `"Simpan Berita"`, `"Lihat Selengkapnya"`, `"Masuk ke Dashboard"`, `"Tambah Prestasi"`).
- **Format angka & tanggal:** Format tanggal Indonesia (`16 Desember 2026`), pemisah ribuan titik (`1.250 Mahasiswa`), dan `tabular-nums` pada tabel serta metrik.
