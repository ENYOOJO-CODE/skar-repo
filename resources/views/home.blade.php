@extends('layouts.app')
@section('title', 'Skar Apparel — Premium Boutique Fashion, Abuja')
@section('content')

{{-- ═══ HERO ═══ --}}
<section data-light-bg="#FAF7F2" data-dark-bg="#0f0a0b" style="background:#FAF7F2;height:calc(100vh - 64px);min-height:560px;max-height:900px;overflow:hidden;position:relative;display:flex;flex-direction:column;">

  {{-- Subtle radial glow --}}
  <div style="position:absolute;inset:0;background:radial-gradient(ellipse 70% 50% at 50% 0%,rgba(107,26,42,0.07) 0%,transparent 70%);pointer-events:none;"></div>

  {{-- Text block — top half --}}
  <div style="flex:0 0 auto;display:flex;flex-direction:column;align-items:center;text-align:center;padding:3rem 1.25rem 1.5rem;position:relative;z-index:2;">

    @auth
    {{-- Logged-in welcome badge --}}
    <div style="display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#6B1A2A,#8B2A3E);color:#FAF7F2;border-radius:999px;padding:6px 18px;font-size:0.72rem;font-weight:600;letter-spacing:0.15em;text-transform:uppercase;margin-bottom:1.2rem;box-shadow:0 4px 20px rgba(107,26,42,0.3);">
        <div style="width:20px;height:20px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-size:0.68rem;font-weight:700;">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
        Welcome back, {{ explode(' ', auth()->user()->name)[0] }}!
        @if(auth()->user()->isAdmin())<span style="background:rgba(255,255,255,0.2);border-radius:999px;padding:1px 8px;font-size:0.62rem;">Admin</span>@endif
    </div>
    @else
    <div style="display:inline-flex;align-items:center;gap:6px;background:#6B1A2A;color:#FAF7F2;border-radius:999px;padding:5px 16px;font-size:0.68rem;font-weight:600;letter-spacing:0.2em;text-transform:uppercase;margin-bottom:1.2rem;">
        <i data-lucide="sparkles" style="width:11px;height:11px;"></i> New Collection 2026
    </div>
    @endauth

    <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.2rem,5.5vw,5rem);font-weight:700;line-height:1.05;color:#1a1a1a;margin-bottom:1rem;letter-spacing:-0.01em;">
        Look Good,<br><span style="color:#6B1A2A;">Feel Unstoppable</span>
    </h1>

    <p style="font-size:clamp(0.82rem,1.5vw,0.95rem);max-width:520px;line-height:1.7;color:#7a6a5a;margin-bottom:1.5rem;">
        @auth
            @if(auth()->user()->isAdmin())
            Manage your boutique, track orders, and grow Skar Apparel from your dashboard.
            @else
            Discover statement pieces for every style. Shop ready-to-wear or order a custom design — made just for you.
            @endif
        @else
        Trendy, timeless pieces for every body and every occasion. Ready-to-wear or custom-made — your style, your rules.
        @endauth
    </p>

    <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
        @auth
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" style="display:inline-flex;align-items:center;gap:8px;border-radius:999px;padding:11px 28px;background:#6B1A2A;color:#FAF7F2;font-size:0.875rem;font-weight:600;text-decoration:none;box-shadow:0 4px 16px rgba(107,26,42,0.3);" onmouseover="this.style.background='#4e1220'" onmouseout="this.style.background='#6B1A2A'">
                <i data-lucide="layout-dashboard" style="width:15px;height:15px;"></i> Dashboard
            </a>
            @else
            <a href="{{ route('shop.index') }}" style="display:inline-flex;align-items:center;gap:8px;border-radius:999px;padding:11px 28px;background:#6B1A2A;color:#FAF7F2;font-size:0.875rem;font-weight:600;text-decoration:none;box-shadow:0 4px 16px rgba(107,26,42,0.3);" onmouseover="this.style.background='#4e1220'" onmouseout="this.style.background='#6B1A2A'">
                <i data-lucide="shopping-bag" style="width:15px;height:15px;"></i> Shop Now
            </a>
            <a href="{{ route('orders.index') }}" style="display:inline-flex;align-items:center;gap:8px;border-radius:999px;padding:11px 28px;border:2px solid #6B1A2A;color:#6B1A2A;font-size:0.875rem;font-weight:600;text-decoration:none;" onmouseover="this.style.background='#6B1A2A';this.style.color='#FAF7F2'" onmouseout="this.style.background='';this.style.color='#6B1A2A'">
                <i data-lucide="package" style="width:15px;height:15px;"></i> My Orders
            </a>
            @endif
        @else
        <a href="{{ route('shop.index') }}" style="display:inline-flex;align-items:center;gap:8px;border-radius:999px;padding:11px 28px;background:#6B1A2A;color:#FAF7F2;font-size:0.875rem;font-weight:600;text-decoration:none;box-shadow:0 4px 16px rgba(107,26,42,0.3);" onmouseover="this.style.background='#4e1220'" onmouseout="this.style.background='#6B1A2A'">
            New Collection <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>
        </a>
        <a href="{{ route('about') }}" style="display:inline-flex;align-items:center;gap:8px;border-radius:999px;padding:11px 28px;border:2px solid #6B1A2A;color:#6B1A2A;font-size:0.875rem;font-weight:600;text-decoration:none;" onmouseover="this.style.background='#6B1A2A';this.style.color='#FAF7F2'" onmouseout="this.style.background='';this.style.color='#6B1A2A'">
            Meet the Team
        </a>
        @endauth
    </div>
  </div>

  {{-- Arched images — bottom half, always visible --}}
  <div style="flex:1;display:flex;align-items:flex-end;justify-content:center;gap:clamp(6px,1.2vw,16px);padding:0 1rem;overflow:hidden;position:relative;z-index:2;">

    {{-- Arch 1 — small --}}
    <div style="width:clamp(90px,11vw,155px);height:clamp(130px,18vh,220px);border-radius:999px 999px 0 0;background:linear-gradient(160deg,#EDE6D6,#d8cfc0);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;flex-shrink:0;overflow:hidden;">
        @if(file_exists(public_path('products/ribbed-crop-top.jpg')))
            <img src="{{ asset('products/ribbed-crop-top.jpg') }}" style="width:100%;height:100%;object-fit:cover;object-position:top;">
        @else
            <i data-lucide="user" style="width:clamp(20px,3vw,32px);height:clamp(20px,3vw,32px);color:rgba(107,26,42,0.25);"></i>
        @endif
    </div>

    {{-- Arch 2 --}}
    <div style="width:clamp(110px,13vw,175px);height:clamp(170px,24vh,260px);border-radius:999px 999px 0 0;background:linear-gradient(160deg,#d8cfc0,#c8bfb0);display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;">
        @if(file_exists(public_path('products/purple-jacket.jpeg')))
            <img src="{{ asset('products/purple-jacket.jpeg') }}" style="width:100%;height:100%;object-fit:cover;object-position:top;">
        @else
            <i data-lucide="user" style="width:clamp(24px,3.5vw,36px);height:clamp(24px,3.5vw,36px);color:rgba(107,26,42,0.25);"></i>
        @endif
    </div>

    {{-- Arch 3 — center tall --}}
    <div style="width:clamp(130px,16vw,210px);height:clamp(210px,32vh,320px);border-radius:999px 999px 0 0;background:linear-gradient(160deg,#6B1A2A,#8B2A3E);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;flex-shrink:0;overflow:hidden;box-shadow:0 -8px 40px rgba(107,26,42,0.35);">
        @if(file_exists(public_path('products/red-milk-dress.jpeg')))
            <img src="{{ asset('products/red-milk-dress.jpeg') }}" style="width:100%;height:100%;object-fit:cover;object-position:top;">
        @else
            <i data-lucide="shirt" style="width:clamp(28px,4vw,44px);height:clamp(28px,4vw,44px);color:rgba(255,255,255,0.35);"></i>
            <span style="font-family:'Cormorant Garamond',serif;font-size:clamp(0.6rem,1vw,0.8rem);color:rgba(255,255,255,0.45);letter-spacing:0.15em;text-transform:uppercase;">Skar</span>
        @endif
    </div>

    {{-- Arch 4 --}}
    <div style="width:clamp(110px,13vw,175px);height:clamp(170px,24vh,260px);border-radius:999px 999px 0 0;background:linear-gradient(160deg,#c8bfb0,#b8afa0);display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;">
        @if(file_exists(public_path('products/silver-dress.jpeg')))
            <img src="{{ asset('products/silver-dress.jpeg') }}" style="width:100%;height:100%;object-fit:cover;object-position:top;">
        @else
            <i data-lucide="user" style="width:clamp(24px,3.5vw,36px);height:clamp(24px,3.5vw,36px);color:rgba(107,26,42,0.25);"></i>
        @endif
    </div>

    {{-- Arch 5 — small --}}
    <div style="width:clamp(90px,11vw,155px);height:clamp(130px,18vh,220px);border-radius:999px 999px 0 0;background:linear-gradient(160deg,#EDE6D6,#d8cfc0);display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;">
        @if(file_exists(public_path('products/yellow-kimono.jpeg')))
            <img src="{{ asset('products/yellow-kimono.jpeg') }}" style="width:100%;height:100%;object-fit:cover;object-position:top;">
        @else
            <i data-lucide="user" style="width:clamp(20px,3vw,32px);height:clamp(20px,3vw,32px);color:rgba(107,26,42,0.25);"></i>
        @endif
    </div>
  </div>
