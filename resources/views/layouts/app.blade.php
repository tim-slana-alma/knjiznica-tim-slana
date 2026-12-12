<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Knjižnica') | Knjižnica</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css">
    <style>
        :root {
            --font: system-ui, -apple-system, 'Segoe UI', sans-serif;
            --canvas: #f3f6fb; --surface: #fff; --ink: #17243a;
            --muted: #52637a; --line: #dce4ef; --accent: #2457b5;
            --accent-hover: #19438f; --soft: #eaf0fb;
            --good: #17613e; --good-bg: #e5f5ec;
            --bad: #a52c3b; --bad-bg: #fcebef;
            --shadow: 0 4px 18px #17243a09;
            --pico-font-family: var(--font); --pico-font-size: 95%;
            --pico-border-radius: .6rem;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --canvas: #111827; --surface: #1b2535; --ink: #e8eef8;
                --muted: #aab9cf; --line: #35435a; --accent: #91b6ff;
                --accent-hover: #b6ceff; --soft: #263b58;
                --good: #a0e5bd; --good-bg: #203d32;
                --bad: #ffb6bf; --bad-bg: #482b38;
                --shadow: 0 4px 18px #0002;
            }
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { min-height: 100vh; display: flex; flex-direction: column; background: var(--canvas); color: var(--ink); }
        h1, h2, h3 { color: var(--ink); letter-spacing: -.025em; }
        h1 { font-size: clamp(1.7rem, 3vw, 2.45rem); margin: 0 0 .35rem; }
        h2 { font-size: 1.3rem; }
        a { color: var(--accent); }
        a:hover { color: var(--accent-hover); }
        :focus-visible { outline: 3px solid var(--accent); outline-offset: 3px; }
        .shell { width: min(1180px, calc(100% - 2rem)); margin-inline: auto; }
        .topbar { background: #14243b; color: #fff; padding: 1rem 0; }
        .topbar .shell, .brand, .nav-links { display: flex; align-items: center; gap: .75rem; }
        .topbar .shell { justify-content: space-between; flex-wrap: wrap; }
        .brand { color: #fff; text-decoration: none; }
        .brand:hover { color: #fff; }
        .brand-mark { display: grid; place-items: center; width: 42px; height: 42px; border-radius: 12px; background: #315eb0; }
        .brand-mark svg { width: 24px; height: 24px; }
        .brand strong { display: block; color: #fff; font-size: 1.15rem; line-height: 1.15; }
        .brand small { display: block; color: #c3d2e8; font-size: .73rem; }
        .nav-links { gap: .3rem; margin: 0; padding: 0; }
        .nav-links a { color: #d5e0f0; text-decoration: none; padding: .5rem .85rem; border-radius: .5rem; font-weight: 600; }
        .nav-links a:hover, .nav-links a.active { background: #304968; color: #fff; }
        .main { flex: 1; padding-block: 2rem 3rem; }
        .page-head { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap; }
        .eyebrow { color: var(--accent); font-size: .72rem; text-transform: uppercase; letter-spacing: .12em; font-weight: 750; margin-bottom: .35rem; }
        .muted, .page-head p, .hint { color: var(--muted); }
        .page-head p, .hint { margin: 0; }
        .panel, .stat { background: var(--surface); border: 1px solid var(--line); border-radius: .85rem; box-shadow: var(--shadow); }
        .panel { padding: clamp(1rem, 2.5vw, 1.5rem); margin-bottom: 1.25rem; }
        .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .85rem; margin-bottom: 1.25rem; }
        .stat { padding: 1.1rem; }
        .stat small { color: var(--muted); display: block; }
        .stat strong { display: block; font-size: 1.8rem; color: var(--ink); line-height: 1.5; }
        .button, .actions button { display: inline-flex; align-items: center; justify-content: center; gap: .35rem; min-height: 42px; width: auto; padding: .55rem .95rem; font-weight: 650; text-decoration: none; border: 1px solid transparent; border-radius: .55rem; margin: 0; cursor: pointer; }
        .button.primary, .actions button.primary { background: #2457b5; border-color: #2457b5; color: #fff; }
        .button.primary:hover, .actions button.primary:hover { background: #19438f; border-color: #19438f; color: #fff; }
        .button.secondary { background: var(--surface); border-color: var(--line); color: var(--ink); }
        .button.secondary:hover { background: var(--soft); color: var(--ink); }
        .actions { display: flex; align-items: center; gap: .65rem; flex-wrap: wrap; }
        .actions form, .actions button { margin: 0; }
        .actions .danger { background: #a52c3b; border-color: #a52c3b; color: #fff; }
        .actions .danger:hover { background: #84212e; }
        .toolbar { display: flex; align-items: center; gap: .65rem; flex-wrap: wrap; margin-bottom: 1.15rem; }
        .toolbar input { flex: 1; min-width: 12rem; margin: 0; }
        .toolbar .button { flex-shrink: 0; }
        .table-container { overflow-x: auto; }
        table { margin: 0; font-size: .89rem; }
        table th, table td { padding: .85rem .65rem; vertical-align: middle; background: transparent; color: var(--ink); border-bottom: 1px solid var(--line); }
        table th { color: var(--muted); font-size: .73rem; letter-spacing: .045em; text-transform: uppercase; white-space: nowrap; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: var(--soft); }
        .record-title { font-weight: 700; text-decoration: none; }
        .record-subtitle { display: block; color: var(--muted); font-size: .8rem; }
        .pill { display: inline-flex; align-items: center; gap: .3rem; padding: .25rem .55rem; border-radius: 99px; font-size: .75rem; font-weight: 650; white-space: nowrap; }
        .pill::before { content: ''; width: .43rem; height: .43rem; border-radius: 50%; background: currentColor; }
        .pill.good { color: var(--good); background: var(--good-bg); }
        .pill.bad { color: var(--bad); background: var(--bad-bg); }
        .empty { text-align: center; padding: 2.5rem 1rem; color: var(--muted); }
        .empty strong { color: var(--ink); display: block; margin-bottom: .35rem; }
        .pagination { border-top: 1px solid var(--line); padding-top: 1rem; margin-top: 1rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: .6rem; }
        .pagination button:disabled { opacity: .48; cursor: not-allowed; }
        .form-panel { max-width: 820px; }
        .form-grid, .detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 1rem; }
        .field { min-width: 0; }
        .field.full { grid-column: 1 / -1; }
        .field label { color: var(--ink); font-weight: 600; }
        .field input:not([type=checkbox]), .field select, .field textarea { margin-bottom: 0; }
        .error { display: block; color: var(--bad); margin-top: .3rem; }
        .success, .validation { padding: .9rem 1rem; border-radius: .65rem; margin-bottom: 1.25rem; }
        .success { background: var(--good-bg); color: var(--good); border: 1px solid var(--good); }
        .validation { background: var(--bad-bg); color: var(--bad); }
        .form-panel .actions { margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--line); }
        .detail-grid { margin: 0; }
        .detail-grid div { padding: .65rem 0; border-bottom: 1px solid var(--line); min-width: 0; }
        .detail-grid dt { color: var(--muted); font-size: .8rem; }
        .detail-grid dd { color: var(--ink); font-weight: 550; margin: .25rem 0 0; overflow-wrap: anywhere; }
        .preserve-lines { white-space: pre-wrap; overflow-wrap: anywhere; }
        .book-links { padding: 0; margin: 0; list-style: none; }
        .book-links li { list-style: none; padding: .7rem 0; border-bottom: 1px solid var(--line); }
        .footer { border-top: 1px solid var(--line); color: var(--muted); padding: 1.15rem 0; font-size: .8rem; }
        .footer .shell { display: flex; justify-content: space-between; flex-wrap: wrap; gap: .5rem; }
        @media (max-width: 680px) {
            .main { padding-top: 1.25rem; }
            .stats { grid-template-columns: 1fr; gap: .55rem; }
            .stat { display: flex; align-items: center; justify-content: space-between; padding: .7rem 1rem; }
            .stat strong { font-size: 1.4rem; }
            .form-grid, .detail-grid { grid-template-columns: 1fr; }
            .toolbar input { flex-basis: 100%; min-width: 0; }
            table.responsive thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
            table.responsive, table.responsive tbody, table.responsive tr, table.responsive td { display: block; width: 100%; }
            table.responsive tr { border: 1px solid var(--line); border-radius: .65rem; padding: .55rem .75rem; margin-bottom: .75rem; }
            table.responsive td { display: flex; justify-content: space-between; gap: .75rem; text-align: right; padding: .45rem 0; border: 0; }
            table.responsive td::before { content: attr(data-label); font-size: .75rem; color: var(--muted); text-align: left; flex-shrink: 0; }
            table.responsive td[colspan] { display: block; text-align: center; }
            table.responsive td[colspan]::before { display: none; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="shell">
            <a class="brand" href="{{ route('books.index') }}">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6C9 3.8 5.5 4 2.5 5.5v13c3-1.5 6.5-1.7 9.5.5 3-2.2 6.5-2 9.5-.5v-13C18.5 4 15 3.8 12 6Z"/><path d="M12 6v13"/></svg></span>
                <span><strong>Knjižnica</strong><small>Digitalni katalog knjig</small></span>
            </a>
            <nav class="nav-links" aria-label="Glavna navigacija">
                <a href="{{ route('books.index') }}" @class(['active' => request()->routeIs('books.*')]) @if(request()->routeIs('books.*')) aria-current="true" @endif>Knjige</a>
                <a href="{{ route('authors.index') }}" @class(['active' => request()->routeIs('authors.*')]) @if(request()->routeIs('authors.*')) aria-current="true" @endif>Avtorji</a>
            </nav>
        </div>
    </header>
    <main class="shell main">
        @if(session('success'))
            <div class="success" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
    <footer class="footer"><div class="shell"><span>© {{ date('Y') }} Knjižnica · Tim Slana</span><span>Spletne tehnologije · Alma Mater Europaea</span></div></footer>
</body>
</html>
