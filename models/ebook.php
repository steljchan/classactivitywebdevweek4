<?php
require_once __DIR__ . "/Buku.php";

class ebook extends Buku {
    private $formatFile;
    private $ukuranFile;

    public function __construct($id, $judul, $penulis, $penerbit, $tahun, $cover, $formatFile, $ukuranFile) {
        parent::__construct($id, $judul, $penulis, $penerbit, $tahun, $cover);
        $this->formatFile = $formatFile;
        $this->ukuranFile = $ukuranFile;
    }

    public function tampilkanData() {
        echo "<div class='card digital'>
                <img src='{$this->cover}' alt='{$this->judul}' class='cover'>
                <div class='info'>
                    <h3>{$this->judul} <span class='tag'>E-Book</span></h3>
                    <p><b>ID:</b> {$this->id}</p>
                    <p><b>Penulis:</b> {$this->penulis}</p>
                    <p><b>Penerbit:</b> {$this->penerbit}</p>
                    <p><b>Tahun:</b> {$this->tahun}</p>
                    <p><b>Format:</b> {$this->formatFile}</p>
                    <p><b>Ukuran:</b> {$this->ukuranFile} MB</p>
                </div>
              </div>";
    }
}
