@extends('layouts.app')

@section('title', 'Login — Class Task')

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
            max-width: 960px;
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

        .ct-feature-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.75rem 0.9rem;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .ct-feature-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.16);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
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

        .ct-toggle-pw {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            padding: 0.25rem;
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
            {{-- Panel Kiri: Branding Class Task --}}
            <div class="col-lg-6 d-none d-lg-block">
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
                            <i class="bi bi-stars"></i>
                            Platform Kelas Digital Sekolah
                        </span>

                        <h2 class="fw-bold mb-3" style="line-height: 1.25;">
                            Belajar, Mengajar, dan Kelola Tugas dalam Satu Ruang.
                        </h2>
                        <p class="text-white text-opacity-75 small mb-4">
                            Terinspirasi dari Google Classroom — dirancang cepat, rapi, dan nyaman untuk admin, guru, dan siswa.
                        </p>
                    </div>

                    <div class="position-relative d-flex flex-column gap-2">
                        <div class="ct-feature-item">
                            <span class="ct-feature-icon"><i class="bi bi-key"></i></span>
                            <div>
                                <div class="fw-semibold small">Gabung Mudah dengan Kode</div>
                                <div class="text-white text-opacity-75" style="font-size: 0.78rem;">
                                    Siswa dan guru cukup masukkan 6 karakter kode kelas atau mapel.
                                </div>
                            </div>
                        </div>
                        <div class="ct-feature-item">
                            <span class="ct-feature-icon"><i class="bi bi-journal-check"></i></span>
                            <div>
                                <div class="fw-semibold small">Tugas & Penilaian Terstruktur</div>
                                <div class="text-white text-opacity-75" style="font-size: 0.78rem;">
                                    Guru buat tugas & beri nilai; siswa kumpulkan tugas tepat waktu.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel Kanan: Form Login --}}
            <div class="col-lg-6">
                <div class="p-4 p-sm-5">
                    <div class="d-flex align-items-center gap-2 mb-4 d-lg-none">
                        <span class="ct-brand-icon">
                            <img src="{{ asset('images/blue-orbit-open-book-icon.png') }}" alt="Class Task" class="ct-brand-logo">
                        </span>
                        <div>
                            <a href="{{ route('landing') }}" class="fw-bold text-dark text-decoration-none lh-1">Class Task</a>
                            <small class="text-muted" style="font-size: 0.74rem;">Ruang Belajar Digital</small>
                        </div>
                    </div>

                    <h3 class="fw-bold mb-1">Selamat Datang Kembali</h3>
                    <p class="text-muted small mb-4">Masuk ke akun Class Task Anda untuk melanjutkan.</p>

                    <form action="{{ route('login.auth') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold text-dark">Email</label>
                            <div class="ct-input-icon-group">
                                <i class="bi bi-envelope ct-field-icon"></i>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                    class="form-control ct-input-modern @error('email') is-invalid @enderror"
                                    placeholder="nama@sekolah.sch.id" autofocus>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block fw-medium mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label small fw-semibold text-dark">Password</label>
                            <div class="ct-input-icon-group">
                                <i class="bi bi-lock ct-field-icon"></i>
                                <input id="password" type="password" name="password"
                                    class="form-control ct-input-modern pe-5 @error('password') is-invalid @enderror"
                                    placeholder="Masukkan password Anda">
                                <button type="button" class="ct-toggle-pw" onclick="togglePassword('password', this)"
                                    aria-label="Tampilkan password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block fw-medium mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn ct-btn-primary w-100 py-2.5 d-inline-flex align-items-center justify-content-center gap-2">
                            <span>Masuk ke Class Task</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <span class="text-muted small">Belum punya akun?</span>
                        <a href="{{ route('register') }}" class="fw-bold text-decoration-none ms-1" style="color: #4f46e5;">
                            Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (!input) {
                return;
            }
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            if (icon) {
                icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        }
    </script>
@endpush
