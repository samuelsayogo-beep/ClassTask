@extends('layouts.app')

@section('title', $assignment->title)

@section('content')
    @php
        $isMateri = $assignment->isMateri();
    @endphp

    <div class="mb-3">
        <a href="{{ route('guru.subjects.show', $subject->id) }}" class="ct-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Halaman Mapel</span>
        </a>
    </div>

    {{-- Info tugas --}}
    <div class="ct-panel p-4 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="ct-metric-pill" style="background: #eef2ff; color: #4338ca;">
                        <i class="bi bi-journal-text"></i>{{ $subject->name }}
                    </span>
                    <span class="ct-metric-pill"
                        style="background: {{ $isMateri ? '#ecfeff' : '#eef2ff' }}; color: {{ $isMateri ? '#0e7490' : '#4338ca' }};">
                        <i class="bi {{ $isMateri ? 'bi-journal-richtext' : 'bi-clipboard2-check' }}"></i>
                        {{ $isMateri ? 'Materi' : 'Tugas' }}
                    </span>
                </div>
                <h1 class="h3 fw-bold mb-2">{{ $assignment->title }}</h1>
                @if ($assignment->description)
                    <p class="text-secondary mb-0">{{ $assignment->description }}</p>
                @endif
                <div class="d-flex flex-wrap align-items-center gap-2 small text-muted mt-2">
                    @if ($isMateri)
                        <span>
                            <i class="bi bi-calendar-plus me-1"></i>
                            Dipublikasikan {{ $assignment->created_at?->format('d M Y, H:i') ?? '-' }}
                        </span>
                    @else
                        <span><i class="bi bi-calendar-event me-1"></i>Tenggat:
                            {{ $assignment->deadline ? $assignment->deadline->format('d M Y, H:i') : 'Tidak dibatasi' }}</span>
                        <span>&bull;</span>
                        <span>Nilai diberikan saat koreksi.</span>
                    @endif
                </div>
                @if ($assignment->attachment_path)
                    <a href="{{ route('attachments.assignment', $assignment->id) }}" target="_blank"
                        class="btn btn-sm ct-action-detail d-inline-flex align-items-center gap-1 mt-3">
                        <i class="bi bi-paperclip"></i><span>Lampiran {{ $isMateri ? 'Materi' : 'Soal' }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    @if ($isMateri)
        @php
            $readCount = $assignment->submissions->whereNotNull('submitted_at')->count();
        @endphp
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="ct-stat-card">
                    <div class="text-muted small">Sudah membaca</div>
                    <div class="ct-stat-value">{{ $readCount }} dari {{ $totalStudents }} siswa</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ct-stat-card">
                    <div class="text-muted small">Belum membaca</div>
                    <div class="ct-stat-value">{{ max($totalStudents - $readCount, 0) }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ct-stat-card">
                    <div class="text-muted small">Mapel</div>
                    <div class="ct-stat-value fs-4">{{ $subject->classroom?->name ?? 'Kelas' }}</div>
                </div>
            </div>
        </div>

        <div class="ct-panel overflow-hidden mb-4">
            <div class="table-responsive">
                <table class="table ct-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 56px;">No</th>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Waktu Dibaca</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $index => $student)
                            @php
                                $readSubmission = $submissionsByStudent->get($student->id);
                                $hasRead = $readSubmission && $readSubmission->submitted_at;
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted fw-semibold small">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark">{{ $student->name }}</td>
                                <td>
                                    @if ($hasRead)
                                        <span class="ct-metric-pill" style="background: #ecfdf5; color: #047857;">Sudah dibaca</span>
                                    @else
                                        <span class="ct-metric-pill" style="background: #fff7ed; color: #c2410c;">Belum dibaca</span>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    {{ $hasRead ? $readSubmission->submitted_at->format('d M Y, H:i') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted small py-4">Belum ada siswa di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="ct-stat-card">
                <div class="text-muted small">Sudah mengumpulkan</div>
                <div class="ct-stat-value">{{ $submittedCount }} dari {{ $totalStudents }} siswa</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="ct-stat-card">
                <div class="text-muted small">Sudah dinilai</div>
                <div class="ct-stat-value">{{ $gradedCount }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="ct-stat-card">
                <div class="text-muted small">Mapel</div>
                <div class="ct-stat-value fs-4">{{ $subject->classroom?->name ?? 'Kelas' }}</div>
            </div>
        </div>
    </div>

    <div class="ct-panel overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table ct-table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 56px;">No</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th>Waktu Kumpul</th>
                        <th>Nilai</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assignment->submissions as $index => $submission)
                        <tr>
                            <td class="ps-4 text-muted fw-semibold small">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $submission->student?->name ?? 'Siswa' }}</td>
                            <td>
                                @if (! is_null($submission->score))
                                    <span class="ct-metric-pill" style="background: #ecfdf5; color: #047857;">Sudah dinilai</span>
                                @else
                                    <span class="ct-metric-pill" style="background: #e0f2fe; color: #0369a1;">Sudah mengumpulkan</span>
                                @endif
                            </td>
                            <td class="small text-muted">
                                {{ $submission->submitted_at?->format('d M Y, H:i') ?? '-' }}
                            </td>
                            <td>
                                {{ ! is_null($submission->score) ? $submission->score : '-' }}
                            </td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn ct-action-warning d-inline-flex align-items-center gap-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#correctionModal{{ $submission->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                    <span>Koreksi</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted small py-4">Belum ada siswa yang mengumpulkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <datalist id="scoreOptions">
        <option value="A"></option>
        <option value="A+"></option>
        <option value="A-"></option>
        <option value="B"></option>
        <option value="B+"></option>
        <option value="B-"></option>
        <option value="C"></option>
        <option value="C+"></option>
        <option value="C-"></option>
        <option value="+"></option>
        <option value="-"></option>
    </datalist>

    {{-- Satu modal per submission, dikoreksi satu-satu --}}
    @foreach ($assignment->submissions as $submission)
        <div class="modal fade" id="correctionModal{{ $submission->id }}" tabindex="-1"
            aria-labelledby="correctionLabel{{ $submission->id }}" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0" style="border-radius: 20px;">
                    <form action="{{ route('guru.submissions.grade', $submission->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="modal-header border-0 pb-0">
                            <div>
                                <h5 class="modal-title fw-bold" id="correctionLabel{{ $submission->id }}">
                                    Koreksi {{ $submission->student?->name ?? 'Siswa' }}
                                </h5>
                                <div class="small text-muted">
                                    {{ $submission->student?->no_absen ? 'No Absen '.$submission->student->no_absen : 'No Absen -' }}
                                    <span class="mx-1">&bull;</span>
                                    Dikumpulkan: {{ $submission->submitted_at?->format('d M Y, H:i') ?? '-' }}
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-lg-8">
                                    <div class="mb-3">
                                        <div class="form-label small fw-semibold">Jawaban Teks</div>
                                        <div class="small bg-light border rounded-3 p-3"
                                            style="white-space: pre-wrap; overflow-wrap: anywhere; max-height: 240px; overflow-y: auto;">
                                            {{ $submission->answer ?: '-' }}
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-label small fw-semibold">
                                                <i class="bi bi-paperclip me-1"></i>Lampiran Soal
                                            </div>
                                            @if ($assignment->attachment_path)
                                                <a href="{{ route('attachments.assignment', $assignment->id) }}" target="_blank" rel="noopener"
                                                    class="d-flex align-items-center gap-2 border rounded-3 p-3 text-decoration-none text-dark bg-light">
                                                    <i class="bi bi-file-earmark text-primary"></i>
                                                    <span class="small fw-semibold">Buka lampiran soal</span>
                                                </a>
                                            @else
                                                <div class="border rounded-3 p-3 bg-light small text-muted">
                                                    Tidak ada lampiran soal.
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-label small fw-semibold">
                                                <i class="bi bi-paperclip me-1"></i>Lampiran Jawaban
                                            </div>
                                            @if ($submission->file_path)
                                                <a href="{{ route('attachments.submission', $submission->id) }}" target="_blank" rel="noopener"
                                                    class="d-flex align-items-center gap-2 border rounded-3 p-3 text-decoration-none text-dark bg-light">
                                                    <i class="bi bi-file-earmark-arrow-up text-primary"></i>
                                                    <span class="small fw-semibold">Buka lampiran jawaban</span>
                                                </a>
                                            @else
                                                <div class="border rounded-3 p-3 bg-light small text-muted">
                                                    Tidak ada lampiran jawaban.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="border rounded-3 p-3 bg-light h-100">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label small fw-semibold">Nilai</label>
                                                <input id="score_{{ $submission->id }}" type="text" name="score"
                                                    value="{{ $submission->score }}" list="scoreOptions" maxlength="10"
                                                    class="form-control ct-input-modern" required
                                                    placeholder="A / B / C / + / - / 90">
                                                <div class="d-flex flex-wrap gap-1 mt-2">
                                                    @foreach (['A+', 'A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', '+', '-'] as $scoreOption)
                                                        <button type="button"
                                                            class="btn btn-outline-secondary btn-sm px-2 py-0"
                                                            onclick="document.getElementById('score_{{ $submission->id }}').value = '{{ $scoreOption }}'">
                                                            {{ $scoreOption }}
                                                        </button>
                                                    @endforeach
                                                </div>
                                                <div class="form-text">Bisa huruf (A/B/C), tanda (+/-), atau angka.</div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small fw-semibold">Feedback</label>
                                                <textarea name="feedback" rows="4" class="form-control ct-input-modern"
                                                    placeholder="Catatan untuk siswa...">{{ $submission->feedback }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn ct-btn-primary">Simpan Nilai</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
    @endif
@endsection
