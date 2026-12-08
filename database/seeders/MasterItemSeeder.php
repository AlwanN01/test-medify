<?php

namespace Database\Seeders;

use App\Models\MasterItem;
use Illuminate\Database\Seeder;

class MasterItemSeeder extends Seeder
{
    public function run()
    {
        $suppliers = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];
        $jenis = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];

        $namaPerJenis = [
            'Obat' => ['Paracetamol 500mg', 'Amoxicillin 500mg', 'Vitamin C 1000mg', 'Ibuprofen 400mg', 'Antasida Doen'],
            'Alkes' => ['Tensimeter Digital', 'Termometer Infrared', 'Stetoskop', 'Oximeter', 'Nebulizer'],
            'Matkes' => ['Masker Medis (box)', 'Handscoon Latex (box)', 'Kasa Steril', 'Spuit 3cc', 'Infus Set'],
            'Umum' => ['Tisu Basah', 'Hand Sanitizer 500ml', 'Sabun Cuci Tangan', 'Kantong Sampah Medis', 'Pembersih Lantai'],
            'ATK' => ['Pulpen', 'Buku Catatan', 'Map Folder', 'Kertas A4 (rim)', 'Stapler'],
        ];

        $no = MasterItem::withTrashed()->count();

        foreach ($jenis as $j) {
            foreach ($namaPerJenis[$j] as $nama) {
                $no++;

                MasterItem::create([
                    'kode' => str_pad($no, 5, '0', STR_PAD_LEFT),
                    'nama' => $nama,
                    'harga_beli' => rand(5, 500) * 1000,
                    'laba' => rand(10, 50),
                    'supplier' => $suppliers[array_rand($suppliers)],
                    'jenis' => $j,
                ]);
            }
        }
    }
}
