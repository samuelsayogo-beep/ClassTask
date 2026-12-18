@extends('layouts.app')

@section('title', $subject->name . ' — Ruang Guru')

@section('content')
    @php
        $students = $subject->classroom?->students ?? collect();
        $totalStudents = $students->count();
        $tugasCount = $subject->assignments->where('assignment_type', 'tugas')->count();
        $materiCount = $subject->assignments->where('assignment_type', 'materi')->count();
    @endphp

    <div class="mb-3">
        <a href="{{ route('guru.dashboard') }}" class="ct-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Daftar Mapel</span>
        </a>
    </div>

    {{-- Banner Ruang Mapel --}}
    <div class="ct-hero mb-4">
        <div class="ct-hero-grid"></div>
        <div class="position-relative d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="ct-hero-badge mb-3">
                    <i class="bi bi-building"></i>
                    {{ $subject->classroom?->name ?? 'Kelas' }} &bull; Ruang Mengajar
                </span>
                <h1 class="h2 fw-bold mb-2">{{ $subject->name }}</h1>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div class="d-inline-flex align-items-center gap-2">
                        <span class="small text-white text-opacity-75">Kode Mapel:</span>
                        <div class="ct-code-chip font-mono fw-semibold"
                            style="background: rgba(15, 23, 42, 0.45); border: 1px solid rgba(255, 255, 255, 0.2);">
                            <span>{{ $subject->join_code }}</span>
                            <button type="button" class="ct-copy-btn" title="Salin kode mapel"
                                onclick="copyJoinCode('{{ $subject->join_code }}', this)">
                                <i class="bi bi-copy"></i>
                            </button>
                        </div>
                    </div>
                    <span class="small text-white text-opacity-75">
                        <i class="bi bi-people me-1"></i>{{ $totalStudents }} Siswa
                    </span>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('guru.subjects.progress', $subject->id) }}"
                    class="btn ct-hero-cta d-inline-flex align-items-center gap-2">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Rekap Siswa</span>
                </a>
                <button type="button" class="btn ct-hero-cta d-inline-flex align-items-center gap-2"
                    data-bs-toggle="collapse" data-bs-target="#createAssignmentBox" aria-expanded="true">
                    <i class="bi bi-plus-lg"></i>
                    <span>Buat Tugas / Materi</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Tabs ala Google Classroom --}}
    <div class="mb-4">
        <ul class="nav ct-tab-pills" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#guru-tab-classwork" type="button"
                    role="tab">
                    <i class="bi bi-clipboard2-check me-1"></i>
                    Tugas &amp; Materi ({{ $subject->assignments->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#guru-tab-people" type="button"
                    role="tab">
                    <i class="bi bi-people me-1"></i>
                    Anggota ({{ $subject->teachers->count() + $totalStudents }})
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        {{-- Tab Tugas Kelas --}}
        <div class="tab-pane fade show active" id="guru-tab-classwork" role="tabpanel">
            <div class="collapse show mb-4" id="createAssignmentBox">
                <div class="ct-panel p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                            style="width: 34px; height: 34px; background: #eef2ff; color: #4f46e5;">
                            <i class="bi bi-file-earmark-plus-fill"></i>
                        </span>
                        <div>
                            <h5 class="fw-bold mb-0 fs-6">Publikasikan Tugas atau Materi</h5>
                            <p class="text-muted mb-0" style="font-size: 0.8rem;">
                                Tugas atau materi akan langsung tampil di dashboard siswa kelas {{ $subject->classroom?->name }}.
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('guru.assignments.store', $subject->id) }}" method="POST" class="row g-3"
                        enctype="multipart/form-data" data-assignment-form>
                        @csrf

                        <div class="col-12">
                            <label class="form-label small fw-semibold d-block">Jenis Publikasi</label>
                            <div class="d-flex flex-wrap gap-2">
                                <input type="radio" class="btn-check" name="assignment_type" id="assignment_type_tugas"
                                    value="tugas" @checked(old('assignment_type', 'tugas') !== 'materi')>
                                <label class="btn btn-outline-primary btn-sm px-3" for="assignment_type_tugas">
                                    <i class="bi bi-clipboard2-check me-1"></i>Tugas
                                </label>

                                <input type="radio" class="btn-check" name="assignment_type" id="assignment_type_materi"
                                    value="materi" @checked(old('assignment_type') === 'materi')>
                                <label class="btn btn-outline-primary btn-sm px-3" for="assignment_type_materi">
                                    <i class="bi bi-journal-richtext me-1"></i>Materi
                                </label>
                            </div>
                            <div class="form-text">Materi tidak memakai tenggat waktu. Nilai tugas diberikan saat koreksi.</div>
                        </div>

                        <div class="col-md-8">
                            <label for="title" class="form-label small fw-semibold">Judul Tugas / Materi</label>
                            <input id="title" type="text" name="title" value="{{ old('_editing') ? '' : old('title') }}"
                                class="form-control ct-input-modern @if (! old('_editing')) @error('title') is-invalid @enderror @endif"
                                placeholder="Contoh: Latihan Aljabar Bab 2 / Materi Aljabar Bab 2">
                            @if (! old('_editing'))
                                @error('title')
                                    <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                        <div class="col-md-4" data-type-field="tugas">
                            <label for="deadline" class="form-label small fw-semibold">Tenggat Waktu</label>
                            <input id="deadline" type="datetime-local" name="deadline" value="{{ old('deadline') }}"
                                class="form-control ct-input-modern">
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label small fw-semibold">Deskripsi / Instruksi</label>
                            <textarea id="description" name="description" rows="2" class="form-control ct-input-modern"
                                placeholder="Tuliskan panduan pengerjaan tugas atau ringkasan materi untuk siswa...">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label for="assignment_file" class="form-label small fw-semibold">Lampiran (opsional)</label>
                            <input id="assignment_file" type="file" name="assignment_file" class="form-control ct-input-modern">
                            <div class="form-text">Lampiran soal atau materi. Maksimal 5 MB.</div>
                            @error('assignment_file')
                                <div class="text-danger small fw-medium">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn ct-btn-primary d-inline-flex align-items-center gap-2">
                                <i class="bi bi-send-fill"></i>
                                <span>Publikasikan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if ($subject->assignments->isEmpty())
                <div class="ct-panel p-5 text-center">
                    <div class="ct-empty-icon mb-3">
                        <i class="bi bi-clipboard2"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Belum ada tugas atau materi</h6>
                    <p class="text-muted small mb-0">Publikasikan tugas atau materi pertama untuk siswa.</p>
                </div>
            @else
                <div class="d-flex flex-column gap-4">
                    @foreach ($subject->assignments as $assignment)
                        @php
                            $isMateri = $assignment->isMateri();
                            $submissions = $assignment->submissions;
                            $gradedCount = $submissions->whereNotNull('score')->count();
                            $isEditingThis = (string) old('_editing') === (string) $assignment->id;
                        @endphp
                        <div class="ct-panel overflow-hidden">
                            <div class="p-4">
                                <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-3">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="ct-stat-icon"
                                            style="width: 44px; height: 44px; background: {{ $isMateri ? '#ecfeff' : '#eef2ff' }}; color: {{ $isMateri ? '#0e7490' : '#4f46e5' }}; font-size: 1.15rem;">
                                            <i class="bi {{ $isMateri ? 'bi-journal-richtext' : 'bi-journal-text' }}"></i>
                                        </span>
                                        <div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                <span class="ct-metric-pill"
                                                    style="background: {{ $isMateri ? '#ecfeff' : '#eef2ff' }}; color: {{ $isMateri ? '#0e7490' : '#4338ca' }}; font-size: 0.7rem;">
                                                    <i class="bi {{ $isMateri ? 'bi-journal-richtext' : 'bi-clipboard2-check' }}"></i>
                                                    {{ $isMateri ? 'Materi' : 'Tugas' }}
                                                </span>
                                                <h5 class="fw-bold mb-0">
                                                    <a href="{{ route('guru.assignments.show', $assignment->id) }}"
                                                        class="text-dark text-decoration-none">
                                                        {{ $assignment->title }}
                                                    </a>
                                                </h5>
                                            </div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 small text-muted mb-2">
                                                @if ($isMateri)
                                                    <span>
                                                        <i class="bi bi-calendar-plus me-1"></i>
                                                        Dipublikasikan {{ $assignment->created_at?->format('d M Y, H:i') ?? '-' }}
                                                    </span>
                                                @else
                                                    <span>
                                                        <i class="bi bi-calendar-event me-1"></i>
                                                        Tenggat:
                                                        {{ $assignment->deadline ? $assignment->deadline->format('d M Y, H:i') : 'Tidak dibatasi' }}
                                                    </span>
                                                    @if ($assignment->isExpired())
                                                        <span class="ct-metric-pill" style="background: #fef2f2; color: #b91c1c;">
                                                            <i class="bi bi-hourglass-bottom"></i>
                                                            Kadaluarsa
                                                        </span>
                                                    @endif
                                                @endif
                                            </div>
                                            @if ($assignment->description)
                                                <p class="text-secondary small mb-0">{{ $assignment->description }}</p>
                                            @endif
                                            @if ($assignment->attachment_path)
                                                <div class="mt-1 small">
                                                    <a href="{{ route('attachments.assignment', $assignment->id) }}" target="_blank"
                                                        class="text-primary fw-semibold text-decoration-none">
                                                        <i class="bi bi-paperclip me-1"></i>{{ $isMateri ? 'Lampiran Materi' : 'Lampiran Soal' }}
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                        @if ($isMateri)
                                            @php
                                                $readCount = $submissions->whereNotNull('submitted_at')->count();
                                            @endphp
                                            <span class="ct-metric-pill" style="background: #ecfdf5; color: #047857;">
                                                <i class="bi bi-check2-circle"></i>
                                                {{ $readCount }}/{{ $totalStudents }} Dibaca
                                            </span>
                                            <a href="{{ route('guru.assignments.show', $assignment->id) }}"
                                                class="btn ct-action-detail d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-eye"></i>
                                                <span>Lihat</span>
                                            </a>
                                        @else
                                            <span class="ct-metric-pill" style="background: #e0f2fe; color: #0369a1;">
                                                <i class="bi bi-inbox-fill"></i>
                                                {{ $submissions->count() }}/{{ $totalStudents }} Kumpul
                                            </span>
                                            <span class="ct-metric-pill" style="background: #ecfdf5; color: #047857;">
                                                <i class="bi bi-check2-circle"></i>
                                                {{ $gradedCount }} Dinilai
                                            </span>
                                            <a href="{{ route('guru.assignments.show', $assignment->id) }}"
                                                class="btn ct-action-warning d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-pencil-square"></i>
                                                <span>Koreksi</span>
                                            </a>
                                        @endif
                                        <button type="button" class="btn ct-action-detail d-inline-flex align-items-center gap-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editAssignmentModal{{ $assignment->id }}">
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Edit</span>
                                        </button>
                                        @if ($assignment->isExpired())
                                            <button type="button" class="btn ct-action-warning d-inline-flex align-items-center gap-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#extendDeadlineModal{{ $assignment->id }}">
                                                <i class="bi bi-arrow-repeat"></i>
                                                <span>Buka Lagi</span>
                                            </button>
                                        @endif
                                        <form action="{{ route('guru.assignments.destroy', $assignment->id) }}" method="POST"
                                            onsubmit="return confirm('{{ $isMateri ? 'Yakin hapus materi ini?' : 'Yakin hapus tugas ini?' }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn ct-action-delete">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            @if ($isMateri)
                                @php
                                    $readSubmissions = $submissions->whereNotNull('submitted_at');
                                    $readCount = $readSubmissions->count();
                                @endphp
                                <div class="border-top bg-light bg-opacity-50 p-4">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <h6 class="fw-bold mb-0 small text-uppercase text-muted" style="letter-spacing: 0.05em;">
                                            Status Baca Siswa
                                        </h6>
                                        <span class="small text-muted">{{ $readCount }}/{{ $totalStudents }} siswa sudah membaca</span>
                                    </div>

                                    @if ($readSubmissions->isEmpty())
                                        <p class="text-muted small mb-0 fst-italic">Belum ada siswa yang menandai materi ini sudah dibaca.</p>
                                    @else
                                        <div class="d-flex flex-column gap-2">
                                            @foreach ($readSubmissions->take(3) as $submission)
                                                <div class="d-flex align-items-center justify-content-between gap-2 small bg-white border rounded-3 p-2">
                                                    <span class="fw-semibold text-dark">{{ $submission->student?->name ?? 'Siswa' }}</span>
                                                    <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857;">
                                                        Dibaca {{ $submission->submitted_at?->format('d M Y, H:i') }}
                                                    </span>
                                                </div>
                                            @endforeach
                                            @if ($readCount > 3)
                                                <div class="small text-muted">+{{ $readCount - 3 }} siswa lainnya sudah membaca</div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @else
                                {{-- Daftar Pengumpulan Siswa --}}
                                <div class="border-top bg-light bg-opacity-50 p-4">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <h6 class="fw-bold mb-0 small text-uppercase text-muted" style="letter-spacing: 0.05em;">
                                            Pengumpulan Siswa
                                        </h6>
                                    </div>

                                    @if ($submissions->isEmpty())
                                        <p class="text-muted small mb-0 fst-italic">Belum ada siswa yang mengumpulkan tugas ini.</p>
                                    @else
                                        <div class="d-flex flex-column gap-2">
                                            @foreach ($submissions->take(2) as $submission)
                                                <div class="d-flex align-items-center justify-content-between gap-2 small bg-white border rounded-3 p-2">
                                                    <span class="fw-semibold text-dark">{{ $submission->student?->name ?? 'Siswa' }}</span>
                                                    @if (! is_null($submission->score))
                                                        <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857;">Sudah dikoreksi</span>
                                                    @else
                                                        <span class="badge rounded-pill" style="background: #f1f5f9; color: #64748b;">Belum dikoreksi</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                            @if ($submissions->count() > 2)
                                                <div class="small text-muted">+{{ $submissions->count() - 2 }} siswa lainnya</div>
                                            @endif
                                            <div class="small text-muted">{{ $gradedCount }} sudah dikoreksi dari {{ $submissions->count() }} siswa mengumpulkan</div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- Modal Edit Tugas / Materi --}}
                        <div class="modal fade" id="editAssignmentModal{{ $assignment->id }}" tabindex="-1"
                            aria-labelledby="editAssignmentModalLabel{{ $assignment->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content border-0" style="border-radius: 20px;">
                                    <form action="{{ route('guru.assignments.update', $assignment->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="_editing" value="{{ $assignment->id }}">

                                        <div class="modal-header border-0 pb-0">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                                                    style="width: 34px; height: 34px; background: {{ $isMateri ? '#ecfeff' : '#eef2ff' }}; color: {{ $isMateri ? '#0e7490' : '#4f46e5' }};">
                                                    <i class="bi bi-pencil-square"></i>
                                                </span>
                                                <h5 class="modal-title fw-bold mb-0 fs-6"
                                                    id="editAssignmentModalLabel{{ $assignment->id }}">
                                                    Edit {{ $isMateri ? 'Materi' : 'Tugas' }}
                                                </h5>
                                            </div>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Tutup"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="{{ $isMateri ? 'col-12' : 'col-md-9' }}">
                                                    <label for="edit_title_{{ $assignment->id }}"
                                                        class="form-label small fw-semibold">Judul {{ $isMateri ? 'Materi' : 'Tugas' }}</label>
                                                    <input id="edit_title_{{ $assignment->id }}" type="text" name="title"
                                                        value="{{ $isEditingThis ? old('title') : $assignment->title }}"
                                                        class="form-control ct-input-modern @if ($isEditingThis) @error('title') is-invalid @enderror @endif"
                                                        placeholder="Contoh: {{ $isMateri ? 'Materi Aljabar Bab 2' : 'Latihan Aljabar Bab 2' }}">
                                                    @if ($isEditingThis)
                                                        @error('title')
                                                            <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                                                        @enderror
                                                    @endif
                                                </div>
                                                @if (! $isMateri)
                                                    <div class="col-md-3">
                                                        <label for="edit_deadline_{{ $assignment->id }}"
                                                            class="form-label small fw-semibold">Tenggat Waktu</label>
                                                        <input id="edit_deadline_{{ $assignment->id }}" type="datetime-local"
                                                            name="deadline"
                                                            value="{{ $isEditingThis ? old('deadline') : $assignment->deadline?->format('Y-m-d\\TH:i') }}"
                                                            class="form-control ct-input-modern">
                                                    </div>
                                                @endif
                                                <div class="col-12">
                                                    <label for="edit_description_{{ $assignment->id }}"
                                                        class="form-label small fw-semibold">Deskripsi / Instruksi</label>
                                                    <textarea id="edit_description_{{ $assignment->id }}" name="description"
                                                        rows="3" class="form-control ct-input-modern"
                                                        placeholder="Tuliskan panduan pengerjaan tugas atau ringkasan materi untuk siswa...">{{ $isEditingThis ? old('description') : $assignment->description }}</textarea>
                                                </div>
                                                <div class="col-12">
                                                    <label for="edit_assignment_file_{{ $assignment->id }}"
                                                        class="form-label small fw-semibold">Ganti Lampiran {{ $isMateri ? 'Materi' : 'Soal' }} (foto/file)</label>
                                                    <input id="edit_assignment_file_{{ $assignment->id }}" type="file"
                                                        name="assignment_file" class="form-control ct-input-modern">
                                                    <div class="form-text">Kosongkan kalau tidak ingin mengganti lampiran. Maksimal 5 MB.</div>
                                                    @if ($assignment->attachment_path)
                                                        <a href="{{ route('attachments.assignment', $assignment->id) }}" target="_blank"
                                                            class="small text-primary fw-semibold text-decoration-none">
                                                            <i class="bi bi-paperclip me-1"></i>Lihat lampiran saat ini
                                                        </a>
                                                    @endif
                                                    @if ($isEditingThis)
                                                        @error('assignment_file')
                                                            <div class="text-danger small fw-medium">{{ $message }}</div>
                                                        @enderror
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                Batal
                                            </button>
                                            <button type="submit"
                                                class="btn ct-btn-primary d-inline-flex align-items-center gap-2">
                                                <i class="bi bi-check-lg"></i>
                                                <span>Simpan Perubahan</span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        @if (! $isMateri && $assignment->isExpired())
                            {{-- Modal Buka Lagi: hanya memperbarui tenggat waktu --}}
                            <div class="modal fade" id="extendDeadlineModal{{ $assignment->id }}" tabindex="-1"
                                aria-labelledby="extendDeadlineModalLabel{{ $assignment->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0" style="border-radius: 20px;">
                                        <form action="{{ route('guru.assignments.deadline', $assignment->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <div class="modal-header border-0 pb-0">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                                                        style="width: 34px; height: 34px; background: #fff7ed; color: #c2410c;">
                                                        <i class="bi bi-arrow-repeat"></i>
                                                    </span>
                                                    <div>
                                                        <h5 class="modal-title fw-bold mb-0 fs-6"
                                                            id="extendDeadlineModalLabel{{ $assignment->id }}">
                                                            Buka Lagi Tugas
                                                        </h5>
                                                        <div class="text-muted" style="font-size: 0.78rem;">
                                                            {{ $assignment->title }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Tutup"></button>
                                            </div>

                                            <div class="modal-body">
                                                <p class="text-muted small">
                                                    Hanya tenggat waktu yang diubah. Judul, deskripsi, dan lampiran tugas
                                                    tetap seperti sebelumnya.
                                                </p>
                                                <label for="extend_deadline_{{ $assignment->id }}"
                                                    class="form-label small fw-semibold">Tenggat Baru</label>
                                                <input id="extend_deadline_{{ $assignment->id }}" type="datetime-local"
                                                    name="deadline" class="form-control ct-input-modern" required
                                                    min="{{ now()->format('Y-m-d\\TH:i') }}">
                                                @error('deadline')
                                                    <div class="text-danger small fw-medium mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="modal-footer border-0 pt-0">
                                                <button type="button" class="btn btn-light"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <button type="submit"
                                                    class="btn ct-btn-primary d-inline-flex align-items-center gap-2">
                                                    <i class="bi bi-check-lg"></i>
                                                    <span>Buka Lagi</span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Tab Anggota --}}
        <div class="tab-pane fade" id="guru-tab-people" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="ct-panel p-4 h-100">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-person-workspace text-success"></i>
                            <span>Guru Pengampu ({{ $subject->teachers->count() }})</span>
                        </h6>
                        <div class="d-flex flex-column gap-2">
                            @foreach ($subject->teachers as $teacher)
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
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="ct-panel p-4 h-100">
                        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-mortarboard-fill text-primary"></i>
                            <span>Siswa Kelas {{ $subject->classroom?->name }} ({{ $totalStudents }})</span>
                        </h6>
                        @if ($students->isEmpty())
                            <p class="text-muted small mb-0">Belum ada siswa yang bergabung ke kelas ini.</p>
                        @else
                            <div class="d-flex flex-column gap-2">
                                @foreach ($students as $student)
                                    <div class="ct-summary-row">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="ct-avatar">
                                                {{ strtoupper(mb_substr($student->name, 0, 1)) }}
                                            </span>
                                            <div>
                                                <div class="fw-bold small text-dark">{{ $student->name }}</div>
                                                <div class="text-muted" style="font-size: 0.74rem;">{{ $student->email }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function syncAssignmentTypeFields(form) {
            const selected = form.querySelector('input[name="assignment_type"]:checked');
            const type = selected ? selected.value : 'tugas';

            form.querySelectorAll('[data-type-field="tugas"]').forEach(function (field) {
                const isTugas = type === 'tugas';
                field.classList.toggle('d-none', !isTugas);
                field.querySelectorAll('input, select, textarea').forEach(function (input) {
                    input.disabled = !isTugas;
                });
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-assignment-form]').forEach(function (form) {
                form.querySelectorAll('input[name="assignment_type"]').forEach(function (radio) {
                    radio.addEventListener('change', function () {
                        syncAssignmentTypeFields(form);
                    });
                });
                syncAssignmentTypeFields(form);
            });

            const editingId = @json(old('_editing'));

            if (editingId) {
                const modalEl = document.getElementById('editAssignmentModal' + editingId);

                if (modalEl && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            }
        });
    </script>
@endpush
