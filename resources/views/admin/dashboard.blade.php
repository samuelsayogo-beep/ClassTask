@extends('layouts.app')

@section('title', 'Dashboard Admin — Class Task')

@section('content')
    @php
        $totalSubjects = $classrooms->sum('subjects_count');
        $avgStudents = $totalClassrooms > 0 ? number_format($totalStudents / $totalClassrooms, 1) : '0';
        $avgSubjects = $totalClassrooms > 0 ? number_format($totalSubjects / $totalClassrooms, 1) : '0';
        $latestClassroom = $classrooms->first();

        $monogramPalettes = [
            ['bg' => '#eef2ff', 'text' => '#4338ca'],
            ['bg' => '#ecfdf5', 'text' => '#047857'],
            ['bg' => '#f0f9ff', 'text' => '#0369a1'],
            ['bg' => '#fdf4ff', 'text' => '#a21caf'],
            ['bg' => '#fff7ed', 'text' => '#c2410c'],
        ];
    @endphp

    {{-- Hero Header --}}
    <div class="ct-hero mb-4">
        <div class="ct-hero-grid"></div>
        <div class="position-relative d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div>
                <span class="ct-hero-badge mb-3">
                    <i class="bi bi-shield-check"></i>
                    Panel Administrator &bull; {{ Auth::user()->school->name ?? 'Sekolah' }}
                </span>
                <h1 class="h3 fw-bold mb-2">Dashboard Admin</h1>
                <p class="mb-1 text-white text-opacity-75" style="max-width: 560px; font-size: 0.95rem;">
                    Kelola seluruh kelas, pantau distribusi guru dan siswa, serta bagikan kode gabung kelas secara cepat dan
                    rapi.
                </p>
                <span class="ct-hero-badge mt-2"><i class="bi bi-calendar3"></i> Tahun Ajaran: {{ $activeAcademicYear }}</span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn ct-hero-cta d-inline-flex align-items-center gap-2"
                    onclick="focusCreateClassroom()">
                    <i class="bi bi-plus-lg"></i>
                    <span>Buat Kelas Baru</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Statistik KPI --}}
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-6 col-xl-3">
            <div class="ct-stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="ct-stat-icon" style="background: #eef2ff; color: #4f46e5;">
                        <i class="bi bi-building"></i>
                    </div>
                    <span class="badge rounded-pill" style="background: #eef2ff; color: #4338ca; font-size: 0.72rem;">
                        Aktif
                    </span>
                </div>
                <div class="ct-stat-value mb-1">{{ $totalClassrooms }}</div>
                <div class="fw-semibold text-dark small">Total Kelas</div>
                <div class="text-muted" style="font-size: 0.78rem;">Ruang belajar terdaftar</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="ct-stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="ct-stat-icon" style="background: #f3e8ff; color: #7c3aed;">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <span class="badge rounded-pill" style="background: #f3e8ff; color: #6d28d9; font-size: 0.72rem;">
                        Kurikulum
                    </span>
                </div>
                <div class="ct-stat-value mb-1">{{ $totalSubjects }}</div>
                <div class="fw-semibold text-dark small">Mata Pelajaran</div>
                <div class="text-muted" style="font-size: 0.78rem;">Tersebar di semua kelas</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="ct-stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="ct-stat-icon" style="background: #ecfdf5; color: #059669;">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857; font-size: 0.72rem;">
                        Pengajar
                    </span>
                </div>
                <div class="ct-stat-value mb-1">{{ $totalTeachers }}</div>
                <div class="fw-semibold text-dark small">Total Guru</div>
                <div class="text-muted" style="font-size: 0.78rem;">Akun pengajar terdaftar</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="ct-stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="ct-stat-icon" style="background: #e0f2fe; color: #0284c7;">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <span class="badge rounded-pill" style="background: #e0f2fe; color: #0369a1; font-size: 0.72rem;">
                        Peserta
                    </span>
                </div>
                <div class="ct-stat-value mb-1">{{ $totalStudents }}</div>
                <div class="fw-semibold text-dark small">Total Siswa</div>
                <div class="text-muted" style="font-size: 0.78rem;">Pelajar bergabung</div>
            </div>
        </div>
    </div>

    {{-- Form Tambah Kelas & Ringkasan --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="ct-panel p-4 h-100 d-flex flex-column justify-content-center">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                        style="width: 34px; height: 34px; background: #eef2ff; color: #4f46e5;">
                        <i class="bi bi-plus-circle-fill"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold mb-0 fs-6">Buat Kelas Baru</h5>
                        <p class="text-muted mb-0" style="font-size: 0.8rem;">
                            Kode gabung 6 karakter dibuat otomatis untuk dibagikan kepada siswa.
                        </p>
                    </div>
                </div>

                <form action="{{ route('admin.classrooms.store') }}" method="POST" class="row g-2 align-items-start">
                    @csrf
                    <div class="col-md-8 col-xl-9">
                        <input id="classroom-name-input" type="text" name="name" value="{{ old('name') }}"
                            class="form-control ct-input-modern @error('name') is-invalid @enderror"
                            placeholder="Nama kelas, contoh: PPLG X-1">
                        @error('name')
                            <div class="invalid-feedback d-block fw-medium mt-1">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="submit" class="btn ct-hero-cta d-inline-flex align-items-center gap-2">
                            <i class="bi bi-plus-lg"></i>
                            <span>Buat Kelas Baru</span>
                        </button>

                        @if ($classrooms->isNotEmpty())
                            <a href="{{ route('admin.classrooms.export.excel') }}"
                                class="btn btn-light d-inline-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-excel"></i>
                                <span>Export Excel</span>
                            </a>
                            <a href="{{ route('admin.classrooms.export.pdf') }}"
                                class="btn btn-light d-inline-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-pdf"></i>
                                <span>Export PDF</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ct-panel p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0 fs-6">Ringkasan Cepat</h5>
                    <i class="bi bi-bar-chart-line text-primary"></i>
                </div>
                <div class="d-flex flex-column gap-2">
                    <div class="ct-summary-row">
                        <span class="small text-muted fw-medium">Rata-rata siswa / kelas</span>
                        <span class="fw-bold text-dark small">{{ $avgStudents }}</span>
                    </div>
                    <div class="ct-summary-row">
                        <span class="small text-muted fw-medium">Rata-rata mapel / kelas</span>
                        <span class="fw-bold text-dark small">{{ $avgSubjects }}</span>
                    </div>
                    <div class="ct-summary-row">
                        <span class="small text-muted fw-medium">Kelas terbaru</span>
                        <span class="fw-bold text-primary small text-truncate ms-2" style="max-width: 140px;">
                            {{ $latestClassroom?->name ?? 'Belum ada' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Kelas --}}
    <div class="ct-panel overflow-hidden">
        <div class="p-4 pb-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold mb-0">Daftar Kelas</h5>
                <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1">
                    {{ $classrooms->count() }} Kelas
                </span>
            </div>

            @if ($classrooms->isNotEmpty())
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="ct-search-wrap flex-grow-1 flex-sm-grow-0">
                        <i class="bi bi-search"></i>
                        <input type="text" id="classroom-search" class="form-control ct-search-input"
                            placeholder="Cari nama atau kode kelas...">
                    </div>

                    <div class="ct-view-switch" role="group" aria-label="Tampilan daftar kelas">
                        <button type="button" class="ct-view-btn active" id="btn-view-table" onclick="setViewMode('table')"
                            title="Tampilan Tabel">
                            <i class="bi bi-list-ul"></i>
                        </button>
                        <button type="button" class="ct-view-btn" id="btn-view-grid" onclick="setViewMode('grid')"
                            title="Tampilan Kartu">
                            <i class="bi bi-grid-fill"></i>
                        </button>
                    </div>
                </div>
            @endif
        </div>

        @if ($classrooms->isEmpty())
            <div class="p-5 text-center">
                <div class="ct-empty-icon mb-3">
                    <i class="bi bi-easel2"></i>
                </div>
                <h6 class="fw-bold text-dark mb-1">Belum ada kelas terdaftar</h6>
                <p class="text-muted small mb-3 mx-auto" style="max-width: 360px;">
                    Mulai dengan membuat kelas pertama Anda di formulir di atas untuk mendapatkan kode gabung siswa.
                </p>
                <button type="button" class="btn ct-btn-primary btn-sm px-3 py-2" onclick="focusCreateClassroom()">
                    <i class="bi bi-plus-lg me-1"></i> Buat Kelas Pertama
                </button>
            </div>
        @else
            {{-- Table View --}}
            <div id="view-table" class="table-responsive">
                <table class="table ct-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 56px;">#</th>
                            <th>Nama Kelas</th>
                            <th>Mapel</th>
                            <th>Siswa</th>
                            <th>Kode Kelas</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($classrooms as $index => $classroom)
                            @php
                                $palette = $monogramPalettes[$index % count($monogramPalettes)];
                                $initials = strtoupper(mb_substr(preg_replace('/\s+/', '', $classroom->name), 0, 2));
                            @endphp
                            <tr class="classroom-item"
                                data-search="{{ strtolower($classroom->name . ' ' . $classroom->join_code) }}">
                                <td class="ps-4 text-muted fw-semibold small">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="ct-monogram"
                                            style="background: {{ $palette['bg'] }}; color: {{ $palette['text'] }};">
                                            {{ $initials ?: 'KL' }}
                                        </span>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $classroom->name }}</div>
                                            <div class="text-muted" style="font-size: 0.76rem;">
                                                <i
                                                    class="bi bi-clock me-1"></i>{{ $classroom->created_at?->diffForHumans() ?? 'Baru saja' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="ct-metric-pill" style="background: #f3e8ff; color: #6d28d9;">
                                        <i class="bi bi-book"></i>
                                        {{ $classroom->subjects_count }} Mapel
                                    </span>
                                </td>
                                <td>
                                    <span class="ct-metric-pill" style="background: #e0f2fe; color: #0369a1;">
                                        <i class="bi bi-people"></i>
                                        {{ $classroom->students_count }} Siswa
                                    </span>
                                </td>
                                <td>
                                    <div class="ct-code-chip font-mono fw-semibold">
                                        <span>{{ $classroom->join_code }}</span>
                                        <button type="button" class="ct-copy-btn" title="Salin kode kelas"
                                            onclick="copyJoinCode('{{ $classroom->join_code }}', this)">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <a href="{{ route('admin.classrooms.show', $classroom->id) }}"
                                            class="btn ct-action-detail d-inline-flex align-items-center gap-1">
                                            <i class="bi bi-eye"></i>
                                            <span>Detail</span>
                                        </a>
                                        <button type="button" class="btn ct-action-warning d-inline-flex align-items-center gap-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editClassroomModal{{ $classroom->id }}">
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Edit</span>
                                        </button>
                                        <button type="button" class="btn ct-action-delete d-inline-flex align-items-center gap-1"
                                            onclick="openDeleteModal('{{ route('admin.classrooms.destroy', $classroom->id) }}', @js($classroom->name))">
                                            <i class="bi bi-trash3"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Grid View --}}
            <div id="view-grid" class="p-4 pt-2 d-none">
                <div class="row g-3">
                    @foreach ($classrooms as $index => $classroom)
                        @php
                            $palette = $monogramPalettes[$index % count($monogramPalettes)];
                            $initials = strtoupper(mb_substr(preg_replace('/\s+/', '', $classroom->name), 0, 2));
                        @endphp
                        <div class="col-md-6 col-xl-4 classroom-item"
                            data-search="{{ strtolower($classroom->name . ' ' . $classroom->join_code) }}">
                            <div class="ct-grid-card">
                                <div>
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="ct-monogram"
                                                style="background: {{ $palette['bg'] }}; color: {{ $palette['text'] }};">
                                                {{ $initials ?: 'KL' }}
                                            </span>
                                            <div>
                                                <h6 class="fw-bold text-dark mb-0">{{ $classroom->name }}</h6>
                                                <small class="text-muted" style="font-size: 0.76rem;">
                                                    {{ $classroom->created_at?->diffForHumans() ?? 'Baru saja' }}
                                                </small>
                                            </div>
                                        </div>
                                        <span class="badge bg-light text-muted border fw-semibold">#{{ $index + 1 }}</span>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="ct-metric-pill" style="background: #f3e8ff; color: #6d28d9;">
                                            <i class="bi bi-book"></i>
                                            {{ $classroom->subjects_count }} Mapel
                                        </span>
                                        <span class="ct-metric-pill" style="background: #e0f2fe; color: #0369a1;">
                                            <i class="bi bi-people"></i>
                                            {{ $classroom->students_count }} Siswa
                                        </span>
                                    </div>
                                </div>

                                <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                    <div class="ct-code-chip font-mono fw-semibold">
                                        <span>{{ $classroom->join_code }}</span>
                                        <button type="button" class="ct-copy-btn" title="Salin kode kelas"
                                            onclick="copyJoinCode('{{ $classroom->join_code }}', this)">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                    </div>

                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('admin.classrooms.show', $classroom->id) }}" class="btn ct-action-detail"
                                            title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <button type="button" class="btn ct-action-delete" title="Hapus Kelas"
                                            onclick="openDeleteModal('{{ route('admin.classrooms.destroy', $classroom->id) }}', @js($classroom->name))">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- No search results --}}
            <div id="no-search-results" class="p-5 text-center d-none">
                <i class="bi bi-search text-muted fs-2 d-block mb-2"></i>
                <h6 class="fw-bold text-dark mb-1">Kelas tidak ditemukan</h6>
                <p class="text-muted small mb-3">Tidak ada kelas yang cocok dengan kata kunci pencarian Anda.</p>
                <button type="button" class="btn btn-light border btn-sm fw-semibold" onclick="resetSearch()">
                    Reset Pencarian
                </button>
            </div>
        @endif
    </div>

    {{-- Modal Edit Kelas --}}
    @foreach ($classrooms as $classroom)
        <div class="modal fade" id="editClassroomModal{{ $classroom->id }}" tabindex="-1"
            aria-labelledby="editClassroomLabel{{ $classroom->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                    <form action="{{ route('admin.classrooms.update', $classroom->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_editing" value="{{ $classroom->id }}">

                        <div class="modal-header border-0 pb-0">
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                                    style="width: 34px; height: 34px; background: #eef2ff; color: #4f46e5;">
                                    <i class="bi bi-pencil-square"></i>
                                </span>
                                <h5 class="modal-title fw-bold mb-0 fs-6" id="editClassroomLabel{{ $classroom->id }}">
                                    Edit Kelas
                                </h5>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>

                        <div class="modal-body">
                            <label for="edit_classroom_name_{{ $classroom->id }}" class="form-label small fw-semibold">
                                Nama Kelas
                            </label>
                            <input id="edit_classroom_name_{{ $classroom->id }}" type="text" name="name"
                                value="{{ old('_editing') == $classroom->id ? old('name') : $classroom->name }}"
                                class="form-control ct-input-modern @error('name') is-invalid @enderror"
                                placeholder="Nama kelas, contoh: PPLG X-1" required minlength="3">
                            @error('name')
                                <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn ct-btn-primary d-inline-flex align-items-center gap-2">
                                <i class="bi bi-check-lg"></i>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Modal Konfirmasi Hapus --}}
    <div class="modal fade" id="deleteClassroomModal" tabindex="-1" aria-labelledby="deleteClassroomLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-body p-4 text-center">
                    <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                        style="width: 58px; height: 58px; background: #fff1f2; color: #e11d48;">
                        <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-2" id="deleteClassroomLabel">Hapus Kelas?</h5>
                    <p class="text-muted small mb-4">
                        Anda yakin ingin menghapus kelas <strong class="text-dark" id="delete-classroom-name"></strong>?
                        Tindakan ini tidak dapat dibatalkan.
                    </p>
                    <form id="delete-classroom-form" method="POST" class="d-flex justify-content-center gap-2">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-light border fw-semibold px-4" data-bs-dismiss="modal"
                            style="border-radius: 12px;">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-danger fw-semibold px-4" style="border-radius: 12px;">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function focusCreateClassroom() {
            const input = document.getElementById('classroom-name-input');
            if (!input) {
                return;
            }
            input.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => input.focus(), 250);
        }

        function openDeleteModal(actionUrl, classroomName) {
            const form = document.getElementById('delete-classroom-form');
            const nameEl = document.getElementById('delete-classroom-name');
            const modalEl = document.getElementById('deleteClassroomModal');
            if (!form || !nameEl || !modalEl) {
                return;
            }
            form.action = actionUrl;
            nameEl.textContent = classroomName;
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        }

        function setViewMode(mode) {
            const tableEl = document.getElementById('view-table');
            const gridEl = document.getElementById('view-grid');
            const btnTable = document.getElementById('btn-view-table');
            const btnGrid = document.getElementById('btn-view-grid');

            if (!tableEl || !gridEl) {
                return;
            }

            if (mode === 'grid') {
                tableEl.classList.add('d-none');
                gridEl.classList.remove('d-none');
                btnTable?.classList.remove('active');
                btnGrid?.classList.add('active');
            } else {
                gridEl.classList.add('d-none');
                tableEl.classList.remove('d-none');
                btnGrid?.classList.remove('active');
                btnTable?.classList.add('active');
            }

            try {
                localStorage.setItem('ct_admin_view_mode', mode);
            } catch (e) { }
        }

        function filterClassrooms(query) {
            const normalized = query.trim().toLowerCase();
            const items = document.querySelectorAll('.classroom-item');
            const tableItems = document.querySelectorAll('#view-table .classroom-item');
            let visibleCount = 0;

            items.forEach((el) => {
                const haystack = el.getAttribute('data-search') || '';
                const matches = !normalized || haystack.includes(normalized);
                el.classList.toggle('d-none', !matches);
            });

            tableItems.forEach((el) => {
                if (!el.classList.contains('d-none')) {
                    visibleCount++;
                }
            });

            const emptySearch = document.getElementById('no-search-results');
            if (emptySearch) {
                emptySearch.classList.toggle('d-none', visibleCount > 0);
            }
        }

        function resetSearch() {
            const searchInput = document.getElementById('classroom-search');
            if (searchInput) {
                searchInput.value = '';
                filterClassrooms('');
                searchInput.focus();
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            try {
                const savedMode = localStorage.getItem('ct_admin_view_mode');
                if (savedMode === 'grid' || savedMode === 'table') {
                    setViewMode(savedMode);
                }
            } catch (e) { }

            const searchInput = document.getElementById('classroom-search');
            if (searchInput) {
                searchInput.addEventListener('input', (e) => filterClassrooms(e.target.value));
            }
        });
    </script>
@endpush