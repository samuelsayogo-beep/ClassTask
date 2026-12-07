<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rayon;
use Illuminate\Http\Request;

class RayonController extends Controller
{
    public function index()
    {
        $rayons = Rayon::orderBy('name', 'asc')->get();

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

        return redirect()->route('admin.rayons.index')->with('success', 'Rayon berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Rayon::findOrFail($id)->delete();

        return redirect()->route('admin.rayons.index')->with('success', 'Rayon berhasil dihapus.');
    }
}
