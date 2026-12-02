<?php
class Hewan {
    private $nama;
    private $umur;
    public function setNama($nama) {
        $this->nama = $nama;
    }
    public function setUmur($umur) {
        $this->umur = $umur;
    }

    public function getNama() {
        return $this->nama;
    }
    public function getUmur() {
        return $this->umur;
    }
    public function getSuara() {
        return "kosong";
    }
}
class Kucing extends Hewan {
    public function getSuara() {
        return "MIAUUUUU MIAUUUUUUUU";
    }
}
class Anjing extends Hewan {
    public function getSuara() {
        return "GUKKKK GUKKKK GUKKKK";
    }
}
