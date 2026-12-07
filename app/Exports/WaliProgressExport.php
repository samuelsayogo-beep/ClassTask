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

class WaliProgressExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    private int $no = 0;

    public function __construct(private $classroom, private Collection $studentProgress, private int $totalAssignments) {}

    public function collection(): Collection
    {
        return $this->studentProgress;
    }

    public function title(): string
    {
        return $this->classroom->name.' - Wali Kelas';
    }

    public function headings(): array
    {
        return ['No', 'No Absen', 'Nama Siswa', 'Dikerjakan', 'Total Tugas', 'Persentase', 'Sudah Dinilai'];
    }

    public function map($progress): array
    {
        $student = $progress['student'];

        return [
            ++$this->no,
            $student->no_absen ?? '-',
            $student->name,
            $progress['submitted'],
            $this->totalAssignments,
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
