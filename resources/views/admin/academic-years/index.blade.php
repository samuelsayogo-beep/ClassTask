@extends('layouts.app')

@section('title', 'Tahun Ajaran — Class Task')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="ct-back-link mb-3">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Dashboard</span>
            </a>
            <h1 class="h3 fw-bold mb-1">Tahun Ajaran</h1>
            <p class="text-muted mb-0">Kelola master tahun ajaran tanpa relasi; hanya satu yang aktif.</p>
        </div>
        <button type="button" class="btn ct-btn-primary d-inline-flex align-items-center gap-2"
            data-bs-toggle="modal" data-bs-target="#addAcademicYearModal">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Tahun Ajaran</span>
        </button>
    </div>

    <div class="ct-panel overflow-hidden">
        @if ($academicYears->isEmpty())
            <div class="p-5 text-center">
                <div class="ct-empty-icon mb-3"><i class="bi bi-calendar2-x"></i></div>
                <h6 class="fw-bold text-dark mb-1">Belum ada tahun ajaran</h6>
                <p class="text-muted small mb-0">Tambahkan tahun ajaran pertama.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table ct-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 56px;">No</th>
                            <th>Tahun Ajaran</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($academicYears as $index => $academicYear)
                            <tr>
                                <td class="ps-4 text-muted fw-semibold small">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark">{{ $academicYear->name }}</td>
                                <td>
                                    @if ($academicYear->is_active)
                                        <span class="ct-metric-pill" style="background: #ecfdf5; color: #047857;">Aktif</span>
                                    @else
                                        <span class="ct-metric-pill" style="background: #f1f5f9; color: #64748b;">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex flex-wrap justify-content-end align-items-center gap-2">
                                        <button type="button" class="btn ct-action-warning d-inline-flex align-items-center gap-1"
                                            data-bs-toggle="modal" data-bs-target="#editAcademicYearModal{{ $academicYear->id }}">
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Edit</span>
                                        </button>

                                        @if (! $academicYear->is_active)
                                            <form action="{{ route('admin.academic-years.update', $academicYear->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="name" value="{{ $academicYear->name }}">
                                                <input type="hidden" name="is_active" value="1">
                                                <button type="submit" class="btn ct-action-detail d-inline-flex align-items-center gap-1">
                                                    <i class="bi bi-check-circle"></i>
                                                    <span>Jadikan Aktif</span>
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.academic-years.destroy', $academicYear->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin hapus tahun ajaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn ct-action-delete d-inline-flex align-items-center gap-1">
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
        @endif
    </div>

    <div class="modal fade" id="addAcademicYearModal" tabindex="-1" aria-labelledby="addAcademicYearLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 20px;">
                <form action="{{ route('admin.academic-years.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold" id="addAcademicYearLabel">Tambah Tahun Ajaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label small fw-semibold">Tahun Ajaran</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control ct-input-modern"
                            placeholder="2026/2027" required>
                        @error('name')
                            <div class="text-danger small fw-medium mt-1">{{ $message }}</div>
                        @enderror
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="add_is_active">
                            <label class="form-check-label small" for="add_is_active">Jadikan aktif</label>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn ct-btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach ($academicYears as $academicYear)
        <div class="modal fade" id="editAcademicYearModal{{ $academicYear->id }}" tabindex="-1"
            aria-labelledby="editAcademicYearLabel{{ $academicYear->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0" style="border-radius: 20px;">
                    <form action="{{ route('admin.academic-years.update', $academicYear->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold" id="editAcademicYearLabel{{ $academicYear->id }}">Edit Tahun Ajaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label small fw-semibold">Tahun Ajaran</label>
                            <input type="text" name="name" value="{{ $academicYear->name }}" class="form-control ct-input-modern" required>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                    id="edit_is_active_{{ $academicYear->id }}"
                                    {{ $academicYear->is_active ? 'checked' : '' }}>
                                <label class="form-check-label small" for="edit_is_active_{{ $academicYear->id }}">Jadikan aktif</label>
                            </div>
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
@endsection
