@extends('layouts.app')

@section('title', 'Daftar Akun — Class Task')

@push('styles')
    <style>
        .ct-auth-wrapper {
            min-height: calc(100vh - 5rem);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 0;
        }

        .ct-auth-shell {
            background: #ffffff;
            border: 1px solid var(--ct-border);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 24px 54px -22px rgba(15, 23, 42, 0.16);
            max-width: 980px;
            width: 100%;
        }

        .ct-auth-brand {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #1e1b4b 0%, #312e81 48%, #4f46e5 100%);
            color: #ffffff;
            padding: 2.75rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .ct-auth-brand::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 85% 15%, rgba(56, 189, 248, 0.3) 0%, transparent 45%),
                radial-gradient(circle at 15% 85%, rgba(167, 139, 250, 0.25) 0%, transparent 45%);
            pointer-events: none;
        }

        .ct-input-icon-group {
            position: relative;
        }

        .ct-input-icon-group .ct-field-icon {
            position: absolute;
            left: 0.95rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }

        .ct-input-icon-group .ct-input-modern {
            padding-left: 2.65rem;
        }

        .ct-role-option {
            position: relative;
            display: block;
            cursor: pointer;
        }

        .ct-role-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .ct-role-card {
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 0.85rem 1rem;
            background: #f8fafc;
            transition: all 0.18s ease;
        }

        .ct-role-option input:checked + .ct-role-card {
            border-color: #4f46e5;
            background: #eef2ff;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .ct-back-home {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 1rem;
            padding: 0.45rem 0.75rem;
            border-radius: 10px;
            border: 1px solid var(--ct-border);
            background: rgba(255, 255, 255, 0.9);
            color: var(--ct-muted);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            max-width: 100%;
            transition: color 0.18s ease, border-color 0.18s ease, background-color 0.18s ease;
        }

        .ct-back-home:hover {
            color: var(--ct-primary);
            border-color: var(--ct-primary);
            background: var(--ct-primary-soft);
        }

        .ct-back-home:focus,
        .ct-back-home:focus-visible {
            color: var(--ct-primary);
            outline: 3px solid rgba(79, 70, 229, 0.3);
            outline-offset: 2px;
        }

        @media (max-width: 575.98px) {
            .ct-back-home {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <a href="{{ route('landing') }}" class="ct-back-home">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali ke Beranda</span>
    </a>

    <div class="ct-auth-wrapper">
        <div class="ct-auth-shell row g-0">
            {{-- Panel Kiri --}}
            <div class="col-lg-5 d-none d-lg-block">
                <div class="ct-auth-brand">
                    <div class="ct-hero-grid"></div>
                    <div class="position-relative">
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <span class="ct-brand-icon">
                                <img src="{{ asset('images/blue-orbit-open-book-icon.png') }}" alt="Class Task" class="ct-brand-logo">
                            </span>
                            <a href="{{ route('landing') }}" class="fw-bold fs-5 text-white text-decoration-none">Class Task</a>
                        </div>

                        <span class="ct-hero-badge mb-3">
                            <i class="bi bi-person-plus"></i>
                            Pendaftaran Akun Baru
                        </span>

                        <h2 class="fw-bold mb-3" style="line-height: 1.25;">
                            Mulai Pengalaman Kelas Digital yang Lebih Rapi.
                        </h2>
                        <p class="text-white text-opacity-75 small mb-0">
                            Daftar sebagai siswa, lalu gabung ke ruang kelas menggunakan kode dari sekolah Anda.
                        </p>
                    </div>

                    <div class="position-relative p-3 rounded-4" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.15);">
                        <div class="small fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Tips Pendaftaran</div>
                        <div class="text-white text-opacity-75" style="font-size: 0.8rem;">
                            Gunakan password antara 8–12 karakter. Setelah masuk, Anda bisa langsung bergabung dengan kode kelas/mapel.
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel Kanan --}}
            <div class="col-lg-7">
                <div class="p-4 p-sm-5">
                    <div class="d-flex align-items-center gap-2 mb-4 d-lg-none">
                        <span class="ct-brand-icon">
                            <img src="{{ asset('images/blue-orbit-open-book-icon.png') }}" alt="Class Task" class="ct-brand-logo">
                        </span>
                        <div>
                            <a href="{{ route('landing') }}" class="fw-bold text-dark text-decoration-none lh-1">Class Task</a>
                            <small class="text-muted" style="font-size: 0.74rem;">Daftar Akun</small>
                        </div>
                    </div>

                    <h3 class="fw-bold mb-1">Buat Akun Class Task</h3>
                    <p class="text-muted small mb-4">Lengkapi data diri Anda untuk mulai belajar.</p>

                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label small fw-semibold text-dark">Nama Lengkap</label>
                            <div class="ct-input-icon-group">
                                <i class="bi bi-person ct-field-icon"></i>
                                <input id="name" type="text" name="name" value="{{ old('name') }}"
                                    class="form-control ct-input-modern @error('name') is-invalid @enderror"
                                    placeholder="Contoh: Budi Santoso">
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block fw-medium mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold text-dark">Email</label>
                            <div class="ct-input-icon-group">
                                <i class="bi bi-envelope ct-field-icon"></i>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                    class="form-control ct-input-modern @error('email') is-invalid @enderror"
                                    placeholder="nama@sekolah.sch.id">
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block fw-medium mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold text-dark">Password</label>
                            <div class="ct-input-icon-group">
                                <i class="bi bi-lock ct-field-icon"></i>
                                <input id="password" type="password" name="password"
                                    class="form-control ct-input-modern @error('password') is-invalid @enderror"
                                    placeholder="8 - 12 karakter">
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block fw-medium mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn ct-btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2 mb-4">
                            <span>Buat Akun Sekarang</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <span class="text-muted small">Sudah punya akun?</span>
                        <a href="{{ route('login') }}" class="fw-bold text-decoration-none ms-1" style="color: #4f46e5;">
                            Login di sini
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
