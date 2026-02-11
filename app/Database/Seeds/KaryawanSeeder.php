<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class KaryawanSeeder extends Seeder
{
    /**
     * Insert dummy data into the karyawan table
     *
     * This function generates 100 dummy karyawan records and inserts them
     * into the karyawan table. Each record has a unique name, email, jabatan
     * and divisi.
     *
     * The jabatan and divisi are randomly selected from predefined arrays.
     *
     * @return void
     */

    public function run()
    {

        $faker = Factory::create('id_ID');

        $jabatan = [
            'Staff',
            'Admin',
            'Manager',
            'HRD'
        ];

        $divisi = [
            'penjualan',
            'produksi',
            'Marketing',
            'Customer Service'
        ];

        $data = [];

        for ($i = 1; $i <= 100; $i++) {
            $data[] = [
                'nama' => $faker->name(),
                'email' => 'karyawan' . $i . '@example.com',
                'jabatan' => $jabatan[array_rand($jabatan)],
                'divisi' => $divisi[array_rand($divisi)],
            ];
        }

        $this->db->table('karyawan')->insertBatch($data);
    }
}
