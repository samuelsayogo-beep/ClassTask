@extends('layouts.app')

@section('title', 'Dashboard Guru — Class Task')

@section('content')
    @php
        $bannerGradients = [
            'linear-gradient(135deg, #1e1b4b 0%, #4338ca 55%, #6366f1 100%)',
            'linear-gradient(135deg, #064e3b 0%, #047857 55%, #10b981 100%)',
            'linear-gradient(135deg, #0c4a6e 0%, #0369a1 55%, #0ea5e9 100%)',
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
                    <i class="bi bi-person-workspace"></i>
                    Panel Pengajar &bull; {{ Auth::user()->school->name ?? 'Class Task' }}
                </span>
                <h1 class="h3 fw-bold mb-2">Halo, {{ Auth::user()->name }}</h1>
                <p class="mb-0 text-white text-opacity-75" style="max-width: 560px; font-size: 0.95rem;">
                    Kelola mata pelajaran yang Anda ampu, publikasikan tugas dan materi untuk siswa, lalu berikan nilai secara langsung.
                </p>
            </div>

            <div>
                <button type="button" class="btn ct-hero-cta d-inline-flex align-items-center gap-2"
                    onclick="focusJoinSubject()">
                    <i class="bi bi-plus-lg"></i>
                    <span>Gabung Mata Pelajaran</span>
                </button>
            </div>
        </div>
    </div>

    {{-- KPI Stat Cards --}}
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-6 col-xl-3">
            <div class="ct-stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="ct-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <span class="badge rounded-pill" style="background: #eef2ff; color: #4338ca; font-size: 0.72rem;">
                        Diampu
                    </span>
                </div>
                <div class="ct-stat-value mb-1">{{ $subjects->count() }}</div>
                <div class="fw-semibold text-dark small">Mata Pelajaran</div>
                <div class="text-muted" style="font-size: 0.78rem;">Ruang mapel aktif</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="ct-stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="ct-stat-icon" style="background: #ecfdf5; color: #059669;">
                        <i class="bi bi-building"></i>
                    </div>
                    <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857; font-size: 0.72rem;">
                        Rombel
                    </span>
                </div>
                <div class="ct-stat-value mb-1">{{ $totalClassrooms }}</div>
                <div class="fw-semibold text-dark small">Kelas Diajar</div>
                <div class="text-muted" style="font-size: 0.78rem;">Kelas berbeda</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="ct-stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="ct-stat-icon" style="background: #f3e8ff; color: #7c3aed;">
                        <i class="bi bi-clipboard2-check-fill"></i>
                    </div>
                    <span class="badge rounded-pill" style="background: #f3e8ff; color: #6d28d9; font-size: 0.72rem;">
                        Classwork
                    </span>
                </div>
                <div class="ct-stat-value mb-1">{{ $totalAssignments }}</div>
                <div class="fw-semibold text-dark small">Total Tugas</div>
                <div class="text-muted" style="font-size: 0.78rem;">{{ $totalMateri }} materi dipublikasikan</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="ct-stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="ct-stat-icon" style="background: #e0f2fe; color: #0284c7;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <span class="badge rounded-pill" style="background: #e0f2fe; color: #0369a1; font-size: 0.72rem;">
                        Peserta
                    </span>
                </div>
                <div class="ct-stat-value mb-1">{{ $totalStudents }}</div>
                <div class="fw-semibold text-dark small">Total Siswa</div>
                <div class="text-muted" style="font-size: 0.78rem;">Di kelas yang diajar</div>
            </div>
        </div>
    </div>

    {{-- Form Gabung Mata Pelajaran --}}
    <div class="ct-panel p-4 mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                style="width: 34px; height: 34px; background: #ecfdf5; color: #059669;">
                <i class="bi bi-key-fill"></i>
            </span>
            <div>
                <h5 class="fw-bold mb-0 fs-6">Gabung ke Mata Pelajaran</h5>
                <p class="text-muted mb-0" style="font-size: 0.8rem;">
                    Masukkan kode mapel 6 karakter dari Admin sekolah untuk mengakses ruang belajarnya.
                </p>
            </div>
        </div>

        <form action="{{ route('guru.join') }}" method="POST" class="row g-2 align-items-start">
            @csrf
            <div class="col-md-8 col-xl-9">
                <input id="subject-join-code" type="text" name="join_code" value="{{ old('join_code') }}"
                    maxlength="10"
                    class="form-control ct-input-modern font-mono text-uppercase @error('join_code') is-invalid @enderror"
                    placeholder="Contoh: A1B2C3">
                @error('join_code')
                    <div class="invalid-feedback d-block fw-medium mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4 col-xl-3">
                <button type="submit"
                    class="btn ct-btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Gabung Mapel</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Ruang Mapel (Google Classroom Cards) --}}
    <div class="ct-panel p-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold mb-0">Mata Pelajaran Anda</h5>
                <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1">
                    {{ $subjects->count() }} Mapel
                </span>
            </div>

            @if ($subjects->isNotEmpty())
                <div class="ct-search-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text" id="guru-subject-search" class="form-control ct-search-input"
                        placeholder="Cari mapel atau kelas...">
                </div>
            @endif
        </div>

        @if ($subjects->isEmpty())
            <div class="p-4 text-center">
                <div class="ct-empty-icon mb-3">
                    <i class="bi bi-journal-plus"></i>
                </div>
                <h6 class="fw-bold text-dark mb-1">Belum ada mata pelajaran</h6>
                <p class="text-muted small mb-3 mx-auto" style="max-width: 380px;">
                    Minta kode mata pelajaran kepada Admin sekolah, lalu masukkan pada formulir di atas untuk mulai mengajar.
                </p>
                <button type="button" class="btn ct-btn-primary btn-sm px-3 py-2" onclick="focusJoinSubject()">
                    <i class="bi bi-key me-1"></i> Masukkan Kode Mapel
                </button>
            </div>
        @else
            <div class="row g-4" id="guru-subject-grid">
                @foreach ($subjects as $index => $subject)
                    @php
                        $banner = $bannerGradients[$index % count($bannerGradients)];
                        $studentCount = $subject->classroom?->students_count ?? 0;
                    @endphp
                    <div class="col-md-6 col-xl-4 guru-subject-item"
                        data-search="{{ strtolower($subject->name . ' ' . ($subject->classroom?->name ?? '') . ' ' . $subject->join_code) }}">
                        <div class="ct-class-card">
                            <div class="ct-class-banner" style="background: {{ $banner }};">
                                <div class="position-relative d-flex align-items-start justify-content-between gap-2">
                                    <div>
                                        <span class="badge rounded-pill mb-2"
                                            style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem;">
                                            <i class="bi bi-building me-1"></i>{{ $subject->classroom?->name ?? 'Kelas' }}
                                        </span>
                                        <h5 class="fw-bold mb-0 text-white">{{ $subject->name }}</h5>
                                    </div>
                                    <div class="ct-code-chip font-mono fw-semibold"
                                        style="background: rgba(15, 23, 42, 0.42); font-size: 0.75rem;">
                                        <span>{{ $subject->join_code }}</span>
                                        <button type="button" class="ct-copy-btn" title="Salin kode mapel"
                                            onclick="copyJoinCode('{{ $subject->join_code }}', this)">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="ct-metric-pill" style="background: #f3e8ff; color: #6d28d9;">
                                            <i class="bi bi-clipboard2-check"></i>
                                            {{ $subject->tugas_count }} Tugas
                                        </span>
                                        <span class="ct-metric-pill" style="background: #ecfeff; color: #0e7490;">
                                            <i class="bi bi-journal-richtext"></i>
                                            {{ $subject->materi_count }} Materi
                                        </span>
                                        <span class="ct-metric-pill" style="background: #e0f2fe; color: #0369a1;">
                                            <i class="bi bi-people"></i>
                                            {{ $studentCount }} Siswa
                                        </span>
                                    </div>

                                    <div class="small fw-semibold text-muted mb-2">Aktivitas Terbaru</div>
                                    @if ($subject->assignments->isEmpty())
                                        <p class="text-muted small fst-italic mb-0">Belum ada tugas atau materi yang dibuat.</p>
                                    @else
                                        <div class="d-flex flex-column gap-2">
                                            @foreach ($subject->assignments->take(2) as $assignment)
                                                <div class="ct-summary-row py-2">
                                                    <span class="small fw-semibold text-dark text-truncate me-2">
                                                        @if ($assignment->isMateri())
                                                            <i class="bi bi-journal-richtext me-1 text-info"></i>
                                                        @else
                                                            <i class="bi bi-clipboard2-check me-1 text-primary"></i>
                                                        @endif
                                                        {{ $assignment->title }}
                                                    </span>
                                                    @if ($assignment->isExpired())
                                                        <span class="ct-metric-pill" style="background: #fef2f2; color: #b91c1c; font-size: 0.7rem;">
                                                            <i class="bi bi-hourglass-bottom"></i>
                                                            Kadaluarsa
                                                        </span>
                                                    @endif
                                                    <span class="badge bg-light text-muted border flex-shrink-0"
                                                        style="font-size: 0.7rem;">
                                                        @if ($assignment->isMateri())
                                                            Materi
                                                        @else
                                                            {{ $assignment->submissions_count }} kumpul
                                                        @endif
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-3 mt-3 border-top d-flex align-items-center justify-content-between">
                                    <span class="text-muted" style="font-size: 0.78rem;">
                                        Ruang Penugasan
                                    </span>
                                    <a href="{{ route('guru.subjects.show', $subject->id) }}"
                                        class="btn ct-action-detail d-inline-flex align-items-center gap-1">
                                        <span>Buka Ruang</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

{{-- Tugas per mapel tetap terlihat pada tugas terbaru. --}}            </div>

            <div id="guru-no-results" class="p-4 text-center d-none">
                <i class="bi bi-search text-muted fs-2 d-block mb-2"></i>
                <h6 class="fw-bold text-dark mb-1">Mata pelajaran tidak ditemukan</h6>
                <p class="text-muted small mb-0">Coba ubah kata kunci pencarian Anda.</p>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        function focusJoinSubject() {
            const input = document.getElementById('subject-join-code');
            if (!input) {
                return;
            }
            input.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => input.focus(), 250);
        }

        function syncAssignmentTypeFields(form) {
            const selected = form.querySelector('input[name="assignment_type"]:checked');
            const type = selected ? selected.value : 'tugas';

            form.querySelectorAll('[data-type-field="tugas"]').forEach((field) => {
                const isTugas = type === 'tugas';
                field.classList.toggle('d-none', !isTugas);
                field.querySelectorAll('input, select, textarea').forEach((input) => {
                    input.disabled = !isTugas;
                });
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-assignment-form]').forEach((form) => {
                form.querySelectorAll('input[name="assignment_type"]').forEach((radio) => {
                    radio.addEventListener('change', () => syncAssignmentTypeFields(form));
                });
                syncAssignmentTypeFields(form);
            });

            const searchInput = document.getElementById('guru-subject-search');
            if (!searchInput) {
                return;
            }
            searchInput.addEventListener('input', (e) => {
                const q = e.target.value.trim().toLowerCase();
                let visible = 0;
                document.querySelectorAll('.guru-subject-item').forEach((el) => {
                    const match = !q || (el.getAttribute('data-search') || '').includes(q);
                    el.classList.toggle('d-none', !match);
                    if (match) {
                        visible++;
                    }
                });
                const noRes = document.getElementById('guru-no-results');
                if (noRes) {
                    noRes.classList.toggle('d-none', visible > 0);
                }
            });
        });
    </script>
@endpush
