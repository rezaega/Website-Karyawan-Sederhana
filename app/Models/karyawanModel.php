<?php

namespace App\Models;
use CodeIgniter\Model;

class karyawanModel extends Model
{
    protected $table = 'karyawan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'jabatan', 'divisi','email'];
}
