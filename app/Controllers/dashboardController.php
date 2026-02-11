<?php

namespace App\Controllers;

use App\Models\KaryawanModel;

class dashboardController extends BaseController
{
    protected $karyawan;

    public function __construct()
    {
        $this->karyawan = new KaryawanModel();
    }

    public function index()
    {
        // Total karyawan
        $totalKaryawan = $this->karyawan->countAllResults();

        // Jumlah karyawan per jabatan
        $jabatan = $this->karyawan
            ->select('jabatan, COUNT(*) as total')
            ->groupBy('jabatan')
            ->findAll();

        // Jumlah karyawan per divisi
        $divisi = $this->karyawan
            ->select('divisi, COUNT(*) as total')
            ->groupBy('divisi')
            ->findAll();

        return view('karyawan/index', [
            'totalKaryawan' => $totalKaryawan,
            'jabatan' => $jabatan,
            'divisi' => $divisi
        ]);
    }
}
