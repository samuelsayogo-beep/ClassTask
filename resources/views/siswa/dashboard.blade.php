@extends('layouts.app')

@section('title', 'Dashboard Siswa — Class Task')

@section('content')
    @php
        $bannerGradients = [
            'linear-gradient(135deg, #1e1b4b 0%, #4338ca 55%, #6366f1 100%)',
            'linear-gradient(135deg, #0c4a6e 0%, #0369a1 55%, #0ea5e9 100%)',
            'linear-gradient(135deg, #064e3b 0%, #047857 55%, #10b981 100%)',
            'linear-gradient(135deg, #4c1d95 0%, #6d28d9 55%, #8b5cf6 100%)',
            'linear-gradient(135deg, #7c2d12 0%, #c2410c 55%, #f97316 100%)',
        ];
    @endphp

    {{-- Hero Header --}}
    <div class="ct-hero mb-4">
        <div class="ct-hero-grid"></div>
        <div class="position-relative d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="ct-hero-badge mb-3">
                    <i class="bi bi-mortarboard-fill"></i>
                    Portal Siswa &bull; {{ $user->school->name ?? 'Class Task' }}
                </span>
                <h1 class="h3 fw-bold mb-2">Halo, {{ $user->name }}</h1>
                <p class="mb-0 text-white text-opacity-75" style="max-width: 560px; font-size: 0.95rem;">
                    @if ($classroom)
                        Anda tergabung di kelas <strong>{{ $classroom->name }}</strong>. Pantau seluruh mata pelajaran, tenggat tugas, dan nilai Anda di sini.
                    @else
                        Masukkan kode kelas dari Admin sekolah untuk bergabung dan mulai mengakses mata pelajaran.
                    @endif
                </p>
            </div>

            @if ($classroom)
                <div class="d-flex align-items-center gap-2">
                    <span class="ct-hero-badge px-3 py-2 fs-6">
                        <i class="bi bi-building"></i>
                        {{ $classroom->name }}
                    </span>
                </div>
            @endif
        </div>
    </div>

    @if (! $classroom)
        {{-- Onboarding Gabung Kelas --}}
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="ct-panel p-4 p-md-5 text-center">
                    <div class="ct-empty-icon mb-3">
                        <i class="bi bi-key-fill"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Gabung ke Kelas Anda</h4>
                    <p class="text-muted small mb-4 mx-auto" style="max-width: 420px;">
                        Minta 6 karakter kode kelas kepada Admin sekolah, lalu masukkan di bawah ini.
                    </p>

                    <form action="{{ route('siswa.join') }}" method="POST" class="row g-2 justify-content-center">
                        @csrf
                        <div class="col-sm-8">
                            <input type="text" name="join_code" value="{{ old('join_code') }}" maxlength="10"
                                class="form-control ct-input-modern font-mono text-uppercase text-center fs-5 @error('join_code') is-invalid @enderror"
                                placeholder="KODE KELAS">
                            @error('join_code')
                                <div class="invalid-feedback d-block fw-medium mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-4">
                            <button type="submit"
                                class="btn ct-btn-primary w-100 h-100 d-inline-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Gabung Kelas</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        @php
            $subjects = $classroom->subjects;
            $tugasAssignments = $assignments->where('assignment_type', 'tugas');
            $submittedCount = $submissionsByAssignment->count();
            // pisahkan tugas kadaluarsa supaya tidak ikut terhitung belum dikumpulkan
            $pendingCount = $assignments->filter(function ($assignment) use ($submissionsByAssignment) {
                return $assignment->isTugas() && ! $submissionsByAssignment->has($assignment->id) && ! $assignment->isExpired();
            })->count();
            $expiredCount = $assignments->filter(function ($assignment) use ($submissionsByAssignment) {
                return $assignment->isTugas() && ! $submissionsByAssignment->has($assignment->id) && $assignment->isExpired();
            })->count();
        @endphp

        {{-- KPI Stat Cards --}}
        <div class="row g-3 g-lg-4 mb-4">
            <div class="col-6 col-xl-3">
                <div class="ct-stat-card">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="ct-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                            <i class="bi bi-journal-bookmark-fill"></i>
                        </div>
                        <span class="badge rounded-pill" style="background: #eef2ff; color: #4338ca; font-size: 0.72rem;">
                            Aktif
                        </span>
                    </div>
                    <div class="ct-stat-value mb-1">{{ $subjects->count() }}</div>
                    <div class="fw-semibold text-dark small">Mata Pelajaran</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Di kelas {{ $classroom->name }}</div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="ct-stat-card">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="ct-stat-icon" style="background: #fff7ed; color: #c2410c;">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-pill" style="background: #fef2f2; color: #b91c1c; font-size: 0.72rem;">
                                <i class="bi bi-hourglass-bottom me-1"></i>
                                Kadaluarsa
                            </span>
                            <span class="badge rounded-pill" style="background: #fff7ed; color: #c2410c; font-size: 0.72rem;">
                                Pending
                            </span>
                        </div>
                    </div>
                    <div class="ct-stat-value mb-1">{{ $pendingCount }}</div>
                    <div class="fw-semibold text-dark small">Perlu Dikerjakan</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Belum dikumpulkan</div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="ct-stat-card">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="ct-stat-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                        <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857; font-size: 0.72rem;">
                            Selesai
                        </span>
                    </div>
                    <div class="ct-stat-value mb-1">{{ $submittedCount }}</div>
                    <div class="fw-semibold text-dark small">Sudah Dikumpulkan</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Dari {{ $tugasAssignments->count() }} tugas</div>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="ct-stat-card">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="ct-stat-icon" style="background: #e0f2fe; color: #0284c7;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <span class="badge rounded-pill" style="background: #e0f2fe; color: #0369a1; font-size: 0.72rem;">
                            Teman
                        </span>
                    </div>
                    <div class="ct-stat-value mb-1">{{ $classroom->students->count() }}</div>
                    <div class="fw-semibold text-dark small">Anggota Kelas</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Siswa di {{ $classroom->name }}</div>
                </div>
            </div>
        </div>

        {{-- Pencarian tugas atau mata pelajaran, tanpa library tambahan --}}
        <div class="ct-panel p-3 mb-4">
            <div class="ct-search-wrap w-100">
                <i class="bi bi-search"></i>
                <input type="search" id="student-search" name="q" class="form-control ct-search-input"
                    placeholder="Cari tugas atau mata pelajaran..." oninput="filterStudent(this.value)"
                    aria-label="Cari tugas atau mata pelajaran">
            </div>
        </div>

        {{-- Tabs Google Classroom Style --}}
        <div class="mb-4">
            <ul class="nav ct-tab-pills" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#siswa-tab-subjects"
                        type="button" role="tab">
                        <i class="bi bi-grid-1x2 me-1"></i>
                        Mata Pelajaran ({{ $subjects->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#siswa-tab-tasks" type="button"
                        role="tab">
                        <i class="bi bi-clipboard2-check me-1"></i>
                        Tugas &amp; Materi ({{ $assignments->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#siswa-tab-classmates" type="button"
                        role="tab">
                        <i class="bi bi-people me-1"></i>
                        Teman Sekelas ({{ $classroom->students->count() }})
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content">
            {{-- Tab 1: Mata Pelajaran --}}
            <div class="tab-pane fade show active" id="siswa-tab-subjects" role="tabpanel">
                <div class="ct-panel p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fw-bold mb-0">Mata Pelajaran Kelas {{ $classroom->name }}</h5>
                        <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1">
                            {{ $subjects->count() }} Mapel
                        </span>
                    </div>

                    @if ($subjects->isEmpty())
                        <div class="p-4 text-center">
                            <div class="ct-empty-icon mb-3">
                                <i class="bi bi-journal-x"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Belum ada mata pelajaran</h6>
                            <p class="text-muted small mb-0">Admin sekolah belum menambahkan mata pelajaran ke kelas ini.</p>
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach ($subjects as $index => $subject)
                                @php
                                    $banner = $bannerGradients[$index % count($bannerGradients)];
                                @endphp
                                <div class="col-md-6 col-xl-4 student-subject-item"
                                    data-search="{{ strtolower($subject->name.' '.($subject->classroom?->name ?? '').' '.$subject->teachers->pluck('name')->join(' ')) }}">
                                    <div class="ct-class-card">
                                        <div class="ct-class-banner" style="background: {{ $banner }};">
                                            <div class="position-relative">
                                                <span class="badge rounded-pill mb-2"
                                                    style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem;">
                                                    <i class="bi bi-building me-1"></i>{{ $classroom->name }}
                                                </span>
                                                <h5 class="fw-bold mb-1 text-white">{{ $subject->name }}</h5>
                                                <div class="small text-white text-opacity-75">
                                                    @if ($subject->teachers->isNotEmpty())
                                                        <i class="bi bi-person-check me-1"></i>
                                                        {{ $subject->teachers->pluck('name')->join(', ') }}
                                                    @else
                                                        <span class="fst-italic">Guru belum bergabung</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between">
                                            <div class="d-flex flex-wrap gap-2 mb-3">
                                                <span class="ct-metric-pill" style="background: #f3e8ff; color: #6d28d9;">
                                                    <i class="bi bi-clipboard2-check"></i>
                                                    {{ $subject->tugas_count }} Tugas
                                                </span>
                                                <span class="ct-metric-pill" style="background: #ecfeff; color: #0e7490;">
                                                    <i class="bi bi-journal-richtext"></i>
                                                    {{ $subject->materi_count }} Materi
                                                </span>
                                            </div>

                                            <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                                                <span class="text-muted" style="font-size: 0.78rem;">Buka tugas</span>
                                                <a href="{{ route('siswa.subjects.show', $subject->id) }}"
                                                    class="btn ct-action-detail d-inline-flex align-items-center gap-1">
                                                    <span>Masuk Mapel</span>
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tab 2: Daftar Tugas & Materi --}}
            <div class="tab-pane fade" id="siswa-tab-tasks" role="tabpanel">
                <div class="ct-panel overflow-hidden">
                    <div class="p-4 pb-3 d-flex align-items-center justify-content-between">
                        <h5 class="fw-bold mb-0">Semua Tugas &amp; Materi Anda</h5>
                        <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1">
                            {{ $assignments->count() }} Item
                        </span>
                    </div>

                    @if ($assignments->isEmpty())
                        <div class="p-5 text-center">
                            <div class="ct-empty-icon mb-3">
                                <i class="bi bi-emoji-smile"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Belum ada tugas atau materi</h6>
                            <p class="text-muted small mb-0">Nikmati waktu luang Anda — belum ada tugas atau materi dari guru.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table ct-table mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Tugas / Materi</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Tenggat</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($assignments as $assignment)
                                        @php
                                            $sub = $submissionsByAssignment->get($assignment->id);
                                            $isMateri = $assignment->isMateri();
                                        @endphp
                                        <tr class="student-assignment-item"
                                            data-search="{{ strtolower($assignment->title.' '.($assignment->subject?->name ?? '').' '.($assignment->teacher?->name ?? '').' '.($isMateri ? 'materi' : 'tugas')) }}">
                                            <td class="ps-4">
                                                <span class="ct-metric-pill mb-1"
                                                    style="background: {{ $isMateri ? '#ecfeff' : '#eef2ff' }}; color: {{ $isMateri ? '#0e7490' : '#4338ca' }}; font-size: 0.68rem;">
                                                    <i class="bi {{ $isMateri ? 'bi-journal-richtext' : 'bi-clipboard2-check' }}"></i>
                                                    {{ $isMateri ? 'Materi' : 'Tugas' }}
                                                </span>
                                                <div class="fw-bold text-dark">{{ $assignment->title }}</div>
                                                <div class="text-muted" style="font-size: 0.76rem;">
                                                    Oleh {{ $assignment->teacher?->name ?? 'Guru' }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="ct-metric-pill" style="background: #eef2ff; color: #4338ca;">
                                                    {{ $assignment->subject?->name ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="small text-muted">
                                                @if ($isMateri)
                                                    &mdash;
                                                @else
                                                    {{ $assignment->deadline ? $assignment->deadline->format('d M Y, H:i') : 'Tanpa batas' }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($isMateri)
                                                    <span class="ct-metric-pill" style="background: #ecfeff; color: #0e7490;">
                                                        <i class="bi bi-book"></i>
                                                        Materi Bacaan
                                                    </span>
                                                @elseif ($sub && ! is_null($sub->score))
                                                    <span class="ct-metric-pill" style="background: #ecfdf5; color: #047857;">
                                                        <i class="bi bi-award-fill"></i>
                                                        Nilai: {{ $sub->score }}
                                                    </span>
                                                @elseif ($sub)
                                                    <span class="ct-metric-pill" style="background: #e0f2fe; color: #0369a1;">
                                                        <i class="bi bi-check-circle-fill"></i>
                                                        Dikumpulkan
                                                    </span>
                                                @elseif ($assignment->isExpired())
                                                    <span class="ct-metric-pill" style="background: #fef2f2; color: #b91c1c;">
                                                        <i class="bi bi-hourglass-bottom"></i>
                                                        Kadaluarsa
                                                    </span>
                                                @else
                                                    <span class="ct-metric-pill" style="background: #fff7ed; color: #c2410c;">
                                                        <i class="bi bi-clock-fill"></i>
                                                        Belum dikumpulkan
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('siswa.assignments.show', $assignment->id) }}"
                                                    class="btn ct-action-detail d-inline-flex align-items-center gap-1">
                                                    <i class="bi bi-arrow-right"></i>
                                                    <span>Detail</span>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tab 3: Teman Sekelas --}}
            <div class="tab-pane fade" id="siswa-tab-classmates" role="tabpanel">
                <div class="ct-panel p-4">
                    <h5 class="fw-bold mb-3">Anggota Kelas {{ $classroom->name }}</h5>
                    <div class="row g-3">
                        @foreach ($classroom->students as $student)
                            <div class="col-md-6 col-lg-4">
                                <div class="ct-summary-row">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="ct-avatar">
                                            {{ strtoupper(mb_substr($student->name, 0, 1)) }}
                                        </span>
                                        <div>
                                            <div class="fw-bold small text-dark">
                                                {{ $student->name }}
                                                @if ($student->id === $user->id)
                                                    <span class="badge text-bg-primary bg-opacity-10 text-primary ms-1"
                                                        style="font-size: 0.68rem;">Anda</span>
                                                @endif
                                            </div>
                                            <div class="text-muted" style="font-size: 0.74rem;">{{ $student->email }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        function filterStudent(query) {
            const keyword = query.toLowerCase().trim();

            document.querySelectorAll('.student-subject-item').forEach(function (item) {
                const text = (item.dataset.search || '').toLowerCase();
                item.classList.toggle('d-none', keyword !== '' && !text.includes(keyword));
            });

            document.querySelectorAll('.student-assignment-item').forEach(function (item) {
                const text = (item.dataset.search || '').toLowerCase();
                item.classList.toggle('d-none', keyword !== '' && !text.includes(keyword));
            });
        }
    </script>
@endpush