</section>
<style>
@media(max-width:480px){
    section[data-light-bg] > div:last-child > div:first-child,
    section[data-light-bg] > div:last-child > div:last-child { display:none!important; }
}
</style>

{{-- ═══ MARQUEE ═══ --}}
<div style="background:#6B1A2A;padding:14px 0;overflow:hidden;" data-aos="fade-in">
  <div class="marquee-track" style="font-size:0.72rem;font-weight:700;letter-spacing:0.25em;text-transform:uppercase;color:#FAF7F2;opacity:0.85;">
    <span>Free Delivery Within Abuja</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
    <span>New Arrivals Weekly</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
    <span>Premium Quality</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
    <span>Made in Nigeria</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
    <span>Free Returns</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
    <span>Skar Apparel — Abuja</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
    <span>Free Delivery Within Abuja</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
    <span>New Arrivals Weekly</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
    <span>Premium Quality</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
    <span>Made in Nigeria</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
    <span>Free Returns</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
    <span>Skar Apparel — Abuja</span><span style="opacity:0.3;margin:0 1.5rem;">&#10022;</span>
  </div>
</div>
{{-- ═══ ABOUT US ═══ --}}
{{-- ═══ ABOUT US ═══ --}}
<section style="background:#6B1A2A;padding:7rem 1.5rem;position:relative;overflow:hidden;" data-aos="fade-up">

  {{-- Decorative blobs --}}
  <div style="position:absolute;top:-80px;right:-80px;width:400px;height:400px;border-radius:50%;background:rgba(255,255,255,0.04);"></div>
  <div style="position:absolute;bottom:-60px;left:-40px;width:280px;height:280px;border-radius:50%;background:rgba(255,255,255,0.03);"></div>
  <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:600px;height:600px;border-radius:50%;background:rgba(255,255,255,0.015);pointer-events:none;"></div>

  <div style="max-width:1280px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:6rem;align-items:center;position:relative;z-index:1;">

    {{-- Left: Text --}}
    <div>
      <p style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.45em;color:rgba(250,247,242,0.45);font-weight:600;margin-bottom:1rem;">Our Story</p>

      <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.4rem,4vw,4rem);font-weight:700;color:#FAF7F2;line-height:1.08;margin-bottom:1.6rem;">
        Born in Abuja.<br>
        <span style="color:rgba(250,247,242,0.5);">Worn Everywhere.</span>
      </h2>

      {{-- Divider --}}
      <div style="width:48px;height:2px;background:rgba(250,247,242,0.25);margin-bottom:1.6rem;border-radius:999px;"></div>

      <p style="font-size:0.95rem;color:rgba(250,247,242,0.7);line-height:1.9;margin-bottom:1.2rem;">Skar Apparel was founded with one belief — that Nigerian women deserve fashion that is both world-class and deeply rooted in identity. We blend contemporary silhouettes with the boldness of African style.</p>
      <p style="font-size:0.95rem;color:rgba(250,247,242,0.7);line-height:1.9;margin-bottom:2.5rem;">Every piece is thoughtfully crafted — from our signature dresses to our tailored trousers — designed to make you feel powerful, seen, and unstoppable.</p>

      {{-- Stats --}}
      <div style="display:flex;gap:2.5rem;margin-bottom:2.8rem;padding:1.5rem 0;border-top:1px solid rgba(255,255,255,0.08);border-bottom:1px solid rgba(255,255,255,0.08);">
        <div>
          <p style="font-family:'Cormorant Garamond',serif;font-size:2.6rem;font-weight:700;color:#FAF7F2;line-height:1;">500+</p>
          <p style="font-size:0.68rem;color:rgba(250,247,242,0.45);text-transform:uppercase;letter-spacing:0.12em;margin-top:5px;">Happy Clients</p>
        </div>
        <div style="width:1px;background:rgba(255,255,255,0.08);"></div>
        <div>
          <p style="font-family:'Cormorant Garamond',serif;font-size:2.6rem;font-weight:700;color:#FAF7F2;line-height:1;">4+</p>
          <p style="font-size:0.68rem;color:rgba(250,247,242,0.45);text-transform:uppercase;letter-spacing:0.12em;margin-top:5px;">Years</p>
        </div>
        <div style="width:1px;background:rgba(255,255,255,0.08);"></div>
        <div>
          <p style="font-family:'Cormorant Garamond',serif;font-size:2.6rem;font-weight:700;color:#FAF7F2;line-height:1;">100%</p>
          <p style="font-size:0.68rem;color:rgba(250,247,242,0.45);text-transform:uppercase;letter-spacing:0.12em;margin-top:5px;">Made in Nigeria</p>
        </div>
      </div>

      <a href="{{ route('about') }}"
        style="display:inline-flex;align-items:center;gap:10px;border-radius:999px;padding:14px 32px;background:#FAF7F2;color:#6B1A2A;font-size:0.875rem;font-weight:700;text-decoration:none;box-shadow:0 8px 30px rgba(0,0,0,0.25);transition:all 0.2s;"
        onmouseover="this.style.background='#EDE6D6';this.style.transform='translateY(-2px)'"
        onmouseout="this.style.background='#FAF7F2';this.style.transform='translateY(0)'">
        Meet Sarah Kefas <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>
      </a>
    </div>

    {{-- Right: Single Large Image --}}
    <div style="position:relative;">

      {{-- Decorative border frame --}}
      <div style="position:absolute;top:-16px;left:-16px;right:16px;bottom:16px;border:1px solid rgba(255,255,255,0.12);border-radius:28px;pointer-events:none;z-index:0;"></div>

      {{-- Image --}}
      <div style="border-radius:24px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,0.5);position:relative;z-index:1;aspect-ratio:4/5;">
        <img
          src="{{ asset('skar-tailor.jpg')}}"
          alt="Skar Apparel — Born in Abuja"
          style="width:100%;height:100%;object-fit:cover;object-position:top;transition:transform 0.6s ease;"
          onmouseover="this.style.transform='scale(1.04)'"
          onmouseout="this.style.transform='scale(1)'"
        >
        {{-- Bottom gradient overlay --}}
        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(107,26,42,0.45) 0%,transparent 50%);pointer-events:none;"></div>

        {{-- Badge on image --}}
        <div style="position:absolute;bottom:20px;left:20px;background:rgba(255,255,255,0.12);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.2);border-radius:999px;padding:8px 16px;display:flex;align-items:center;gap:8px;">
          <div style="width:8px;height:8px;border-radius:50%;background:#4ade80;box-shadow:0 0 8px #4ade80;"></div>
          <span style="font-size:0.72rem;color:#FAF7F2;font-weight:600;letter-spacing:0.05em;">Crafted with purpose</span>
        </div>
      </div>

    </div>

  </div>
