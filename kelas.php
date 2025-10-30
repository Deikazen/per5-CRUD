<?php
class Kelas
{
    public $id;
    public $nama_kelas;
    public $kapasitas;
    public $jumlah_daftar;

    public function __construct($id, $nama_kelas, $kapasitas, $jumlah_daftar = 0)
    {
        $this->id = $id;
        $this->nama_kelas = $nama_kelas;
        $this->kapasitas = $kapasitas;
        $this->jumlah_daftar = $jumlah_daftar;
    }

    public static $daftarKelas = [];

    public static function tambahKelas($nama, $kapasitas)
    {
        $id = count(self::$daftarKelas) + 1;
        $kelas = new Kelas($id, $nama, $kapasitas);
        self::$daftarKelas[$id] = $kelas;
    }

    public static function hapusKelas($id)
    {
        unset(self::$daftarKelas[$id]);
    }

    public static function tampilkanKelas()
    {
        return self::$daftarKelas;
    }
}
