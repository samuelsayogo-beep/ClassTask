@extends('layouts.app')

@section('title', 'Rayon — Class Task')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="ct-back-link mb-3">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Dashboard</span>
            </a>
            <h1 class="h3 fw-bold mb-1">Rayon</h1>
            <p class="text-muted mb-0">Setiap rayon punya kode unik. Siswa memasukkan kode di profil untuk bergabung, dan guru memakainya untuk menjadi pembimbing.</p>
        </div>
        <button type="button" class="btn ct-btn-primary d-inline-flex align-items-center gap-2"
            data-bs-toggle="modal" data-bs-target="#addRayonModal">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Rayon</span>
        </button>
    </div>

    <div class="ct-panel overflow-hidden">
        @if ($rayons->isEmpty())
            <div class="p-5 text-center">
                <div class="ct-empty-icon mb-3"><i class="bi bi-diagram-3"></i></div>
                <h6 class="fw-bold text-dark mb-1">Belum ada rayon</h6>
                <p class="text-muted small mb-0">Tambahkan rayon pertama.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table ct-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 56px;">No</th>
                            <th>Nama Rayon</th>
                            <th>Kode</th>
                            <th>Isi Rayon</th>
                            <th>Pembimbing</th>
                            <th>Keterangan</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rayons as $index => $rayon)
                            <tr>
                                <td class="ps-4 text-muted fw-semibold small">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark">{{ $rayon->name }}</td>
                                <td>
                                    <div class="ct-code-chip font-mono fw-semibold">
                                        <span>{{ $rayon->kode }}</span>
                                        <button type="button" class="ct-copy-btn" title="Salin kode rayon"
                                            onclick="copyJoinCode('{{ $rayon->kode }}', this)">
                                            <i class="bi bi-copy"></i>
                                        </button>
                                    </div>
                                </td>
                                <td>
                                    <span class="ct-metric-pill" style="background: #e0f2fe; color: #0369a1;">
                                        <i class="bi bi-people"></i>
                                        {{ $rayon->students_count }} Siswa
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $rayon->pembimbing?->name ?: '-' }}</td>
                                <td class="text-muted small">{{ $rayon->keterangan ?: '-' }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <button type="button" class="btn ct-action-warning d-inline-flex align-items-center gap-1"
                                            data-bs-toggle="modal" data-bs-target="#editRayonModal{{ $rayon->id }}">
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Edit</span>
                                        </button>
                                        <form action="{{ route('admin.rayons.destroy', $rayon->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin hapus rayon ini?')">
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

    <div class="modal fade" id="addRayonModal" tabindex="-1" aria-labelledby="addRayonLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 20px;">
                <form action="{{ route('admin.rayons.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold" id="addRayonLabel">Tambah Rayon</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label small fw-semibold">Nama Rayon</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control ct-input-modern"
                            minlength="3" maxlength="100" required>
                        @error('name')
                            <div class="text-danger small fw-medium mt-1">{{ $message }}</div>
                        @enderror
                        <label class="form-label small fw-semibold mt-3">Keterangan</label>
                        <textarea name="keterangan" rows="3" class="form-control ct-input-modern">{{ old('keterangan') }}</textarea>
                        <div class="small text-muted mt-3">
                            <i class="bi bi-info-circle me-1"></i>
                            Kode rayon dibuat otomatis setelah disimpan.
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

    @foreach ($rayons as $rayon)
        <div class="modal fade" id="editRayonModal{{ $rayon->id }}" tabindex="-1"
            aria-labelledby="editRayonLabel{{ $rayon->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0" style="border-radius: 20px;">
                    <form action="{{ route('admin.rayons.update', $rayon->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold" id="editRayonLabel{{ $rayon->id }}">Edit Rayon</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label small fw-semibold">Nama Rayon</label>
                            <input type="text" name="name" value="{{ $rayon->name }}" class="form-control ct-input-modern"
                                minlength="3" maxlength="100" required>
                            <label class="form-label small fw-semibold mt-3">Keterangan</label>
                            <textarea name="keterangan" rows="3" class="form-control ct-input-modern">{{ $rayon->keterangan }}</textarea>

                            <label class="form-label small fw-semibold mt-3">Kode Rayon</label>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <div class="ct-code-chip font-mono fw-semibold">
                                    <span>{{ $rayon->kode }}</span>
                                    <button type="button" class="ct-copy-btn" title="Salin kode rayon"
                                        onclick="copyJoinCode('{{ $rayon->kode }}', this)">
                                        <i class="bi bi-copy"></i>
                                    </button>
                                </div>
                                <span class="text-muted small">Bagikan ke siswa dan pembimbing rayon.</span>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn ct-btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                    <form action="{{ route('admin.rayons.code', $rayon->id) }}" method="POST" class="px-3 pb-3">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn ct-action-detail w-100 d-inline-flex align-items-center justify-content-center gap-2"
                            onclick="return confirm('Buat ulang kode rayon? Kode lama tidak akan berlaku lagi.')">
                            <i class="bi bi-arrow-repeat"></i>
                            <span>Buat Ulang Kode</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
