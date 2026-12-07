<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AttachmentController extends Controller
{
    public function assignment($id)
    {
        $assignment = Assignment::with('subject')->findOrFail($id);
        $user = Auth::user();

        abort_unless($this->canViewAssignment($user, $assignment), 403);

        return $this->inlineFileResponse($assignment->attachment_path);
    }

    public function submission($id)
    {
        $submission = Submission::with(['assignment.subject', 'student'])->findOrFail($id);
        $user = Auth::user();

        abort_unless($this->canViewSubmission($user, $submission), 403);

        return $this->inlineFileResponse($submission->file_path);
    }

    private function canViewAssignment(User $user, Assignment $assignment): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'guru') {
            return $user->subjects()->whereKey($assignment->subject_id)->exists();
        }

        if ($user->role === 'siswa') {
            return $user->classroom_id === $assignment->subject?->classroom_id;
        }

        return false;
    }

    private function canViewSubmission(User $user, Submission $submission): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'siswa') {
            return $user->id === $submission->student_id;
        }

        if ($user->role === 'guru') {
            return $user->subjects()->whereKey($submission->assignment->subject_id)->exists();
        }

        return false;
    }

    private function inlineFileResponse(?string $path): BinaryFileResponse|RedirectResponse
    {
        if (! $path) {
            abort(404);
        }

        $path = trim($path);

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return redirect()->away($path);
        }

        $parsedPath = parse_url($path, PHP_URL_PATH) ?: $path;
        $parsedPath = rawurldecode($parsedPath);

        if (Str::startsWith($parsedPath, '/storage/')) {
            $relativePath = Str::after($parsedPath, '/storage/');
        } elseif (Str::startsWith($parsedPath, 'storage/')) {
            $relativePath = Str::after($parsedPath, 'storage/');
        } else {
            $relativePath = ltrim($parsedPath, '/');
        }

        if (! Storage::disk('public')->exists($relativePath)) {
            abort(404);
        }

        $absolutePath = Storage::disk('public')->path($relativePath);
        $filename = basename($absolutePath);
        $filename = str_replace(['"', '\\'], '', $filename);

        return response()->file($absolutePath, [
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }
}
