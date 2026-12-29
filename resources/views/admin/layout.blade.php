<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin Panel') — {{ $store['name'] ?? 'Medical Store' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,600;6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-canvas: #F7F9F8;
      --bg-surface: #FFFFFF;
      --brand-deep: #0B4F3E;
      --brand-mid: #146B55;
      --brand-soft: #E6F1ED;
      --ink-primary: #13201C;
      --ink-muted: #4E625B;
      --line-hair: #D2DDD8;
      --status-out: #A62C1E;
      --status-out-bg: #FBEEEC;
      --font-serif: "Newsreader", Georgia, serif;
      --font-sans: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
      --radius-sm: 6px;
      --radius-md: 12px;
    }

    *, *::before, *::after { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: var(--font-sans);
      background: var(--bg-canvas);
      color: var(--ink-primary);
      line-height: 1.55;
    }

    a { color: var(--brand-deep); }

    .topbar {
      background: var(--brand-deep);
      color: #FFFFFF;
      border-bottom: 1px solid rgba(255, 255, 255, 0.14);
    }

    .topbar-inner {
      max-width: 1180px;
      margin: 0 auto;
      padding: 0 24px;
      min-height: 62px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }

    .topbar-brand {
      color: #FFFFFF;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: var(--font-serif);
      font-size: 1.2rem;
      font-weight: 700;
    }

    .topbar-nav {
      display: flex;
      align-items: center;
      gap: 6px;
      flex-wrap: wrap;
    }

    .topbar-nav a,
    .topbar-nav button {
      color: #DCECE5;
      text-decoration: none;
      font: inherit;
      font-size: 0.9rem;
      font-weight: 500;
      padding: 7px 12px;
      border-radius: var(--radius-sm);
      background: transparent;
      border: 0;
      cursor: pointer;
    }

    .topbar-nav a:hover,
    .topbar-nav button:hover,
    .topbar-nav a.active {
      background: rgba(255, 255, 255, 0.14);
      color: #FFFFFF;
    }

    .wrap {
      max-width: 1180px;
      margin: 0 auto;
      padding: 28px 24px 64px;
    }

    .page-head {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 16px;
      flex-wrap: wrap;
      margin-bottom: 24px;
    }

    .page-head h1 {
      font-family: var(--font-serif);
      font-size: 1.95rem;
      margin: 0 0 4px;
      line-height: 1.15;
    }

    .page-head p {
      margin: 0;
      color: var(--ink-muted);
      font-size: 0.94rem;
    }

    .card {
      background: var(--bg-surface);
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-md);
      padding: 22px;
      margin-bottom: 20px;
    }

    .card h2 {
      font-family: var(--font-serif);
      font-size: 1.35rem;
      margin: 0 0 10px;
    }

    .alert {
      padding: 12px 16px;
      border-radius: var(--radius-sm);
      margin-bottom: 18px;
      font-size: 0.92rem;
      border: 1px solid transparent;
    }

    .alert-ok {
      background: var(--brand-soft);
      border-color: #B4D3C6;
      color: var(--ink-primary);
    }

    .alert-err {
      background: var(--status-out-bg);
      border-color: #E7BBB5;
      color: var(--status-out);
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 16px;
      margin-bottom: 20px;
    }

    .stat {
      background: var(--bg-surface);
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-md);
      padding: 18px 20px;
    }

    .stat strong {
      display: block;
      font-size: 1.65rem;
      font-weight: 700;
      font-variant-numeric: tabular-nums;
      color: var(--brand-deep);
    }

    .stat span {
      font-size: 0.86rem;
      color: var(--ink-muted);
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 9px 16px;
      border-radius: var(--radius-sm);
      border: 1px solid transparent;
      font: inherit;
      font-size: 0.89rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
    }

    .btn-primary {
      background: var(--brand-deep);
      color: #FFFFFF;
    }

    .btn-primary:hover { background: var(--brand-mid); }

    .btn-secondary {
      background: var(--bg-surface);
      color: var(--brand-deep);
      border-color: var(--line-hair);
    }

    .btn-secondary:hover { background: var(--brand-soft); border-color: var(--brand-deep); }

    .btn-danger {
      background: var(--status-out-bg);
      color: var(--status-out);
      border-color: #E7BBB5;
    }

    .btn-danger:hover { background: #F7DCD8; }

    .btn-sm { padding: 6px 11px; font-size: 0.82rem; }

    .grid-2 {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
    }

    .grid-3 {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .field label {
      font-size: 0.84rem;
      font-weight: 600;
      color: var(--ink-primary);
    }

    .field input,
    .field select,
    .field textarea {
      width: 100%;
      padding: 9px 12px;
      border: 1px solid var(--line-hair);
      border-radius: var(--radius-sm);
      font: inherit;
      font-size: 0.92rem;
      background: var(--bg-canvas);
      color: var(--ink-primary);
    }

    .field textarea { min-height: 78px; resize: vertical; }

    .checkbox-inline {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.9rem;
      font-weight: 500;
      cursor: pointer;
    }

    .checkbox-inline input { width: 16px; height: 16px; accent-color: var(--brand-deep); margin: 0; }

    .table-scroll { overflow-x: auto; }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.9rem;
      text-align: left;
    }

    th {
      background: var(--brand-soft);
      padding: 11px 12px;
      border-bottom: 1px solid var(--line-hair);
      white-space: nowrap;
      font-weight: 600;
    }

    td {
      padding: 11px 12px;
      border-bottom: 1px solid #E5ECE9;
      vertical-align: middle;
    }

    tr:last-child td { border-bottom: 0; }

    .pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 0.78rem;
      font-weight: 600;
      white-space: nowrap;
    }

    .pill-in { background: var(--brand-soft); color: var(--brand-deep); }
    .pill-out { background: var(--status-out-bg); color: var(--status-out); }

    .actions-row {
      display: flex;
      gap: 6px;
      flex-wrap: wrap;
      align-items: center;
    }

    @media (max-width: 860px) {
      .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .grid-2, .grid-3 { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a class="topbar-brand" href="{{ route('admin.dashboard') }}">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        <span>{{ $store['name'] ?? 'Medical Store' }} — Admin</span>
      </a>

      <nav class="topbar-nav" aria-label="Admin navigation">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.medicines') }}" class="{{ request()->routeIs('admin.medicines') ? 'active' : '' }}">Medicines &amp; CSV</a>
        <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">Store &amp; License</a>
        <a href="{{ url('/') }}" target="_blank" rel="noopener">View Website</a>
        <form method="POST" action="{{ route('admin.logout') }}" style="margin:0;">
          @csrf
          <button type="submit">Sign out</button>
        </form>
      </nav>
    </div>
  </header>

  <main class="wrap">
    @if(session('status'))
      <div class="alert alert-ok" role="status">{{ session('status') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-err" role="alert">
        <ul style="margin:0;padding-left:18px;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>
</body>
</html>
