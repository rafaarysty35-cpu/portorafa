<?php
/**
 * ==========================================================
 * FILE KONFIGURASI DATA PRIBADI
 * ==========================================================
 * Semua data pribadi (nama, kontak, dsb) diletakkan di sini
 * agar mudah diubah tanpa perlu mengedit banyak file.
 * Tidak menggunakan database, murni array PHP native.
 * ==========================================================
 */

// Data identitas utama
$data_pribadi = [
    'nama'        => 'Rafa Arya Satya',
    'inisial'     => 'RAS',
    'profesi'     => ['Mahasiswa', 'Web Developer', 'UI Designer'],
    'deskripsi'   => 'Saya adalah mahasiswa teknik informatika yang antusias dalam membangun website modern, fungsional, dan enak dipandang. Fokus saya adalah menggabungkan logika pemrograman dengan desain yang rapi.',
    'email'       => 'rafa25arya@email.com',
    'whatsapp'    => '089699300557',
    'instagram'   => 'https://instagram.com/raaryasss',
    'facebook'    => 'https://www.facebook.com/share/1B6Rp1fgMz/',
    'lokasi'      => 'Komplek Pos dan Giro Karanggan, Citeureup, Bogor, Jawa Barat, Indonesia',
    'cv_file'     => 'assets/CV-Rafa-Arya-Satya.pdf',
];

// Data biodata untuk halaman About
$biodata = [
    'tempat_lahir'   => 'Jakarta',
    'tanggal_lahir'  => '31 Januari 2005',
    'jenis_kelamin'  => 'Laki-laki',
    'alamat'         =>  'Citeureup Bogor, Jawa Barat, Indonesia',
    'status'         => 'Mahasiswa Aktif',
];

// Data lokasi / peta
$maps = [
    'alamat' => 'GVGF+8W Citeureup, Bogor Regency, West Java',
    'zoom'   => 17,
];

// Data pendidikan (dipakai untuk timeline)
$timeline = [
    [
        'tahun' => '2016 - 2019',
        'judul' => 'SMPN 01 Citeureup',
        'icon' => 'fa-school',
    ],
    [
        'tahun' => '2019 - 2020',
        'judul' => 'SMA Plus PGRI Cibinong (Jurusan MIPA)',
        'icon' => 'fa-school',
    ],
    [
        'tahun' => '2020 - 2022',
        'judul' => 'SMA Muhammadiyah 01 Purbalingga (Jurusan MIPA)',
        'icon' => 'fa-graduation-cap',
    ],
    [
        'tahun' => '2023 - Sekarang',
        'judul' => 'S1 Teknik Informatika Universitas Indraprasta PGRI',
        'icon' => 'fa-university',
    ],
];

// Data hobi
$hobi = ['Coding', 'Mendengarkan rilisan fisik', 'Fotografi', 'Bermain Game'];


