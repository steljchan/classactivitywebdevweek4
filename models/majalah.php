<?php
require_once __DIR__ . "/../interface/TampilData.php";

class Majalah implements TampilData {
    private $id;
    private $judul;
    private $edisi;
    private $penerbit;
    private $cover;

    public function __construct($id, $judul, $edisi, $penerbit, $cover) {
        $this->id = $id;
        $this->judul = $judul;
        $this->edisi = $edisi;
        $this->penerbit = $penerbit;
        $this->cover = $cover;
    }

    public function tampilkanData() {
        echo "<div class='card majalah'>
                <img src='{$this->cover}' alt='{$this->judul}' class='cover'>
                <div class='info'>
                    <h3>{$this->judul} <span class='tag'>Majalah</span></h3>
                    <p><b>ID:</b> {$this->id}</p>
                    <p><b>Edisi:</b> {$this->edisi}</p>
                    <p><b>Penerbit:</b> {$this->penerbit}</p>
                </div>
              </div>";
    }
}
