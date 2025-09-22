<?php
require_once __DIR__ . "/interface/TampilData.php";

class Perpustakaan {
    private $nama;
    private $koleksi;

    public function __construct($nama, $koleksi = []) {
        $this->nama = $nama;
        $this->koleksi = $koleksi;
    }

    public function tambahKoleksi(TampilData $item) {
        $this->koleksi[] = $item;
    }

    public function tampilkanPerpustakaan() {
        echo "<!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <title>Perpustakaan {$this->nama}</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #e3f2fd; /* Baby blue pastel */
                    margin: 0;
                    padding: 20px;
                    text-align: center;
                }
                h2 {
                    color: #0277bd;
                }
                .container {
                    display: flex;
                    flex-wrap: wrap;
                    justify-content: center;
                    gap: 20px;
                }
                .card {
                    background: #ffffff;
                    border-radius: 12px;
                    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                    width: 220px;
                    overflow: hidden;
                    transition: transform 0.2s;
                }
                .card:hover {
                    transform: translateY(-5px);
                }
                .cover {
                    width: 100%;
                    height: 150px;
                    object-fit: cover;
                }
                .info {
                    padding: 15px;
                    text-align: left;
                }
                .info h3 {
                    margin: 0 0 10px;
                    color: #01579b;
                }
                .tag {
                    background: #81d4fa;
                    color: #01579b;
                    font-size: 12px;
                    padding: 2px 6px;
                    border-radius: 8px;
                }
            </style>
        </head>
        <body>
            <h2>📚 Perpustakaan: {$this->nama}</h2>
            <div class='container'>";
        
        if (empty($this->koleksi)) {
            echo "<p>Belum ada koleksi.</p>";
        } else {
            foreach ($this->koleksi as $item) {
                $item->tampilkanData();
            }
        }
        echo "</div></body></html>";
    }
}
