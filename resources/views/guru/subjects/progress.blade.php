@extends('layouts.app')

@section('title', 'Rekap Siswa - '.$subject->name)

@section('content')
    <div class="mb-3">
        <a href="{{ route('guru.subjects.show', $subject->id) }}" class="ct-back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Halaman Mapel</span>
        </a>
    </div>

    <div class="ct-panel p-4 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="ct-hero-badge mb-2" style="background: #eef2ff; color: #4338ca;">
                    <i class="bi bi-building"></i>{{ $subject->classroom?->name ?? 'Kelas' }}
                </span>
                <h1 class="h3 fw-bold mb-1">Rekap Siswa</h1>
                <p class="text-muted mb-0">
                    {{ $subject->name }} &bull; Total tugas: <strong>{{ $totalAssignments }}</strong>
                </p>
            </div>
            <a href="{{ route('guru.subjects.progress.export', $subject->id) }}"
                class="btn ct-btn-primary d-inline-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-excel"></i>
                <span>Export Excel</span>
            </a>
        </div>
    </div>

    <div class="ct-panel overflow-hidden">
        <div class="table-responsive">
            <table class="table ct-table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 56px;">No</th>
                        <th>Nama Siswa</th>
                        <th>Dikerjakan</th>
                        <th>Total Tugas</th>
                        <th style="min-width: 180px;">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $index => $student)
                        @php
                            $submitted = $student->submitted_count ?? 0;
                            $percentage = $student->progress_percentage ?? 0;
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted fw-semibold small">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $student->name }}</td>
                            <td>{{ $submitted }}</td>
                            <td>{{ $totalAssignments }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 10px;" role="progressbar"
                                        aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"
                                        aria-label="Progres {{ $student->name }}">
                                        <div class="progress-bar bg-primary" style="width: {{ $percentage }}%;"></div>
                                    </div>
                                    <span class="small fw-bold text-dark" style="min-width: 44px;">{{ $percentage }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted small py-4">Belum ada siswa di kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
