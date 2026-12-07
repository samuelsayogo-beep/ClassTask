<?php

namespace App\Http\Controllers;

use App\Exports\ClassroomsExport;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ClassroomController extends Controller
{
    public function index()
    {
        // withCount: hitung jumlah relasi tanpa load datanya (hemat query)
        $classrooms = Classroom::withCount(['students', 'subjects'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalClassrooms = $classrooms->count();
        $totalTeachers = User::where('role', 'guru')->count();
        $totalStudents = User::where('role', 'siswa')->count();
        $activeAcademicYear = AcademicYear::aktif()?->name ?? '-';

        return view('admin.dashboard', compact(
            'classrooms',
            'totalClassrooms',
            'totalTeachers',
            'totalStudents',
            'activeAcademicYear'
        ));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'min:3'],
        ], [
            'name.required' => 'Nama kelas harus diisi',
            'name.min' => 'Nama kelas minimal 3 karakter',
        ]);

        Classroom::create([
            'school_id' => Auth::user()->school_id,
            'name' => $validatedData['name'],
            // kode join otomatis, 6 huruf/angka kapital
            'join_code' => strtoupper(Str::random(6)),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Berhasil membuat kelas!');
    }

    public function show($id)
    {
        // with: ambil relasi sekaligus supaya tidak query berulang-ulang
        $classroom = Classroom::with(['subjects.teachers', 'students'])->findOrFail($id);

        return view('admin.classrooms.show', compact('classroom'));
    }

    public function update(Request $request, $id)
    {
        $classroom = Classroom::findOrFail($id);

        $validatedData = $request->validate([
            'name' => ['required', 'min:3'],
        ], [
            'name.required' => 'Nama kelas harus diisi',
            'name.min' => 'Nama kelas minimal 3 karakter',
        ]);

        // Update nama kelas saja, kode kelas dan sekolah tetap.
        $classroom->update([
            'name' => $validatedData['name'],
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Kelas berhasil diperbarui!');
    }

    public function regenerateCode($id)
    {
        $classroom = Classroom::findOrFail($id);

        $classroom->update([
            'join_code' => strtoupper(Str::random(6)),
        ]);

        return redirect()->back()->with('success', 'Kode kelas berhasil dibuat ulang!');
    }

    public function destroy($id)
    {
        Classroom::findOrFail($id)->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Kelas berhasil dihapus!');
    }

    public function exportPdf()
    {
        $classrooms = Classroom::withCount(['students', 'subjects'])
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = Pdf::loadView('admin.classrooms.pdf', compact('classrooms'));

        return $pdf->download('data-kelas.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new ClassroomsExport, 'data-kelas.xlsx');
    }
}
