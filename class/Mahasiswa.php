<?php
class Mahasiswa {
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }
    public function tampilkanData() {
        return "NIM: {$this->nim} | Nama: {$this->nama} | Program Studi: {$this->programStudi}";
    }
    public function ubahProgramStudi($programStudi) {
        $this->programStudi = $programStudi;
    }
}
