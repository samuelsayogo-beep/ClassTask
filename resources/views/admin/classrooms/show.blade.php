@extends('layouts.app')

@section('title', $classroom->name . ' — Detail Kelas Admin')

@section('content')
    @php
        $monogramPalettes = [
            ['bg' => '#eef2ff', 'text' => '#4338ca'],
            ['bg' => '#ecfdf5', 'text' => '#047857'],
            ['bg' => '#f0f9ff', 'text' => '#0369a1'],
            ['bg' => '#fdf4ff', 'text' => '#a21caf'],
            ['bg' => '#fff7ed', 'text' => '#c2410c'],
        ];
    @endphp

    <div class="mb-3">
        <a href="{{ route('admin.dashboard') }}" class="ct-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Dashboard Admin</span>
        </a>
    </div>

    {{-- Hero Header Kelas --}}
    <div class="ct-hero mb-4">
        <div class="ct-hero-grid"></div>
        <div class="position-relative d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="ct-hero-badge mb-3">
                    <i class="bi bi-building"></i>
                    Ruang Kelas &bull; {{ Auth::user()->school->name ?? 'Sekolah' }}
                </span>
                <h1 class="h2 fw-bold mb-2">{{ $classroom->name }}</h1>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div class="d-inline-flex align-items-center gap-2">
                        <span class="small text-white text-opacity-75">Kode kelas (untuk siswa):</span>
                        <div class="ct-code-chip font-mono fw-semibold"
                            style="background: rgba(15, 23, 42, 0.45); border: 1px solid rgba(255, 255, 255, 0.2);">
                            <span>{{ $classroom->join_code }}</span>
                            <button type="button" class="ct-copy-btn" title="Salin kode kelas"
                                onclick="copyJoinCode('{{ $classroom->join_code }}', this)">
                                <i class="bi bi-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <form action="{{ route('admin.classrooms.code', $classroom->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn ct-hero-cta d-inline-flex align-items-center gap-2">
                        <i class="bi bi-arrow-clockwise"></i>
                        <span>Buat Ulang Kode</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Mini KPI --}}
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-6 col-md-4">
            <div class="ct-stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="ct-stat-icon" style="background: #f3e8ff; color: #7c3aed;">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <div>
                        <div class="ct-stat-value">{{ $classroom->subjects->count() }}</div>
                        <div class="small fw-semibold text-muted">Mata Pelajaran</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="ct-stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="ct-stat-icon" style="background: #e0f2fe; color: #0284c7;">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div>
                        <div class="ct-stat-value">{{ $classroom->students->count() }}</div>
                        <div class="small fw-semibold text-muted">Siswa Bergabung</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="ct-stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="ct-stat-icon" style="background: #ecfdf5; color: #059669;">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <div>
                        <div class="ct-stat-value">
                            {{ $classroom->subjects->pluck('teachers')->flatten()->unique('id')->count() }}
                        </div>
                        <div class="small fw-semibold text-muted">Guru Pengampu</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tab Google Classroom Style --}}
    <div class="mb-4">
        <ul class="nav ct-tab-pills" id="classroomAdminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-subjects-btn" data-bs-toggle="pill" data-bs-target="#tab-subjects"
                    type="button" role="tab">
                    <i class="bi bi-journal-bookmark me-1"></i>
                    Mata Pelajaran ({{ $classroom->subjects->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-students-btn" data-bs-toggle="pill" data-bs-target="#tab-students"
                    type="button" role="tab">
                    <i class="bi bi-people me-1"></i>
                    Daftar Siswa ({{ $classroom->students->count() }})
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        {{-- Tab Mata Pelajaran --}}
        <div class="tab-pane fade show active" id="tab-subjects" role="tabpanel">
            <div class="ct-panel p-4 mb-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                        style="width: 34px; height: 34px; background: #eef2ff; color: #4f46e5;">
                        <i class="bi bi-plus-circle-fill"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold mb-0 fs-6">Tambah Mata Pelajaran</h5>
                        <p class="text-muted mb-0" style="font-size: 0.8rem;">
                            Kode mapel dibuat otomatis untuk dibagikan ke guru pengampu.
                        </p>
                    </div>
                </div>

                <form action="{{ route('admin.subjects.store', $classroom->id) }}" method="POST"
                    class="row g-2 align-items-start">
                    @csrf
                    <div class="col-md-8 col-xl-9">
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control ct-input-modern @error('name') is-invalid @enderror"
                            placeholder="Nama mata pelajaran, contoh: Matematika">
                        @error('name')
                            <div class="invalid-feedback d-block fw-medium mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 col-xl-3">
                        <button type="submit"
                            class="btn ct-btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-plus-lg"></i>
                            <span>Tambah Mapel</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="ct-panel overflow-hidden">
                <div class="p-4 pb-3 d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold mb-0">Daftar Mata Pelajaran</h5>
                    <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1">
                        {{ $classroom->subjects->count() }} Mapel
                    </span>
                </div>

                @if ($classroom->subjects->isEmpty())
                    <div class="p-5 text-center">
                        <div class="ct-empty-icon mb-3">
                            <i class="bi bi-journal-x"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Belum ada mata pelajaran</h6>
                        <p class="text-muted small mb-0">Tambahkan mata pelajaran pertama untuk kelas {{ $classroom->name }}.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table ct-table mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4" style="width: 56px;">#</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Kode Mapel (Guru)</th>
                                    <th>Guru Pengampu</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($classroom->subjects as $index => $subject)
                                    @php
                                        $palette = $monogramPalettes[$index % count($monogramPalettes)];
                                        $initials = strtoupper(mb_substr(preg_replace('/\s+/', '', $subject->name), 0, 2));
                                    @endphp
                                    <tr>
                                        <td class="ps-4 text-muted fw-semibold small">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <span class="ct-monogram"
                                                    style="background: {{ $palette['bg'] }}; color: {{ $palette['text'] }};">
                                                    {{ $initials ?: 'MP' }}
                                                </span>
                                                <div class="fw-bold text-dark">{{ $subject->name }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ct-code-chip font-mono fw-semibold">
                                                <span>{{ $subject->join_code }}</span>
                                                <button type="button" class="ct-copy-btn" title="Salin kode mapel"
                                                    onclick="copyJoinCode('{{ $subject->join_code }}', this)">
                                                    <i class="bi bi-copy"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-1">
                                                @forelse ($subject->teachers as $teacher)
                                                    <span class="ct-metric-pill" style="background: #ecfdf5; color: #047857;">
                                                        <i class="bi bi-person-check"></i>
                                                        {{ $teacher->name }}
                                                    </span>
                                                @empty
                                                    <span class="text-muted small fst-italic">Belum ada guru</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-inline-flex align-items-center gap-2">
                                                <button type="button"
                                                    class="btn ct-action-detail d-inline-flex align-items-center gap-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editSubjectModal{{ $subject->id }}">
                                                    <i class="bi bi-pencil-square"></i>
                                                    <span>Edit</span>
                                                </button>
                                                <form action="{{ route('admin.subjects.code', $subject->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="btn ct-action-warning d-inline-flex align-items-center gap-1">
                                                        <i class="bi bi-arrow-clockwise"></i>
                                                        <span>Kode Baru</span>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Yakin hapus mapel ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn ct-action-delete d-inline-flex align-items-center gap-1">
                                                        <i class="bi bi-trash3"></i>
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @foreach ($classroom->subjects as $subject)
                        <div class="modal fade" id="editSubjectModal{{ $subject->id }}" tabindex="-1"
                            aria-labelledby="editSubjectLabel{{ $subject->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0" style="border-radius: 20px;">
                                    <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold" id="editSubjectLabel{{ $subject->id }}">Edit Mata Pelajaran</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label class="form-label small fw-semibold">Nama Mata Pelajaran</label>
                                            <input type="text" name="name" value="{{ $subject->name }}"
                                                class="form-control ct-input-modern" minlength="3" required>
                                            @error('name')
                                                <div class="text-danger small fw-medium mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn ct-btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- Tab Siswa --}}
        <div class="tab-pane fade" id="tab-students" role="tabpanel">
            <div class="ct-panel overflow-hidden">
                <div class="p-4 pb-3 d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold mb-0">Siswa di {{ $classroom->name }}</h5>
                    <span class="badge rounded-pill text-bg-info bg-opacity-10 text-info fw-bold px-2 py-1">
                        {{ $classroom->students->count() }} Siswa
                    </span>
                </div>

                @if ($classroom->students->isEmpty())
                    <div class="p-5 text-center">
                        <div class="ct-empty-icon mb-3">
                            <i class="bi bi-people"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Belum ada siswa bergabung</h6>
                        <p class="text-muted small mb-0">
                            Bagikan kode kelas <strong class="font-mono">{{ $classroom->join_code }}</strong> kepada siswa untuk bergabung.
                        </p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table ct-table mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4" style="width: 56px;">#</th>
                                    <th>Nama Siswa</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($classroom->students as $index => $student)
                                    @php
                                        $palette = $monogramPalettes[$index % count($monogramPalettes)];
                                    @endphp
                                    <tr>
                                        <td class="ps-4 text-muted fw-semibold small">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <span class="ct-monogram"
                                                    style="background: {{ $palette['bg'] }}; color: {{ $palette['text'] }}; border-radius: 50%;">
                                                    {{ strtoupper(mb_substr($student->name, 0, 1)) }}
                                                </span>
                                                <span class="fw-bold text-dark">{{ $student->name }}</span>
                                            </div>
                                        </td>
                                        <td class="text-muted small">{{ $student->email }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
