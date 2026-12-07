<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubjectController extends Controller
{
    public function store(Request $request, $classroomId)
    {
        // Tambah mapel baru ke kelas yang sudah ada.
        $validatedData = $request->validate([
            'name' => ['required', 'min:3'],
        ], [
            'name.required' => 'Nama mata pelajaran harus diisi',
            'name.min' => 'Nama mata pelajaran minimal 3 karakter',
        ]);

        Subject::create([
            'classroom_id' => $classroomId,
            'name' => $validatedData['name'],
            'join_code' => strtoupper(Str::random(6)),
        ]);

        return redirect()->route('admin.classrooms.show', $classroomId)
            ->with('success', 'Berhasil menambah mata pelajaran!');
    }

    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);

        $validatedData = $request->validate([
            'name' => ['required', 'min:3'],
        ], [
            'name.required' => 'Nama mata pelajaran harus diisi',
            'name.min' => 'Nama mata pelajaran minimal 3 karakter',
        ]);

        $subject->update([
            'name' => $validatedData['name'],
        ]);

        return redirect()->back()->with('success', 'Mata pelajaran berhasil diperbarui!');
    }

    public function regenerateCode($id)
    {
        $subject = Subject::findOrFail($id);

        $subject->update([
            'join_code' => strtoupper(Str::random(6)),
        ]);

        return redirect()->back()->with('success', 'Kode mata pelajaran berhasil dibuat ulang!');
    }

    public function destroy($id)
    {
        Subject::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Mata pelajaran berhasil dihapus!');
    }
}
