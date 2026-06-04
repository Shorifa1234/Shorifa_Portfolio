<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0a0a0f; --bg2: #111118; --bg3: #16161f;
            --border: rgba(255,255,255,0.07); --text: #e8e8f0; --muted: #888899;
            --accent: #7c3aed; --accent2: #a855f7; --green: #10b981; --red: #ef4444;
        }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 220px; flex-shrink: 0;
            background: var(--bg2);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            padding: 1.5rem 0;
            position: fixed; top: 0; bottom: 0; left: 0;
            z-index: 50;
        }
        .sidebar-logo {
            font-size: 1rem; font-weight: 800; color: white;
            padding: 0 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 1rem;
        }
        .sidebar-logo span { color: var(--accent2); }

        .nav-section {
            font-size: 0.68rem; font-weight: 700; letter-spacing: 0.1em;
            text-transform: uppercase; color: var(--muted);
            padding: 0.5rem 1.25rem 0.25rem;
        }

        .sidebar a {
            display: flex; align-items: center; gap: 0.65rem;
            padding: 0.6rem 1.25rem;
            color: var(--muted); text-decoration: none;
            font-size: 0.88rem; font-weight: 500;
            border-left: 2px solid transparent;
            transition: color 0.15s, background 0.15s, border-color 0.15s;
        }
        .sidebar a:hover { color: var(--text); background: rgba(255,255,255,0.04); }
        .sidebar a.active { color: var(--accent2); border-left-color: var(--accent2); background: rgba(124,58,237,0.08); }
        .sidebar a i { width: 16px; text-align: center; font-size: 0.85rem; }

        .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.25rem 0;
            border-top: 1px solid var(--border);
        }
        .sidebar-footer form button {
            display: flex; align-items: center; gap: 0.5rem;
            background: none; border: none; color: var(--muted);
            font-size: 0.85rem; font-family: inherit; cursor: pointer;
            padding: 0.5rem 0; transition: color 0.15s;
        }
        .sidebar-footer form button:hover { color: var(--red); }

        /* Main */
        .main { margin-left: 220px; flex: 1; }

        .topbar {
            background: var(--bg2); border-bottom: 1px solid var(--border);
            padding: 1rem 2rem; display: flex; align-items: center; justify-content: space-between;
        }
        .topbar h1 { font-size: 1.05rem; font-weight: 700; color: white; }
        .topbar .actions { display: flex; gap: 0.75rem; }

        .content { padding: 2rem; }

        /* Alerts */
        .alert-success {
            background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3);
            color: var(--green); border-radius: 8px; padding: 0.75rem 1rem;
            margin-bottom: 1.5rem; font-size: 0.88rem;
            display: flex; align-items: center; gap: 0.5rem;
        }

        /* Table */
        table { width: 100%; border-collapse: collapse; }
        thead th {
            text-align: left; font-size: 0.75rem; font-weight: 600; color: var(--muted);
            text-transform: uppercase; letter-spacing: 0.08em;
            padding: 0.75rem 1rem; border-bottom: 1px solid var(--border);
        }
        tbody tr { border-bottom: 1px solid var(--border); transition: background 0.15s; }
        tbody tr:hover { background: var(--bg3); }
        tbody td { padding: 0.85rem 1rem; font-size: 0.88rem; vertical-align: middle; }

        .badge-active   { background: rgba(16,185,129,0.12); color: var(--green);  border: 1px solid rgba(16,185,129,0.3); padding: 0.18rem 0.6rem; border-radius: 100px; font-size: 0.72rem; font-weight: 600; }
        .badge-inactive { background: rgba(239,68,68,0.1);   color: var(--red);    border: 1px solid rgba(239,68,68,0.3);  padding: 0.18rem 0.6rem; border-radius: 100px; font-size: 0.72rem; font-weight: 600; }

        /* Buttons */
        .btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.45rem 0.9rem; border-radius: 7px; font-size: 0.82rem; font-weight: 600; font-family: inherit; cursor: pointer; text-decoration: none; border: none; transition: all 0.15s; }
        .btn-primary  { background: var(--accent);  color: white; }
        .btn-primary:hover  { background: var(--accent2); }
        .btn-edit     { background: rgba(245,158,11,0.12); color: #f59e0b; border: 1px solid rgba(245,158,11,0.3); }
        .btn-edit:hover     { background: rgba(245,158,11,0.25); }
        .btn-danger   { background: rgba(239,68,68,0.1); color: var(--red); border: 1px solid rgba(239,68,68,0.25); }
        .btn-danger:hover   { background: rgba(239,68,68,0.25); }
        .btn-back     { background: var(--bg3); color: var(--muted); border: 1px solid var(--border); }
        .btn-back:hover     { color: var(--text); }

        /* Form */
        .form-card { background: var(--bg3); border: 1px solid var(--border); border-radius: 12px; padding: 2rem; max-width: 700px; }
        .form-group { margin-bottom: 1.1rem; }
        .form-group label { display: block; font-size: 0.82rem; font-weight: 600; color: var(--text); margin-bottom: 0.4rem; }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%; background: var(--bg2); border: 1px solid var(--border);
            border-radius: 8px; padding: 0.7rem 1rem; color: var(--text);
            font-family: inherit; font-size: 0.9rem; outline: none; transition: border-color 0.2s;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: var(--accent); }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .form-hint { font-size: 0.75rem; color: var(--muted); margin-top: 0.3rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @media(max-width:600px) { .form-row { grid-template-columns: 1fr; } }

        .checkbox-wrap { display: flex; align-items: center; gap: 0.5rem; }
        .checkbox-wrap input[type=checkbox] { width: auto; accent-color: var(--accent); width: 16px; height: 16px; }
        .checkbox-wrap label { font-size: 0.88rem; font-weight: 500; color: var(--text); margin: 0; }

        .field-error { color: var(--red); font-size: 0.78rem; margin-top: 0.3rem; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">Shorifa<span>.</span></div>

    <span class="nav-section">Messages</span>
    <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.index') ? 'active' : '' }}">
        <i class="fa-solid fa-inbox"></i> Contacts
    </a>

    <span class="nav-section" style="margin-top:0.75rem">Content</span>
    <a href="{{ route('admin.services') }}" class="{{ request()->routeIs('admin.services*') ? 'active' : '' }}">
        <i class="fa-solid fa-robot"></i> Services
    </a>
    <a href="{{ route('admin.projects') }}" class="{{ request()->routeIs('admin.projects*') ? 'active' : '' }}">
        <i class="fa-solid fa-folder-open"></i> Projects
    </a>
    <a href="{{ route('admin.skills') }}" class="{{ request()->routeIs('admin.skills*') ? 'active' : '' }}">
        <i class="fa-solid fa-code"></i> Skills
    </a>

    <span class="nav-section" style="margin-top:0.75rem">Site</span>
    <a href="{{ route('home') }}" target="_blank">
        <i class="fa-solid fa-arrow-up-right-from-square"></i> View Portfolio
    </a>

    <div class="sidebar-footer">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <h1>@yield('title', 'Dashboard')</h1>
        <div class="actions">@yield('topbar-actions')</div>
    </div>
    <div class="content">
        @if(session('success'))
        <div class="alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</div>

</body>
</html>
