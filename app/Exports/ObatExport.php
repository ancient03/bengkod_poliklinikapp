<?php

namespace App\Exports;

use App\Models\Obat;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ObatExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    private int $rowNumber = 0;

    public function collection(): Enumerable
    {
        return Obat::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Obat',
            'Kemasan',
            'Stok',
            'Harga',
        ];
    }

    public function map(mixed $obat): array
    {
        return [
            ++$this->rowNumber,
            $obat->nama_obat,
            $obat->kemasan ?? '-',
            $obat->stok ?? 0,
            $obat->harga,
        ];
    }
}
