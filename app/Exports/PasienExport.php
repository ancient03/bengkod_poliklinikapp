<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PasienExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    private int $rowNumber = 0;

    public function collection(): Enumerable
    {
        return User::where('role', 'pasien')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Pasien',
            'No. RM',
            'Email',
            'No. KTP',
            'No. HP',
            'Alamat',
        ];
    }

    public function map(mixed $pasien): array
    {
        return [
            ++$this->rowNumber,
            $pasien->nama,
            $pasien->no_rm ?? '-',
            $pasien->email,
            $pasien->no_ktp ?? '-',
            $pasien->no_hp ?? '-',
            $pasien->alamat ?? '-',
        ];
    }
}
