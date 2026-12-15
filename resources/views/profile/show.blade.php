@extends('layouts.app')

@section('title', 'Profil Saya — Class Task')

@section('content')
    @php
        $isAdmin = $user->role === 'admin';
        $isGuru = $user->role === 'guru';
        $isSiswa = $user->role === 'siswa';

        if ($isAdmin) {
            $profileFields = [$user->school?->name, $user->school?->address, $user->no_telp, $user->email];
        } elseif ($isSiswa) {
            $profileFields = [$user->tempat_lahir, $user->tanggal_lahir, $user->angkatan, $user->no_telp, $user->nis, $user->no_absen, $user->rayonGroup?->name ?? $user->rayon];
        } else {
            $profileFields = [$user->tempat_lahir, $user->tanggal_lahir, $user->no_telp];
        }

        $filledCount = collect($profileFields)->filter(fn ($value) => filled($value))->count();
        $totalFields = count($profileFields);
        $completionPercent = $totalFields > 0 ? (int) round(($filledCount / $totalFields) * 100) : 100;
    @endphp

    <div class="mb-3">
        <a href="{{ route($user->role . '.dashboard') }}" class="ct-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke {{ $isAdmin ? 'Dashboard Admin' : 'Kelas Saya' }}</span>
        </a>
    </div>

    {{-- Hero Profil --}}
    <div class="ct-hero mb-4">
        <div class="ct-hero-grid"></div>
        <div class="position-relative d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
            <div class="d-flex align-items-center gap-3 gap-sm-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold flex-shrink-0"
                    style="width: 72px; height: 72px; font-size: 1.75rem; background: rgba(255, 255, 255, 0.18); border: 2px solid rgba(255, 255, 255, 0.32);">
                    @if ($isAdmin)
                        <i class="bi bi-building"></i>
                    @else
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <span class="ct-hero-badge mb-2">
                        <i class="bi {{ $isAdmin ? 'bi-shield-check' : 'bi-person-badge' }}"></i>
                        {{ $isAdmin ? 'Profil Sekolah & Administrator' : ucfirst($user->role) . ' • ' . ($user->school->name ?? 'Class Task') }}
                    </span>
                    <h1 class="h3 fw-bold mb-1">
                        {{ $isAdmin ? ($user->school->name ?? 'Sekolah') : $user->name }}
                    </h1>
                    <div class="small text-white text-opacity-75">{{ $user->email }}</div>
                </div>
            </div>

            @if ($isSiswa)
                <div class="d-flex flex-wrap gap-2">
                    <span class="ct-hero-badge px-3 py-2">
                        <i class="bi bi-building"></i>
                        Rombel: {{ $user->classroom?->name ?? 'Belum bergabung' }}
                    </span>
                    @if ($user->nis)
                        <span class="ct-hero-badge px-3 py-2">
                            <i class="bi bi-card-text"></i>
                            NIS: {{ $user->nis }}
                        </span>
                    @endif
                    @if ($user->rayonGroup || $user->rayon)
                        <span class="ct-hero-badge px-3 py-2">
                            <i class="bi bi-geo-alt"></i>
                            Rayon: {{ $user->rayonGroup?->name ?? $user->rayon }}
                        </span>
                    @endif
                </div>
            @elseif ($isAdmin && $user->no_telp)
                <div class="d-flex flex-wrap gap-2">
                    <span class="ct-hero-badge px-3 py-2">
                        <i class="bi bi-telephone"></i>
                        {{ $user->no_telp }}
                    </span>
                </div>
            @endif
        </div>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri --}}
        <div class="col-lg-4 d-flex flex-column gap-4">
            @if ($isSiswa)
                <div class="ct-panel p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                                style="width: 34px; height: 34px; background: #eef2ff; color: #4f46e5;">
                                <i class="bi bi-building-check"></i>
                            </span>
                            <h5 class="fw-bold mb-0 fs-6">Status Rombel Saat Ini</h5>
                        </div>
                        @if ($user->classroom)
                            <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857;">Aktif</span>
                        @else
                            <span class="badge rounded-pill" style="background: #fff7ed; color: #c2410c;">Kosong</span>
                        @endif
                    </div>

                    @if ($user->classroom)
                        <div class="p-3 rounded-4 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="text-muted small mb-1">Rombel / Kelas</div>
                            <div class="h5 fw-bold text-dark mb-2">{{ $user->classroom->name }}</div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="ct-metric-pill" style="background: #f3e8ff; color: #6d28d9;">
                                    <i class="bi bi-book"></i>
                                    {{ $user->classroom->subjects_count }} Mapel
                                </span>
                                <span class="ct-metric-pill" style="background: #e0f2fe; color: #0369a1;">
                                    <i class="bi bi-people"></i>
                                    {{ $user->classroom->students_count }} Siswa
                                </span>
                            </div>
                        </div>

                        <p class="text-muted small mb-3">
                            Memasuki tahun ajaran baru atau pindah kelas? Anda dapat keluar dari rombel ini lalu memasukkan kode kelas rombel yang baru.
                        </p>

                        <button type="button"
                            class="btn ct-action-delete w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2"
                            data-bs-toggle="modal" data-bs-target="#leaveClassroomModal">
                            <i class="bi bi-box-arrow-left"></i>
                            <span>Keluar dari Rombel</span>
                        </button>
                    @else
                        <div class="p-3 rounded-4 mb-3 text-center" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                            <i class="bi bi-door-open text-muted fs-3 d-block mb-2"></i>
                            <div class="fw-bold small text-dark mb-1">Belum tergabung di rombel</div>
                            <p class="text-muted mb-0" style="font-size: 0.78rem;">
                                Gabung ke rombel baru menggunakan kode kelas dari Admin sekolah.
                            </p>
                        </div>

                        <a href="{{ route('siswa.dashboard') }}"
                            class="btn ct-btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-key-fill"></i>
                            <span>Gabung Rombel Sekarang</span>
                        </a>
                    @endif
                </div>
            @endif

            @if ($isGuru)
                <div class="ct-panel p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                                style="width: 34px; height: 34px; background: #eef2ff; color: #4f46e5;">
                                <i class="bi bi-people"></i>
                            </span>
                            <h5 class="fw-bold mb-0 fs-6">Rayon Bimbingan</h5>
                        </div>
                        @if ($user->rayonGroup)
                            <span class="badge rounded-pill" style="background: #ecfdf5; color: #047857;">Aktif</span>
                        @else
                            <span class="badge rounded-pill" style="background: #fff7ed; color: #c2410c;">Kosong</span>
                        @endif
                    </div>

                    @if ($user->rayonGroup)
                        <div class="p-3 rounded-4 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="text-muted small mb-1">Rayon yang dibimbing</div>
                            <div class="h5 fw-bold text-dark mb-2">{{ $user->rayonGroup->name }}</div>
                            <div class="ct-code-chip font-mono fw-semibold">
                                <span>{{ $user->rayonGroup->kode }}</span>
                                <button type="button" class="ct-copy-btn" title="Salin kode rayon"
                                    onclick="copyJoinCode('{{ $user->rayonGroup->kode }}', this)">
                                    <i class="bi bi-copy"></i>
                                </button>
                            </div>
                        </div>

                        <p class="text-muted small mb-3">
                            Anda bisa undur diri lalu memasukkan kode rayon lain untuk menjadi pembimbing rayon tersebut.
                        </p>

                        <a href="{{ route('guru.pembimbing.dashboard') }}"
                            class="btn ct-action-detail w-100 mb-2 d-inline-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-speedometer2"></i>
                            <span>Buka Dashboard Pembimbing</span>
                        </a>

                        <form action="{{ route('profile.rayon.leave') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn ct-action-delete w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-box-arrow-left"></i>
                                <span>Undur Diri jadi Pembimbing</span>
                            </button>
                        </form>
                    @else
                        <div class="p-3 rounded-4 mb-3 text-center" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                            <i class="bi bi-people text-muted fs-3 d-block mb-2"></i>
                            <div class="fw-bold small text-dark mb-1">Belum membimbing rayon</div>
                            <p class="text-muted mb-0" style="font-size: 0.78rem;">
                                Masukkan kode rayon dari Admin untuk menjadi pembimbing rayon tersebut.
                            </p>
                        </div>

                        <form action="{{ route('profile.rayon.join') }}" method="POST" class="d-flex flex-column gap-2">
                            @csrf
                            <input type="text" name="rayon_code" value="{{ old('rayon_code') }}" maxlength="10"
                                class="form-control ct-input-modern text-uppercase font-mono text-center @error('rayon_code') is-invalid @enderror"
                                placeholder="Kode rayon" required>
                            <button type="submit" class="btn ct-btn-primary d-inline-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-key-fill"></i>
                                <span>Masukkan Kode</span>
                            </button>
                        </form>
                        @error('rayon_code')
                            <div class="text-danger small fw-medium mt-1">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
            @endif

            {{-- Ringkasan & Kelengkapan Profil --}}
            <div class="ct-panel p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="fw-bold mb-0">{{ $isAdmin ? 'Kelengkapan Profil Sekolah' : 'Kelengkapan Biodata' }}</h6>
                    <span class="fw-bold small text-primary">{{ $completionPercent }}%</span>
                </div>
                <div class="progress mb-3" style="height: 8px; border-radius: 999px; background: #eef2ff;">
                    <div class="progress-bar" role="progressbar"
                        style="width: {{ $completionPercent }}%; background: linear-gradient(135deg, #4f46e5, #0ea5e9);"
                        aria-valuenow="{{ $completionPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <p class="text-muted small mb-3 d-flex align-items-center justify-content-between gap-2">
                    <span>{{ $filledCount }} dari {{ $totalFields }} data {{ $isAdmin ? 'sekolah' : 'biodata' }} sudah terisi.</span>
                </p>
            </div>
        </div>

        {{-- Kolom Kanan: Form Profil --}}
        <div class="col-lg-8">
            <div class="ct-panel p-4 p-md-5">
                @if ($isAdmin)
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                            style="width: 38px; height: 38px; background: #eef2ff; color: #4f46e5;">
                            <i class="bi bi-building-gear fs-5"></i>
                        </span>
                        <div>
                            <h5 class="fw-bold mb-0">Profil Detail Sekolah</h5>
                            <p class="text-muted small mb-0">Perbarui identitas sekolah, alamat, nomor HP, dan email administrator.</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="row g-3">
                        @csrf
                        @method('PUT')

                        <div class="col-12">
                            <label for="school_name" class="form-label small fw-semibold text-dark">Nama Sekolah</label>
                            <input id="school_name" type="text" name="school_name"
                                value="{{ old('school_name', $user->school?->name) }}"
                                class="form-control ct-input-modern @error('school_name') is-invalid @enderror"
                                placeholder="Contoh: SMK Wikrama Bogor">
                            @error('school_name')
                                <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_telp" class="form-label small fw-semibold text-dark">No. HP</label>
                            <input id="no_telp" type="text" name="no_telp"
                                value="{{ old('no_telp', $user->no_telp) }}"
                                class="form-control ct-input-modern @error('no_telp') is-invalid @enderror"
                                placeholder="Contoh: 081234567890">
                            @error('no_telp')
                                <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold text-dark">Email</label>
                            <input id="email" type="email" name="email"
                                value="{{ old('email', $user->email) }}"
                                class="form-control ct-input-modern @error('email') is-invalid @enderror"
                                placeholder="admin@sekolah.sch.id">
                            @error('email')
                                <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="school_address" class="form-label small fw-semibold text-dark">Alamat</label>
                            <textarea id="school_address" name="school_address" rows="3"
                                class="form-control ct-input-modern @error('school_address') is-invalid @enderror"
                                placeholder="Tuliskan alamat lengkap sekolah...">{{ old('school_address', $user->school?->address) }}</textarea>
                            @error('school_address')
                                <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 pt-3 border-top d-flex justify-content-end">
                            <button type="submit" class="btn ct-btn-primary px-4 d-inline-flex align-items-center gap-2">
                                <i class="bi bi-check2-circle"></i>
                                <span>Simpan Profil Sekolah</span>
                            </button>
                        </div>
                    </form>
                @else
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                            style="width: 38px; height: 38px; background: #eef2ff; color: #4f46e5;">
                            <i class="bi bi-person-lines-fill fs-5"></i>
                        </span>
                        <div>
                            <h5 class="fw-bold mb-0">Data Diri & Biodata</h5>
                            <p class="text-muted small mb-0">Lengkapi atau perbarui informasi pribadi Anda secara mandiri.</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="row g-3">
                        @csrf
                        @method('PUT')

                        <div class="col-md-6">
                            <label for="name" class="form-label small fw-semibold text-dark">Nama Lengkap</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                                class="form-control ct-input-modern @error('name') is-invalid @enderror"
                                placeholder="Nama lengkap Anda">
                            @error('name')
                                <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold text-dark">Email Akun</label>
                            <input id="email" type="email" value="{{ $user->email }}"
                                class="form-control ct-input-modern text-muted" disabled readonly>
                        </div>

                        <div class="col-md-6">
                            <label for="tempat_lahir" class="form-label small fw-semibold text-dark">Tempat Lahir</label>
                            <input id="tempat_lahir" type="text" name="tempat_lahir"
                                value="{{ old('tempat_lahir', $user->tempat_lahir) }}"
                                class="form-control ct-input-modern @error('tempat_lahir') is-invalid @enderror"
                                placeholder="Contoh: Bogor">
                            @error('tempat_lahir')
                                <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal_lahir" class="form-label small fw-semibold text-dark">Tanggal Lahir</label>
                            <input id="tanggal_lahir" type="date" name="tanggal_lahir"
                                value="{{ old('tanggal_lahir', $user->tanggal_lahir?->format('Y-m-d')) }}"
                                class="form-control ct-input-modern @error('tanggal_lahir') is-invalid @enderror">
                            @error('tanggal_lahir')
                                <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_telp" class="form-label small fw-semibold text-dark">No. Telepon / WhatsApp</label>
                            <input id="no_telp" type="text" name="no_telp"
                                value="{{ old('no_telp', $user->no_telp) }}"
                                class="form-control ct-input-modern @error('no_telp') is-invalid @enderror"
                                placeholder="Contoh: 081234567890">
                            @error('no_telp')
                                <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        @if ($isSiswa)
                            <div class="col-md-6">
                                <label for="nis" class="form-label small fw-semibold text-dark">NIS (Nomor Induk Siswa)</label>
                                <input id="nis" type="text" name="nis" value="{{ old('nis', $user->nis) }}"
                                    class="form-control ct-input-modern font-mono @error('nis') is-invalid @enderror"
                                    placeholder="Contoh: 12309876">
                                @error('nis')
                                    <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="no_absen" class="form-label small fw-semibold text-dark">No Absen</label>
                                <input id="no_absen" type="text" name="no_absen" value="{{ old('no_absen', $user->no_absen) }}"
                                    class="form-control ct-input-modern font-mono @error('no_absen') is-invalid @enderror"
                                    placeholder="Contoh: 12">
                                @error('no_absen')
                                    <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="angkatan" class="form-label small fw-semibold text-dark">Angkatan</label>
                                <input id="angkatan" type="text" name="angkatan"
                                    value="{{ old('angkatan', $user->angkatan) }}"
                                    class="form-control ct-input-modern @error('angkatan') is-invalid @enderror"
                                    placeholder="Contoh: 2025 atau Angkatan 28">
                                @error('angkatan')
                                    <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="rayon_code" class="form-label small fw-semibold text-dark">Rayon</label>
                                @if ($user->rayonGroup)
                                    <div class="form-control ct-input-modern bg-light d-flex align-items-center gap-2" style="cursor: default;">
                                        <i class="bi bi-geo-alt text-primary"></i>
                                        <strong class="text-dark">{{ $user->rayonGroup->name }}</strong>
                                    </div>
                                    <div class="form-text">Kamu sudah tergabung di rayon ini.</div>
                                @else
                                    <input id="rayon_code" type="text" name="rayon_code" value="{{ old('rayon_code') }}"
                                        class="form-control ct-input-modern font-mono text-uppercase @error('rayon_code') is-invalid @enderror"
                                        maxlength="10" placeholder="Masukkan kode rayon" autocomplete="off">
                                    <div class="form-text">
                                        Masukkan kode rayon dari Admin untuk bergabung.
                                    </div>
                                    @error('rayon_code')
                                        <div class="invalid-feedback d-block fw-medium">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                        @endif

                        <div class="col-12 pt-3 border-top d-flex flex-wrap justify-content-end gap-2">
                            @if ($isSiswa)
                                <a href="{{ route('profile.export-pdf') }}" download
                                    class="btn ct-action-detail px-4 d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                    <span>Export PDF</span>
                                </a>
                            @endif
                            <button type="submit" class="btn ct-btn-primary px-4 d-inline-flex align-items-center gap-2">
                                <i class="bi bi-check2-circle"></i>
                                <span>Simpan Perubahan Profil</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if ($isSiswa && $user->classroom)
        {{-- Modal Konfirmasi Keluar dari Rombel --}}
        <div class="modal fade" id="leaveClassroomModal" tabindex="-1" aria-labelledby="leaveClassroomLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                    <div class="modal-body p-4 text-center">
                        <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                            style="width: 58px; height: 58px; background: #fff1f2; color: #e11d48;">
                            <i class="bi bi-box-arrow-left fs-4"></i>
                        </div>
                        <h5 class="fw-bold mb-2" id="leaveClassroomLabel">Keluar dari Rombel?</h5>
                        <p class="text-muted small mb-4">
                            Anda akan keluar dari rombel <strong class="text-dark">{{ $user->classroom->name }}</strong>.
                            Setelah keluar, Anda bisa bergabung ke rombel baru menggunakan kode kelas tahun ajaran baru.
                        </p>
                        <form action="{{ route('siswa.leave') }}" method="POST"
                            class="d-flex justify-content-center gap-2">
                            @csrf
                            <button type="button" class="btn btn-light border fw-semibold px-4" data-bs-dismiss="modal"
                                style="border-radius: 12px;">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-danger fw-semibold px-4" style="border-radius: 12px;">
                                Ya, Keluar Rombel
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
