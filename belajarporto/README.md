# Tugas-PWL — Website Portofolio Pribadi (PHP Native)

Website portofolio pribadi milik **Rafa Arya Satya**, dibangun murni
menggunakan **PHP Native** (tanpa framework), HTML5, CSS3, JavaScript, dan
Bootstrap 5. Desain UI menggunakan tema **"Slate & Teal"** — modern, elegan,
dan minimalis.

## ✨ Fitur Utama

- Desain modern dengan efek **glassmorphism** & soft shadow
- Navbar transparan yang berubah warna saat di-scroll
- **Dark Mode / Light Mode** (tersimpan di localStorage)
- **Typing animation** pada teks profesi di halaman Home
- Animasi scroll reveal menggunakan **AOS (Animate On Scroll)**
- Form kontak dengan validasi **JavaScript (client-side)** dan
  **PHP (server-side)**, beserta pesan sukses/gagal
- Loading screen saat website pertama kali dibuka
- Tombol **Back to Top**
- Fully responsive (mobile, tablet, desktop)
- Tidak menggunakan database — seluruh data ditulis di file PHP
  (`includes/config.php`)

## 📁 Struktur Folder

```
Tugas-PWL/
├── index.php           # Halaman Home
├── about.php            # Halaman Tentang Saya
├── contact.php           # Halaman Kontak
├── includes/
│   ├── config.php         # Seluruh data pribadi (nama, biodata, timeline, dsb)
│   ├── header.php         # Head + Navbar (dipakai di semua halaman)
│   └── footer.php         # Footer + script (dipakai di semua halaman)
├── css/
│   └── style.css          # Seluruh styling kustom
├── js/
│   └── script.js          # Seluruh interaksi JavaScript
├── images/                # Gambar (foto profil)
├── assets/                # File CV (PDF)
└── README.md
```

> **Catatan:** Halaman Skill dan Project telah dihapus sesuai permintaan.
> Menu navigasi kini hanya berisi Home, Tentang Saya, dan Kontak. Link
> LinkedIn dan GitHub juga telah dihapus dari seluruh halaman (footer &
> kontak); sosial media yang tersedia adalah WhatsApp, Instagram, dan Email.

## 🚀 Cara Menjalankan (XAMPP / Laragon)

### Menggunakan XAMPP
1. Copy folder `Tugas-PWL` ke dalam folder `htdocs` (biasanya di `C:\xampp\htdocs\`).
2. Jalankan **Apache** melalui XAMPP Control Panel.
3. Buka browser dan akses: `http://localhost/Tugas-PWL/`

### Menggunakan Laragon
1. Copy folder `Tugas-PWL` ke dalam folder `www` (biasanya di `C:\laragon\www\`).
2. Jalankan Laragon, pastikan Apache/Nginx aktif.
3. Buka browser dan akses: `http://localhost/Tugas-PWL/`

> Tidak diperlukan konfigurasi database apa pun karena seluruh data
> disimpan langsung dalam kode PHP.

## ✏️ Cara Mengubah Data (Kustomisasi)

Seluruh data pribadi (nama, email, sosial media, biodata, timeline, dan
organisasi) berada dalam satu file agar mudah diedit:

```
includes/config.php
```

Cukup ubah nilai pada array `$data_pribadi`, `$biodata`, `$timeline`,
`$organisasi`, dan `$hobi` sesuai kebutuhan Anda.

Untuk mengganti foto profil, letakkan gambar Anda di folder `images/` lalu
perbarui path-nya di `index.php`/`about.php`. Untuk mengganti file CV,
letakkan file PDF Anda di folder `assets/` lalu perbarui `cv_file` pada
`config.php`.

## 🎨 Tema Warna

| Elemen              | Warna                        |
|---------------------|------------------------------|
| Primary (aksen)     | Teal `#0D9488`               |
| Primary Dark        | Teal Gelap `#0F766E`         |
| Teks Judul          | Slate Gelap `#0F172A`        |
| Background          | Putih Kebiruan `#F8FAFC`     |
| Footer              | Slate Gelap `#0F172A`        |

Dark Mode menggunakan palet biru gelap (`#0B1220`) dengan aksen teal yang
sama agar tetap konsisten.

## 🛠️ Teknologi yang Digunakan

- PHP Native (tanpa framework)
- HTML5 semantik
- CSS3 (custom, dengan CSS variables untuk tema warna & dark mode)
- JavaScript (vanilla, tanpa library tambahan selain AOS)
- Bootstrap 5 (grid & komponen dasar)
- Font Awesome (ikon)
- Google Fonts — Space Grotesk (judul) & Inter (isi teks)
- AOS (Animate On Scroll) untuk animasi scroll reveal

## 📌 Catatan

- Gambar foto profil pada folder `images/` merupakan **placeholder
  berbentuk SVG**. Silakan ganti dengan foto asli Anda.
- File `assets/CV-Rafa-Arya-Satya.pdf` adalah CV yang diunggah pengguna.
- Proyek ini tidak menggunakan database sesuai ketentuan tugas; form
  kontak hanya memvalidasi & menampilkan pesan konfirmasi, tidak
  menyimpan data secara permanen.

---
Dibuat sebagai tugas mata kuliah Pemrograman Web Lanjut (PWL).