</section>
</section>

{{-- ═══ CATEGORIES + TAILOR ═══ --}}
<section style="background:#FAF7F2;padding:clamp(3rem,6vw,6rem) 1.25rem;" data-aos="fade-up">
  <div style="max-width:1280px;margin:0 auto;">

    {{-- Section header --}}
    <div style="text-align:center;margin-bottom:2.5rem;">
      <p style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.35em;color:#6B1A2A;font-weight:600;margin-bottom:6px;">Browse</p>
      <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(2rem,4vw,2.8rem);font-weight:700;color:#1a1a1a;">Shop by Category</h2>
    </div>

    {{-- Main grid: categories + tailor form --}}
    <div style="display:grid;grid-template-columns:1fr;gap:2rem;">

      {{-- Category cards --}}
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:clamp(8px,2vw,16px);">

        <a href="{{ route('shop.index', ['category'=>'dresses']) }}"
           style="display:block;text-decoration:none;border-radius:16px;overflow:hidden;border:2px solid #e0d8c8;transition:all 0.25s;"
           onmouseover="this.style.borderColor='#6B1A2A';this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(107,26,42,0.15)'"
           onmouseout="this.style.borderColor='#e0d8c8';this.style.transform='translateY(0)';this.style.boxShadow='none'">
          <div style="aspect-ratio:2/3;background:linear-gradient(160deg,#6B1A2A 0%,#8B2A3E 55%,#EDE6D6 100%);display:flex;align-items:flex-end;padding:1rem;">
            <div>
              <i data-lucide="sparkles" style="width:18px;height:18px;color:rgba(250,247,242,0.6);margin-bottom:5px;"></i>
              <p style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.2rem,2.5vw,1.6rem);font-weight:700;color:#FAF7F2;line-height:1.1;">Dresses</p>
              <p style="font-size:0.65rem;color:rgba(250,247,242,0.6);margin-top:3px;text-transform:uppercase;letter-spacing:0.1em;">Shop &#8594;</p>
            </div>
          </div>
        </a>

        <a href="{{ route('shop.index', ['category'=>'bottoms']) }}"
           style="display:block;text-decoration:none;border-radius:16px;overflow:hidden;border:2px solid #e0d8c8;transition:all 0.25s;margin-top:clamp(16px,3vw,32px);"
           onmouseover="this.style.borderColor='#6B1A2A';this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(107,26,42,0.15)'"
           onmouseout="this.style.borderColor='#e0d8c8';this.style.transform='translateY(0)';this.style.boxShadow='none'">
          <div style="aspect-ratio:2/3;background:linear-gradient(160deg,#1a1a1a 0%,#3a2a2e 55%,#EDE6D6 100%);display:flex;align-items:flex-end;padding:1rem;">
            <div>
              <i data-lucide="scissors" style="width:18px;height:18px;color:rgba(250,247,242,0.6);margin-bottom:5px;"></i>
              <p style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.2rem,2.5vw,1.6rem);font-weight:700;color:#FAF7F2;line-height:1.1;">Trousers</p>
              <p style="font-size:0.65rem;color:rgba(250,247,242,0.6);margin-top:3px;text-transform:uppercase;letter-spacing:0.1em;">Shop &#8594;</p>
            </div>
          </div>
        </a>

        <a href="{{ route('shop.index', ['category'=>'dresses']) }}"
           style="display:block;text-decoration:none;border-radius:16px;overflow:hidden;border:2px solid #e0d8c8;transition:all 0.25s;"
           onmouseover="this.style.borderColor='#6B1A2A';this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(107,26,42,0.15)'"
           onmouseout="this.style.borderColor='#e0d8c8';this.style.transform='translateY(0)';this.style.boxShadow='none'">
          <div style="aspect-ratio:2/3;background:linear-gradient(160deg,#4e1220 0%,#6B1A2A 40%,#c8bfb0 100%);display:flex;align-items:flex-end;padding:1rem;">
            <div>
              <i data-lucide="star" style="width:18px;height:18px;color:rgba(250,247,242,0.6);margin-bottom:5px;"></i>
              <p style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.2rem,2.5vw,1.6rem);font-weight:700;color:#FAF7F2;line-height:1.1;">Gowns</p>
              <p style="font-size:0.65rem;color:rgba(250,247,242,0.6);margin-top:3px;text-transform:uppercase;letter-spacing:0.1em;">Shop &#8594;</p>
            </div>
          </div>
        </a>
      </div>

      {{-- Tailor form — full width below on mobile, inline on desktop --}}
      <div style="background:#6B1A2A;border-radius:20px;padding:clamp(1.5rem,3vw,2rem);color:#FAF7F2;">
        <div style="display:grid;grid-template-columns:1fr;gap:1.5rem;">
          <div>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:0.5rem;">
              <i data-lucide="scissors" style="width:16px;height:16px;color:rgba(250,247,242,0.6);"></i>
              <p style="font-size:0.62rem;text-transform:uppercase;letter-spacing:0.3em;color:rgba(250,247,242,0.5);">Custom Made</p>
            </div>
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.4rem,2.5vw,1.8rem);font-weight:700;margin-bottom:0.4rem;">Talk to Our Tailors</h3>
            <p style="font-size:0.82rem;color:rgba(250,247,242,0.65);line-height:1.6;">Have a design in mind? Send us your details and we'll bring it to life — for any style, any body.</p>
          </div>
          <form id="tailor-form" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;" onsubmit="sendTailorToWhatsApp(event)">
            <div>
              <label style="font-size:0.68rem;color:rgba(250,247,242,0.5);display:flex;align-items:center;gap:4px;margin-bottom:5px;"><i data-lucide="user" style="width:11px;height:11px;"></i> Your Name</label>
              <input type="text" id="tailor-name" placeholder="e.g. Emeka or Amaka" required style="width:100%;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:10px;padding:10px 14px;color:#FAF7F2;font-size:0.85rem;outline:none;" onfocus="this.style.borderColor='rgba(255,255,255,0.5)'" onblur="this.style.borderColor='rgba(255,255,255,0.2)'">
            </div>
            <div>
              <label style="font-size:0.68rem;color:rgba(250,247,242,0.5);display:flex;align-items:center;gap:4px;margin-bottom:5px;"><i data-lucide="map-pin" style="width:11px;height:11px;"></i> Location</label>
              <input type="text" id="tailor-location" placeholder="e.g. Wuse, Abuja" required style="width:100%;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:10px;padding:10px 14px;color:#FAF7F2;font-size:0.85rem;outline:none;" onfocus="this.style.borderColor='rgba(255,255,255,0.5)'" onblur="this.style.borderColor='rgba(255,255,255,0.2)'">
            </div>
            <div>
              <label style="font-size:0.68rem;color:rgba(250,247,242,0.5);display:flex;align-items:center;gap:4px;margin-bottom:5px;"><i data-lucide="upload-cloud" style="width:11px;height:11px;"></i> Upload Sample</label>
              <label style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.08);border:1px dashed rgba(255,255,255,0.25);border-radius:10px;padding:10px 14px;cursor:pointer;font-size:0.8rem;color:rgba(250,247,242,0.55);">
                <i data-lucide="image-plus" style="width:16px;height:16px;flex-shrink:0;"></i><span id="tailor-file-label">Choose file</span>
                <input type="file" id="tailor-file" accept="image/*" style="display:none;" onchange="document.getElementById('tailor-file-label').textContent=this.files[0]?this.files[0].name:'Choose file'">
              </label>
            </div>
            <div style="display:flex;align-items:flex-end;">
              <button type="submit" style="width:100%;background:#FAF7F2;color:#6B1A2A;border:none;border-radius:999px;padding:11px;font-size:0.85rem;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;" onmouseover="this.style.background='#EDE6D6'" onmouseout="this.style.background='#FAF7F2'">
                <svg viewBox="0 0 24 24" style="width:15px;height:15px;fill:#6B1A2A;" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Send via WhatsApp
              </button>
            </div>
          </form>
          <script>
          function sendTailorToWhatsApp(e) {
              e.preventDefault();
              var name = document.getElementById('tailor-name').value;
              var location = document.getElementById('tailor-location').value;
              var file = document.getElementById('tailor-file').files[0];
              var msg = "Hi Skar Apparel! I'd like a custom piece.\n\n*Name:* " + name + "\n*Location:* " + location;
              if (file) msg += "\n*Sample:* " + file.name + " (I'll send the image separately)";
              msg += "\n\nPlease get back to me. Thank you!";
              var waNumber = "2349057762486"; 
              window.open("https://wa.me/" + waNumber + "?text=" + encodeURIComponent(msg), "_blank");
          }
          </script>
        </div>
      </div>

    </div>
  </div>
