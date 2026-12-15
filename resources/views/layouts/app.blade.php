<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Training Institute Management System')</title>

    <style>
        :root {
            --bg: #f1f5f9;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --danger: #dc2626;
            --danger-dark: #b91c1c;
            --success-bg: #ecfdf5;
            --success-border: #a7f3d0;
            --success-text: #065f46;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --radius: 14px;
            --shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--bg);
            color: var(--text);
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.55;
        }

        a {
            color: var(--primary);
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 10;
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(8px);
        }

        .header-inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--text);
            font-weight: 700;
            text-decoration: none;
            letter-spacing: -0.01em;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.03em;
        }

        .site-nav {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .site-nav a {
            padding: 8px 14px;
            border-radius: 8px;
            color: var(--muted);
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
        }

        .site-nav a:hover,
        .site-nav a.active {
            background: #eff6ff;
            color: var(--primary);
        }

        .nav-form {
            margin: 0;
        }

        .nav-button {
            padding: 8px 14px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: var(--muted);
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
        }

        .nav-button:hover {
            background: #fef2f2;
            color: #b91c1c;
        }

        .page {
            flex: 1;
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 36px 24px 56px;
        }

        .page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
        }

        .page-head h1 {
            margin: 0 0 4px;
            font-size: clamp(1.55rem, 2.4vw, 2rem);
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .muted {
            margin: 0;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 24px;
        }

        .card + .card {
            margin-top: 20px;
        }

        .alert {
            margin-bottom: 20px;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 0.95rem;
        }

        .alert-success {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }

        .alert-danger {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: #991b1b;
        }

        .alert ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .alert li + li {
            margin-top: 4px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 880px;
            border-collapse: collapse;
        }

        thead th {
            padding: 12px 14px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            color: var(--muted);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        tbody td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
            font-size: 0.94rem;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .id-badge {
            display: inline-block;
            min-width: 34px;
            padding: 3px 8px;
            border-radius: 999px;
            background: #eff6ff;
            color: var(--primary);
            font-size: 0.8rem;
            font-weight: 700;
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-easy,
        .badge-active {
            background: #ecfdf5;
            color: #047857;
        }

        .badge-medium {
            background: #fffbeb;
            color: #b45309;
        }

        .badge-hard {
            background: #fef2f2;
            color: #b91c1c;
        }

        .badge-inactive {
            background: #f1f5f9;
            color: #64748b;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: transparent;
            color: inherit;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 600;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: #ffffff;
            border-color: var(--border);
            color: #334155;
        }

        .btn-secondary:hover {
            background: #f8fafc;
        }

        .btn-danger {
            background: var(--danger);
            color: #ffffff;
        }

        .btn-danger:hover {
            background: var(--danger-dark);
        }

        .btn-sm {
            padding: 6px 11px;
            font-size: 0.82rem;
            border-radius: 7px;
        }

        .btn-link {
            padding: 6px 8px;
            border-radius: 7px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .btn-link-view {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .btn-link-edit {
            background: #f0fdf4;
            color: #15803d;
        }

        .btn-link-delete {
            background: #fef2f2;
            color: #b91c1c;
        }

        .btn-link:hover {
            filter: brightness(0.96);
        }

        .btn:disabled {
            opacity: 0.55;
            cursor: not-allowed;
            filter: none;
        }

        .empty-state {
            padding: 52px 24px;
            text-align: center;
        }

        .empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 62px;
            height: 62px;
            margin-bottom: 14px;
            border-radius: 50%;
            background: #eff6ff;
            color: var(--primary);
            font-size: 1.6rem;
            font-weight: 700;
        }

        .empty-state h2 {
            margin: 0 0 6px;
            font-size: 1.15rem;
        }

        .empty-state p {
            margin: 0 0 18px;
            color: var(--muted);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 20px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field-full {
            grid-column: 1 / -1;
        }

        .field label {
            font-size: 0.88rem;
            font-weight: 700;
            color: #334155;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            color: var(--text);
            font-family: inherit;
            font-size: 0.95rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .field textarea {
            min-height: 110px;
            resize: vertical;
        }

        .field .hint {
            color: var(--muted);
            font-size: 0.8rem;
        }

        .field.has-error input,
        .field.has-error select,
        .field.has-error textarea {
            border-color: #f87171;
        }

        .checkbox-control {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            padding: 10px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
        }

        .checkbox-control input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin: 0;
            accent-color: var(--primary);
        }

        .checkbox-control label {
            margin: 0;
            font-size: 0.92rem;
            font-weight: 600;
            color: #334155;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 24px;
            margin: 0;
        }

        .detail-item {
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #f8fafc;
        }

        .detail-item.full {
            grid-column: 1 / -1;
        }

        .detail-label {
            display: block;
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .detail-value {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .detail-value a {
            text-decoration: none;
        }

        .actions-footer {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
        }

        .site-footer {
            padding: 18px 24px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 0.82rem;
            text-align: center;
        }

        @media (max-width: 720px) {
            .header-inner {
                flex-direction: column;
                align-items: flex-start;
                padding: 12px 18px;
            }

            .page {
                padding: 26px 16px 44px;
            }

            .page-head {
                flex-direction: column;
            }

            .page-head .btn {
                width: 100%;
            }

            .card {
                padding: 18px;
            }

            .form-grid,
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .field-full,
            .detail-item.full {
                grid-column: auto;
            }

            .form-actions .btn,
            .actions-footer .btn {
                flex: 1;
            }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-mark">TI</span>
                <span>Training Institute</span>
            </a>

            <x-navbar />
        </div>
    </header>

    <main class="page">
        @if (session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        Training Institute Management System &middot; {{ date('Y') }}
    </footer>
</body>
</html>
