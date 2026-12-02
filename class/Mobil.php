<?php
class Mobil {
    private $warna;
    private $merk;
    private $harga;
    public function __construct($warna = 'Biru', $merk = 'BMW', $harga = 10000000) {
        $this->warna=$warna; $this->merk=$merk; $this->harga=$harga;
    }
    public function gantiWarna($warnaBaru) { $this->warna=$warnaBaru; }
    public function tampilkanInfo() {
        return 'Merk: '.htmlspecialchars($this->merk, ENT_QUOTES, 'UTF-8').
            '<br>Warna: '.htmlspecialchars($this->warna, ENT_QUOTES, 'UTF-8').
            '<br>Harga: Rp '.number_format($this->harga,0,',','.');
    }
}
