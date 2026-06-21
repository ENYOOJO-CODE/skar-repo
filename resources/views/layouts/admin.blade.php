<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>@yield('title', 'Admin') — Skar Apparel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: #0f0a0b; 
            color: #FAF7F2;
            overflow-x: hidden;
        }
        .font-display { font-family: 'Cormorant Garamond', serif; }
        
        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 240px;
            background: #0a0608;
            border-right: 1px solid rgba(255,255,255,0.06);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 40;
            transition: transform 0.3s ease, width 0.3s ease;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 500;
            color: rgba(250,247,242,0.5);
            text-decoration: none;
            transition: all 0.25s ease;
            white-space: nowrap;
        }
        .sidebar-link:hover {
            background: rgba(107,26,42,0.3);
            color: #FAF7F2;
        }
        .sidebar-link.active {
            background: linear-gradient(135deg, rgba(107,26,42,0.6), rgba(107,26,42,0.2));
            color: #FAF7F2;
            box-shadow: inset 3px 0 0 #6B1A2A;
        }
        .sidebar-link i { flex-shrink: 0; }
        .sidebar-link .link-text { flex: 1; }
        .sidebar-label {
            font-size: 0.55rem;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: rgba(250,247,242,0.2);
            padding: 0 16px;
            margin: 16px 0 6px;
        }
        .badge-count {
            background: #6B1A2A;
            color: #FAF7F2;
            border-radius: 999px;
            padding: 1px 8px;
            font-size: 0.6rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 6px;
            margin-bottom: 10px;
        }
        .sidebar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6B1A2A, #4e1220);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
            color: #FAF7F2;
            flex-shrink: 0;
        }
        .sidebar-user-name {
            font-size: 0.8rem;
            font-weight: 600;
            color: #FAF7F2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user-role {
            font-size: 0.6rem;
            color: rgba(250,247,242,0.35);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 240px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        
        /* ===== TOP BAR ===== */
        .topbar {
            background: #0a0608;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 0 1.5rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 30;
            gap: 1rem;
        }
        .topbar-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: #FAF7F2;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        .topbar-alert {
            font-size: 0.72rem;
            padding: 4px 14px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }
        .topbar-alert.success {
            background: rgba(74,222,128,0.08);
            color: #4ade80;
        }
        .topbar-alert.error {
            background: rgba(239,68,68,0.08);
            color: #f87171;
        }
        .topbar-date {
            font-size: 0.7rem;
            color: rgba(250,247,242,0.3);
            letter-spacing: 0.05em;
            white-space: nowrap;
        }
        .hamburger {
            display: none;
            background: none;
            border: none;
            color: #FAF7F2;
            cursor: pointer;
            padding: 4px;
        }

        /* ===== MAIN CONTENT AREA ===== */
        .main-body {
            flex: 1;
            padding: 1.5rem;
            overflow-y: auto;
        }

        /* ===== MOBILE RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .sidebar { width: 200px; }
            .main-content { margin-left: 200px; }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .hamburger {
                display: block;
            }
            .topbar {
                padding: 0 1rem;
                height: 56px;
            }
            .topbar-title {
                font-size: 1rem;
            }
            .topbar-date {
                display: none;
            }
            .topbar-alert {
                font-size: 0.6rem;
                padding: 2px 10px;
            }
            .main-body {
                padding: 1rem;
            }
            /* Overlay */
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.6);
                z-index: 35;
            }
            .sidebar-overlay.active {
                display: block;
            }
        }

        @media (max-width: 480px) {
            .topbar {
                padding: 0 0.75rem;
                height: 50px;
            }
            .topbar-title {
                font-size: 0.85rem;
            }
            .topbar-alert {
                font-size: 0.55rem;
                padding: 2px 8px;
            }
            .main-body {
                padding: 0.75rem;
            }
            .sidebar {
                width: 260px;
            }
        }

        /* Scrollbar */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: #2a1a1e; border-radius: 999px; }
        .sidebar::-webkit-scrollbar-thumb:hover { background: #3a2a2e; }
    </style>
</head>
<body>

{{-- Sidebar Overlay --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

{{-- Sidebar --}}
<aside class="sidebar" id="sidebar">
    <div style="padding:1.2rem 1rem; border-bottom:1px solid rgba(255,255,255,0.06);">
        <a href="{{ route('home') }}" style="display:flex; align-items:center; gap:10px; text-decoration:none;">
            <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#6B1A2A,#4e1220);display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-weight:700;font-size:16px;color:#FAF7F2;flex-shrink:0;">S</div>
            <div>
                <p style="font-family:'Cormorant Garamond',serif;font-size:1rem;font-weight:700;color:#FAF7F2;line-height:1;">Skar Apparel</p>
                <p style="font-size:0.55rem;color:rgba(250,247,242,0.3);text-transform:uppercase;letter-spacing:0.12em;">Admin Panel</p>
            </div>
        </a>
    </div>

    <nav style="padding:0.75rem; flex:1; overflow-y:auto;">
        <p class="sidebar-label">Main</p>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard" style="width:18px;height:18px;"></i>
            <span class="link-text">Dashboard</span>
        </a>
        <a href="{{ route('admin.orders') }}" class="sidebar-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
            <i data-lucide="package" style="width:18px;height:18px;"></i>
            <span class="link-text">Orders</span>
            @php $pendingCount = \App\Models\Order::where('status','pending')->count(); @endphp
            @if($pendingCount > 0)
            <span class="badge-count">{{ $pendingCount }}</span>
            @endif
        </a>

        <p class="sidebar-label">Catalogue</p>
        <a href="{{ route('admin.products') }}" class="sidebar-link {{ request()->routeIs('admin.products') ? 'active' : '' }}">
            <i data-lucide="shirt" style="width:18px;height:18px;"></i>
            <span class="link-text">Products</span>
        </a>

        <p class="sidebar-label">People</p>
        <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
            <i data-lucide="users" style="width:18px;height:18px;"></i>
            <span class="link-text">Users</span>
        </a>

        <p class="sidebar-label">Site</p>
        <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
            <i data-lucide="external-link" style="width:18px;height:18px;"></i>
            <span class="link-text">View Site</span>
        </a>
        <a href="{{ route('shop.index') }}" class="sidebar-link" target="_blank">
            <i data-lucide="shopping-bag" style="width:18px;height:18px;"></i>
            <span class="link-text">Shop</span>
        </a>
    </nav>

    <div style="padding:0.75rem; border-top:1px solid rgba(255,255,255,0.06);">
        <div class="sidebar-user">
            <div class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div style="min-width:0; flex:1;">
                <p class="sidebar-user-name">{{ auth()->user()->name }}</p>
                <p class="sidebar-user-role">Administrator</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link" style="width:100%;border:none;cursor:pointer;background:none;color:rgba(250,247,242,0.4);">
                <i data-lucide="log-out" style="width:18px;height:18px;"></i>
                <span class="link-text">Logout</span>
            </button>
        </form>
    </div>
</aside>

{{-- Main Content --}}
<div class="main-content">

    {{-- Top Bar --}}
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:12px;min-width:0;">
            <button class="hamburger" onclick="toggleSidebar()">
                <i data-lucide="menu" style="width:24px;height:24px;"></i>
            </button>
            <h1 class="topbar-title">@yield('title', 'Dashboard')</h1>
        </div>
        <div class="topbar-right">
            @if(session('success'))
            <span class="topbar-alert success">
                <i data-lucide="check-circle" style="width:14px;height:14px;"></i>
                <span class="topbar-alert-text">{{ session('success') }}</span>
            </span>
            @endif
            @if(session('error'))
            <span class="topbar-alert error">
                <i data-lucide="alert-circle" style="width:14px;height:14px;"></i>
                <span class="topbar-alert-text">{{ session('error') }}</span>
            </span>
            @endif
            <span class="topbar-date">{{ now()->format('D, d M Y') }}</span>
        </div>
    </header>

    {{-- Main Body --}}
    <main class="main-body">
        @yield('content')
    </main>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
    }

    function closeSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    }

    // Close sidebar on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeSidebar();
    });

    // Close sidebar on window resize (desktop)
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            closeSidebar();
        }
    });

    // Initialize Lucide icons
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
    });
</script>

</body>
</html>