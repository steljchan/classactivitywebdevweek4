<?php
require_once __DIR__ . "/../interface/TampilData.php";

abstract class Koleksi implements TampilData {
    protected $id;
    protected $judul;
    protected $cover;

    public function __construct($id, $judul, $cover) {
        $this->id = $id;
        $this->judul = $judul;
        $this->cover = $cover;
    }

    // Getter & Setter
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getJudul() { return $this->judul; }
    public function setJudul($judul) { $this->judul = $judul; }

    public function getCover() { return $this->cover; }
    public function setCover($cover) { $this->cover = $cover; }

    // Abstract method wajib diimplementasi anak
    abstract public function tampilkanData();
}
