<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Kelas</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #0f172a;
            font-size: 12px;
            margin: 24px;
        }

        h1 {
            font-size: 20px;
            margin-bottom: 4px;
        }

        p.school {
            margin-top: 0;
            color: #64748b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #eef2ff;
            font-weight: bold;
        }

        td.num {
            text-align: center;
        }
    </style>
</head>

<body>
    @php
        $schoolName = \App\Models\School::first()?->name ?? 'Class Task';
        $activeAcademicYear = \App\Models\AcademicYear::aktif()?->name ?? '-';
    @endphp

    <h1>Data Kelas - TA {{ $activeAcademicYear }}</h1>
    <p class="school">{{ $schoolName }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Jumlah Mapel</th>
                <th>Jumlah Siswa</th>
                <th>Kode Kelas</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($classrooms as $index => $classroom)
                <tr>
                    <td class="num">{{ $index + 1 }}</td>
                    <td>{{ $classroom->name }}</td>
                    <td class="num">{{ $classroom->subjects_count }}</td>
                    <td class="num">{{ $classroom->students_count }}</td>
                    <td>{{ $classroom->join_code }}</td>
                    <td>{{ $classroom->created_at?->format('d M Y H:i') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data kelas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
