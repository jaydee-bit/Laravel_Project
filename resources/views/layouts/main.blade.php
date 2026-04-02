<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Practice — @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])
    <style>
        :root {
            --bg:      #0d0f14;
            --surface: #151820;
            --card:    #1c2030;
            --border:  #252a3a;
            --accent:  #4f6ef7;
            --green:   #22d3a5;
            --red:     #f7506e;
            --yellow:  #f7c94f;
            --text:    #e2e8f0;
            --muted:   #64748b;
            --mono:    'Space Mono', monospace;
            --sans:    'DM Sans', sans-serif;
            --radius:  10px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--sans);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ─── TOPBAR ─────────────────────────────────── */
        nav.topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            height: 58px;
            display: flex;
            align-items: center;
            gap: 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(8px);
        }
        .nav-brand {
            font-family: var(--mono);
            font-size: .82rem;
            color: var(--accent);
            text-decoration: none;
            letter-spacing: .04em;
            white-space: nowrap;
        }
        .nav-brand span { color: var(--muted); }
        .nav-divider {
            width: 1px;
            height: 20px;
            background: var(--border);
        }
        .nav-links { display: flex; gap: .2rem; flex: 1; }
        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            font-size: .85rem;
            font-weight: 500;
            padding: .38rem .85rem;
            border-radius: 7px;
            transition: all .15s;
            letter-spacing: .01em;
        }
        .nav-links a:hover  { color: var(--text); background: rgba(255,255,255,.05); }
        .nav-links a.active { color: var(--accent); background: rgba(79,110,247,.12); }

        /* ─── LAYOUT ─────────────────────────────────── */
        .main-content {
            flex: 1;
            padding: 2.5rem 2rem;
            max-width: 1080px;
            width: 100%;
            margin: 0 auto;
        }

        /* ─── PAGE HEADER ────────────────────────────── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
        }
        .page-header h1 {
            font-family: var(--mono);
            font-size: 1.25rem;
            color: var(--text);
            letter-spacing: -.01em;
        }
        .page-header h1 .slash { color: var(--muted); font-weight: 400; }
        .page-header h1 .label { color: var(--accent); }

        /* ─── CARDS ──────────────────────────────────── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .card-header {
            padding: .75rem 1.25rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-header-label {
            font-family: var(--mono);
            font-size: .72rem;
            color: var(--muted);
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .card-header-count {
            font-family: var(--mono);
            font-size: .72rem;
            color: var(--accent);
            background: rgba(79,110,247,.1);
            padding: .2rem .55rem;
            border-radius: 99px;
        }
        .card-body { padding: 1.5rem; }

        /* ─── TABLE ──────────────────────────────────── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th {
            padding: .7rem 1.2rem;
            text-align: left;
            font-family: var(--mono);
            font-size: .69rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .09em;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        .data-table tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .12s;
        }
        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover { background: rgba(255,255,255,.025); }
        .data-table tbody td {
            padding: .9rem 1.2rem;
            font-size: .875rem;
            vertical-align: middle;
        }
        .td-id {
            color: var(--muted);
            font-family: var(--mono);
            font-size: .72rem;
            width: 48px;
        }
        .td-name { font-weight: 600; }
        .td-muted { color: var(--muted); font-size: .82rem; }
        .td-mono  { font-family: var(--mono); font-size: .78rem; }

        /* ─── BADGES ─────────────────────────────────── */
        .badge {
            display: inline-block;
            padding: .22rem .65rem;
            border-radius: 99px;
            font-size: .69rem;
            font-family: var(--mono);
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
        }
        .badge-student { background: rgba(79,110,247,.15); color: #7c9fff; border: 1px solid rgba(79,110,247,.25); }
        .badge-faculty { background: rgba(34,211,165,.15); color: #22d3a5; border: 1px solid rgba(34,211,165,.25); }
        .badge-day     { background: rgba(247,201,79,.1);  color: var(--yellow); border: 1px solid rgba(247,201,79,.2); }

        /* ─── BUTTONS ────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .45rem 1rem;
            border-radius: 7px;
            font-size: .8rem;
            font-family: var(--sans);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all .15s;
            white-space: nowrap;
            line-height: 1;
        }
        .btn:focus { outline: 2px solid var(--accent); outline-offset: 2px; }
        .btn-primary   { background: var(--accent); color: #fff; border-color: var(--accent); }
        .btn-primary:hover { background: #3d5ce5; border-color: #3d5ce5; }
        .btn-warning   { background: rgba(247,201,79,.12); color: var(--yellow); border-color: rgba(247,201,79,.3); }
        .btn-warning:hover { background: rgba(247,201,79,.22); }
        .btn-danger    { background: rgba(247,80,110,.12);  color: var(--red);    border-color: rgba(247,80,110,.3); }
        .btn-danger:hover  { background: rgba(247,80,110,.22); }
        .btn-secondary { background: transparent; color: var(--muted); border-color: var(--border); }
        .btn-secondary:hover { color: var(--text); border-color: var(--muted); }
        .btn-ghost     { background: transparent; color: var(--muted); border-color: transparent; padding-left: .5rem; padding-right: .5rem; }
        .btn-ghost:hover { color: var(--text); background: rgba(255,255,255,.05); }
        .btn-sm { padding: .28rem .65rem; font-size: .75rem; border-radius: 6px; }

        .actions { display: flex; gap: .4rem; align-items: center; }

        /* ─── FORMS ──────────────────────────────────── */
        .form-grid { display: grid; gap: 1.2rem; }
        .form-row-2 { grid-template-columns: 1fr 1fr; }

        .form-field label {
            display: block;
            font-size: .72rem;
            font-family: var(--mono);
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: .4rem;
        }
        .form-control,
        .form-select {
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: .62rem .9rem;
            color: var(--text);
            font-family: var(--sans);
            font-size: .875rem;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
            appearance: none;
            -webkit-appearance: none;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,110,247,.15);
        }
        .form-control::placeholder { color: var(--muted); }

        .select-wrap { position: relative; }
        .select-wrap::after {
            content: '▾';
            position: absolute;
            right: .9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            pointer-events: none;
            font-size: .8rem;
        }

        .form-actions {
            display: flex;
            gap: .75rem;
            justify-content: flex-end;
            padding-top: .25rem;
        }

        /* ─── ALERTS ─────────────────────────────────── */
        .alert {
            padding: .9rem 1.2rem;
            border-radius: 8px;
            font-size: .85rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: .75rem;
        }
        .alert-icon { font-size: 1rem; flex-shrink: 0; margin-top: .05rem; }
        .alert-danger {
            background: rgba(247,80,110,.08);
            border: 1px solid rgba(247,80,110,.25);
            color: #f7506e;
        }
        .alert ul { margin: .4rem 0 0 1.1rem; }
        .alert li { margin-top: .2rem; }

        /* ─── EMPTY STATE ────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 3.5rem 1rem;
            color: var(--muted);
        }
        .empty-state .empty-icon {
            font-size: 2rem;
            margin-bottom: .75rem;
            opacity: .4;
        }
        .empty-state p { font-size: .875rem; }
        .empty-state a { color: var(--accent); text-decoration: none; }
        .empty-state a:hover { text-decoration: underline; }

        /* ─── CONFIRM / DELETE ───────────────────────── */
        .confirm-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            max-width: 460px;
            overflow: hidden;
        }
        .confirm-card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid rgba(247,80,110,.25);
            background: rgba(247,80,110,.06);
            font-family: var(--mono);
            font-size: .78rem;
            color: var(--red);
            letter-spacing: .05em;
            text-transform: uppercase;
        }
        .confirm-card-body { padding: 1.5rem; }
        .user-info-block {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1rem 1.1rem;
            margin-bottom: 1.25rem;
            display: grid;
            gap: .6rem;
        }
        .user-info-row { display: flex; gap: .75rem; align-items: baseline; }
        .user-info-key {
            font-family: var(--mono);
            font-size: .68rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .07em;
            min-width: 52px;
        }
        .user-info-val { font-size: .875rem; }
        .confirm-warning {
            font-size: .82rem;
            color: var(--muted);
            margin-bottom: 1.25rem;
            line-height: 1.5;
        }

        /* ─── SCROLLBAR ──────────────────────────────── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--muted); }
    </style>
</head>
<body>
    @include('includes.nav')

    <main class="main-content">

        @if($errors->any())
            <div class="alert alert-danger">
                <span class="alert-icon">⚠</span>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')

    </main>
</body>
</html>
