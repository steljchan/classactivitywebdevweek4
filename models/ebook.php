<?php
require_once __DIR__ . "/Buku.php";

class Ebook extends Buku {
    private $formatFile;
    private $ukuranFile;

    public function __construct($id, $judul, $penulis, $penerbit, $tahun, $cover, $formatFile, $ukuranFile) {
        parent::__construct($id, $judul, $penulis, $penerbit, $tahun, $cover);
        $this->formatFile = $formatFile;
        $this->ukuranFile = $ukuranFile;
    }

    // Getter & Setter
    public function getFormatFile() { return $this->formatFile; }
    public function setFormatFile($formatFile) { $this->formatFile = $formatFile; }

    public function getUkuranFile() { return $this->ukuranFile; }
    public function setUkuranFile($ukuranFile) { $this->ukuranFile = $ukuranFile; }

    public function tampilkanData() {
        echo "<div class='card digital'>
                <img src='{$this->getCover()}' alt='{$this->getJudul()}' class='cover'>
                <div class='info'>
                    <h3>{$this->getJudul()} <span class='tag'>E-Book</span></h3>
                    <p><b>ID:</b> {$this->getId()}</p>
                    <p><b>Penulis:</b> {$this->getPenulis()}</p>
                    <p><b>Penerbit:</b> {$this->getPenerbit()}</p>
                    <p><b>Tahun:</b> {$this->getTahun()}</p>
                    <p><b>Format:</b> {$this->formatFile}</p>
                    <p><b>Ukuran:</b> {$this->ukuranFile} MB</p>
                </div>
              </div>";
    }
}
