<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PembimbingProgressExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    private int $no = 0;

    public function __construct(private $rayon, private Collection $studentProgress) {}

    public function collection(): Collection
    {
        return $this->studentProgress;
    }

    public function title(): string
    {
        return $this->rayon->name.' - Pembimbing Rayon';
    }

    public function headings(): array
    {
        return ['No', 'Nama Siswa', 'Dikerjakan', 'Total Tugas', 'Persentase', 'Sudah Dinilai'];
    }

    public function map($progress): array
    {
        $student = $progress['student'];

        return [
            ++$this->no,
            $student->name,
            $progress['submitted'],
            $progress['total'],
            $progress['percentage'].'%',
            $progress['graded'],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');

        return [];
    }
}
