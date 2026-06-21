<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Skar Apparel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Cormorant Garamond"', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        /* ── THEME VARS ── */
        [data-theme="light"] {
            --bg:#FAF7F2; --bg2:#EDE6D6; --text:#1a1a1a;
            --text2:#7a6a5a; --text3:#9a8a7a; --border:#e0d8c8; --card:#FAF7F2;
        }
        [data-theme="dark"] {
            --bg:#0f0a0b; --bg2:#1e1215; --text:#FAF7F2;
            --text2:#c4b5a5; --text3:#9a8a7a; --border:#3a2028; --card:#1a0f12;
        }

        /* ── BASE ── */
        html { min-height:100%; background:var(--bg); }
        body {
            font-family:'Inter',sans-serif;
            background:var(--bg); color:var(--text);
            min-height:100vh; display:flex; flex-direction:column;
            transition:background 0.3s,color 0.3s;
            overflow-x:hidden;
        }
        /* body fills full width — inner containers use max-width:1280px */
        [data-theme="dark"] html,[data-theme="dark"] body{background:#0f0a0b;color:#FAF7F2;}
        .font-display{font-family:'Cormorant Garamond',serif;}
        img{max-width:100%;height:auto;}

        /* ── GLASS TOGGLE ── */
        .theme-toggle{width:52px;height:26px;border-radius:999px;border:1px solid rgba(255,255,255,0.35);background:rgba(255,255,255,0.18);backdrop-filter:blur(8px);cursor:pointer;padding:3px;display:flex;align-items:center;transition:background 0.3s;flex-shrink:0;}
        .theme-toggle .knob{width:20px;height:20px;border-radius:50%;background:#FAF7F2;display:flex;align-items:center;justify-content:center;font-size:11px;box-shadow:0 1px 4px rgba(0,0,0,0.3);transition:transform 0.3s,background 0.3s;}
        [data-theme="dark"] .theme-toggle .knob{transform:translateX(26px);background:#3a2028;}

        /* ── MARQUEE ── */
        @keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}
        .marquee-track{animation:marquee 24s linear infinite;display:flex;gap:3rem;white-space:nowrap;}

        /* ── ANIMATED DROPDOWN NAV ── */
        .mobile-menu-btn{display:none;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);border-radius:8px;padding:7px;cursor:pointer;color:#FAF7F2;align-items:center;justify-content:center;}
        .hamburger-icon{display:flex;flex-direction:column;gap:4px;width:18px;}
        .hamburger-icon span{display:block;height:2px;background:#FAF7F2;border-radius:2px;transition:all 0.3s ease;}
        .hamburger-icon.open span:nth-child(1){transform:translateY(6px) rotate(45deg);}
        .hamburger-icon.open span:nth-child(2){opacity:0;transform:scaleX(0);}
        .hamburger-icon.open span:nth-child(3){transform:translateY(-6px) rotate(-45deg);}

        #mobile-dropdown{
            display:block;
            max-height:0;
            overflow:hidden;
            transition:max-height 0.4s cubic-bezier(0.4,0,0.2,1), opacity 0.3s ease;
            opacity:0;
            background:#6B1A2A;
            border-top:1px solid rgba(255,255,255,0.1);
        }
        #mobile-dropdown.open{max-height:600px;opacity:1;}
        #mobile-dropdown a{
            display:flex;align-items:center;gap:10px;
            padding:14px 1.25rem;
            color:rgba(255,255,255,0.85);text-decoration:none;
            font-size:0.95rem;font-weight:500;
            border-bottom:1px solid rgba(255,255,255,0.06);
            transition:background 0.15s,color 0.15s;
        }
        #mobile-dropdown a:hover{background:rgba(255,255,255,0.08);color:#FAF7F2;}
        #mobile-dropdown a:last-child{border-bottom:none;}
        #mobile-dropdown .mob-section{padding:8px 1.25rem 4px;font-size:0.6rem;text-transform:uppercase;letter-spacing:0.2em;color:rgba(255,255,255,0.3);font-weight:700;}

        /* ── HIDE/SHOW ── */
        .hide-mobile{display:flex;}
        .nav-pill{display:flex;}
        #theme-toggle-mobile{display:none;}
        @media(max-width:768px){
            .hide-mobile{display:none!important;}
            .nav-pill{display:none!important;}
            .mobile-menu-btn{display:flex!important;}
            #theme-toggle-mobile{display:flex!important;}
        }

        /* ── RESPONSIVE CONTAINERS ── */
        .container{width:100%;max-width:1280px;margin:0 auto;padding:0 1.25rem;}
        @media(max-width:640px){.container{padding:0 1rem;}}

        /* ── RESPONSIVE GRIDS ── */
        .grid-2{display:grid;grid-template-columns:repeat(2,1fr);gap:1.25rem;}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;}
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem;}
        .grid-auto{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1.25rem;}
        @media(max-width:1024px){
            .grid-4{grid-template-columns:repeat(2,1fr);}
            .grid-3{grid-template-columns:repeat(2,1fr);}
        }
        @media(max-width:640px){
            .grid-4,.grid-3,.grid-2{grid-template-columns:1fr;}
            .grid-auto{grid-template-columns:repeat(2,1fr);gap:0.75rem;}
        }
        @media(max-width:380px){
            .grid-auto{grid-template-columns:1fr;}
        }

        /* ── RESPONSIVE TWO-COL LAYOUTS ── */
        .layout-sidebar{display:grid;grid-template-columns:1fr 320px;gap:2rem;align-items:start;}
        .layout-half{display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:center;}
        @media(max-width:900px){
            .layout-sidebar{grid-template-columns:1fr;}
            .layout-half{grid-template-columns:1fr;gap:2rem;}
        }

        /* ── RESPONSIVE CARDS ── */
        .card-base{border-radius:16px;overflow:hidden;transition:all 0.25s;}
        @media(max-width:640px){.card-base{border-radius:12px;}}

        /* ── RESPONSIVE FORMS ── */
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
        @media(max-width:640px){.form-row{grid-template-columns:1fr;}}
        .form-input{width:100%;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:10px;padding:11px 14px;color:#FAF7F2;font-size:0.875rem;outline:none;transition:border 0.2s;}
        .form-input:focus{border-color:rgba(255,255,255,0.5);}
        .form-input-light{width:100%;background:var(--bg2);border:1px solid var(--border);border-radius:10px;padding:11px 14px;color:var(--text);font-size:0.875rem;outline:none;transition:border 0.2s;}
        .form-input-light:focus{border-color:#6B1A2A;}

        /* ── RESPONSIVE BUTTONS ── */
        .btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:8px;border-radius:999px;padding:12px 28px;background:#6B1A2A;color:#FAF7F2;font-size:0.875rem;font-weight:600;text-decoration:none;border:none;cursor:pointer;transition:background 0.2s;white-space:nowrap;}
        .btn-primary:hover{background:#4e1220;}
        .btn-outline{display:inline-flex;align-items:center;justify-content:center;gap:8px;border-radius:999px;padding:12px 28px;border:2px solid #6B1A2A;color:#6B1A2A;font-size:0.875rem;font-weight:600;text-decoration:none;background:none;cursor:pointer;transition:all 0.2s;white-space:nowrap;}
        .btn-outline:hover{background:#6B1A2A;color:#FAF7F2;}
        .btn-group{display:flex;gap:10px;flex-wrap:wrap;}
        @media(max-width:480px){
            .btn-primary,.btn-outline{padding:11px 20px;font-size:0.82rem;}
            .btn-group{gap:8px;}
        }

        /* ── RESPONSIVE SECTIONS ── */
        .section-pad{padding:5rem 1.25rem;}
        .section-pad-sm{padding:3rem 1.25rem;}
        @media(max-width:768px){
            .section-pad{padding:3.5rem 1rem;}
            .section-pad-sm{padding:2rem 1rem;}
        }
        @media(max-width:480px){
            .section-pad{padding:2.5rem 0.875rem;}
        }

        /* ── RESPONSIVE TABLES ── */
        .table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;}
        .table-wrap table{min-width:600px;}

        /* ── RESPONSIVE HERO TEXT ── */
        .hero-h1{font-family:'Cormorant Garamond',serif;font-size:clamp(2.4rem,7vw,6.5rem);font-weight:700;line-height:1.05;}
        .hero-sub{font-size:clamp(0.875rem,2vw,1rem);line-height:1.8;max-width:480px;}

        /* ── ARCH RESPONSIVE ── */
        .arch-sm{display:none;}
        @media(min-width:640px){.arch-sm{display:flex!important;}}
        @media(max-width:480px){
            .arch-row{gap:8px!important;}
            .arch-row > div{flex:0 0 auto;}
        }

        /* ── PRODUCT CARD RESPONSIVE ── */
        .product-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1.25rem;}
        @media(max-width:640px){.product-grid{grid-template-columns:repeat(2,1fr);gap:0.75rem;}}
        @media(max-width:360px){.product-grid{grid-template-columns:1fr;}}

        /* ── CATEGORY CARDS ── */
        .cat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
        @media(max-width:768px){.cat-grid{grid-template-columns:repeat(2,1fr);gap:10px;}}
        @media(max-width:480px){.cat-grid{grid-template-columns:1fr;gap:10px;}}

        /* ── FOOTER RESPONSIVE ── */
        .footer-grid{display:grid;grid-template-columns:2.2fr 1fr 1fr 1.3fr;gap:3rem;}
        @media(max-width:1024px){.footer-grid{grid-template-columns:1fr 1fr;gap:2rem;}}
        @media(max-width:640px){.footer-grid{grid-template-columns:1fr;gap:1.5rem;}}

        /* ── ABOUT / STATS ── */
        .stats-row{display:flex;gap:2.5rem;flex-wrap:wrap;}
        @media(max-width:480px){.stats-row{gap:1.5rem;}}

        /* ── CAROUSEL ── */
        .carousel-track{display:flex;gap:16px;overflow-x:auto;scroll-behavior:smooth;scrollbar-width:none;padding-bottom:4px;}
        .carousel-track::-webkit-scrollbar{display:none;}
        .carousel-card{flex:0 0 220px;}
        @media(max-width:480px){.carousel-card{flex:0 0 160px;}}
    </style>
</head>
<body data-theme="light">

{{-- Navbar with animated dropdown --}}
<nav style="background:#6B1A2A;position:sticky;top:0;z-index:50;width:100%;left:0;">
    <div style="max-width:1280px;margin:0 auto;padding:0 1.25rem;height:64px;display:flex;align-items:center;justify-content:space-between;gap:1rem;">

        {{-- Logo — left slot with image placeholder --}}
        <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;flex-shrink:0;min-width:160px;">
            {{-- Image slot: replace src with your logo image --}}
            <div style="width:42px;height:42px;border-radius:12px;overflow:hidden;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.25);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="Skar" style="width:100%;height:100%;object-fit:cover;">
                @else
                    <span style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;color:#FAF7F2;">S</span>
                @endif
            </div>
            <span style="font-family:'Cormorant Garamond',serif;font-size:1.25rem;font-weight:700;color:#FAF7F2;letter-spacing:0.04em;white-space:nowrap;">Skar Apparel</span>
        </a>

        {{-- Center nav pill (desktop) --}}
        <div class="nav-pill" style="display:flex;align-items:center;gap:2px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.2);border-radius:999px;padding:4px 6px;backdrop-filter:blur(8px);">
            <a href="{{ route('home') }}" style="padding:5px 16px;border-radius:999px;font-size:0.82rem;font-weight:500;text-decoration:none;{{ request()->routeIs('home') ? 'background:rgba(255,255,255,0.25);color:#FAF7F2;' : 'color:rgba(255,255,255,0.8);' }}">Home</a>
            <a href="{{ route('shop.index') }}" style="padding:5px 16px;border-radius:999px;font-size:0.82rem;font-weight:500;text-decoration:none;{{ request()->routeIs('shop.*') ? 'background:rgba(255,255,255,0.25);color:#FAF7F2;' : 'color:rgba(255,255,255,0.8);' }}">Shop</a>
            <a href="{{ route('about') }}" style="padding:5px 14px;border-radius:999px;font-size:0.82rem;font-weight:500;text-decoration:none;{{ request()->routeIs('about') ? 'background:rgba(255,255,255,0.25);color:#FAF7F2;' : 'color:rgba(255,255,255,0.8);' }}">About</a>
        </div>

        {{-- Right actions (desktop) --}}
        <div class="hide-mobile" style="align-items:center;gap:10px;flex-shrink:0;">
            <button class="theme-toggle" onclick="toggleTheme()" title="Toggle dark mode" aria-label="Toggle theme">
                <div class="knob"><span id="theme-icon">&#9790;</span></div>
            </button>

            @auth
                {{-- Admin badge + username linked to dashboard --}}
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" style="display:flex;align-items:center;gap:6px;padding:5px 12px;border-radius:999px;background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.3);color:#FAF7F2;font-size:0.78rem;font-weight:700;text-decoration:none;"
                   onmouseover="this.style.background='rgba(255,255,255,0.28)'" onmouseout="this.style.background='rgba(255,255,255,0.18)'">
                    <i data-lucide="layout-dashboard" style="width:12px;height:12px;"></i>
                    {{ explode(' ', auth()->user()->name)[0] }}
                </a>
                @else
                {{-- Regular user avatar linked to orders --}}
                <a href="{{ route('orders.index') }}" style="display:flex;align-items:center;gap:6px;color:#FAF7F2;text-decoration:none;font-size:0.82rem;font-weight:500;opacity:0.85;">
                    <div style="width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);display:flex;align-items:center;justify-content:center;font-size:0.72rem;font-weight:700;">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                    <span style="max-width:70px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ explode(' ', auth()->user()->name)[0] }}</span>
                </a>
                @endif

                <a href="{{ route('cart.index') }}" style="position:relative;color:#FAF7F2;text-decoration:none;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @php $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity'); @endphp
                    @if($cartCount > 0)
                        <span style="position:absolute;top:-5px;right:-5px;background:#FAF7F2;color:#6B1A2A;border-radius:50%;width:15px;height:15px;font-size:9px;display:flex;align-items:center;justify-content:center;font-weight:700;">{{ $cartCount }}</span>
                    @endif
                </a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button style="font-size:0.82rem;font-weight:500;color:rgba(255,255,255,0.75);background:none;border:none;cursor:pointer;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" style="font-size:0.82rem;font-weight:500;color:rgba(255,255,255,0.8);text-decoration:none;">Login</a>
                <a href="{{ route('register') }}" style="padding:7px 18px;border-radius:999px;background:#FAF7F2;color:#6B1A2A;font-size:0.82rem;font-weight:600;text-decoration:none;white-space:nowrap;"
                   onmouseover="this.style.background='#EDE6D6'" onmouseout="this.style.background='#FAF7F2'">Sign Up</a>
            @endauth
        </div>

        {{-- Mobile: theme toggle + hamburger --}}
        <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
            <button class="theme-toggle" id="theme-toggle-mobile" onclick="toggleTheme()" title="Toggle dark mode">
                <div class="knob"><span id="theme-icon-mobile">&#9790;</span></div>
            </button>
            <button class="mobile-menu-btn" id="hamburger-btn" onclick="toggleMobileNav()" aria-label="Menu">
                <div class="hamburger-icon" id="hamburger-icon">
                    <span></span><span></span><span></span>
                </div>
            </button>
        </div>
    </div>

    {{-- Animated dropdown --}}
    <div id="mobile-dropdown">
        <p class="mob-section">Navigation</p>
        <a href="{{ route('home') }}"><i data-lucide="home" style="width:16px;height:16px;opacity:0.6;"></i> Home</a>
        <a href="{{ route('shop.index') }}"><i data-lucide="shopping-bag" style="width:16px;height:16px;opacity:0.6;"></i> Shop</a>
        <a href="{{ route('about') }}"><i data-lucide="user" style="width:16px;height:16px;opacity:0.6;"></i> About</a>
        @auth
        <p class="mob-section">Account</p>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" style="color:#fbbf24;"><i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i> Admin Dashboard</a>
        @endif
        <a href="{{ route('cart.index') }}"><i data-lucide="shopping-cart" style="width:16px;height:16px;opacity:0.6;"></i> Cart @php $cc=\App\Models\CartItem::where('user_id',auth()->id())->sum('quantity'); @endphp @if($cc>0)<span style="background:rgba(255,255,255,0.2);border-radius:999px;padding:1px 8px;font-size:0.7rem;margin-left:4px;">{{ $cc }}</span>@endif</a>
        <a href="{{ route('orders.index') }}"><i data-lucide="package" style="width:16px;height:16px;opacity:0.6;"></i> My Orders</a>
        <div style="padding:12px 1.25rem;">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" style="width:100%;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:10px;padding:10px;color:#FAF7F2;font-size:0.875rem;cursor:pointer;">Logout</button>
            </form>
        </div>
        @else
        <p class="mob-section">Join Us</p>
        <a href="{{ route('login') }}"><i data-lucide="log-in" style="width:16px;height:16px;opacity:0.6;"></i> Login</a>
        <a href="{{ route('register') }}"><i data-lucide="user-plus" style="width:16px;height:16px;opacity:0.6;"></i> Sign Up</a>
        @endauth
    </div>
</nav>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="text-sm px-4 py-3 text-center text-white" style="background:#6B1A2A;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="text-sm px-4 py-3 text-center text-white bg-red-600">
            {{ session('error') }}
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer style="background:#6B1A2A; color:#FAF7F2; position:relative; overflow:hidden;">
        {{-- Decorative circles --}}
        <div style="position:absolute;top:-80px;right:-80px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,0.03);pointer-events:none;"></div>
        <div style="position:absolute;bottom:-60px;left:-40px;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,0.02);pointer-events:none;"></div>

        {{-- Top accent line --}}
        <div style="height:2px;background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),rgba(255,255,255,0.4),rgba(255,255,255,0.2),transparent);"></div>

        {{-- Main grid --}}
        <div class="footer-grid" style="max-width:1280px;margin:0 auto;padding:4rem 1.5rem 2.5rem;position:relative;z-index:1;">

            {{-- Brand --}}
            <div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:1.2rem;">
                    <div style="width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-weight:700;font-size:16px;">S</div>
                    <span style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-weight:700;letter-spacing:0.03em;">Skar Apparel</span>
                </div>
                <p style="font-size:0.85rem;color:rgba(250,247,242,0.6);line-height:1.8;max-width:280px;margin-bottom:1.8rem;">Premium boutique fashion born in Abuja. Crafted for the modern Nigerian people who moves with intention.</p>
                <div style="display:flex;gap:10px;margin-bottom:2rem;">
                    @foreach([['instagram','Instagram'],['twitter','Twitter'],['facebook','Facebook'],['music-2','TikTok']] as $s)
                    <a href="#" style="width:38px;height:38px;border-radius:12px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;color:#FAF7F2;text-decoration:none;transition:all 0.2s;"
                       onmouseover="this.style.background='rgba(255,255,255,0.22)';this.style.transform='translateY(-2px)'" onmouseout="this.style.background='rgba(255,255,255,0.1)';this.style.transform='translateY(0)'"
                       title="{{ $s[1] }}">
                        <i data-lucide="{{ $s[0] }}" style="width:16px;height:16px;"></i>
                    </a>
                    @endforeach
                </div>
                {{-- WhatsApp CTA --}}
                <a href="https://wa.me/2348000000000" target="_blank" style="display:inline-flex;align-items:center;gap:8px;background:#25D366;color:white;border-radius:999px;padding:10px 20px;font-size:0.82rem;font-weight:700;text-decoration:none;"
                   onmouseover="this.style.background='#1da851'" onmouseout="this.style.background='#25D366'">
                    <svg viewBox="0 0 24 24" style="width:16px;height:16px;fill:white;" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Chat on WhatsApp
                </a>
            </div>

            {{-- Shop --}}
            <div>
                <p style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.25em;color:rgba(250,247,242,0.35);font-weight:700;margin-bottom:1.4rem;">Shop</p>
                @foreach(['New Arrivals','Dresses','Trousers','Gowns','Tops','Outerwear'] as $l)
                <a href="{{ route('shop.index') }}" style="display:flex;align-items:center;gap:6px;font-size:0.875rem;color:rgba(250,247,242,0.6);text-decoration:none;margin-bottom:0.7rem;transition:all 0.2s;"
                   onmouseover="this.style.color='#FAF7F2';this.style.paddingLeft='4px'" onmouseout="this.style.color='rgba(250,247,242,0.6)';this.style.paddingLeft='0'">
                    <i data-lucide="chevron-right" style="width:12px;height:12px;opacity:0.4;"></i>{{ $l }}
                </a>
                @endforeach
            </div>

            {{-- Company --}}
            <div>
                <p style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.25em;color:rgba(250,247,242,0.35);font-weight:700;margin-bottom:1.4rem;">Company</p>
                @foreach([['About / CEO','about'],['Shop','shop.index'],['Login','login'],['Register','register']] as $l)
                <a href="{{ route($l[1]) }}" style="display:flex;align-items:center;gap:6px;font-size:0.875rem;color:rgba(250,247,242,0.6);text-decoration:none;margin-bottom:0.7rem;transition:all 0.2s;"
                   onmouseover="this.style.color='#FAF7F2';this.style.paddingLeft='4px'" onmouseout="this.style.color='rgba(250,247,242,0.6)';this.style.paddingLeft='0'">
                    <i data-lucide="chevron-right" style="width:12px;height:12px;opacity:0.4;"></i>{{ $l[0] }}
                </a>
                @endforeach
            </div>

            {{-- Contact + Newsletter --}}
            <div>
                <p style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.25em;color:rgba(250,247,242,0.35);font-weight:700;margin-bottom:1.4rem;">Get in Touch</p>
                <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:1.8rem;">
                    <a href="https://maps.google.com/?q=Abuja+Nigeria" target="_blank" style="display:flex;align-items:center;gap:10px;font-size:0.85rem;color:rgba(250,247,242,0.6);text-decoration:none;" onmouseover="this.style.color='#FAF7F2'" onmouseout="this.style.color='rgba(250,247,242,0.6)'">
                        <span style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i data-lucide="map-pin" style="width:14px;height:14px;"></i></span>Abuja, Nigeria
                    </a>
                    <a href="mailto:hello@skarapparel.ng" style="display:flex;align-items:center;gap:10px;font-size:0.85rem;color:rgba(250,247,242,0.6);text-decoration:none;" onmouseover="this.style.color='#FAF7F2'" onmouseout="this.style.color='rgba(250,247,242,0.6)'">
                        <span style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i data-lucide="mail" style="width:14px;height:14px;"></i></span>hello@skarapparel.ng
                    </a>
                    <a href="tel:+2348000000000" style="display:flex;align-items:center;gap:10px;font-size:0.85rem;color:rgba(250,247,242,0.6);text-decoration:none;" onmouseover="this.style.color='#FAF7F2'" onmouseout="this.style.color='rgba(250,247,242,0.6)'">
                        <span style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i data-lucide="phone" style="width:14px;height:14px;"></i></span>+234 905 776 2486
                    </a>
                </div>
                {{-- Newsletter --}}
                <div style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);border-radius:16px;padding:1.2rem;">
                    <p style="font-size:0.75rem;font-weight:600;color:rgba(250,247,242,0.7);margin-bottom:4px;">Stay in the loop</p>
                    <p style="font-size:0.72rem;color:rgba(250,247,242,0.4);margin-bottom:12px;">New drops, exclusive offers.</p>
                    <div style="display:flex;gap:6px;">
                        <input type="email" placeholder="your@email.com" style="flex:1;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);border-radius:8px;padding:9px 12px;color:#FAF7F2;font-size:0.78rem;outline:none;" onfocus="this.style.borderColor='rgba(255,255,255,0.4)'" onblur="this.style.borderColor='rgba(255,255,255,0.15)'">
                        <button style="background:#FAF7F2;color:#6B1A2A;border:none;border-radius:8px;padding:9px 14px;font-size:0.75rem;font-weight:700;cursor:pointer;white-space:nowrap;" onmouseover="this.style.background='#EDE6D6'" onmouseout="this.style.background='#FAF7F2'">Join</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div style="border-top:1px solid rgba(255,255,255,0.08);max-width:1280px;margin:0 auto;padding:1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;position:relative;z-index:1;">
            <p style="font-size:0.75rem;color:rgba(250,247,242,0.35);">&copy; {{ date('Y') }} Skar Apparel. Abuja, Nigeria. All rights reserved.</p>
            <div style="display:flex;align-items:center;gap:6px;font-size:0.75rem;color:rgba(250,247,242,0.35);">
                <i data-lucide="heart" style="width:12px;height:12px;color:#6B1A2A;fill:#6B1A2A;"></i>
                Designed with love in Lagos
            </div>
        </div>
    </footer>

    {{-- Product Quick-View Modal --}}
    <div id="product-modal"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden"
         onclick="if(event.target===this) closeModal()">
        <div class="absolute inset-0 backdrop-blur-sm" style="background:rgba(107,26,42,0.3);"></div>
        <div class="relative rounded-2xl w-full max-w-2xl shadow-2xl overflow-hidden" style="background:#FAF7F2; border:1px solid #e8e0d0;">

            <button onclick="closeModal()" class="absolute top-4 right-4 z-10 p-1 rounded-full transition" style="color:#6B1A2A;">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <div class="grid md:grid-cols-2">
                <div class="aspect-square overflow-hidden" style="background:#EDE6D6;">
                    <img id="modal-image" src="" alt="" class="w-full h-full object-cover hidden">
                    <div id="modal-no-image" class="w-full h-full flex items-center justify-center" style="color:#c4b5a5;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>

                <div class="p-7 flex flex-col justify-between">
                    <div>
                        <p id="modal-category" class="text-xs uppercase tracking-widest mb-2 font-medium" style="color:#6B1A2A;"></p>
                        <h2 id="modal-name" class="font-display text-3xl font-bold mb-3" style="color:#1a1a1a;"></h2>
                        <p id="modal-description" class="text-sm leading-relaxed mb-4" style="color:#7a6a5a;"></p>
                        <p id="modal-stock-label" class="text-sm mb-4"></p>

                        <div class="flex items-baseline gap-2 mb-2">
                            <span class="text-sm" style="color:#9a8a7a;">Unit price</span>
                            <span id="modal-unit-price" class="text-2xl font-bold font-display" style="color:#6B1A2A;"></span>
                        </div>
                        <div class="flex items-baseline gap-2 mb-6">
                            <span class="text-sm" style="color:#9a8a7a;">Subtotal</span>
                            <span id="modal-subtotal" class="text-xl font-semibold" style="color:#1a1a1a;"></span>
                        </div>
                    </div>

                    @auth
                    <div>
                        <div class="flex items-center gap-4 mb-4">
                            <button onclick="changeQty(-1)"
                                    class="w-9 h-9 rounded-full border text-lg font-bold flex items-center justify-center transition"
                                    style="border-color:#6B1A2A; color:#6B1A2A;"
                                    onmouseover="this.style.background='#6B1A2A';this.style.color='white'"
                                    onmouseout="this.style.background='';this.style.color='#6B1A2A'">−</button>
                            <span id="modal-qty" class="text-xl font-bold w-8 text-center">1</span>
                            <button onclick="changeQty(1)"
                                    class="w-9 h-9 rounded-full border text-lg font-bold flex items-center justify-center transition"
                                    style="border-color:#6B1A2A; color:#6B1A2A;"
                                    onmouseover="this.style.background='#6B1A2A';this.style.color='white'"
                                    onmouseout="this.style.background='';this.style.color='#6B1A2A'">+</button>
                        </div>
                        <form id="modal-cart-form" method="POST">
                            @csrf
                            <input type="hidden" id="modal-qty-input" name="quantity" value="1">
                            <button type="submit" class="w-full text-white font-semibold uppercase tracking-widest py-3 rounded-full transition text-sm"
                                    style="background:#6B1A2A;"
                                    onmouseover="this.style.background='#4e1220'"
                                    onmouseout="this.style.background='#6B1A2A'">
                                Add to Cart
                            </button>
                        </form>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="block text-center text-white font-semibold uppercase tracking-widest py-3 rounded-full text-sm"
                       style="background:#6B1A2A;">Login to Purchase</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <script>
var modalPrice = 0, modalStock = 0, modalQty = 1;

function toggleTheme() {
    var html = document.documentElement;
    var isDark = html.getAttribute("data-theme") === "dark";
    var next = isDark ? "light" : "dark";
    html.setAttribute("data-theme", next);
    document.body.setAttribute("data-theme", next);
    var wrapper = document.getElementById("page-wrapper");
    if (wrapper) {
        wrapper.style.background = next === "dark" ? "#0f0a0b" : "#FAF7F2";
        wrapper.style.color = next === "dark" ? "#FAF7F2" : "#1a1a1a";
    }
    // Update all themed sections
    document.querySelectorAll("[data-light-bg]").forEach(function(el) {
        el.style.background = next === "dark" ? el.getAttribute("data-dark-bg") : el.getAttribute("data-light-bg");
        el.style.color = next === "dark" ? "#FAF7F2" : "#1a1a1a";
    });
    localStorage.setItem("skar-theme", next);
    var icon = document.getElementById("theme-icon");
    if (icon) icon.textContent = next === "dark" ? "\u2600" : "\u263E";
}

(function() {
    var saved = localStorage.getItem("skar-theme") || "light";
    document.documentElement.setAttribute("data-theme", saved);
    document.body.setAttribute("data-theme", saved);
    var wrapper = document.getElementById("page-wrapper");
    if (wrapper) {
        wrapper.style.background = saved === "dark" ? "#0f0a0b" : "#FAF7F2";
        wrapper.style.color = saved === "dark" ? "#FAF7F2" : "#1a1a1a";
    }
    document.querySelectorAll("[data-light-bg]").forEach(function(el) {
        el.style.background = saved === "dark" ? el.getAttribute("data-dark-bg") : el.getAttribute("data-light-bg");
        el.style.color = saved === "dark" ? "#FAF7F2" : "#1a1a1a";
    });
    var icon = document.getElementById("theme-icon");
    if (icon) icon.textContent = saved === "dark" ? "\u2600" : "\u263E";
})();

function openModal(id, name, price, stock, category, description, image, cartUrl) {
    modalPrice = parseFloat(price);
    modalStock = parseInt(stock);
    modalQty = 1;
    document.getElementById("modal-name").textContent = name;
    document.getElementById("modal-category").textContent = category;
    document.getElementById("modal-description").textContent = description;
    document.getElementById("modal-unit-price").textContent = "\u20A6" + Number(modalPrice).toLocaleString();
    document.getElementById("modal-qty").textContent = 1;
    document.getElementById("modal-qty-input").value = 1;
    document.getElementById("modal-subtotal").textContent = "\u20A6" + Number(modalPrice).toLocaleString();
    var sl = document.getElementById("modal-stock-label");
    sl.textContent = modalStock > 0 ? modalStock + " in stock" : "Out of stock";
    sl.style.color = modalStock > 0 ? "#4a7c59" : "#c0392b";
    var img = document.getElementById("modal-image");
    var noImg = document.getElementById("modal-no-image");
    if (image) { img.src = image; img.classList.remove("hidden"); noImg.classList.add("hidden"); }
    else { img.classList.add("hidden"); noImg.classList.remove("hidden"); }
    var form = document.getElementById("modal-cart-form");
    if (form) form.action = cartUrl;
    document.getElementById("product-modal").classList.remove("hidden");
    document.body.style.overflow = "hidden";
}

function closeModal() {
    document.getElementById("product-modal").classList.add("hidden");
    document.body.style.overflow = "";
}

function changeQty(delta) {
    var next = modalQty + delta;
    if (next < 1 || next > modalStock) return;
    modalQty = next;
    document.getElementById("modal-qty").textContent = modalQty;
    document.getElementById("modal-qty-input").value = modalQty;
    document.getElementById("modal-subtotal").textContent = "\u20A6" + (modalPrice * modalQty).toLocaleString();
}

document.addEventListener("keydown", function(e) { if (e.key === "Escape") closeModal(); });
</script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
lucide.createIcons();
// Init AOS
AOS.init({ duration: 700, once: true, offset: 60, easing: 'ease-out-cubic' });
function toggleMobileNav() {
    var dd = document.getElementById('mobile-dropdown');
    var icon = document.getElementById('hamburger-icon');
    var isOpen = dd.classList.contains('open');
    dd.classList.toggle('open');
    icon.classList.toggle('open');
}
// Close dropdown when a link is clicked
document.addEventListener('DOMContentLoaded', function() {
    var links = document.querySelectorAll('#mobile-dropdown a');
    links.forEach(function(l) {
        l.addEventListener('click', function() {
            document.getElementById('mobile-dropdown').classList.remove('open');
            document.getElementById('hamburger-icon').classList.remove('open');
        });
    });
});
// Sync mobile theme icon
(function() {
    var saved = localStorage.getItem('skar-theme') || 'light';
    var mi = document.getElementById('theme-icon-mobile');
    if (mi) mi.textContent = saved === 'dark' ? '\u2600' : '\u263E';
})();
var _origToggle = toggleTheme;
toggleTheme = function() {
    _origToggle();
    var saved = localStorage.getItem('skar-theme') || 'light';
    var mi = document.getElementById('theme-icon-mobile');
    if (mi) mi.textContent = saved === 'dark' ? '\u2600' : '\u263E';
};
</script>

</body>
</html>