</section>
{{-- SKAR APPAREL — GALLERY SECTION --}}
 

<section style="
    background: #FAF7F2;
    padding: 100px 0;
    position: relative;
    overflow: hidden;
">

    {{-- Background decorative blobs --}}
    <div style="position:absolute;top:-80px;right:-80px;width:400px;height:400px;border-radius:50%;background:rgba(107,26,42,0.04);pointer-events:none;"></div>
    <div style="position:absolute;bottom:-100px;left:-60px;width:300px;height:300px;border-radius:50%;background:rgba(107,26,42,0.06);pointer-events:none;"></div>

    <div style="max-width:1200px;margin:0 auto;padding:0 2rem;">

        {{-- Section Header --}}
        <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:60px;flex-wrap:wrap;gap:20px;">
            <div>
                <p style="font-size:0.7rem;letter-spacing:0.3em;text-transform:uppercase;color:#6B1A2A;font-weight:700;margin-bottom:12px;">Our Collection</p>
                <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.5rem,5vw,4rem);font-weight:700;color:#1a1a1a;line-height:1.05;margin:0;">
                    Crafted With<br>
                    <span style="color:#6B1A2A;font-style:italic;">Intention</span>
                </h2>
            </div>
            <div style="width:120px;height:1px;background:linear-gradient(to right,#6B1A2A,transparent);margin-bottom:12px;"></div>
        </div>

        {{-- Main Gallery Grid --}}
     {{-- Main Gallery Grid --}}
