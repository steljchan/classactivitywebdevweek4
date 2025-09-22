<?php
require_once __DIR__ . "/Koleksi.php";

class Buku extends Koleksi {
    private $penulis;
    private $penerbit;
    private $tahun;

    public function __construct($id, $judul, $penulis, $penerbit, $tahun, $cover) {
        parent::__construct($id, $judul, $cover);
        $this->penulis = $penulis;
        $this->penerbit = $penerbit;
        $this->tahun = $tahun;
    }

    // Getter & Setter
    public function getPenulis() { return $this->penulis; }
    public function setPenulis($penulis) { $this->penulis = $penulis; }

    public function getPenerbit() { return $this->penerbit; }
    public function setPenerbit($penerbit) { $this->penerbit = $penerbit; }

    public function getTahun() { return $this->tahun; }
    public function setTahun($tahun) { $this->tahun = $tahun; }

    public function tampilkanData() {
        echo "<div class='card'>
                <img src='{$this->getCover()}' alt='{$this->getJudul()}' class='cover'>
                <div class='info'>
                    <h3>{$this->getJudul()}</h3>
                    <p><b>ID:</b> {$this->getId()}</p>
                    <p><b>Penulis:</b> {$this->penulis}</p>
                    <p><b>Penerbit:</b> {$this->penerbit}</p>
                    <p><b>Tahun:</b> {$this->tahun}</p>
                </div>
              </div>";
    }
}
