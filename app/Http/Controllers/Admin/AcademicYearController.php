<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicYearController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::orderBy('name', 'desc')->get();

        return view('admin.academic-years.index', compact('academicYears'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'regex:/^\d{4}\/\d{4}$/', 'unique:academic_years,name'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama tahun ajaran harus diisi',
            'name.regex' => 'Format harus seperti 2026/2027',
            'name.unique' => 'Nama tahun ajaran sudah digunakan',
        ]);

        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($validatedData, $isActive) {
            if ($isActive) {
                // Hanya satu tahun ajaran boleh aktif.
                AcademicYear::query()->update(['is_active' => false]);
            }

            AcademicYear::create([
                'name' => $validatedData['name'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()->route('admin.academic-years.index')->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $academicYear = AcademicYear::findOrFail($id);

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'regex:/^\d{4}\/\d{4}$/', 'unique:academic_years,name,'.$academicYear->id],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama tahun ajaran harus diisi',
            'name.regex' => 'Format harus seperti 2026/2027',
            'name.unique' => 'Nama tahun ajaran sudah digunakan',
        ]);

        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($academicYear, $validatedData, $isActive) {
            if ($isActive) {
                AcademicYear::query()->whereKeyNot($academicYear->id)->update(['is_active' => false]);
            }

            $academicYear->update([
                'name' => $validatedData['name'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()->route('admin.academic-years.index')->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $academicYear = AcademicYear::findOrFail($id);

        // Tahun aktif tidak boleh dihapus supaya tampilan TA tidak kosong.
        if ($academicYear->is_active) {
            return redirect()->back()->with('error', 'Tahun ajaran aktif tidak bisa dihapus.');
        }

        $academicYear->delete();

        return redirect()->route('admin.academic-years.index')->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}
