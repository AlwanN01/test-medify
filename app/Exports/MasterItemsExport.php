<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MasterItemsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    private int $no = 0;

    public function collection()
    {
        // return MasterItem::orderBy('id')->get();
        return MasterItem::with('kategoris')->orderBy('id')->get();

    }

    public function headings(): array
    {
        return ['No', 'Nama Kategori', 'Nama Items', 'Nama Supplier', 'Harga', 'Laba', 'Harga Jual'];
    }

    public function map($item): array
    {
        $hargaJual = round($item->harga_beli + $item->harga_beli * $item->laba / 100);

        return [
            ++$this->no,
            $item->kategoris->pluck('nama')->implode(', '),   // <-- sebelumnya $item->jenis
            $item->nama,
            $item->supplier,
            $item->harga_beli,
            $item->laba,
            $hargaJual,
        ];
    }
}
