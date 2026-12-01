<?php
$namaToko = "BaliTech Peripheral";

$produk = [
    "MSE01" => [
        "nama"   => "Logitech G102 Lightsync Gaming Mouse",
        "harga"  => 275000,
        "diskon" => 10,
        "stok"   => 12,
        "ikon"   => "🖱️",
    ],
    "KBD01" => [
        "nama"   => "VortexSeries Mono 65% Mechanical Keyboard",
        "harga"  => 480000,
        "diskon" => 5,
        "stok"   => 7,
        "ikon"   => "⌨️",
    ],
    "HST01" => [
        "nama"   => "HyperX Cloud Stinger 2 Core Headset",
        "harga"  => 550000,
        "diskon" => 0,
        "stok"   => 5,
        "ikon"   => "🎧",
    ],
    "MON01" => [
        "nama"   => "KOORUI 24E3 24 Inch IPS 165Hz Monitor",
        "harga"  => 1650000,
        "diskon" => 10,
        "stok"   => 3, // Stok 3: pas untuk uji coba & screenshot batas stok pada klik ke-4
        "ikon"   => "🖥️",
    ],
    "PAD01" => [
        "nama"   => "Fantech Sven MP904 Deskmat Extended",
        "harga"  => 120000,
        "diskon" => 0,
        "stok"   => 15,
        "ikon"   => "⬛",
    ],
    "CAM01" => [
        "nama"   => "Logitech C270 HD 720p Webcam",
        "harga"  => 390000,
        "diskon" => 0,
        "stok"   => 0, // Stok 0: untuk menampilkan status 'Stok Habis' di katalog
        "ikon"   => "📷",
    ],
];

// Data pengguna: password disimpan dalam bentuk HASH, bukan teks asli.
// Akun latihan:
// - ega   / rahasia123
// - admin / rahasia123
// - ayu   / pembeli123
$pengguna = [
    "ega" => [
        "nama"     => "Egea Hadi Putra",
        "password" => '$2y$10$/3.oY4oYhWZhdCumVLvsQOuQRzV9CyjR6uYKZTfxutvIgJW0sxwbS',
    ],
    "admin" => [
        "nama"     => "Admin Toko",
        "password" => '$2y$10$/3.oY4oYhWZhdCumVLvsQOuQRzV9CyjR6uYKZTfxutvIgJW0sxwbS',
    ],
    "ayu" => [
        "nama"     => "Putu Ayu",
        "password" => '$2y$10$26lQ2sBMYhKmtSo4lcVVqOwhKRSZSOhKQahE7gMHc4sJ3wcjLuChq',
    ],
];