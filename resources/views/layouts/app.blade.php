<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Class Task')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/blue-orbit-open-book-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --ct-bg: #f4f6fb;
            --ct-surface: #ffffff;
            --ct-border: #e2e8f0;
            --ct-text: #0f172a;
            --ct-muted: #64748b;
            --ct-primary: #4f46e5;
            --ct-primary-hover: #4338ca;
            --ct-primary-soft: #eef2ff;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--ct-bg);
            background-image:
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.06) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(14, 165, 233, 0.06) 0px, transparent 50%);
            background-attachment: fixed;
            color: var(--ct-text);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        }

        .ct-navbar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        }

        .ct-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: transparent;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            box-shadow: none;
        }

        .ct-brand-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: inherit;
        }

        .ct-nav-link {
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.86rem;
            padding: 0.45rem 0.85rem;
            color: #475569;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .ct-nav-link:hover,
        .ct-nav-link.active {
            background: #eef2ff;
            color: #4338ca;
        }

        .ct-user-pill {
            background: #f8fafc;
            border: 1px solid var(--ct-border);
            border-radius: 999px;
            padding: 0.3rem 0.85rem 0.3rem 0.35rem;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .ct-user-pill:hover,
        .ct-user-pill.active {
            background: #eef2ff;
            border-color: #c7d2fe;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.12);
        }

        .ct-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #818cf8);
            color: #fff;
            font-weight: 700;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ct-logout-btn {
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.45rem 0.9rem;
            border: 1px solid #fecdd3;
            background: #fff1f2;
            color: #be123c;
            transition: all 0.2s ease;
        }

        .ct-logout-btn:hover {
            background: #ffe4e6;
            border-color: #fda4af;
            color: #9f1239;
            transform: translateY(-1px);
        }

        .ct-alert {
            border: 1px solid transparent;
            border-radius: 14px;
            padding: 0.85rem 1.1rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .ct-alert-success {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }

        .ct-alert-danger {
            background: #fff1f2;
            border-color: #fecdd3;
            color: #9f1239;
        }

        /* Shared Dashboard & Classroom Design System */
        .ct-hero {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 48%, #4f46e5 100%);
            color: #ffffff;
            padding: 2rem 2.25rem;
            box-shadow: 0 20px 40px -18px rgba(49, 46, 129, 0.55);
        }

        .ct-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 88% 18%, rgba(56, 189, 248, 0.28) 0%, transparent 40%),
                radial-gradient(circle at 12% 88%, rgba(167, 139, 250, 0.22) 0%, transparent 45%);
            pointer-events: none;
        }

        .ct-hero-grid {
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 28px 28px;
            mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.6), transparent 75%);
            -webkit-mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.6), transparent 75%);
            pointer-events: none;
        }

        .ct-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            color: #e0e7ff;
        }

        .ct-hero-cta {
            background: #ffffff;
            color: #312e81;
            border: none;
            border-radius: 12px;
            padding: 0.7rem 1.25rem;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 10px 24px -8px rgba(15, 23, 42, 0.4);
            transition: all 0.2s ease;
        }

        .ct-hero-cta:hover {
            background: #eef2ff;
            color: #1e1b4b;
            transform: translateY(-2px);
        }

        .ct-stat-card {
            background: var(--ct-surface);
            border: 1px solid var(--ct-border);
            border-radius: 18px;
            padding: 1.35rem;
            height: 100%;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .ct-stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px -12px rgba(15, 23, 42, 0.1);
            border-color: #cbd5e1;
        }

        .ct-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .ct-stat-value {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
            color: var(--ct-text);
        }

        .ct-panel {
            background: var(--ct-surface);
            border: 1px solid var(--ct-border);
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.035);
        }

        .ct-input-modern {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            padding: 0.72rem 1rem;
            font-size: 0.95rem;
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }

        .ct-input-modern:focus {
            background-color: #ffffff;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.14);
        }

        .ct-btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            border: none;
            color: #ffffff;
            font-weight: 600;
            border-radius: 12px;
            padding: 0.72rem 1.25rem;
            box-shadow: 0 8px 18px -6px rgba(79, 70, 229, 0.5);
            transition: all 0.2s ease;
        }

        .ct-btn-primary:hover {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 12px 22px -6px rgba(79, 70, 229, 0.58);
        }

        .ct-summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.7rem 0.85rem;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #eef2f7;
        }

        .ct-search-wrap {
            position: relative;
            min-width: 240px;
        }

        .ct-search-wrap .bi-search {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }

        .ct-search-input {
            padding-left: 2.4rem;
            padding-right: 1rem;
            border-radius: 11px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            font-size: 0.875rem;
            height: 40px;
        }

        .ct-search-input:focus {
            background: #ffffff;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
        }

        .ct-view-switch {
            background: #f1f5f9;
            padding: 3px;
            border-radius: 11px;
            display: inline-flex;
            gap: 2px;
        }

        .ct-view-btn {
            border: none;
            background: transparent;
            color: #64748b;
            border-radius: 8px;
            padding: 0.4rem 0.7rem;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .ct-view-btn.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
        }

        .ct-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1rem;
        }

        .ct-table tbody td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .ct-table tbody tr {
            transition: background-color 0.15s ease;
        }

        .ct-table tbody tr:hover {
            background-color: #f8faff;
        }

        .ct-table tbody tr:last-child td {
            border-bottom: none;
        }

        .ct-monogram {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .ct-code-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: #0f172a;
            color: #f8fafc;
            border-radius: 10px;
            padding: 0.35rem 0.6rem 0.35rem 0.75rem;
            font-size: 0.85rem;
            letter-spacing: 0.08em;
        }

        .ct-copy-btn {
            border: none;
            background: rgba(255, 255, 255, 0.14);
            color: #e2e8f0;
            border-radius: 6px;
            padding: 0.2rem 0.45rem;
            font-size: 0.75rem;
            line-height: 1;
            transition: all 0.15s ease;
            cursor: pointer;
        }

        .ct-copy-btn:hover {
            background: rgba(255, 255, 255, 0.26);
            color: #ffffff;
        }

        .ct-copy-btn.copied {
            background: #10b981;
            color: #ffffff;
        }

        .ct-metric-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.7rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .ct-action-detail {
            border-radius: 10px;
            background: #eef2ff;
            color: #4338ca;
            border: 1px solid #c7d2fe;
            font-weight: 600;
            font-size: 0.82rem;
            padding: 0.4rem 0.8rem;
            transition: all 0.15s ease;
            text-decoration: none;
        }

        .ct-action-detail:hover {
            background: #4f46e5;
            color: #ffffff;
            border-color: #4f46e5;
        }

        .ct-action-warning {
            border-radius: 10px;
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
            font-weight: 600;
            font-size: 0.82rem;
            padding: 0.4rem 0.8rem;
            transition: all 0.15s ease;
        }

        .ct-action-warning:hover {
            background: #f59e0b;
            color: #ffffff;
            border-color: #f59e0b;
        }

        .ct-action-delete {
            border-radius: 10px;
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
            font-weight: 600;
            font-size: 0.82rem;
            padding: 0.4rem 0.75rem;
            transition: all 0.15s ease;
        }

        .ct-action-delete:hover {
            background: #e11d48;
            color: #ffffff;
            border-color: #e11d48;
        }

        .ct-grid-card {
            background: #ffffff;
            border: 1px solid var(--ct-border);
            border-radius: 18px;
            padding: 1.25rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .ct-grid-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px -12px rgba(15, 23, 42, 0.1);
            border-color: #c7d2fe;
        }

        .ct-empty-icon {
            width: 68px;
            height: 68px;
            border-radius: 20px;
            background: #eef2ff;
            color: #4f46e5;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.85rem;
        }

        /* Google Classroom-style Class Cards & Tabs */
        .ct-class-card {
            background: #ffffff;
            border: 1px solid var(--ct-border);
            border-radius: 20px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .ct-class-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 34px -14px rgba(15, 23, 42, 0.14);
            border-color: #c7d2fe;
        }

        .ct-class-banner {
            position: relative;
            padding: 1.25rem 1.35rem;
            color: #ffffff;
            min-height: 118px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .ct-class-banner::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 20px 20px;
            mask-image: radial-gradient(circle at top right, rgba(0, 0, 0, 0.7), transparent 70%);
            -webkit-mask-image: radial-gradient(circle at top right, rgba(0, 0, 0, 0.7), transparent 70%);
            pointer-events: none;
        }

        .ct-tab-pills {
            background: #ffffff;
            border: 1px solid var(--ct-border);
            border-radius: 14px;
            padding: 0.35rem;
            display: inline-flex;
            flex-wrap: wrap;
            gap: 0.25rem;
        }

        .ct-tab-pills .nav-link {
            border-radius: 10px;
            color: #64748b;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.55rem 1rem;
            border: none;
            transition: all 0.15s ease;
        }

        .ct-tab-pills .nav-link:hover {
            color: #0f172a;
            background: #f8fafc;
        }

        .ct-tab-pills .nav-link.active {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #ffffff;
            box-shadow: 0 6px 14px -6px rgba(79, 70, 229, 0.55);
        }

        .ct-back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: #475569;
            font-weight: 600;
            font-size: 0.88rem;
            text-decoration: none;
            padding: 0.45rem 0.85rem;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid var(--ct-border);
            transition: all 0.15s ease;
        }

        .ct-back-link:hover {
            color: #4338ca;
            border-color: #c7d2fe;
            background: #eef2ff;
        }

        @media (max-width: 575.98px) {
            .ct-hero {
                padding: 1.5rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- navbar hanya muncul kalau sudah login --}}
    @auth
        <nav class="navbar ct-navbar sticky-top py-2">
            <div class="container-xl d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route(Auth::user()->role . '.dashboard') }}"
                        class="navbar-brand d-flex align-items-center gap-2 text-decoration-none m-0">
                        <span class="ct-brand-icon">
                            <img src="{{ asset('images/blue-orbit-open-book-icon.png') }}" alt="Class Task" class="ct-brand-logo">
                        </span>
                        <div class="d-flex flex-column lh-1">
                            <span class="fw-bold fs-6 text-dark tracking-tight">Class Task</span>
                            <small class="text-muted" style="font-size: 0.72rem;">Ruang Belajar Digital</small>
                        </div>
                    </a>

                    <div class="d-flex flex-wrap align-items-center gap-1 ps-2 border-start">
                        <a href="{{ route(Auth::user()->role . '.dashboard') }}"
                            class="ct-nav-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-grid-1x2 me-1"></i>
                            {{ Auth::user()->role === 'admin' ? 'Dashboard' : 'Kelas Saya' }}
                        </a>
                        @if (Auth::user()->role === 'guru' && Auth::user()->rayon_id)
                            <a href="{{ route('guru.pembimbing.dashboard') }}"
                                class="ct-nav-link {{ request()->routeIs('guru.pembimbing.*') ? 'active' : '' }}">
                                <i class="bi bi-people me-1"></i>
                                Pembimbing
                            </a>
                        @endif
                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.rayons.index') }}"
                                class="ct-nav-link {{ request()->routeIs('admin.rayons.*') ? 'active' : '' }}">
                                <i class="bi bi-diagram-3 me-1"></i>
                                Rayon
                            </a>
                            <a href="{{ route('admin.academic-years.index') }}"
                                class="ct-nav-link {{ request()->routeIs('admin.academic-years.*') ? 'active' : '' }}">
                                <i class="bi bi-calendar3 me-1"></i>
                                Tahun Ajaran
                            </a>
                        @endif
                        <!-- <a href="{{ route('profile.show') }}"
                            class="ct-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <i class="bi bi-person-circle me-1"></i>
                            Profil
                        </a> -->
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    <a href="{{ route('profile.show') }}"
                        class="ct-user-pill {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                        title="Lihat & ubah profil">
                        <span class="ct-avatar">
                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <div class="d-flex align-items-center gap-2 lh-1">
                            @if (Auth::user()->role == 'admin')
                                <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary fw-semibold"
                                    style="font-size: 0.7rem;">Admin</span>
                                <span class="small fw-semibold text-dark d-none d-sm-inline">
                                    {{ Auth::user()->school->name ?? 'Sekolah' }}
                                </span>
                            @elseif (Auth::user()->role == 'guru')
                                <span class="badge rounded-pill text-bg-success bg-opacity-10 text-success fw-semibold"
                                    style="font-size: 0.7rem;">Guru</span>
                                <span class="small fw-semibold text-dark d-none d-sm-inline">
                                    {{ Auth::user()->name }}
                                </span>
                            @else
                                <span class="badge rounded-pill text-bg-info bg-opacity-10 text-info fw-semibold"
                                    style="font-size: 0.7rem;">{{ Auth::user()->classroom->name ?? 'Belum ada rombel' }}</span>
                                <span class="small fw-semibold text-dark d-none d-sm-inline">
                                    {{ Auth::user()->name }}
                                </span>
                            @endif
                        </div>
                        <i class="bi bi-chevron-right text-muted d-none d-sm-inline" style="font-size: 0.7rem;"></i>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn ct-logout-btn d-inline-flex align-items-center gap-1">
                            <i class="bi bi-box-arrow-right"></i>
                            <span class="d-none d-sm-inline">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    <div class="container-xl py-4">
        {{-- pesan notifikasi dari ->with('success', ...) / ->with('error', ...) --}}
        @if (session('success'))
            <div class="alert ct-alert ct-alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4"
                role="alert">
                <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                <div class="fw-medium small">{{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert ct-alert ct-alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4"
                role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                <div class="fw-medium small">{{ session('error') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyJoinCode(code, button) {
            const markCopied = () => {
                const icon = button.querySelector('i');
                button.classList.add('copied');
                if (icon) {
                    icon.className = 'bi bi-check-lg';
                }
                setTimeout(() => {
                    button.classList.remove('copied');
                    if (icon) {
                        icon.className = 'bi bi-copy';
                    }
                }, 1500);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).then(markCopied).catch(() => fallbackCopy(code, markCopied));
            } else {
                fallbackCopy(code, markCopied);
            }
        }

        function fallbackCopy(text, onSuccess) {
            const temp = document.createElement('textarea');
            temp.value = text;
            temp.style.position = 'fixed';
            temp.style.opacity = '0';
            document.body.appendChild(temp);
            temp.select();
            try {
                document.execCommand('copy');
                onSuccess();
            } finally {
                document.body.removeChild(temp);
            }
        }
    </script>
    @stack('scripts')
</body>

</html>
