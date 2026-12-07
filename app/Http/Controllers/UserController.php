<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function landing()
    {
        // Kalau sudah login, langsung ke dashboard sesuai role.
        if (Auth::check()) {
            return redirect()->route(Auth::user()->role.'.dashboard');
        }

        $schoolName = School::first()?->name ?? 'sekolahmu';
        $totalClassrooms = Classroom::count();
        $totalTeachers = User::where('role', 'guru')->count();
        $totalStudents = User::where('role', 'siswa')->count();

        return view('landing', compact(
            'schoolName',
            'totalClassrooms',
            'totalTeachers',
            'totalStudents'
        ));
    }

    public function index()
    {
        // Kalau sudah login, halaman login tidak perlu ditampilkan lagi.
        if (Auth::check()) {
            return redirect()->route(Auth::user()->role.'.dashboard');
        }

        return view('login');
    }

    public function register()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'max:12'],
        ], [
            'name.required' => 'Nama Lengkap harus diisi',
            'name.min' => 'Nama Lengkap minimal 3 huruf',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah terdaftar, gunakan email lainnya',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.max' => 'Password maksimal 12 karakter',
        ]);

        User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            // Pendaftaran publik hanya untuk siswa; guru ditambahkan via seeder/admin.
            'role' => 'siswa',
            // satu sekolah saja, jadi ambil sekolah pertama
            'school_id' => School::first()->id,
        ]);

        return redirect()->route('login')->with('success', 'Berhasil membuat akun! Silahkan login.');
    }

    public function authentication(Request $request)
    {
        $validatedData = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        if (Auth::attempt($validatedData)) {
            // arahkan sesuai role: admin.dashboard, guru.dashboard, atau siswa.dashboard
            return redirect()->route(Auth::user()->role.'.dashboard')->with('success', 'Login berhasil!');
        }

        return redirect()->route('login')->with('error', 'Email dan password tidak sesuai. Silahkan coba lagi!');
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('login')->with('success', 'Anda sudah logout!');
    }
}