<div style="display:grid;grid-template-columns:repeat(12,1fr);grid-template-rows:auto;gap:16px;">

    {{-- Card 1 — Large Left --}}
    <div style="grid-column:span 5;grid-row:span 2;position:relative;border-radius:20px;overflow:hidden;background:#e8e0d5;min-height:520px;" class="skar-card">
        <div class="skar-placeholder" style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;background:linear-gradient(145deg,#EDE6D6,#d4c9b8);">
            <div style="width:60px;height:60px;border:1.5px solid rgba(107,26,42,0.3);border-radius:50%;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
                <svg width="24" height="24" fill="none" stroke="rgba(107,26,42,0.4)" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
            </div>
            <span style="font-family:'Cormorant Garamond',serif;font-size:0.85rem;color:rgba(107,26,42,0.4);letter-spacing:0.15em;text-transform:uppercase;">Gallery</span>
        </div>
        <img src="{{ asset('products/redgreendress.jpeg') }}" alt="Skar Apparel"
             style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 0.7s cubic-bezier(0.4,0,0.2,1);opacity:0;"
             class="skar-img"
             onload="this.style.opacity='1';this.previousElementSibling.style.display='none';"
             onerror="this.style.display='none';">
        {{-- Hover overlay --}}
        <div class="skar-overlay" style="position:absolute;inset:0;background:linear-gradient(to top,rgba(107,26,42,0.7) 0%,transparent 50%);opacity:0;transition:opacity 0.4s ease;">
            <div style="position:absolute;bottom:28px;left:28px;">
                <span style="display:inline-block;background:rgba(250,247,242,0.15);backdrop-filter:blur(8px);border:1px solid rgba(250,247,242,0.3);color:#FAF7F2;font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;padding:6px 16px;border-radius:999px;">View Piece</span>
            </div>
        </div>
    </div>

    {{-- Card 2 — Top Middle --}}
    <div style="grid-column:span 4;position:relative;border-radius:20px;overflow:hidden;background:#e8e0d5;min-height:250px;" class="skar-card">
        <div class="skar-placeholder" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:linear-gradient(145deg,#d4c9b8,#c8bfb0);">
            <svg width="24" height="24" fill="none" stroke="rgba(107,26,42,0.35)" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
        </div>
        <img src="{{ asset('gallery/image-2.jpg') }}" alt="Skar Apparel"
             style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 0.7s cubic-bezier(0.4,0,0.2,1);opacity:0;"
             class="skar-img"
             onload="this.style.opacity='1';this.previousElementSibling.style.display='none';"
             onerror="this.style.display='none';">
        <div class="skar-overlay" style="position:absolute;inset:0;background:rgba(107,26,42,0.45);opacity:0;transition:opacity 0.4s ease;"></div>
    </div>

    {{-- Card 3 — Top Right --}}
    <div style="grid-column:span 3;position:relative;border-radius:20px;overflow:hidden;background:#e8e0d5;min-height:250px;" class="skar-card">
        <div class="skar-placeholder" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:linear-gradient(145deg,#c8bfb0,#bbb2a2);">
            <svg width="24" height="24" fill="none" stroke="rgba(107,26,42,0.35)" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
        </div>
        <img src="{{ asset('gallery/image-3.jpg') }}" alt="Skar Apparel"
             style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 0.7s cubic-bezier(0.4,0,0.2,1);opacity:0;"
             class="skar-img"
             onload="this.style.opacity='1';this.previousElementSibling.style.display='none';"
             onerror="this.style.display='none';">
        <div style="position:absolute;top:16px;right:16px;background:rgba(107,26,42,0.88);color:#FAF7F2;font-size:0.6rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:5px 12px;border-radius:999px;">New</div>
        <div class="skar-overlay" style="position:absolute;inset:0;background:rgba(107,26,42,0.45);opacity:0;transition:opacity 0.4s ease;"></div>
    </div>

    {{-- Card 4 — Bottom Middle --}}
    <div style="grid-column:span 4;position:relative;border-radius:20px;overflow:hidden;background:#e8e0d5;min-height:250px;" class="skar-card">
        <div class="skar-placeholder" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:linear-gradient(145deg,#EDE6D6,#d4c9b8);">
            <svg width="24" height="24" fill="none" stroke="rgba(107,26,42,0.35)" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
        </div>
        <img src="{{ asset('gallery/image-4.jpg') }}" alt="Skar Apparel"
             style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 0.7s cubic-bezier(0.4,0,0.2,1);opacity:0;"
             class="skar-img"
             onload="this.style.opacity='1';this.previousElementSibling.style.display='none';"
             onerror="this.style.display='none';">
        <div class="skar-overlay" style="position:absolute;inset:0;background:rgba(107,26,42,0.45);opacity:0;transition:opacity 0.4s ease;"></div>
    </div>

    {{-- Card 5 — Bottom Right --}}
    <div style="grid-column:span 3;position:relative;border-radius:20px;overflow:hidden;background:#e8e0d5;min-height:250px;" class="skar-card">
        <div class="skar-placeholder" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:linear-gradient(145deg,#bbb2a2,#afa79a);">
            <svg width="24" height="24" fill="none" stroke="rgba(107,26,42,0.35)" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
        </div>
        <img src="{{ asset('gallery/image-5.jpg') }}" alt="Skar Apparel"
             style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 0.7s cubic-bezier(0.4,0,0.2,1);opacity:0;"
             class="skar-img"
             onload="this.style.opacity='1';this.previousElementSibling.style.display='none';"
             onerror="this.style.display='none';">
        <div class="skar-overlay" style="position:absolute;inset:0;background:rgba(107,26,42,0.45);opacity:0;transition:opacity 0.4s ease;"></div>
    </div>

</div>
</section>

<style>
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&display=swap');

.skar-card {
    cursor: pointer;
    transition: transform 0.4s cubic-bezier(0.4,0,0.2,1);
}
.skar-card:hover {
    transform: translateY(-4px);
}
.skar-card:hover .skar-img {
    transform: scale(1.06);
}
.skar-card:hover .skar-overlay {
    opacity: 1 !important;
}

@media (max-width: 768px) {
    .skar-card[style*="grid-column:span 5"],
    .skar-card[style*="grid-column:span 4"],
    .skar-card[style*="grid-column:span 3"] {
        grid-column: span 12 !important;
        min-height: 220px !important;
    }
}
</style>

{{-- ═══ LATEST ARRIVALS CAROUSEL (cinematic) ═══ --}}
@if($featured->count())
<section style="background:#1a1a1a;padding:5rem 0;overflow:hidden;" data-aos="fade-up">
  <div style="max-width:1280px;margin:0 auto;padding:0 1.25rem;margin-bottom:2.5rem;display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
    <div>
      <p style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.3em;color:rgba(250,247,242,0.4);font-weight:600;margin-bottom:6px;">Just In</p>
      <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.8rem,4vw,2.5rem);font-weight:700;color:#FAF7F2;">Latest Arrivals</h2>
    </div>
    <div style="display:flex;align-items:center;gap:16px;">
      <span id="cinema-counter" style="font-family:'Cormorant Garamond',serif;font-size:1.1rem;color:rgba(250,247,242,0.4);">1 / {{ $featured->count() }}</span>
      <button onclick="cinemaNav(-1)" style="width:44px;height:44px;border-radius:50%;border:1px solid rgba(255,255,255,0.2);background:none;color:#FAF7F2;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;" onmouseover="this.style.background='#6B1A2A';this.style.borderColor='#6B1A2A'" onmouseout="this.style.background='none';this.style.borderColor='rgba(255,255,255,0.2)'"><i data-lucide="arrow-left" style="width:18px;height:18px;"></i></button>
      <button onclick="cinemaNav(1)" style="width:44px;height:44px;border-radius:50%;border:1px solid rgba(255,255,255,0.2);background:none;color:#FAF7F2;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;" onmouseover="this.style.background='#6B1A2A';this.style.borderColor='#6B1A2A'" onmouseout="this.style.background='none';this.style.borderColor='rgba(255,255,255,0.2)'"><i data-lucide="arrow-right" style="width:18px;height:18px;"></i></button>
    </div>
  </div>

  {{-- Cinematic stage --}}
  <div style="position:relative;overflow:hidden;">
    <div id="cinema-track" style="display:flex;transition:transform 0.7s cubic-bezier(0.4,0,0.2,1);">
      @foreach($featured as $i => $product)
      <div style="min-width:100%;padding:0 1.25rem;display:flex;justify-content:center;">
        <div style="display:grid;grid-template-columns:1fr 1fr;max-width:900px;width:100%;gap:0;border-radius:24px;overflow:hidden;box-shadow:0 32px 80px rgba(0,0,0,0.5);">
          {{-- Image --}}
          <div style="aspect-ratio:3/4;background:linear-gradient(135deg,#EDE6D6,#c8bfb0);overflow:hidden;position:relative;">
            @if($product->image)
              <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;">
            @else
              <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:12px;">
                <i data-lucide="shirt" style="width:64px;height:64px;color:rgba(107,26,42,0.2);"></i>
                <span style="font-family:'Cormorant Garamond', serif;font-size:0.8rem;color:rgba(107,26,42,0.3);letter-spacing:0.1em;text-transform:uppercase;">Skar Apparel</span>
              </div>
            @endif
            <div style="position:absolute;top:16px;left:16px;background:rgba(107,26,42,0.88);color:#FAF7F2;font-size:0.62rem;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;padding:4px 12px;border-radius:999px;">{{ $product->category->name }}</div>
          </div>
          {{-- Info --}}
          <div style="background:#FAF7F2;padding:clamp(1.5rem,4vw,3rem);display:flex;flex-direction:column;justify-content:center;">
            <p style="font-size:0.65rem;text-transform:uppercase;letter-spacing:0.2em;color:#6B1A2A;font-weight:600;margin-bottom:0.8rem;">{{ $product->category->name }}</p>
            <h3 style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.6rem,3vw,2.4rem);font-weight:700;color:#1a1a1a;line-height:1.15;margin-bottom:1rem;">{{ $product->name }}</h3>
            @if($product->description)
            <p style="font-size:0.875rem;color:#7a6a5a;line-height:1.7;margin-bottom:1.5rem;">{{ Str::limit($product->description, 120) }}</p>
            @endif
            <p style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.8rem,3vw,2.5rem);font-weight:700;color:#6B1A2A;margin-bottom:1.5rem;">&#8358;{{ number_format($product->price, 0) }}</p>
            <p style="font-size:0.78rem;margin-bottom:1.5rem;color:{{ $product->stock > 0 ? '#4a7c59' : '#c0392b' }};font-weight:600;">
              {{ $product->stock > 0 ? $product->stock.' in stock' : 'Out of stock' }}
            </p>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
              <a href="{{ route('shop.show', $product->slug) }}" style="display:inline-flex;align-items:center;gap:6px;background:#6B1A2A;color:#FAF7F2;border-radius:999px;padding:11px 24px;font-size:0.82rem;font-weight:700;text-decoration:none;" onmouseover="this.style.background='#4e1220'" onmouseout="this.style.background='#6B1A2A'">
                <i data-lucide="eye" style="width:14px;height:14px;"></i> View Item
              </a>
              @auth
              <form method="POST" action="{{ route('cart.add', $product) }}" style="display:inline;">
                @csrf<input type="hidden" name="quantity" value="1">
                <button type="submit" style="display:inline-flex;align-items:center;gap:6px;border:2px solid #6B1A2A;color:#6B1A2A;border-radius:999px;padding:9px 20px;font-size:0.82rem;font-weight:700;background:none;cursor:pointer;" onmouseover="this.style.background='#6B1A2A';this.style.color='#FAF7F2'" onmouseout="this.style.background='none';this.style.color='#6B1A2A'">
                  <i data-lucide="shopping-bag" style="width:14px;height:14px;"></i> Add to Cart
                </button>
              </form>
              @endauth
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  {{-- Dot indicators --}}
  <div style="display:flex;justify-content:center;gap:8px;margin-top:2rem;" id="cinema-dots">
    @foreach($featured as $i => $product)
    <button onclick="cinemaGo({{ $i }})" style="width:{{ $i===0 ? '24' : '8' }}px;height:8px;border-radius:999px;border:none;background:{{ $i===0 ? '#6B1A2A' : 'rgba(250,247,242,0.3)' }};cursor:pointer;transition:all 0.3s;padding:0;" id="dot-{{ $i }}"></button>
    @endforeach
  </div>
</section>

<script>
var cinemaIndex = 0;
var cinemaTotalItems = {{ $featured->count() }};
function cinemaGo(n) {
    cinemaIndex = n;
    document.getElementById('cinema-track').style.transform = 'translateX(-' + (n * 100) + '%)';
    document.getElementById('cinema-counter').textContent = (n + 1) + ' / ' + cinemaTotalItems;
    document.querySelectorAll('#cinema-dots button').forEach(function(d, i) {
        d.style.width = i === n ? '24px' : '8px';
        d.style.background = i === n ? '#6B1A2A' : 'rgba(250,247,242,0.3)';
    });
}
function cinemaNav(dir) {
    var next = (cinemaIndex + dir + cinemaTotalItems) % cinemaTotalItems;
    cinemaGo(next);
}
// Auto-advance every 5s
setInterval(function(){ cinemaNav(1); }, 5000);
</script>
@endif

{{-- ═══ VALUES ═══ --}}
<section style="background:#1a1a1a;padding:5rem 1.5rem;">
  <div style="max-width:1280px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:3rem;">
      <p style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.3em;color:rgba(250,247,242,0.4);font-weight:600;margin-bottom:8px;">What We Stand For</p>
      <h2 style="font-family:'Cormorant Garamond',serif;font-size:2.8rem;font-weight:700;color:#FAF7F2;">Our Values</h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;">
      <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:2rem;">
        <div style="width:44px;height:44px;border-radius:12px;background:#6B1A2A;display:flex;align-items:center;justify-content:center;margin-bottom:1.2rem;"><i data-lucide="gem" style="width:20px;height:20px;color:#FAF7F2;"></i></div>
        <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-weight:700;color:#FAF7F2;margin-bottom:0.8rem;">Craftsmanship</h3>
        <p style="font-size:0.875rem;color:rgba(250,247,242,0.55);line-height:1.7;">Every stitch is intentional. We take pride in the quality of every garment we produce.</p>
      </div>
      <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:2rem;">
        <div style="width:44px;height:44px;border-radius:12px;background:#6B1A2A;display:flex;align-items:center;justify-content:center;margin-bottom:1.2rem;"><i data-lucide="fingerprint" style="width:20px;height:20px;color:#FAF7F2;"></i></div>
        <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-weight:700;color:#FAF7F2;margin-bottom:0.8rem;">Authenticity</h3>
        <p style="font-size:0.875rem;color:rgba(250,247,242,0.55);line-height:1.7;">We celebrate Nigerian identity and culture in every design we create.</p>
      </div>
      <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:2rem;">
        <div style="width:44px;height:44px;border-radius:12px;background:#6B1A2A;display:flex;align-items:center;justify-content:center;margin-bottom:1.2rem;"><i data-lucide="zap" style="width:20px;height:20px;color:#FAF7F2;"></i></div>
        <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-weight:700;color:#FAF7F2;margin-bottom:0.8rem;">Empowerment</h3>
        <p style="font-size:0.875rem;color:rgba(250,247,242,0.55);line-height:1.7;">We dress women to feel powerful, confident, and unapologetically themselves.</p>
      </div>
    </div>
  </div>
</section>

{{-- ═══ TESTIMONIALS ═══ --}}
<section style="background:#FAF7F2;padding:clamp(3rem,6vw,6rem) 1.25rem;overflow:hidden;">
  <div style="max-width:1280px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:3rem;" data-aos="fade-up">
      <p style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.35em;color:#6B1A2A;font-weight:600;margin-bottom:6px;">What They Say</p>
      <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.8rem,4vw,2.8rem);font-weight:700;color:#1a1a1a;">Styled by Skar</h2>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem;">

      {{-- Testimonial 1 --}}
      <div data-aos="fade-up" data-aos-delay="0" style="position:relative;background:#6B1A2A;border-radius:24px;padding:2rem;color:#FAF7F2;overflow:hidden;">
        <div style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.05);"></div>
        <div style="font-family:'Cormorant Garamond',serif;font-size:4rem;color:rgba(255,255,255,0.15);line-height:1;margin-bottom:0.5rem;">"</div>
        <p style="font-size:0.95rem;line-height:1.8;color:rgba(250,247,242,0.85);margin-bottom:1.5rem;position:relative;z-index:1;">Skar Apparel made my wedding outfit and I've never felt more beautiful. The attention to detail is unmatched. Every stitch was perfect.</p>
        <div style="display:flex;align-items:center;gap:12px;position:relative;z-index:1;">
          <div style="width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,0.15);border:2px solid rgba(255,255,255,0.3);display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-weight:700;font-size:1rem;flex-shrink:0;">A</div>
          <div>
            <p style="font-weight:600;font-size:0.9rem;">Adaeze Okonkwo</p>
            <p style="font-size:0.72rem;color:rgba(250,247,242,0.5);">Bride, Abuja</p>
          </div>
          <div style="margin-left:auto;display:flex;gap:2px;">
            @for($i=0;$i<5;$i++)<i data-lucide="star" style="width:12px;height:12px;color:#fbbf24;fill:#fbbf24;"></i>@endfor
          </div>
        </div>
      </div>

      {{-- Testimonial 2 — large center card --}}
      <div data-aos="fade-up" data-aos-delay="100" style="position:relative;background:#EDE6D6;border-radius:24px;padding:2rem;overflow:hidden;border:2px solid #e0d8c8;">
        <div style="position:absolute;bottom:-30px;left:-30px;width:120px;height:120px;border-radius:50%;background:rgba(107,26,42,0.06);"></div>
        <div style="font-family:'Cormorant Garamond',serif;font-size:4rem;color:rgba(107,26,42,0.15);line-height:1;margin-bottom:0.5rem;">"</div>
        <p style="font-size:0.95rem;line-height:1.8;color:#4a3a2a;margin-bottom:1.5rem;position:relative;z-index:1;">I ordered a custom ankara baggy trouser and the result was devine. Skar Apparel understands style for every body type. Highly recommend for men too!</p>
        <div style="display:flex;align-items:center;gap:12px;position:relative;z-index:1;">
          <div style="width:42px;height:42px;border-radius:50%;background:#6B1A2A;display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-weight:700;font-size:1rem;color:#FAF7F2;flex-shrink:0;">C</div>
          <div>
            <p style="font-weight:600;font-size:0.9rem;color:#1a1a1a;">Asase James</p>
            <p style="font-size:0.72rem;color:#9a8a7a;">Business Executive, Abuja</p>
          </div>
          <div style="margin-left:auto;display:flex;gap:2px;">
            @for($i=0;$i<5;$i++)<i data-lucide="star" style="width:12px;height:12px;color:#6B1A2A;fill:#6B1A2A;"></i>@endfor
          </div>
        </div>
      </div>

      {{-- Testimonial 3 --}}
      <div data-aos="fade-up" data-aos-delay="200" style="position:relative;background:#1a1a1a;border-radius:24px;padding:2rem;color:#FAF7F2;overflow:hidden;">
        <div style="position:absolute;top:-20px;left:-20px;width:80px;height:80px;border-radius:50%;background:rgba(107,26,42,0.3);"></div>
        <div style="font-family:'Cormorant Garamond',serif;font-size:4rem;color:rgba(255,255,255,0.1);line-height:1;margin-bottom:0.5rem;">"</div>
        <p style="font-size:0.95rem;line-height:1.8;color:rgba(250,247,242,0.8);margin-bottom:1.5rem;position:relative;z-index:1;">The quality is premium and the turnaround was fast. I sent my inspo image and they delivered exactly what I envisioned. Skar is the real deal.</p>
        <div style="display:flex;align-items:center;gap:12px;position:relative;z-index:1;">
          <div style="width:42px;height:42px;border-radius:50%;background:rgba(107,26,42,0.5);border:2px solid rgba(107,26,42,0.8);display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-weight:700;font-size:1rem;flex-shrink:0;">F</div>
          <div>
            <p style="font-weight:600;font-size:0.9rem;">Fatima Aliyu</p>
            <p style="font-size:0.72rem;color:rgba(250,247,242,0.4);">Fashion Blogger, Abuja</p>
          </div>
          <div style="margin-left:auto;display:flex;gap:2px;">
            @for($i=0;$i<5;$i++)<i data-lucide="star" style="width:12px;height:12px;color:#fbbf24;fill:#fbbf24;"></i>@endfor
          </div>
        </div>
      </div>

    </div>

    {{-- Bottom quote strip --}}
    <div data-aos="fade-up" data-aos-delay="300" style="margin-top:2.5rem;background:#6B1A2A;border-radius:20px;padding:2rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
      <div>
        <p style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.2rem,2.5vw,1.6rem);font-weight:700;color:#FAF7F2;">"Every outfit tells a story. Let yours be unforgettable."</p>
        <p style="font-size:0.78rem;color:rgba(250,247,242,0.5);margin-top:4px;">— Sarah Kefas, Founder</p>
      </div>
      <a href="{{ route('shop.index') }}" style="display:inline-flex;align-items:center;gap:8px;background:#FAF7F2;color:#6B1A2A;border-radius:999px;padding:11px 24px;font-size:0.82rem;font-weight:700;text-decoration:none;white-space:nowrap;" onmouseover="this.style.background='#EDE6D6'" onmouseout="this.style.background='#FAF7F2'">
        <i data-lucide="shopping-bag" style="width:14px;height:14px;"></i> Shop Now
      </a>
    </div>
  </div>
