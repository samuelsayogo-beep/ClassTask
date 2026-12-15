<?php

namespace App\Http\Controllers;

use App\Models\Rayon;
use App\Models\School;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load([
            'school',
            'rayonGroup',
            'classroom' => fn ($query) => $query->withCount(['subjects', 'students']),
        ]);

        return view('profile.show', compact('user'));
    }

    public function exportPdf()
    {
        $user = Auth::user()->load([
            'school',
            'classroom' => fn ($query) => $query->withCount(['subjects', 'students']),
        ]);

        abort_unless($user->role === 'siswa', 403);

        $pdf = Pdf::loadView('profile.siswa-pdf', compact('user'));

        $filename = 'profil-siswa-'.(Str::slug($user->name) ?: 'siswa').'.pdf';

        return $pdf->download($filename);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $validatedData = $request->validate([
                'school_name' => ['required', 'string', 'min:3', 'max:255'],
                'school_address' => ['nullable', 'string', 'max:1000'],
                'no_telp' => ['nullable', 'string', 'max:30'],
                'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            ], [
                'school_name.required' => 'Nama sekolah harus diisi',
                'school_name.min' => 'Nama sekolah minimal 3 karakter',
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah digunakan oleh akun lain',
            ]);

            // Simpan sekolah dan user admin dalam satu transaksi agar tidak ada data separuh tersimpan.
            DB::transaction(function () use ($user, $validatedData) {
                if ($user->school) {
                    $user->school->update([
                        'name' => $validatedData['school_name'],
                        'address' => $validatedData['school_address'] ?? null,
                    ]);
                } else {
                    $school = School::create([
                        'name' => $validatedData['school_name'],
                        'address' => $validatedData['school_address'] ?? null,
                    ]);
                    $user->school_id = $school->id;
                }

                $user->no_telp = $validatedData['no_telp'] ?? null;
                $user->email = $validatedData['email'];
                $user->save();
            });

            return redirect()->route('profile.show')->with('success', 'Profil sekolah berhasil diperbarui!');
        }

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'angkatan' => ['nullable', 'string', 'max:30'],
            'no_telp' => ['nullable', 'string', 'max:30'],
            'nis' => ['nullable', 'string', 'max:50'],
            'no_absen' => ['nullable', 'string', 'max:50'],
            'rayon_code' => ['nullable', 'string', 'max:10'],
        ], [
            'name.required' => 'Nama lengkap harus diisi',
            'name.min' => 'Nama lengkap minimal 3 karakter',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini',
            'rayon_code.max' => 'Kode rayon terlalu panjang',
        ]);

        $payload = [
            'name' => $validatedData['name'],
            'tempat_lahir' => $validatedData['tempat_lahir'] ?? null,
            'tanggal_lahir' => $validatedData['tanggal_lahir'] ?? null,
            'no_telp' => $validatedData['no_telp'] ?? null,
        ];

        if ($user->role === 'siswa') {
            $payload['angkatan'] = $validatedData['angkatan'] ?? null;
            $payload['nis'] = $validatedData['nis'] ?? null;
            $payload['no_absen'] = $validatedData['no_absen'] ?? null;

            if (filled($validatedData['rayon_code'] ?? null)) {
                $rayon = $this->findRayonByCode($validatedData['rayon_code']);

                $payload['rayon_id'] = $rayon->id;
                $payload['rayon'] = $rayon->name;
            }
        }

        $user->update($payload);

        return redirect()->route('profile.show')->with('success', 'Data profil berhasil disimpan!');
    }

    public function joinRayon(Request $request)
    {
        $validatedData = $request->validate([
            'rayon_code' => ['required', 'string', 'max:10'],
        ], [
            'rayon_code.required' => 'Kode rayon harus diisi',
            'rayon_code.max' => 'Kode rayon terlalu panjang',
        ]);

        $user = Auth::user();
        $rayon = $this->findRayonByCode($validatedData['rayon_code']);

        if ($user->role === 'guru' && $rayon->pembimbing()->whereKeyNot($user->id)->exists()) {
            return redirect()
                ->route('profile.show')
                ->with('error', 'Rayon ini sudah memiliki pembimbing lain.');
        }

        $payload = ['rayon_id' => $rayon->id];

        // Nama rayon ikut disimpan untuk tampilan lama dan export PDF.
        if ($user->role === 'siswa') {
            $payload['rayon'] = $rayon->name;
        }

        $user->update($payload);

        $message = $user->role === 'guru'
            ? 'Berhasil menjadi pembimbing rayon '.$rayon->name.'.'
            : 'Berhasil bergabung ke rayon '.$rayon->name.'.';

        return redirect()->route('profile.show')->with('success', $message);
    }

    public function leaveRayon()
    {
        $user = Auth::user();

        if (! $user->rayon_id) {
            return redirect()->route('profile.show')->with('error', 'Anda belum tergabung di rayon manapun.');
        }

        $payload = ['rayon_id' => null];

        if ($user->role === 'siswa') {
            $payload['rayon'] = null;
        }

        $user->update($payload);

        $message = $user->role === 'guru'
            ? 'Anda sudah undur diri sebagai pembimbing rayon.'
            : 'Anda sudah keluar dari rayon.';

        return redirect()->route('profile.show')->with('success', $message);
    }

    private function findRayonByCode(string $code): Rayon
    {
        $rayon = Rayon::where('kode', strtoupper(trim($code)))->first();

        if (! $rayon) {
            throw ValidationException::withMessages([
                'rayon_code' => 'Kode rayon tidak ditemukan.',
            ]);
        }

        return $rayon;
    }
}
