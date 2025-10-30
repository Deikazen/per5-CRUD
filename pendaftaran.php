<?php
require_once 'Kelas.php';
require_once 'Mahasiswa.php';

class Pendaftaran
{
    public static function daftarMahasiswaKeKelas($mahasiswa, $kelas)
    {
        return $mahasiswa->daftarKelas($kelas);
    }

    public static function batalkanPendaftaran($mahasiswa, $kelas)
    {
        return $mahasiswa->batalDaftar($kelas);
    }
}
