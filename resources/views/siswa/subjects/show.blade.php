@extends('layouts.app')

@section('title', $subject->name . ' — Ruang Siswa')

@section('content')
    <div class="mb-3">
        <a href="{{ route('siswa.dashboard') }}" class="ct-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Kelas Saya</span>
        </a>
    </div>

    {{-- Banner Mata Pelajaran --}}
    <div class="ct-hero mb-4">
        <div class="ct-hero-grid"></div>
        <div class="position-relative d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="ct-hero-badge mb-3">
                    <i class="bi bi-building"></i>
                    {{ $subject->classroom?->name ?? 'Kelas' }} &bull; Mata Pelajaran
                </span>
                <h1 class="h2 fw-bold mb-2">{{ $subject->name }}</h1>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @forelse ($subject->teachers as $teacher)
                        <span class="ct-hero-badge">
                            <i class="bi bi-person-workspace"></i>
                            {{ $teacher->name }}
                        </span>
                    @empty
                        <span class="small text-white text-opacity-75 fst-italic">Belum ada guru pengampu</span>
                    @endforelse
                </div>
            </div>

            <div>
                <span class="ct-hero-badge px-3 py-2 fs-6">
                    <i class="bi bi-clipboard2-check"></i>
                    {{ $subject->assignments->count() }} Tugas
                </span>
            </div>
        </div>
    </div>

    {{-- Tabs Google Classroom --}}
    <div class="mb-4">
        <ul class="nav ct-tab-pills" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#siswa-subject-tasks" type="button"
                    role="tab">
                    <i class="bi bi-clipboard2-check me-1"></i>
                    Tugas Kelas ({{ $subject->assignments->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#siswa-subject-people" type="button"
                    role="tab">
                    <i class="bi bi-people me-1"></i>
                    Anggota ({{ $subject->teachers->count() + ($subject->classroom?->students?->count() ?? 0) }})
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        {{-- Tab Tugas Kelas --}}
        <div class="tab-pane fade show active" id="siswa-subject-tasks" role="tabpanel">
            @if ($subject->assignments->isEmpty())
                <div class="ct-panel p-5 text-center">
                    <div class="ct-empty-icon mb-3">
                        <i class="bi bi-clipboard2"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Belum ada tugas pada mapel ini</h6>
                    <p class="text-muted small mb-0">Tugas baru dari guru akan muncul di sini.</p>
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach ($subject->assignments as $assignment)
                        @php
                            $submission = $submissionsByAssignment->get($assignment->id);
                        @endphp
                        <div class="ct-panel p-4">
                            <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-3">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="ct-stat-icon"
                                        style="width: 44px; height: 44px; background: #eef2ff; color: #4f46e5; font-size: 1.15rem;">
                                        <i class="bi bi-journal-text"></i>
                                    </span>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-1">
                                            <a href="{{ route('siswa.assignments.show', $assignment->id) }}"
                                                class="text-dark text-decoration-none">
                                                {{ $assignment->title }}
                                            </a>
                                        </h5>
                                        <div class="small text-muted">
                                            <i class="bi bi-person me-1"></i>{{ $assignment->teacher?->name ?? 'Guru' }}
                                            <span class="mx-1">&bull;</span>
                                            <i class="bi bi-calendar-event me-1"></i>
                                            {{ $assignment->deadline ? $assignment->deadline->format('d M Y, H:i') : 'Tanpa batas' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                    @if ($submission && ! is_null($submission->score))
                                        <span class="ct-metric-pill" style="background: #ecfdf5; color: #047857;">
                                            <i class="bi bi-award-fill"></i>
                                            Nilai: {{ $submission->score }}/{{ $assignment->max_score }}
                                        </span>
                                    @elseif ($submission)
                                        <span class="ct-metric-pill" style="background: #e0f2fe; color: #0369a1;">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Sudah Dikumpulkan
                                        </span>
                                    @elseif ($assignment->isExpired())
                                        <span class="ct-metric-pill" style="background: #fef2f2; color: #b91c1c;">
                                            <i class="bi bi-hourglass-bottom"></i>
                                            Kadaluarsa
                                        </span>
                                    @else
                                        <span class="ct-metric-pill" style="background: #fff7ed; color: #c2410c;">
                                            <i class="bi bi-clock-fill"></i>
                                            Belum Dikumpulkan
                                        </span>
                                    @endif

                                    <a href="{{ route('siswa.assignments.show', $assignment->id) }}"
                                        class="btn ct-action-detail d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-arrow-right"></i>
                                        <span>Detail</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Tab Anggota --}}
        <div class="tab-pane fade" id="siswa-subject-people" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="ct-panel p-4 h-100">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-person-workspace text-success"></i>
                            <span>Guru Pengampu</span>
                        </h6>
                        <div class="d-flex flex-column gap-2">
                            @forelse ($subject->teachers as $teacher)
                                <div class="ct-summary-row">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="ct-avatar" style="background: linear-gradient(135deg, #059669, #10b981);">
                                            {{ strtoupper(mb_substr($teacher->name, 0, 1)) }}
                                        </span>
                                        <div>
                                            <div class="fw-bold small text-dark">{{ $teacher->name }}</div>
                                            <div class="text-muted" style="font-size: 0.74rem;">{{ $teacher->email }}</div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">Belum ada guru pengampu.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="ct-panel p-4 h-100">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-people text-primary"></i>
                            <span>Teman Sekelas ({{ $subject->classroom?->students?->count() ?? 0 }})</span>
                        </h6>
                        <div class="d-flex flex-column gap-2">
                            @foreach ($subject->classroom?->students ?? [] as $student)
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
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
