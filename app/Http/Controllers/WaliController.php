<?php

namespace App\Http\Controllers;

use App\Exports\WaliProgressExport;
use App\Models\Classroom;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class WaliController extends Controller
{
    public function dashboard()
    {
        [$classroom, $students, $subjects, $studentProgress, $totalAssignments] = $this->progressData();

        $chartData = $this->buildChartData(
            $studentProgress,
            $subjects,
            $totalAssignments,
            $students->count()
        );

        return view('wali.dashboard', compact('classroom', 'students', 'subjects', 'studentProgress', 'totalAssignments', 'chartData'));
    }

    public function joinClass(Request $request)
    {
        $validatedData = $request->validate([
            'join_code' => ['required', 'string', 'max:6'],
        ], [
            'join_code.required' => 'Kode kelas harus diisi',
            'join_code.max' => 'Kode kelas maksimal 6 karakter',
        ]);

        // Kode kelas sama dengan yang dipakai siswa.
        $classroom = Classroom::where('join_code', strtoupper(trim($validatedData['join_code'])))->firstOrFail();

        // Guru memilih kelas wali sendiri; tidak perlu ubah data guru pengampu.
        Auth::user()->update(['classroom_id' => $classroom->id]);

        return redirect()->route('guru.wali.dashboard')->with('success', 'Kelas wali kelas berhasil dipilih.');
    }

    public function leaveClass()
    {
        Auth::user()->update(['classroom_id' => null]);

        return redirect()->route('profile.show')->with('success', 'Anda sudah undur diri jadi wali kelas. Masukkan kode kelas baru kalau ingin wali lagi.');
    }

    public function export()
    {
        [$classroom, $students, $subjects, $studentProgress, $totalAssignments] = $this->progressData();

        return Excel::download(
            new WaliProgressExport($classroom, $studentProgress, $totalAssignments),
            'wali-kelas-'.Str::slug($classroom->name).'.xlsx'
        );
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $studentProgress
     * @param  Collection<int, Subject>  $subjects
     * @return array<string, mixed>
     */
    private function buildChartData(Collection $studentProgress, Collection $subjects, int $totalAssignments, int $totalStudents): array
    {
        $submittedTotal = $studentProgress->sum('submitted');
        $gradedTotal = $studentProgress->sum('graded');
        $totalSlots = $totalAssignments * $totalStudents;
        $pendingTotal = max(0, $totalSlots - $submittedTotal);

        $completedPercentage = $totalSlots > 0
            ? round(($submittedTotal / $totalSlots) * 100, 2)
            : 0;
        $pendingPercentage = $totalSlots > 0
            ? round(($pendingTotal / $totalSlots) * 100, 2)
            : 0;

        $studentLabels = $studentProgress
            ->map(fn (array $progress): string => $progress['student']->name)
            ->values();
        $studentData = $studentProgress
            ->map(fn (array $progress): int|float => $progress['percentage'])
            ->values();
        $studentDetails = $studentProgress
            ->map(fn (array $progress): array => [
                'submitted' => $progress['submitted'],
                'total' => $totalAssignments,
                'graded' => $progress['graded'],
                'pending' => max(0, $totalAssignments - $progress['submitted']),
            ])
            ->values();

        $subjectProgress = $subjects
            ->map(function (Subject $subject) use ($totalStudents): array {
                $totalAssignments = (int) $subject->total_assignments;
                $submittedCount = (int) $subject->submitted_count;
                $totalSlots = $totalAssignments * $totalStudents;
                $pendingCount = max(0, $totalSlots - $submittedCount);
                $percentage = $totalSlots > 0
                    ? round(($submittedCount / $totalSlots) * 100, 2)
                    : 0;

                return [
                    'name' => $subject->name,
                    'percentage' => $percentage,
                    'submitted' => $submittedCount,
                    'total' => $totalSlots,
                    'pending' => $pendingCount,
                    'graded' => (int) $subject->graded_count,
                    'totalAssignments' => $totalAssignments,
                ];
            })
            ->values();

        return [
            'submission' => [
                'labels' => ['Sudah Dikumpulkan', 'Belum Dikumpulkan'],
                'data' => [$completedPercentage, $pendingPercentage],
                'details' => [[
                    'submitted' => $submittedTotal,
                    'total' => $totalSlots,
                    'pending' => $pendingTotal,
                    'graded' => $gradedTotal,
                    'totalAssignments' => $totalAssignments,
                    'totalStudents' => $totalStudents,
                ]],
                'summary' => [
                    'submitted' => $submittedTotal,
                    'total' => $totalSlots,
                    'pending' => $pendingTotal,
                    'graded' => $gradedTotal,
                    'completedPercentage' => $completedPercentage,
                    'pendingPercentage' => $pendingPercentage,
                ],
            ],
            'studentProgress' => [
                'labels' => $studentLabels,
                'data' => $studentData,
                'details' => $studentDetails,
            ],
            'subjectProgress' => [
                'labels' => $subjectProgress->pluck('name')->values(),
                'data' => $subjectProgress->pluck('percentage')->values(),
                'details' => $subjectProgress->map(fn (array $subject): array => [
                    'submitted' => $subject['submitted'],
                    'total' => $subject['total'],
                    'pending' => $subject['pending'],
                    'graded' => $subject['graded'],
                    'totalAssignments' => $subject['totalAssignments'],
                ])->values(),
            ],
        ];
    }

    private function progressData(): array
    {
        $user = Auth::user();
        $classroom = $user->classroom;

        // Wali kelas hanya boleh lihat kelas yang diwaliin.
        if (! $classroom) {
            abort(403, 'Kamu belum ditugaskan sebagai wali kelas');
        }

        // Nomor absen otomatis per kelas agar tidak ada siswa dengan no absen kosong.
        $classroom->renumberStudents();

        $students = $classroom->students()->orderBy('name')->orderBy('id')->get();
        $subjects = Subject::with(['assignments.submissions'])
            ->where('classroom_id', $classroom->id)
            ->orderBy('name')
            ->get();

        $allTasks = collect();

        foreach ($subjects as $subject) {
            $tasks = $subject->assignments->filter(function ($assignment) {
                return ($assignment->assignment_type ?? 'tugas') === 'tugas';
            });

            $allTasks = $allTasks->merge($tasks->values());

            $totalAssignments = $tasks->count();
            $submissions = $tasks->flatMap->submissions;
            $studentProgress = $students->map(function ($student) use ($submissions, $totalAssignments) {
                $studentSubmissions = $submissions->where('student_id', $student->id);
                $submitted = $studentSubmissions->count();

                return [
                    'student' => $student,
                    'submitted' => $submitted,
                    'graded' => $studentSubmissions->whereNotNull('score')->count(),
                    'percentage' => $totalAssignments > 0 ? round($submitted / $totalAssignments * 100) : 0,
                ];
            });

            $subject->total_assignments = $totalAssignments;
            $subject->submitted_count = $submissions->count();
            $subject->graded_count = $submissions->whereNotNull('score')->count();
            $subject->student_progress = $studentProgress;
        }

        $totalAssignments = $allTasks->count();
        $allSubmissions = $allTasks->flatMap->submissions;

        // Rekap siswa digabung semua mapel, bukan per mapel.
        $studentProgress = $students->map(function ($student) use ($allSubmissions, $totalAssignments) {
            $studentSubmissions = $allSubmissions->where('student_id', $student->id);
            $submitted = $studentSubmissions->count();

            return [
                'student' => $student,
                'submitted' => $submitted,
                'graded' => $studentSubmissions->whereNotNull('score')->count(),
                'percentage' => $totalAssignments > 0 ? round($submitted / $totalAssignments * 100) : 0,
            ];
        });

        return [$classroom, $students, $subjects, $studentProgress, $totalAssignments];
    }
}
