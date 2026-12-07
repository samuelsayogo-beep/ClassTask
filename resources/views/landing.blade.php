@extends('layouts.app')

@section('title', 'Class Task — Ruang Kelas Digital')

@push('styles')
    <style>
        html {
            scroll-behavior: smooth;
        }

        .ct-landing {
            width: 100vw;
            max-width: 100vw;
            overflow-x: hidden;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
        }

        .ct-landing .container-xl {
            max-width: 100%;
            padding-left: clamp(1rem, 4vw, 4rem);
            padding-right: clamp(1rem, 4vw, 4rem);
        }

        .ct-landing-navbar {
            background: rgba(255, 255, 255, 0.94);
            border-bottom: 1px solid var(--ct-border);
            backdrop-filter: blur(10px);
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        .ct-landing-navbar .nav-link {
            color: var(--ct-muted);
            font-weight: 600;
        }

        .ct-landing-navbar .nav-link:hover,
        .ct-landing-navbar .nav-link:focus {
            color: var(--ct-primary);
        }

        .ct-landing .btn-ct {
            border-radius: 12px;
            font-weight: 700;
            padding: 0.72rem 1.15rem;
            transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
        }

        .ct-landing .btn-ct-primary {
            background: var(--ct-primary);
            border: 1px solid var(--ct-primary);
            color: #ffffff;
            box-shadow: 0 10px 24px -10px rgba(79, 70, 229, 0.5);
        }

        .ct-landing .btn-ct-primary:hover,
        .ct-landing .btn-ct-primary:focus {
            background: var(--ct-primary-hover);
            border-color: var(--ct-primary-hover);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 14px 28px -12px rgba(67, 56, 202, 0.55);
        }

        .ct-landing .btn-ct-secondary {
            background: #ffffff;
            border: 1px solid var(--ct-border);
            color: var(--ct-text);
        }

        .ct-landing .btn-ct-secondary:hover,
        .ct-landing .btn-ct-secondary:focus {
            background: var(--ct-primary-soft);
            border-color: var(--ct-primary);
            color: var(--ct-primary-hover);
            transform: translateY(-1px);
        }

        .ct-landing .btn-ct:focus-visible,
        .ct-landing .nav-link:focus-visible,
        .ct-landing .navbar-toggler:focus-visible {
            outline: 3px solid rgba(79, 70, 229, 0.35);
            outline-offset: 2px;
        }

        .ct-hero-landing {
            background: linear-gradient(135deg, #f4f6fb 0%, #eef2ff 55%, #ffffff 100%);
            padding: 4rem 0;
        }

        .ct-hero-title {
            color: var(--ct-text);
            font-size: clamp(2.1rem, 5vw, 3.4rem);
            line-height: 1.1;
            font-weight: 800;
        }

        .ct-hero-text {
            color: var(--ct-muted);
            font-size: 1.05rem;
            max-width: 34rem;
        }

        .ct-section {
            padding: 4rem 0;
        }

        .ct-section-alt {
            background: var(--ct-bg);
        }

        .ct-card-clean {
            background: #ffffff;
            border: 1px solid var(--ct-border);
            border-radius: 18px;
            box-shadow: 0 10px 28px -18px rgba(15, 23, 42, 0.18);
            height: 100%;
            padding: 1.35rem;
        }

        .ct-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: var(--ct-primary-soft);
            color: var(--ct-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 1rem;
        }

        .ct-mockup {
            background: #ffffff;
            border: 1px solid var(--ct-border);
            border-radius: 22px;
            box-shadow: 0 26px 60px -30px rgba(15, 23, 42, 0.35);
            padding: 1rem;
            max-width: 460px;
            margin-left: auto;
        }

        .ct-mockup-top {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 48%, #4f46e5 100%);
            border-radius: 16px;
            color: #ffffff;
            padding: 1rem 1.1rem;
            margin-bottom: 0.85rem;
        }

        .ct-mockup-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            border: 1px solid var(--ct-border);
            border-radius: 14px;
            padding: 0.85rem;
            margin-bottom: 0.75rem;
            background: #ffffff;
        }

        .ct-step-number {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--ct-primary);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            flex-shrink: 0;
        }

        .ct-stat-number {
            font-size: 1.9rem;
            font-weight: 800;
            color: var(--ct-primary);
        }

        .ct-cta-panel {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 48%, #4f46e5 100%);
            color: #ffffff;
            border-radius: 24px;
            padding: 3rem 1.5rem;
            text-align: center;
        }

        .ct-cta-panel .text-muted {
            color: rgba(255, 255, 255, 0.78) !important;
        }

        .ct-landing-footer {
            border-top: 1px solid var(--ct-border);
            color: var(--ct-muted);
            padding: 1.5rem 0 2rem;
            background: #ffffff;
        }

        @media (max-width: 991.98px) {
            .ct-mockup {
                margin-top: 2rem;
                margin-left: 0;
            }
        }

        @media (max-width: 575.98px) {
            .ct-hero-landing {
                padding: 2.5rem 0;
            }

            .ct-section {
                padding: 2.75rem 0;
            }

            .ct-landing {
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
            }

            .ct-card-clean,
            .ct-mockup {
                padding: 1rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="ct-landing">
        {{-- Navbar landing sederhana, tanpa navbar ganda --}}
        <nav class="navbar navbar-expand-lg ct-landing-navbar sticky-top" aria-label="Navigasi utama">
            <div class="container-xl">
                <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('landing') }}">
                    <span class="ct-brand-icon"><img src="{{ asset('images/blue-orbit-open-book-icon.png') }}" alt="Class Task" class="ct-brand-logo"></span>
                    <span class="fw-bold text-dark">Class Task</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav"
                    aria-controls="landingNav" aria-expanded="false" aria-label="Buka menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="landingNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                        <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                        <li class="nav-item"><a class="nav-link" href="#cara-kerja">Cara Kerja</a></li>
                        <li class="nav-item"><a class="nav-link" href="#peran">Peran</a></li>
                    </ul>
                    <div class="d-flex flex-column flex-lg-row gap-2">
                        <a href="{{ route('login') }}" class="btn btn-ct btn-ct-secondary">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-ct btn-ct-primary">Daftar</a>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Hero --}}
        <section class="ct-hero-landing">
            <div class="container-xl">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <span class="badge rounded-pill mb-3"
                            style="background: var(--ct-primary-soft); color: var(--ct-primary);">
                            <i class="bi bi-stars me-1"></i>Ruang kelas digital
                        </span>
                        <h1 class="ct-hero-title mb-3">Kelola tugas kelas jadi lebih mudah</h1>
                        <p class="ct-hero-text mb-4">
                            Class Task adalah ruang kelas digital untuk {{ $schoolName }}.
                        </p>
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <a href="{{ route('register') }}" class="btn btn-ct btn-ct-primary">
                                <i class="bi bi-rocket-takeoff me-1"></i>Mulai Sekarang
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-ct btn-ct-secondary">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Sudah punya akun? Masuk
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="ct-mockup" aria-label="Contoh kartu tugas">
                            <div class="ct-mockup-top">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <div class="small text-white-50">Matematika</div>
                                        <div class="fw-bold fs-5">Tugas Bab 2</div>
                                    </div>
                                    <span class="badge bg-white text-primary">Tugas</span>
                                </div>
                                <div class="small text-white-50 mt-2">
                                    <i class="bi bi-calendar-event me-1"></i>Tenggat: 05 Des 2026, 23:59
                                </div>
                            </div>
                            <div class="ct-mockup-row">
                                <div>
                                    <div class="fw-semibold small">Poin maks: 100</div>
                                    <div class="text-muted small">Siswa kumpulkan jawaban di kelas</div>
                                </div>
                                <span class="badge rounded-pill" style="background: #eef2ff; color: #4338ca;">Belum Dikumpulkan</span>
                            </div>
                            <div class="ct-mockup-row">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="ct-step-number" style="width: 34px; height: 34px; font-size: 0.85rem;">A</span>
                                    <div class="fw-semibold small">Andi</div>
                                </div>
                                <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857;">Nilai: 90/100</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Fitur --}}
        <section id="fitur" class="ct-section">
            <div class="container-xl">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Fitur untuk sekolah</h2>
                    <p class="text-muted mb-0">Sederhana, rapi, dan fokus pada tugas kelas.</p>
                </div>
                <div class="row g-3">
                    <div class="col-md-6 col-xl-3">
                        <div class="ct-card-clean">
                            <div class="ct-icon-box"><i class="bi bi-key"></i></div>
                            <h5 class="fw-bold">Kelas dengan kode gabung</h5>
                            <p class="text-muted mb-0 small">Admin membuat kelas dan mapel; guru & siswa bergabung pakai kode.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="ct-card-clean">
                            <div class="ct-icon-box"><i class="bi bi-journal-check"></i></div>
                            <h5 class="fw-bold">Tugas dan deadline</h5>
                            <p class="text-muted mb-0 small">Guru membuat tugas, deskripsi, batas waktu, dan nilai maksimal.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="ct-card-clean">
                            <div class="ct-icon-box"><i class="bi bi-clipboard2-check"></i></div>
                            <h5 class="fw-bold">Pengumpulan dan penilaian</h5>
                            <p class="text-muted mb-0 small">Siswa mengumpulkan jawaban; guru memberi nilai dan masukan.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="ct-card-clean">
                            <div class="ct-icon-box"><i class="bi bi-graph-up-arrow"></i></div>
                            <h5 class="fw-bold">Dashboard dan laporan</h5>
                            <p class="text-muted mb-0 small">Pantau kelas, pengumpulan, dan nilai; export daftar kelas ke Excel.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Cara Kerja --}}
        <section id="cara-kerja" class="ct-section ct-section-alt">
            <div class="container-xl">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Cara Kerja</h2>
                    <p class="text-muted mb-0">Tiga langkah sederhana untuk mulai.</p>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="ct-card-clean d-flex gap-3">
                            <span class="ct-step-number">1</span>
                            <div>
                                <h5 class="fw-bold">Buat kelas & mapel</h5>
                                <p class="text-muted mb-0 small">Admin membuat kelas dan mapel, lalu membagikan kode.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="ct-card-clean d-flex gap-3">
                            <span class="ct-step-number">2</span>
                            <div>
                                <h5 class="fw-bold">Bergabung pakai kode</h5>
                                <p class="text-muted mb-0 small">Guru dan siswa bergabung pakai kode kelas atau mapel.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="ct-card-clean d-flex gap-3">
                            <span class="ct-step-number">3</span>
                            <div>
                                <h5 class="fw-bold">Kerjakan & nilai</h5>
                                <p class="text-muted mb-0 small">Guru memberi tugas, siswa mengumpulkan, guru menilai.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Peran --}}
        <section id="peran" class="ct-section">
            <div class="container-xl">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Peran</h2>
                    <p class="text-muted mb-0">Fitur menyesuaikan peran kamu.</p>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="ct-card-clean">
                            <div class="ct-icon-box"><i class="bi bi-shield-check"></i></div>
                            <h5 class="fw-bold mb-3">Admin</h5>
                            <ul class="small text-muted mb-0 ps-3">
                                <li>Membuat kelas dan mapel.</li>
                                <li>Mengelola kode kelas & mapel.</li>
                                <li>Melihat daftar kelas & export Excel.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="ct-card-clean">
                            <div class="ct-icon-box"><i class="bi bi-person-workspace"></i></div>
                            <h5 class="fw-bold mb-3">Guru</h5>
                            <ul class="small text-muted mb-0 ps-3">
                                <li>Bergabung ke mapel dengan kode.</li>
                                <li>Membuat & mengedit tugas.</li>
                                <li>Menilai pengumpulan siswa.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="ct-card-clean">
                            <div class="ct-icon-box"><i class="bi bi-mortarboard"></i></div>
                            <h5 class="fw-bold mb-3">Siswa</h5>
                            <ul class="small text-muted mb-0 ps-3">
                                <li>Bergabung ke kelas dengan kode.</li>
                                <li>Melihat tugas & tenggat.</li>
                                <li>Mengumpulkan jawaban & melihat nilai.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Statistik singkat dari data nyata --}}
        <section class="ct-section ct-section-alt">
            <div class="container-xl">
                <div class="row g-3 text-center">
                    <div class="col-md-4">
                        <div class="ct-card-clean">
                            <div class="ct-stat-number">{{ $totalClassrooms }}</div>
                            <div class="text-muted small">Kelas terdaftar</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="ct-card-clean">
                            <div class="ct-stat-number">{{ $totalTeachers }}</div>
                            <div class="text-muted small">Guru aktif</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="ct-card-clean">
                            <div class="ct-stat-number">{{ $totalStudents }}</div>
                            <div class="text-muted small">Siswa aktif</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- CTA penutup --}}
        <section class="ct-section">
            <div class="container-xl">
                <div class="ct-cta-panel">
                    <h2 class="fw-bold mb-2">Siap kelola tugas kelas?</h2>
                    <p class="text-muted mb-4">Mulai pakai Class Task untuk kelas dan mapel {{ $schoolName }}.</p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                        <a href="{{ route('register') }}" class="btn btn-ct btn-ct-secondary">Mulai Sekarang</a>
                        <a href="{{ route('login') }}" class="btn btn-ct btn-ct-primary">Sudah punya akun? Masuk</a>
                    </div>
                </div>
            </div>
        </section>

        <footer class="ct-landing-footer">
            <div class="container-xl d-flex flex-column flex-md-row justify-content-between gap-2 small">
                <span class="fw-bold text-dark">Class Task</span>
                <span>{{ $schoolName }} &bull; {{ now()->year }}</span>
            </div>
        </footer>
    </div>
@endsection
