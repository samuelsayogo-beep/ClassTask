<?php

namespace App\Http\Controllers;

use App\Exports\ProgressExport;
use App\Models\Assignment;
use App\Models\Subject;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class GuruController extends Controller
{
    public function dashboard()
    {
        $subjects = Auth::user()
            ->subjects()
            ->with([
                'classroom' => fn ($query) => $query->withCount('students'),
                'assignments' => fn ($query) => $query->withCount('submissions')->limit(3),
            ])
            ->withCount([
                'assignments as tugas_count' => fn ($query) => $query->where('assignment_type', 'tugas'),
                'assignments as materi_count' => fn ($query) => $query->where('assignment_type', 'materi'),
            ])
            ->get();

        $totalClassrooms = $subjects->pluck('classroom_id')->unique()->count();
        $totalAssignments = $subjects->sum('tugas_count');
        $totalMateri = $subjects->sum('materi_count');
        $totalStudents = $subjects
            ->pluck('classroom')
            ->filter()
            ->unique('id')
            ->sum('students_count');

        return view('guru.dashboard', compact(
            'subjects',
            'totalClassrooms',
            'totalAssignments',
            'totalMateri',
            'totalStudents'
        ));
    }

    public function joinSubject(Request $request)
    {
        $validatedData = $request->validate([
            'join_code' => ['required'],
        ], [
            'join_code.required' => 'Kode mata pelajaran harus diisi',
        ]);

        $subject = Subject::where('join_code', strtoupper(trim($validatedData['join_code'])))->first();

        if (! $subject) {
            return redirect()->back()->with('error', 'Kode mata pelajaran tidak ditemukan!');
        }

        Auth::user()->subjects()->syncWithoutDetaching([$subject->id]);

        return redirect()->route('guru.dashboard')->with('success', 'Berhasil bergabung ke mata pelajaran!');
    }

    public function showSubject($id)
    {
        $subject = Auth::user()
            ->subjects()
            ->with([
                'classroom.students',
                'teachers',
                'assignments.submissions.student',
                'assignments.submissions.logs',
            ])
            ->findOrFail($id);

        return view('guru.subjects.show', compact('subject'));
    }

    public function progress($id)
    {
        $subject = Auth::user()
            ->subjects()
            ->withCount(['assignments as assignments_count' => fn ($query) => $query->where('assignment_type', 'tugas')])
            ->findOrFail($id);
        $totalAssignments = $subject->assignments_count ?? 0;
        $students = $this->progressStudents($subject, $totalAssignments);

        return view('guru.subjects.progress', compact('subject', 'students', 'totalAssignments'));
    }

    public function exportProgress($id)
    {
        $subject = Auth::user()
            ->subjects()
            ->withCount(['assignments as assignments_count' => fn ($query) => $query->where('assignment_type', 'tugas')])
            ->findOrFail($id);
        $totalAssignments = $subject->assignments_count ?? 0;
        $students = $this->progressStudents($subject, $totalAssignments);

        $filename = 'rekap-'.Str::slug($subject->name ?: 'mapel').'-'.Str::slug($subject->classroom?->name ?: 'kelas').'.xlsx';

        return Excel::download(new ProgressExport($subject, $students, $totalAssignments), $filename);
    }

    public function showAssignment($id)
    {
        $assignment = Assignment::with([
            'subject.classroom.students',
            'subject.teachers',
            'teacher',
            'submissions.student',
        ])->findOrFail($id);

        // Pastikan mapel tugas ini memang diajar guru yang sedang login.
        Auth::user()->subjects()->findOrFail($assignment->subject_id);

        $subject = $assignment->subject;
        $students = $subject->classroom?->students ?? collect();
        $submissionsByStudent = $assignment->submissions->keyBy('student_id');
        $submittedCount = $assignment->submissions->count();
        $gradedCount = $assignment->submissions->whereNotNull('score')->count();
        $totalStudents = $students->count();

        return view('guru.assignments.show', compact(
            'assignment',
            'subject',
            'students',
            'submissionsByStudent',
            'submittedCount',
            'gradedCount',
            'totalStudents'
        ));
    }

    public function storeAssignment(Request $request, $subjectId)
    {
        $validatedData = $request->validate(
            $this->assignmentValidationRules(),
            $this->assignmentValidationMessages()
        );

        $subject = Auth::user()
            ->subjects()
            ->findOrFail($subjectId);

        $assignmentType = $validatedData['assignment_type'] ?? 'tugas';
        $isMateri = $assignmentType === 'materi';

        $attachmentPath = null;

        // Lampiran soal/materi dari guru, disimpan di storage publik.
        if ($request->hasFile('assignment_file')) {
            $attachmentPath = Storage::disk('public')->url(
                $request->file('assignment_file')->store('assignments', 'public')
            );
        }

        Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => Auth::id(),
            'title' => $validatedData['title'],
            'description' => $validatedData['description'] ?? null,
            'deadline' => $isMateri ? null : ($validatedData['deadline'] ?? null),
            'max_score' => null,
            'attachment_path' => $attachmentPath,
            'assignment_type' => $assignmentType,
        ]);

        $label = $isMateri ? 'Materi' : 'Tugas';

        return redirect()
            ->route('guru.subjects.show', $subject->id)
            ->with('success', $label.' baru berhasil dipublikasikan!');
    }

    public function updateAssignment(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);
        Auth::user()->subjects()->findOrFail($assignment->subject_id);

        $validatedData = $request->validate(
            $this->assignmentValidationRules(),
            $this->assignmentValidationMessages()
        );

        $isMateri = $assignment->isMateri();
        $attachmentPath = $assignment->attachment_path;

        // Kalau guru memilih lampiran baru, ganti lampiran lama.
        if ($request->hasFile('assignment_file')) {
            $attachmentPath = Storage::disk('public')->url(
                $request->file('assignment_file')->store('assignments', 'public')
            );
        }

        $assignment->update([
            'title' => $validatedData['title'],
            'description' => $validatedData['description'] ?? null,
            'deadline' => $isMateri ? null : ($validatedData['deadline'] ?? null),
            'max_score' => null,
            'attachment_path' => $attachmentPath,
        ]);

        return redirect()
            ->route('guru.subjects.show', $assignment->subject_id)
            ->with('success', ($isMateri ? 'Materi' : 'Tugas').' berhasil diperbarui!');
    }

    public function destroyAssignment($id)
    {
        $assignment = Assignment::findOrFail($id);
        Auth::user()->subjects()->findOrFail($assignment->subject_id);

        $subjectId = $assignment->subject_id;
        $label = $assignment->isMateri() ? 'Materi' : 'Tugas';
        $assignment->delete();

        return redirect()
            ->route('guru.subjects.show', $subjectId)
            ->with('success', $label.' berhasil dihapus!');
    }

    public function updateAssignmentDeadline(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);
        Auth::user()->subjects()->findOrFail($assignment->subject_id);

        $validatedData = $request->validate([
            'deadline' => ['required', 'date', 'after:now'],
        ], [
            'deadline.required' => 'Tenggat baru harus diisi',
            'deadline.date' => 'Tenggat baru tidak valid',
            'deadline.after' => 'Tenggat baru harus setelah waktu sekarang',
        ]);

        $assignment->update([
            'deadline' => $validatedData['deadline'],
        ]);

        return redirect()
            ->route('guru.subjects.show', $assignment->subject_id)
            ->with('success', 'Tenggat tugas berhasil diperbarui!');
    }

    public function gradeSubmission(Request $request, $submissionId)
    {
        $submission = Submission::with('assignment')->findOrFail($submissionId);
        Auth::user()->subjects()->findOrFail($submission->assignment->subject_id);

        $validatedData = $request->validate([
            'score' => ['required', 'max:10', 'regex:/^(?:[A-Za-z][+-]?|[+-]|\d{1,4})$/'],
            'feedback' => ['nullable', 'string'],
        ], [
            'score.required' => 'Nilai harus diisi',
            'score.regex' => 'Nilai harus berupa angka, huruf (A/B/C), atau tanda +/-',
        ]);

        // Transaksi memastikan nilai dan riwayat nilai tersimpan bersama atau batal bersamaan.
        try {
            DB::transaction(function () use ($submission, $validatedData) {
                $submission->update([
                    'score' => Str::upper(trim((string) $validatedData['score'])),
                    'feedback' => $validatedData['feedback'] ?? null,
                ]);
            });
        } catch (Throwable $th) {
            return redirect()->back()->with('error', 'Nilai gagal disimpan, data dibatalkan.');
        }

        return redirect()->back()->with('success', 'Nilai dan masukan berhasil disimpan!');
    }

    private function progressStudents($subject, int $totalAssignments)
    {
        if (! $subject->classroom) {
            return collect();
        }

        return $subject->classroom
            ->students()
            ->withCount(['submissions as submitted_count' => function ($query) use ($subject) {
                // Hanya hitung pengumpulan untuk tugas milik mapel ini (materi tidak dikumpulkan).
                $query->whereHas('assignment', function ($assignmentQuery) use ($subject) {
                    $assignmentQuery->where('subject_id', $subject->id)
                        ->where('assignment_type', 'tugas');
                });
            }])
            ->orderBy('name')
            ->get()
            ->map(function ($student) use ($totalAssignments) {
                $submitted = $student->submitted_count ?? 0;
                $student->total_assignments = $totalAssignments;
                $student->progress_percentage = $totalAssignments > 0 ? round($submitted / $totalAssignments * 100) : 0;

                return $student;
            });
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function assignmentValidationRules(bool $requireSubject = false)
    {
        return [
            'subject_id' => [$requireSubject ? 'required' : 'nullable', 'integer', 'exists:subjects,id'],
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date'],
            'assignment_type' => ['nullable', 'in:tugas,materi'],
            'assignment_file' => ['nullable', 'file', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function assignmentValidationMessages()
    {
        return [
            'subject_id.required' => 'Mata pelajaran harus dipilih',
            'subject_id.exists' => 'Mata pelajaran tidak ditemukan',
            'title.required' => 'Judul harus diisi',
            'title.min' => 'Judul minimal 3 karakter',
            'assignment_type.in' => 'Tipe harus tugas atau materi',
            'assignment_file.file' => 'Lampiran harus berupa file',
            'assignment_file.max' => 'Ukuran lampiran maksimal 5 MB',
        ];
    }
}
