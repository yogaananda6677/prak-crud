<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Produk;

class ProdukExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Produk::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Produk',
            'Kategori ID',
            'Harga',
            'Stock',
            'Created At',
            'Updated At',
        ];
    }
}
