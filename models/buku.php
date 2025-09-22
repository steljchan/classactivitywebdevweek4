<?php
require_once __DIR__ . "/../interface/TampilData.php";

class Buku implements TampilData {
    protected $id;
    protected $judul;
    protected $penulis;
    protected $penerbit;
    protected $tahun;
    protected $cover;
    
    public function __construct($id, $judul, $penulis, $penerbit, $tahun, $cover) {
        $this->id = $id;
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->penerbit = $penerbit;
        $this->tahun = $tahun;
        $this->cover = $cover;
    }
    
    public function tampilkanData() {
        echo "<div class='card'>
                <img src='{$this->cover}' alt='{$this->judul}' class='cover'>
                <div class='info'>
                    <h3>{$this->judul}</h3>
                    <p><b>ID:</b> {$this->id}</p>
                    <p><b>Penulis:</b> {$this->penulis}</p>
                    <p><b>Penerbit:</b> {$this->penerbit}</p>
                    <p><b>Tahun:</b> {$this->tahun}</p>
                </div>
              </div>";
    }
}
