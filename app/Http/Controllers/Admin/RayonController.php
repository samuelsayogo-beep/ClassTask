<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Http\Request;

class RayonController extends Controller
{
    public function index()
    {
        $rayons = Rayon::with('pembimbing')
            ->withCount('students')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.rayons.index', compact('rayons'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100', 'unique:rayons,name'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama rayon harus diisi',
            'name.min' => 'Nama rayon minimal 3 karakter',
            'name.max' => 'Nama rayon maksimal 100 karakter',
            'name.unique' => 'Nama rayon sudah digunakan',
        ]);

        // Kode rayon dibuat otomatis dan dibagikan admin ke siswa/pembimbing.
        Rayon::create($validatedData);

        return redirect()->route('admin.rayons.index')->with('success', 'Rayon berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $rayon = Rayon::findOrFail($id);

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100', 'unique:rayons,name,'.$rayon->id],
            'keterangan' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama rayon harus diisi',
            'name.min' => 'Nama rayon minimal 3 karakter',
            'name.max' => 'Nama rayon maksimal 100 karakter',
            'name.unique' => 'Nama rayon sudah digunakan',
        ]);

        $rayon->update($validatedData);

        // Jaga nama rayon lama tetap sama untuk tampilan/export yang masih pakai kolom teks.
        $rayon->students()->update(['rayon' => $rayon->name]);

        return redirect()->route('admin.rayons.index')->with('success', 'Rayon berhasil diperbarui.');
    }

    public function regenerateCode($id)
    {
        $rayon = Rayon::findOrFail($id);

        $rayon->update([
            'kode' => Rayon::generateKode(),
        ]);

        return redirect()->route('admin.rayons.index')->with('success', 'Kode rayon berhasil dibuat ulang.');
    }

    public function destroy($id)
    {
        $rayon = Rayon::findOrFail($id);

        // Bersihkan nama rayon teks lama agar tidak tampil setelah rayon dihapus.
        User::where('rayon', $rayon->name)->update(['rayon' => null]);

        $rayon->delete();

        return redirect()->route('admin.rayons.index')->with('success', 'Rayon berhasil dihapus.');
    }
}
