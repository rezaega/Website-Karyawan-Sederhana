<?php

namespace App\Controllers;

use App\Models\karyawanModel;
use Config\Pager;

class Karyawan extends BaseController
{
    protected $karyawan;

    public function __construct()
    {
        $this->karyawan = new karyawanModel();
    }

    // Method untuk menampilkan data karyawan dengan fitur pencarian
    public function dataKaryawan()
    {
        $keyword = $this->request->getGet('keyword');

        if ($keyword) {
            $karyawan = $this->karyawan
                ->groupStart()
                ->like('nama', $keyword)
                ->orLike('jabatan', $keyword)
                ->orLike('divisi', $keyword)
                ->groupEnd()
                ->paginate(5);
        } else {
            $karyawan = $this->karyawan->paginate(5);
        }

        return view('karyawan/dataKaryawan', [
            'karyawan' => $karyawan,
            'pager' => $this->karyawan->pager,
            'keyword' => $keyword
        ]);
    }
    public function index()
    {
        $data['karyawan'] = $this->karyawan->findAll();
        return view('karyawan/index', $data);
    }

    public function create()
    {
        return view('karyawan/create');
    }

    public function simpan()
    {
        $this->karyawan->save([
            'nama' => $this->request->getPost('nama'),
            'jabatan' => $this->request->getPost('jabatan'),
            'divisi' => $this->request->getPost('divisi'),
            'email' => $this->request->getPost('email'),
        ]);
        return redirect()->to('karyawan/dataKaryawan');
    }

    public function edit($id)
    {
        $data['karyawan'] = $this->karyawan->find($id);
        return view('karyawan/edit', $data);
    }

    public function update($id)
    {
        $this->karyawan->update($id, [
            'nama' => $this->request->getPost('nama'),
            'jabatan' => $this->request->getPost('jabatan'),
            'divisi' => $this->request->getPost('divisi'),
            'email' => $this->request->getPost('email'),
        ]);
        return redirect()->to('karyawan/dataKaryawan');
    }

    public function delete($id)
    {
        $this->karyawan->delete($id);
        return redirect()->to('karyawan/dataKaryawan');
    }
}
