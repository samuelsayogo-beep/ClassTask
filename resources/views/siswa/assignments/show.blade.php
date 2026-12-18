@extends('layouts.app')

@section('title', $assignment->title.' — Ruang Siswa')

@section('content')
    @php
        $isMateri = $assignment->isMateri();
    @endphp

    <div class="mb-3">
        <a href="{{ route('siswa.subjects.show', $assignment->subject_id) }}" class="ct-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Mata Pelajaran</span>
        </a>
    </div>

    <div class="ct-panel p-4 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-3">
            <div class="d-flex align-items-start gap-3">
                <span class="ct-stat-icon"
                    style="width: 48px; height: 48px; background: {{ $isMateri ? '#ecfeff' : '#eef2ff' }}; color: {{ $isMateri ? '#0e7490' : '#4f46e5' }}; font-size: 1.25rem;">
                    <i class="bi {{ $isMateri ? 'bi-journal-richtext' : 'bi-journal-text' }}"></i>
                </span>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="ct-metric-pill" style="background: #eef2ff; color: #4338ca;">
                            <i class="bi bi-book"></i>
                            {{ $assignment->subject?->name ?? 'Mata Pelajaran' }}
                        </span>
                        <span class="ct-metric-pill"
                            style="background: {{ $isMateri ? '#ecfeff' : '#eef2ff' }}; color: {{ $isMateri ? '#0e7490' : '#4338ca' }};">
                            <i class="bi {{ $isMateri ? 'bi-journal-richtext' : 'bi-clipboard2-check' }}"></i>
                            {{ $isMateri ? 'Materi' : 'Tugas' }}
                        </span>
                    </div>
                    <h1 class="h3 fw-bold mb-2">{{ $assignment->title }}</h1>
                    <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                        <span><i class="bi bi-person me-1"></i>{{ $assignment->teacher?->name ?? 'Guru' }}</span>
                        <span>&bull;</span>
                        @if ($isMateri)
                            <span>
                                <i class="bi bi-calendar-plus me-1"></i>
                                Dipublikasikan {{ $assignment->created_at?->format('d M Y, H:i') ?? '-' }}
                            </span>
                        @else
                            <span>
                                <i class="bi bi-calendar-event me-1"></i>
                                Tenggat:
                                {{ $assignment->deadline ? $assignment->deadline->format('d M Y, H:i') : 'Tanpa batas' }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex-shrink-0">
                @if ($isMateri)
                    @if ($submission && $submission->submitted_at)
                        <span class="ct-metric-pill" style="background: #ecfdf5; color: #047857;">
                            <i class="bi bi-check2-circle"></i>
                            Sudah Dibaca
                        </span>
                    @else
                        <span class="ct-metric-pill" style="background: #fff7ed; color: #c2410c;">
                            <i class="bi bi-book"></i>
                            Belum Dibaca
                        </span>
                    @endif
                @elseif ($submission && ! is_null($submission->score))
                    <span class="ct-metric-pill" style="background: #ecfdf5; color: #047857;">
                        <i class="bi bi-award-fill"></i>
                        Nilai: {{ $submission->score }}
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
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="ct-panel p-4 h-100">
                <h5 class="fw-bold mb-3">{{ $isMateri ? 'Deskripsi Materi' : 'Instruksi / Deskripsi' }}</h5>
                @if ($assignment->description)
                    <div class="small text-secondary" style="white-space: pre-wrap; overflow-wrap: anywhere;">
                        {{ $assignment->description }}
                    </div>
                @else
                    <p class="text-muted small mb-0">Tidak ada instruksi tambahan.</p>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ct-panel p-4 h-100">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-paperclip me-1"></i>Lampiran {{ $isMateri ? 'Materi' : 'Soal' }}
                </h5>
                @if ($assignment->attachment_path)
                    <a href="{{ route('attachments.assignment', $assignment->id) }}" target="_blank" rel="noopener"
                        class="d-flex align-items-center gap-2 border rounded-3 p-3 text-decoration-none text-dark bg-light">
                        <i class="bi bi-file-earmark text-primary"></i>
                        <span class="small fw-semibold">Buka lampiran {{ $isMateri ? 'materi' : 'soal' }}</span>
                    </a>
                @else
                    <p class="text-muted small mb-0">Tidak ada lampiran.</p>
                @endif
            </div>
        </div>
    </div>

    @if ($isMateri)
        <div class="ct-panel p-4 mb-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h5 class="fw-bold mb-1">Status Baca</h5>
                    @if ($submission && $submission->submitted_at)
                        <p class="text-muted small mb-0">
                            <i class="bi bi-check2-circle text-success me-1"></i>
                            Kamu menandai materi ini sudah dibaca pada {{ $submission->submitted_at->format('d M Y, H:i') }}.
                        </p>
                    @else
                        <p class="text-muted small mb-0">
                            Tandai materi ini setelah selesai membaca agar guru tahu kamu sudah membaca.
                        </p>
                    @endif
                </div>

                @if (! ($submission && $submission->submitted_at))
                    <form action="{{ route('siswa.assignments.read', $assignment->id) }}" method="POST" class="flex-shrink-0">
                        @csrf
                        <button type="submit" class="btn ct-btn-primary d-inline-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle"></i>
                            <span>Tandai Sudah Dibaca</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif

    @if (! $isMateri)
    @if ($submission && ($submission->feedback || $submission->file_path || ! is_null($submission->score)))
        <div class="ct-panel p-4 mb-4">
            <h5 class="fw-bold mb-3">Jawaban & Koreksi Anda</h5>

            @if (! is_null($submission->score))
                <div class="alert ct-alert ct-alert-success small">
                    <i class="bi bi-award me-1"></i>
                    Nilai: <strong>{{ $submission->score }}</strong>
                </div>
            @endif

            @if ($submission->feedback)
                <div class="alert ct-alert ct-alert-success small">
                    <strong><i class="bi bi-chat-left-text me-1"></i>Masukan Guru:</strong>
                    <div class="mt-1" style="white-space: pre-wrap;">{{ $submission->feedback }}</div>
                </div>
            @endif

            @if ($submission->file_path)
                <a href="{{ route('attachments.submission', $submission->id) }}" target="_blank" rel="noopener"
                    class="btn btn-sm ct-action-detail d-inline-flex align-items-center gap-1">
                    <i class="bi bi-paperclip"></i><span>Lampiran Jawaban</span>
                </a>
            @endif
        </div>
    @endif

    <div class="ct-panel p-4">
        @if ($assignment->isExpired())
            <div class="alert ct-alert small mb-0">
                <i class="bi bi-hourglass-bottom me-1"></i>
                Tenggat sudah lewat. Pengumpulan tugas ditutup.
            </div>
        @else
            <form action="{{ route('siswa.assignments.submit', $assignment->id) }}" method="POST"
                class="row g-3" enctype="multipart/form-data">
                @csrf

                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">
                        {{ $submission ? 'Jawaban Anda (dapat diperbarui)' : 'Jawaban Tugas' }}
                    </label>
                    <textarea name="answer" rows="4"
                        class="form-control ct-input-modern @error('answer') is-invalid @enderror"
                        placeholder="Tulis jawaban tugas atau ringkasan pekerjaan Anda...">{{ old('answer', $submission?->answer) }}</textarea>
                    @error('answer')
                        <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Tautan Tambahan (opsional)</label>
                    <input type="text" name="file_path"
                        value="{{ old('file_path', $submission?->file_path) }}"
                        class="form-control ct-input-modern"
                        placeholder="Opsional: tautan Google Drive / dokumen pendukung">
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Foto/File Jawaban (opsional)</label>
                    <input type="file" name="answer_file" class="form-control ct-input-modern">
                    <div class="form-text">Foto, PDF, Word, dll. Maksimal 5 MB.</div>
                    @error('answer_file')
                        <div class="text-danger small fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn ct-btn-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-send-fill"></i>
                        <span>{{ $submission ? 'Perbarui Jawaban' : 'Kumpulkan Tugas' }}</span>
                    </button>
                </div>
            </form>
        @endif
    </div>
    @endif
@endsection
