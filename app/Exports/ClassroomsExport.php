<?php

namespace App\Exports;

use App\Models\AcademicYear;
use App\Models\Classroom;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClassroomsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    private $no = 0;

    // data yang diexport (sama kayak yang tampil di dashboard)
    public function collection(): Collection
    {
        return Classroom::withCount(['students', 'subjects'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // nama sheet (tab di bawah Excel)
    public function title(): string
    {
        return 'Data Kelas - TA '.(AcademicYear::aktif()?->name ?? '-');
    }

    // judul kolom di baris pertama Excel
    public function headings(): array
    {
        return ['No', 'Nama Kelas', 'Jumlah Mapel', 'Jumlah Siswa', 'Kode Kelas', 'Dibuat'];
    }

    // atur isi tiap baris
    public function map($classroom): array
    {
        return [
            ++$this->no,
            $classroom->name,
            $classroom->subjects_count,
            $classroom->students_count,
            $classroom->join_code,
            $classroom->created_at->format('d-m-Y'),
        ];
    }

    // atur tampilan (warna, border, rata teks)
    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        // header: tulisan putih tebal, background ungu, rata tengah
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);

        // garis tipis di semua sel
        $sheet->getStyle("A1:F{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1'],
                ],
            ],
        ]);

        // kolom No rata tengah
        $sheet->getStyle("A2:A{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // kolom Mapel, Siswa, Kode, Dibuat rata tengah (Nama Kelas tetap rata kiri)
        $sheet->getStyle("C2:F{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // baris header dibekukan biar tetap kelihatan saat scroll
        $sheet->freezePane('A2');

        return [];
    }
}
