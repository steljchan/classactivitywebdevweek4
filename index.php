<?php
require_once "models/buku.php";
require_once "models/ebook.php";
require_once "models/majalah.php";
require_once "perpustakaan.php";

// ==== TEST DATA ====
$buku1 = new Buku(1, "Belajar PHP OOP", "Andi", "Informatika Press", 2022, "pics\buku1.jpeg");
$buku2 = new Buku(2, "Algoritma dan Struktur Data", "Budi", "Tekno Media", 2021, "pics\buku2.jpeg");

$ebook1 = new ebook(3, "AI untuk Pemula", "Citra", "AI Publisher", 2023, "pics\buku3.jpeg", "PDF", 5);

$majalah1 = new majalah(4, "Teknologi Masa Depan", "Edisi 15", "Tech Media", "pics\buku4.jpeg");

$perpus = new Perpustakaan("Perpus Kampus");
$perpus->tambahKoleksi($buku1);
$perpus->tambahKoleksi($buku2);
$perpus->tambahKoleksi($ebook1);
$perpus->tambahKoleksi($majalah1);

$perpus->tampilkanPerpustakaan();
