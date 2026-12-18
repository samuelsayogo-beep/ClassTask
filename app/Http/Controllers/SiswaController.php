<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $classroom = $user->classroom?->load([
            'subjects' => fn ($query) => $query->with(['teachers'])->withCount([
                'assignments as tugas_count' => fn ($countQuery) => $countQuery->where('assignment_type', 'tugas'),
                'assignments as materi_count' => fn ($countQuery) => $countQuery->where('assignment_type', 'materi'),
            ]),
            'students',
        ]);

        $assignments = collect();
        $submissionsByAssignment = collect();

        if ($classroom) {
            $subjectIds = $classroom->subjects->pluck('id');
            $assignments = Assignment::with(['subject', 'teacher'])
                ->whereIn('subject_id', $subjectIds)
                ->orderByRaw('deadline IS NULL, deadline ASC')
                ->orderByDesc('created_at')
                ->get();

            $submissionsByAssignment = Submission::where('student_id', $user->id)
                ->whereIn('assignment_id', $assignments->pluck('id'))
                ->get()
                ->keyBy('assignment_id');
        }

        return view('siswa.dashboard', compact(
            'user',
            'classroom',
            'assignments',
            'submissionsByAssignment'
        ));
    }

    public function joinClass(Request $request)
    {
        $validatedData = $request->validate([
            'join_code' => ['required'],
        ], [
            'join_code.required' => 'Kode kelas harus diisi',
        ]);

        $classroom = Classroom::where('join_code', strtoupper(trim($validatedData['join_code'])))->first();

        if (! $classroom) {
            return redirect()->back()->with('error', 'Kode kelas tidak ditemukan!');
        }

        Auth::user()->update([
            'classroom_id' => $classroom->id,
        ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Berhasil bergabung ke kelas!');
    }

    public function leaveClass()
    {
        $user = Auth::user();

        if (! $user->classroom_id) {
            return redirect()->route('profile.show')->with('error', 'Anda belum tergabung di rombel manapun.');
        }

        $user->update([
            'classroom_id' => null,
        ]);

        return redirect()
            ->route('siswa.dashboard')
            ->with('success', 'Anda telah keluar dari rombel. Silakan masukkan kode kelas baru untuk tahun ajaran baru!');
    }

    public function showAssignment($id)
    {
        $user = Auth::user();

        if (! $user->classroom_id) {
            abort(403, 'Kamu tidak memiliki akses ke tugas ini');
        }

        $assignment = Assignment::with([
            'subject.classroom',
            'subject.teachers',
            'teacher',
        ])->findOrFail($id);

        if ($assignment->subject->classroom_id !== $user->classroom_id) {
            abort(403, 'Kamu tidak memiliki akses ke tugas ini');
        }

        $submission = $assignment->submissions()
            ->where('student_id', $user->id)
            ->first();

        return view('siswa.assignments.show', compact('assignment', 'submission', 'user'));
    }

    public function markMaterialRead($assignmentId)
    {
        $user = Auth::user();
        $assignment = Assignment::with('subject')->findOrFail($assignmentId);

        if (! $user->classroom_id || $assignment->subject->classroom_id !== $user->classroom_id) {
            abort(403, 'Kamu tidak memiliki akses ke materi ini');
        }

        if (! $assignment->isMateri()) {
            abort(403, 'Hanya materi yang bisa ditandai sudah dibaca.');
        }

        $submission = Submission::firstOrNew([
            'assignment_id' => $assignment->id,
            'student_id' => $user->id,
        ]);

        if (! $submission->submitted_at) {
            $submission->answer = $submission->answer ?: '[Materi dibaca]';
            $submission->submitted_at = now();
            $submission->save();
        }

        return redirect()
            ->route('siswa.assignments.show', $assignment->id)
            ->with('success', 'Materi ditandai sudah dibaca.');
    }

    public function showSubject($id)
    {
        $user = Auth::user();
        if (! $user->classroom_id) {
            abort(403, 'Kamu belum bergabung ke kelas manapun');
        }

        $subject = Subject::with([
            'classroom.students',
            'teachers',
            'assignments.teacher',
        ])
            ->where('classroom_id', $user->classroom_id)
            ->findOrFail($id);

        $submissionsByAssignment = Submission::where('student_id', $user->id)
            ->whereIn('assignment_id', $subject->assignments->pluck('id'))
            ->get()
            ->keyBy('assignment_id');

        return view('siswa.subjects.show', compact('user', 'subject', 'submissionsByAssignment'));
    }

    public function submitAssignment(Request $request, $assignmentId)
    {
        $user = Auth::user();
        $assignment = Assignment::with('subject')->findOrFail($assignmentId);

        if (! $user->classroom_id || $assignment->subject->classroom_id !== $user->classroom_id) {
            abort(403, 'Kamu tidak memiliki akses ke tugas ini');
        }

        if ($assignment->isMateri()) {
            abort(403, 'Materi tidak memerlukan pengumpulan.');
        }

        // tugas yang sudah kadaluarsa tidak boleh dikumpulkan / diperbarui lagi
        if ($assignment->isExpired()) {
            return redirect()->back()->with('error', 'Tugas sudah kadaluarsa, pengumpulan sudah ditutup.');
        }

        $validatedData = $request->validate([
            'answer' => ['required', 'string', 'min:3'],
            'file_path' => ['nullable', 'string', 'max:500'],
            'answer_file' => ['nullable', 'file', 'max:5120'],
        ], [
            'answer.required' => 'Jawaban atau catatan tugas harus diisi',
            'answer.min' => 'Jawaban minimal 3 karakter',
            'answer_file.file' => 'Foto atau file jawaban harus berupa file',
            'answer_file.max' => 'Ukuran foto atau file jawaban maksimal 5 MB',
        ]);

        $filePath = $validatedData['file_path'] ?? null;

        // Foto/file jawaban siswa disimpan di storage publik.
        if ($request->hasFile('answer_file')) {
            $filePath = Storage::disk('public')->url(
                $request->file('answer_file')->store('submissions', 'public')
            );
        }

        Submission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id' => $user->id,
            ],
            [
                'answer' => $validatedData['answer'],
                'file_path' => $filePath,
                'submitted_at' => now(),
            ]
        );

        return redirect()
            ->route('siswa.subjects.show', $assignment->subject_id)
            ->with('success', 'Tugas berhasil dikumpulkan!');
    }
}
