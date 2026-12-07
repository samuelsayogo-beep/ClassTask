@extends('layouts.app')

@section('title', 'Dashboard Wali Kelas - Class Task')

@section('content')
    <div class="ct-hero mb-4">
        <div class="ct-hero-grid"></div>
        <div class="position-relative d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="ct-hero-badge mb-3"><i class="bi bi-shield-check"></i>Wali Kelas</span>
                <h1 class="h3 fw-bold mb-2">Progres Siswa</h1>
                <p class="mb-0 text-white text-opacity-75">{{ $classroom->name }} &bull; progres tugas semua mata pelajaran, tidak permapel</p>
            </div>
            <a href="{{ route('guru.wali.export') }}" class="btn ct-hero-cta d-inline-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-excel"></i><span>Export Excel</span>
            </a>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('guru.dashboard') }}" class="btn ct-action-detail">Dashboard Guru Mapel</a>
        <a href="{{ route('guru.wali.dashboard') }}" class="btn ct-action-warning">Dashboard Wali Kelas</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="ct-stat-card"><div class="text-muted small">Siswa</div><div class="ct-stat-value">{{ $students->count() }}</div></div></div>
        <div class="col-md-4"><div class="ct-stat-card"><div class="text-muted small">Mata pelajaran</div><div class="ct-stat-value">{{ $subjects->count() }}</div></div></div>
        <div class="col-md-4"><div class="ct-stat-card"><div class="text-muted small">Total tugas</div><div class="ct-stat-value">{{ $totalAssignments }}</div></div></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-4">
            <div class="ct-panel p-4 h-100">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-1">Pengumpulan Tugas</h5>
                        <div class="small text-muted">Persentase total tugas selesai vs belum selesai</div>
                    </div>
                    <span class="ct-metric-pill" style="background: #eef2ff; color: #4338ca;">
                        {{ $chartData['submission']['summary']['completedPercentage'] }}%
                    </span>
                </div>
                <div class="ct-chart-wrap ct-chart-wrap-sm">
                    <canvas id="submissionChart" aria-label="Grafik persentase pengumpulan tugas"></canvas>
                </div>
                <div class="small text-muted mt-3 text-center">
                    {{ $chartData['submission']['summary']['submitted'] }}/{{ $chartData['submission']['summary']['total'] }} tugas dikumpulkan
                    &bull; {{ $chartData['submission']['summary']['pending'] }} belum dikumpulkan
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="ct-panel p-4 h-100">
                <div class="mb-3">
                    <h5 class="fw-bold mb-1">Progres per Siswa</h5>
                    <div class="small text-muted">Persentase tugas yang dikumpulkan tiap siswa dari semua mapel</div>
                </div>
                <div class="ct-chart-wrap">
                    <canvas id="studentProgressChart" aria-label="Grafik persentase progres per siswa"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="ct-panel p-4 mb-4">
        <div class="mb-3">
            <h5 class="fw-bold mb-1">Progres per Mata Pelajaran</h5>
            <div class="small text-muted">Persentase pengumpulan tugas per mapel dari seluruh siswa</div>
        </div>
        <div class="ct-chart-wrap">
            <canvas id="subjectProgressChart" aria-label="Grafik persentase progres per mata pelajaran"></canvas>
        </div>
    </div>

    <div class="ct-panel overflow-hidden mb-4">
        <div class="p-4"><h5 class="fw-bold mb-1">Rekap Siswa</h5><div class="small text-muted">Progres tugas siswa di seluruh mapel</div></div>
        <div class="table-responsive">
            <table class="table ct-table mb-0">
                <thead><tr><th class="ps-4">No</th><th>No Absen</th><th>Nama</th><th>Dikerjakan</th><th>Total Tugas</th><th style="min-width:180px;">Persentase</th><th>Sudah Dinilai</th></tr></thead>
                <tbody>
                    @forelse ($studentProgress as $index => $progress)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $index + 1 }}</td>
                            <td>{{ $progress['student']->no_absen ?: '-' }}</td>
                            <td class="fw-bold">{{ $progress['student']->name }}</td>
                            <td>{{ $progress['submitted'] }}</td>
                            <td>{{ $totalAssignments }}</td>
                            <td><div class="d-flex align-items-center gap-2"><div class="progress flex-grow-1" style="height:10px;"><div class="progress-bar bg-primary" style="width:{{ $progress['percentage'] }}%;"></div></div><span class="small fw-bold">{{ $progress['percentage'] }}%</span></div></td>
                            <td>{{ $progress['graded'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted small py-4">Belum ada siswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .ct-chart-wrap {
            position: relative;
            width: 100%;
            min-height: 320px;
        }

        .ct-chart-wrap-sm {
            min-height: 260px;
        }

        .ct-chart-wrap canvas {
            width: 100% !important;
            height: 100% !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (! window.Chart) {
                return;
            }

            const chartFont = 'Plus Jakarta Sans, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
            const primaryColor = '#4f46e5';
            const primaryHover = '#4338ca';
            const primarySoft = 'rgba(79, 70, 229, 0.72)';
            const secondaryColor = '#0ea5e9';
            const borderColor = '#e2e8f0';
            const gridColor = '#f1f5f9';
            const mutedColor = '#64748b';

            const submissionChartData = @json($chartData['submission']);
            const studentProgressChartData = @json($chartData['studentProgress']);
            const subjectProgressChartData = @json($chartData['subjectProgress']);

            const percentageTick = function (value) {
                return value + '%';
            };

            const submissionCanvas = document.getElementById('submissionChart');
            if (submissionCanvas) {
                new Chart(submissionCanvas.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: submissionChartData.labels,
                        datasets: [{
                            data: submissionChartData.data,
                            backgroundColor: [primaryColor, '#cbd5e1'],
                            borderColor: '#ffffff',
                            borderWidth: 3,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: mutedColor,
                                    font: { family: chartFont, weight: '600' },
                                    padding: 14,
                                    usePointStyle: true
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        const label = context.label || '';
                                        const value = context.parsed ?? 0;
                                        const detail = submissionChartData.details[0] || {};

                                        return [
                                            label + ': ' + value + '%',
                                            'Detail tugas: ' + (detail.submitted ?? 0) + '/' + (detail.total ?? 0) + ' tugas dikumpulkan',
                                            'Belum dikumpulkan: ' + (detail.pending ?? 0) + ' tugas',
                                            'Sudah dinilai: ' + (detail.graded ?? 0) + ' tugas'
                                        ];
                                    }
                                }
                            }
                        }
                    }
                });
            }

            const studentCanvas = document.getElementById('studentProgressChart');
            if (studentCanvas) {
                new Chart(studentCanvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: studentProgressChartData.labels,
                        datasets: [{
                            label: 'Persentase pengumpulan',
                            data: studentProgressChartData.data,
                            backgroundColor: primarySoft,
                            borderColor: primaryColor,
                            hoverBackgroundColor: primaryHover,
                            hoverBorderColor: primaryHover,
                            borderWidth: 1,
                            borderRadius: 8,
                            borderSkipped: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                min: 0,
                                max: 100,
                                ticks: { color: mutedColor, callback: percentageTick, font: { family: chartFont } },
                                grid: { color: gridColor, drawBorder: false }
                            },
                            x: {
                                ticks: { color: mutedColor, font: { family: chartFont }, maxRotation: 45, minRotation: 0 },
                                grid: { display: false, drawBorder: false }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        const percentage = context.parsed?.y ?? context.parsed ?? 0;
                                        const detail = studentProgressChartData.details[context.dataIndex] || {};

                                        return [
                                            context.dataset.label + ': ' + percentage + '%',
                                            'Detail tugas: ' + (detail.submitted ?? 0) + '/' + (detail.total ?? 0) + ' tugas dikumpulkan',
                                            'Belum dikumpulkan: ' + (detail.pending ?? 0) + ' tugas',
                                            'Sudah dinilai: ' + (detail.graded ?? 0) + ' tugas'
                                        ];
                                    }
                                }
                            }
                        }
                    }
                });
            }

            const subjectCanvas = document.getElementById('subjectProgressChart');
            if (subjectCanvas) {
                new Chart(subjectCanvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: subjectProgressChartData.labels,
                        datasets: [{
                            label: 'Persentase pengumpulan',
                            data: subjectProgressChartData.data,
                            backgroundColor: 'rgba(14, 165, 233, 0.72)',
                            borderColor: secondaryColor,
                            hoverBackgroundColor: '#0284c7',
                            hoverBorderColor: '#0284c7',
                            borderWidth: 1,
                            borderRadius: 8,
                            borderSkipped: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                min: 0,
                                max: 100,
                                ticks: { color: mutedColor, callback: percentageTick, font: { family: chartFont } },
                                grid: { color: gridColor, drawBorder: false }
                            },
                            x: {
                                ticks: { color: mutedColor, font: { family: chartFont }, maxRotation: 45, minRotation: 0 },
                                grid: { display: false, drawBorder: false }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        const percentage = context.parsed?.y ?? context.parsed ?? 0;
                                        const detail = subjectProgressChartData.details[context.dataIndex] || {};

                                        return [
                                            context.dataset.label + ': ' + percentage + '%',
                                            'Detail tugas: ' + (detail.submitted ?? 0) + '/' + (detail.total ?? 0) + ' tugas dikumpulkan',
                                            'Belum dikumpulkan: ' + (detail.pending ?? 0) + ' tugas',
                                            'Sudah dinilai: ' + (detail.graded ?? 0) + ' tugas',
                                            'Jumlah tugas mapel: ' + (detail.totalAssignments ?? 0)
                                        ];
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
