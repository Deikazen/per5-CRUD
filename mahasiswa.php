<?php
class Mahasiswa
{
    public $id;
    public $nama;
    public $kelas_terdaftar = [];

    public function __construct($id, $nama)
    {
        $this->id = $id;
        $this->nama = $nama;
    }

    public function daftarKelas($kelas)
    {
        if (in_array($kelas->id, $this->kelas_terdaftar)) {
            return "Kamu sudah daftar di kelas ini!";
        }

        if ($kelas->jumlah_daftar >= $kelas->kapasitas) {
            return "Kelas {$kelas->nama_kelas} sudah penuh!";
        }

        $kelas->jumlah_daftar++;
        $this->kelas_terdaftar[] = $kelas->id;
        return "Berhasil daftar ke kelas {$kelas->nama_kelas}";
    }

    public function batalDaftar($kelas)
    {
        $key = array_search($kelas->id, $this->kelas_terdaftar);
        if ($key === false) {
            return "Kamu belum daftar di kelas ini!";
        }
        unset($this->kelas_terdaftar[$key]);
        $kelas->jumlah_daftar--;
        return "Pendaftaran ke kelas {$kelas->nama_kelas} dibatalkan.";
    }
}
