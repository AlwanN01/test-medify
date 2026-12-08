<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\MasterItem;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['kode' => 'KAT001', 'nama' => 'Obat Bebas'],
            ['kode' => 'KAT002', 'nama' => 'Alat Kesehatan'],
            ['kode' => 'KAT003', 'nama' => 'Habis Pakai'],
            ['kode' => 'KAT004', 'nama' => 'Perlengkapan Kantor'],
            ['kode' => 'KAT005', 'nama' => 'Kebersihan'],
        ];

        foreach ($data as $row) {
            Kategori::firstOrCreate(['kode' => $row['kode']], $row);
        }

        // Kaitkan tiap master item ke 1-2 kategori acak
        $ids = Kategori::pluck('id');
        MasterItem::all()->each(function ($item) use ($ids) {
            $item->kategoris()->sync($ids->random(rand(1, 2))->all());
        });
    }
}
