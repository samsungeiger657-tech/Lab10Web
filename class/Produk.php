<?php
class Produk {
    private $kode; private $nama; private $harga; private $stok;
    public function __construct($kode,$nama,$harga,$stok) {
        $this->kode=$kode; $this->nama=$nama; $this->harga=max(0,(float)$harga); $this->stok=max(0,(int)$stok);
    }
    public function ubahHarga($harga) { if ($harga>=0) $this->harga=(float)$harga; }
    public function tambahStok($jumlah) { if ($jumlah>0) $this->stok+=(int)$jumlah; }
    public function tampilkanInfo() {
        return htmlspecialchars($this->kode.' - '.$this->nama,ENT_QUOTES,'UTF-8').
            ' | Harga: Rp '.number_format($this->harga,0,',','.').' | Stok: '.$this->stok;
    }
}
