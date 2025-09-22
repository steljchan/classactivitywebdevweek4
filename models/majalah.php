<?php
require_once __DIR__ . "/Koleksi.php";

class Majalah extends Koleksi {
    private $edisi;
    private $penerbit;

    public function __construct($id, $judul, $edisi, $penerbit, $cover) {
        parent::__construct($id, $judul, $cover);
        $this->edisi = $edisi;
        $this->penerbit = $penerbit;
    }

    // Getter & Setter
    public function getEdisi() { return $this->edisi; }
    public function setEdisi($edisi) { $this->edisi = $edisi; }

    public function getPenerbit() { return $this->penerbit; }
    public function setPenerbit($penerbit) { $this->penerbit = $penerbit; }

    public function tampilkanData() {
        echo "<div class='card majalah'>
                <img src='{$this->getCover()}' alt='{$this->getJudul()}' class='cover'>
                <div class='info'>
                    <h3>{$this->getJudul()} <span class='tag'>Majalah</span></h3>
                    <p><b>ID:</b> {$this->getId()}</p>
                    <p><b>Edisi:</b> {$this->edisi}</p>
                    <p><b>Penerbit:</b> {$this->penerbit}</p>
                </div>
              </div>";
    }
}