</section>

{{-- ═══ CTA ═══ --}}
<section style="background:#6B1A2A;padding:6rem 1rem;text-align:center;position:relative;overflow:hidden;">
  <div style="position:absolute;top:-60px;right:-60px;width:280px;height:280px;border-radius:50%;background:rgba(255,255,255,0.04);"></div>
  <div style="position:relative;z-index:1;">
    <p style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.4em;color:rgba(250,247,242,0.5);margin-bottom:1rem;">Limited Time</p>
    <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(2rem,5vw,3.5rem);font-weight:700;color:#FAF7F2;margin-bottom:1rem;">Free Delivery Within Abuja</h2>
    <p style="font-size:0.9rem;color:rgba(250,247,242,0.65);margin-bottom:2.5rem;">On all orders within Abuja. No code needed.</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
      <a href="{{ route('shop.index') }}" style="display:inline-flex;align-items:center;gap:8px;border-radius:999px;padding:14px 36px;background:#FAF7F2;color:#6B1A2A;font-size:0.9rem;font-weight:700;text-decoration:none;" onmouseover="this.style.background='#EDE6D6'" onmouseout="this.style.background='#FAF7F2'"><i data-lucide="shopping-bag" style="width:16px;height:16px;"></i> Shop Now</a>
      <a href="{{ route('register') }}" style="display:inline-flex;align-items:center;gap:8px;border-radius:999px;padding:14px 36px;border:2px solid rgba(255,255,255,0.4);color:#FAF7F2;font-size:0.9rem;font-weight:600;text-decoration:none;" onmouseover="this.style.borderColor='#FAF7F2'" onmouseout="this.style.borderColor='rgba(255,255,255,0.4)'"><i data-lucide="user-plus" style="width:16px;height:16px;"></i> Join Skar</a>
    </div>
  </div>
</section>

@endsection

