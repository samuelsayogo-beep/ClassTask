<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Profil Siswa</title>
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

        h2 {
            font-size: 15px;
            margin: 18px 0 8px;
        }

        p.muted {
            color: #64748b;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            width: 30%;
            background: #eef2ff;
            font-weight: bold;
        }

        .footer {
            margin-top: 18px;
            color: #64748b;
            font-size: 11px;
        }
    </style>
</head>

<body>
    @php
        $dash = '-';
        $schoolName = $user->school?->name ?: $dash;
        $schoolAddress = $user->school?->address ?: $dash;
        $classroomName = $user->classroom?->name ?: $dash;
        $classroomCode = $user->classroom?->join_code ?: $dash;
        $classroomSubjects = $user->classroom?->subjects_count;
        $classroomStudents = $user->classroom?->students_count;
    @endphp

    <h1>Data Profil Siswa</h1>
    <p class="muted">{{ $schoolName }}</p>

    <h2>Identitas</h2>
    <table>
        <tbody>
            <tr>
                <th>Nama</th>
                <td>{{ $user->name ?: $dash }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $user->email ?: $dash }}</td>
            </tr>
            <tr>
                <th>Role</th>
                <td>{{ $user->role ?: $dash }}</td>
            </tr>
            <tr>
                <th>Tempat Lahir</th>
                <td>{{ $user->tempat_lahir ?: $dash }}</td>
            </tr>
            <tr>
                <th>Tanggal Lahir</th>
                <td>{{ $user->tanggal_lahir?->format('d M Y') ?: $dash }}</td>
            </tr>
            <tr>
                <th>No Telepon</th>
                <td>{{ $user->no_telp ?: $dash }}</td>
            </tr>
        </tbody>
    </table>

    <h2>Data Akademik</h2>
    <table>
        <tbody>
            <tr>
                <th>NIS</th>
                <td>{{ $user->nis ?: $dash }}</td>
            </tr>
            <tr>
                <th>No Absen</th>
                <td>{{ $user->no_absen ?: $dash }}</td>
            </tr>
            <tr>
                <th>Angkatan</th>
                <td>{{ $user->angkatan ?: $dash }}</td>
            </tr>
            <tr>
                <th>Rayon</th>
                <td>{{ $user->rayonGroup?->name ?: ($user->rayon ?: $dash) }}</td>
            </tr>
            <tr>
                <th>Rombel / Kelas</th>
                <td>{{ $classroomName }}</td>
            </tr>
            <tr>
                <th>Kode Kelas</th>
                <td>{{ $classroomCode }}</td>
            </tr>
            <tr>
                <th>Jumlah Mapel di Kelas</th>
                <td>{{ $classroomSubjects ?? $dash }}</td>
            </tr>
            <tr>
                <th>Jumlah Siswa di Kelas</th>
                <td>{{ $classroomStudents ?? $dash }}</td>
            </tr>
        </tbody>
    </table>

    <h2>Sekolah</h2>
    <table>
        <tbody>
            <tr>
                <th>Nama Sekolah</th>
                <td>{{ $schoolName }}</td>
            </tr>
            <tr>
                <th>Alamat Sekolah</th>
                <td>{{ $schoolAddress }}</td>
            </tr>
        </tbody>
    </table>

    <p class="footer">Dicetak dari Class Task pada {{ now()->format('d M Y H:i') }}.</p>
</body>

</html>
