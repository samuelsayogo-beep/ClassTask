<?php

namespace App\Http\Controllers;

use App\Exports\PembimbingProgressExport;
use App\Models\Rayon;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class PembimbingController extends Controller
{
    public function dashboard()
    {
        [$rayon, $students, $subjects, $studentProgress, $totalAssignments] = $this->progressData();

        $chartData = $this->buildChartData($studentProgress, $subjects, $students);

        return view('pembimbing.dashboard', compact('rayon', 'students', 'subjects', 'studentProgress', 'totalAssignments', 'chartData'));
    }

    public function export()
    {
        [$rayon, $students, $subjects, $studentProgress] = $this->progressData();

        return Excel::download(
            new PembimbingProgressExport($rayon, $studentProgress),
            'pembimbing-rayon-'.Str::slug($rayon->name).'.xlsx'
        );
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $studentProgress
     * @param  Collection<int, Subject>  $subjects
     * @param  Collection<int, User>  $students
     * @return array<string, mixed>
     */
    private function buildChartData(Collection $studentProgress, Collection $subjects, Collection $students): array
    {
        $totalSlots = (int) $studentProgress->sum('total');
        $submittedTotal = (int) $studentProgress->sum('submitted');
        $gradedTotal = (int) $studentProgress->sum('graded');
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
                'total' => $progress['total'],
                'graded' => $progress['graded'],
                'pending' => max(0, $progress['total'] - $progress['submitted']),
            ])
            ->values();

        $subjectProgress = $subjects
            ->map(function (Subject $subject) use ($students): array {
                // Hitung hanya siswa rayon yang memang berada di kelas mapel ini.
                $subjectStudents = $students->where('classroom_id', $subject->classroom_id);
                $studentIds = $subjectStudents->pluck('id');

                $tasks = $subject->assignments;
                $totalAssignments = $tasks->count();
                $submissions = $tasks
                    ->flatMap->submissions
                    ->whereIn('student_id', $studentIds);

                $totalSlots = $totalAssignments * $subjectStudents->count();
                $submittedCount = $submissions->count();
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
                    'graded' => $submissions->whereNotNull('score')->count(),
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
                    'totalStudents' => $students->count(),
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

    /**
     * @return array{0: Rayon, 1: Collection<int, User>, 2: Collection<int, Subject>, 3: Collection<int, array<string, mixed>>, 4: int}
     */
    private function progressData(): array
    {
        $user = Auth::user();
        $rayon = $user->rayonGroup;

        // Pembimbing hanya boleh melihat rayon yang dibimbingnya.
        if (! $rayon) {
            abort(403, 'Kamu belum ditugaskan sebagai pembimbing rayon');
        }

        $students = $rayon->students()
            ->with('classroom')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        $classroomIds = $students->pluck('classroom_id')->filter()->unique()->values();

        $subjects = Subject::with(['assignments' => function ($query) {
            $query->where('assignment_type', 'tugas')->with('submissions');
        }])
            ->whereIn('classroom_id', $classroomIds)
            ->orderBy('name')
            ->get();

        $studentProgress = $students->map(function ($student) use ($subjects) {
            // Tugas yang relevan hanya dari mapel di kelas siswa tersebut.
            $tasks = $subjects
                ->where('classroom_id', $student->classroom_id)
                ->flatMap(fn (Subject $subject) => $subject->assignments);

            $total = $tasks->count();
            $submissions = $tasks
                ->flatMap->submissions
                ->where('student_id', $student->id);

            return [
                'student' => $student,
                'submitted' => $submissions->count(),
                'graded' => $submissions->whereNotNull('score')->count(),
                'total' => $total,
                'percentage' => $total > 0 ? round($submissions->count() / $total * 100) : 0,
            ];
        });

        $totalAssignments = $subjects
            ->flatMap(fn (Subject $subject) => $subject->assignments)
            ->unique('id')
            ->count();

        return [$rayon, $students, $subjects, $studentProgress, $totalAssignments];
    }
}
