@extends('layouts.app')
@section('title', 'Meet the CEO — Skar Apparel')
@section('content')

<style>
    .about-hero-grid { display:grid;
        
        grid-template-columns:1fr 1fr; 
         gap:3rem; align-items:end; }
    .about-story-grid
     { display:grid;
         grid-template-columns:1fr 1fr;
         gap:4rem; 
        align-items:center; }
        

    .about-img-grid 
    { display:grid; 
        grid-template-columns:1fr 1fr; 
        gap:12px;
     }
    .about-stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; text-align:center; }
    .about-values-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.5rem; }
    @media(max-width:900px) {
        .about-hero-grid { grid-template-columns:1fr; gap:2rem; }
        .about-story-grid { grid-template-columns:1fr; gap:2rem; }
        .about-img-grid { display:none; }
        .about-stats-grid { grid-template-columns:repeat(2,1fr); gap:1rem; }
        .about-values-grid { grid-template-columns:repeat(2,1fr); }
    }
    @media(max-width:540px) {
        .about-stats-grid { grid-template-columns:repeat(2,1fr); }
        .about-values-grid { grid-template-columns:1fr; }
    }
    .about-arch { width:clamp(200px,28vw,340px); height:clamp(260px,36vw,440px); border-radius:999px 999px 0 0; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.12); display:flex; align-items:center; justify-content:center; }
</style>

{{-- ── HERO ── --}}
<section style="background:#6B1A2A;padding:clamp(3rem,6vw,7rem) 1.25rem 0;overflow:hidden;position:relative;">
    <div style="position:absolute;top:0;right:0;width:400px;height:400px;border-radius:50%;background:rgba(255,255,255,0.03);transform:translate(30%,-30%);pointer-events:none;"></div>
    <div style="max-width:1280px;margin:0 auto;position:relative;z-index:1;">
        <div class="about-hero-grid">
            <div style="padding-bottom:clamp(2rem,4vw,4rem);">
                <p style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.4em;color:rgba(250,247,242,0.5);font-weight:600;margin-bottom:1rem;">Founder & CEO</p>
                <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(2.8rem,7vw,5rem);font-weight:700;color:#FAF7F2;line-height:1.05;margin-bottom:1.5rem;">
                    Sarah<br>Kefas
                </h1>
                <p style="font-size:clamp(0.875rem,1.5vw,1rem);color:rgba(250,247,242,0.7);line-height:1.8;max-width:480px;margin-bottom:2rem;">
                    Visionary designer, entrepreneur, and the creative force behind Skar Apparel. Sarah built this brand from a single sewing machine in Abuja into one of the most well-known boutiques across Abuja.
                </p>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <a href="{{ route('shop.index') }}" style="display:inline-flex;align-items:center;gap:8px;background:#FAF7F2;color:#6B1A2A;border-radius:999px;padding:11px 26px;font-size:0.875rem;font-weight:700;text-decoration:none;" onmouseover="this.style.background='#EDE6D6'" onmouseout="this.style.background='#FAF7F2'">
                        <i data-lucide="shopping-bag" style="width:15px;height:15px;"></i> Shop the Collection
                    </a>
                    <a href="#story" style="display:inline-flex;align-items:center;gap:8px;border:1px solid rgba(255,255,255,0.3);color:#FAF7F2;border-radius:999px;padding:11px 26px;font-size:0.875rem;font-weight:500;text-decoration:none;" onmouseover="this.style.borderColor='rgba(255,255,255,0.7)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.3)'">
                        Read Her Story
                    </a>
                </div>
            </div>
            <div style="display:flex;justify-content:center;align-items:flex-end;">
                <div class="about-arch">
                    @if(file_exists(public_path('srk.jpeg')))
                        <img src="{{ asset('srk.jpeg') }}" alt="Sarah Kefas" style="width:100%;height:100%;object-fit:cover;object-position:top;border-radius:999px 999px 0 0;">
                    @else
                        <div style="text-align:center;color:rgba(255,255,255,0.2);">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:clamp(50px,8vw,80px);height:clamp(50px,8vw,80px);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <p style="font-size:0.72rem;margin-top:10px;letter-spacing:0.1em;text-transform:uppercase;">Sarah Kefas</p>
                            <p style="font-size:0.62rem;opacity:0.5;margin-top:4px;">Place photo here</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── STATS ── --}}
<div style="background:#FAF7F2;border-bottom:1px solid #e0d8c8;">
    <div style="max-width:1280px;margin:0 auto;padding:clamp(1.5rem,3vw,2.5rem) 1.25rem;">
        <div class="about-stats-grid">
            @foreach([['50+','Happy Clients'],['3+','Years in Fashion'],['12','Collections'],['100%','Made in Nigeria']] as $stat)
            <div style="padding:1rem 0;">
                <p style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.8rem,4vw,2.5rem);font-weight:700;color:#6B1A2A;line-height:1;">{{ $stat[0] }}</p>
                <p style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.1em;color:#9a8a7a;margin-top:4px;">{{ $stat[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ── STORY ── --}}
<section id="story" style="max-width:1280px;margin:0 auto;padding:clamp(3rem,6vw,6rem) 1.25rem;">
    <div class="about-story-grid">
        {{-- Image grid (hidden on mobile) --}}
        <div class="about-img-grid">
            <div style="background:#EDE6D6;border-radius:20px;aspect-ratio:3/4;display:flex;align-items:center;justify-content:center;color:#c4b5a5;overflow:hidden;">
                @if(file_exists(public_path('studioimg.jpeg')))
                    <img src="{{ asset('studioimg.jpeg') }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                    <i data-lucide="image" style="width:40px;height:40px;"></i>
                @endif
            </div>
            <div style="display:flex;flex-direction:column;gap:12px;margin-top:40px;">
                <div style="background:#6B1A2A;border-radius:20px;aspect-ratio:1;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.3);overflow:hidden;">
                    @if(file_exists(public_path('studioimg2.jpeg')))
                        <img src="{{ asset('studioimg2.jpeg') }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <i data-lucide="image" style="width:32px;height:32px;"></i>
                    @endif
                </div>
                <div style="background:#EDE6D6;border-radius:20px;aspect-ratio:1;display:flex;align-items:center;justify-content:center;color:#c4b5a5;overflow:hidden;">
                    @if(file_exists(public_path('studioimg3.jpeg')))
                        <img src="{{ asset('studioimg3.jpeg') }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <i data-lucide="image" style="width:32px;height:32px;"></i>
                    @endif
                </div>
            </div>
        </div>

        {{-- Story text --}}
        <div>
            <p style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.3em;color:#6B1A2A;font-weight:600;margin-bottom:1rem;">Her Journey</p>
            <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.8rem,3.5vw,2.8rem);font-weight:700;color:#1a1a1a;line-height:1.15;margin-bottom:1.5rem;">From a Dream<br>to a Dynasty</h2>
            <p style="font-size:0.95rem;color:#7a6a5a;line-height:1.8;margin-bottom:1.2rem;">Sarah R. Kefas was raised in Kano, where an instinct for beauty and proportion revealed itself early. As a teenager, she had a rare gift — the ability to bring garments together in ways that felt considered, effortless, and wholly her own. The results turned heads.</p>
                <p style="font-size:0.95rem;color:#7a6a5a;line-height:1.8;margin-bottom:1.2rem;">
    She arrived in Abuja with little more than a vision: to create fashion that honoured every Nigerian, in all their depth and complexity. From a modest home studio in Karshi, she built Skar Apparel from the ground up — designing every piece by hand, with intention.
    Word travelled quickly. Within two years, Sarah had dressed some of the most influential figures in Nigeria — a testament not just to her craft, but to what happens when a designer truly sees the people she dresses.</p>
            <blockquote style="border-left:3px solid #6B1A2A;padding-left:1.2rem;margin:1.5rem 0;font-family:'Cormorant Garamond',serif;font-size:1.15rem;color:#6B1A2A;font-style:italic;line-height:1.6;">
                "Fashion is not just clothing. It is armour. It is identity. It is power."
            </blockquote>
            <div style="display:flex;align-items:center;gap:14px;margin-top:1.5rem;">
                <div style="width:46px;height:46px;border-radius:50%;background:#6B1A2A;display:flex;align-items:center;justify-content:center;color:#FAF7F2;font-family:'Cormorant Garamond',serif;font-weight:700;font-size:1.1rem;flex-shrink:0;">S</div>
                <div>
                    <p style="font-weight:600;color:#1a1a1a;font-size:0.9rem;">Sarah R. Kefas</p>
                    <p style="font-size:0.78rem;color:#9a8a7a;">Founder & CEO, Skar Apparel</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── VALUES ── --}}
<section style="background:#6B1A2A;padding:clamp(3rem,6vw,5rem) 1.25rem;">
    <div style="max-width:1280px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:2.5rem;">
            <p style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.3em;color:rgba(250,247,242,0.5);font-weight:600;margin-bottom:8px;">What We Stand For</p>
            <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.8rem,4vw,2.8rem);font-weight:700;color:#FAF7F2;">Our Values</h2>
        </div>
        <div class="about-values-grid">
            @foreach([
                ['gem','Craftsmanship','Every stitch is intentional. We take pride in the quality of every garment we produce.'],
                ['fingerprint','Authenticity','We celebrate Nigerian identity and culture in every design we create.'],
                ['zap','Empowerment','We dress people to feel powerful, confident, and unapologetically themselves.']
            ] as $v)
            <div style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);border-radius:20px;padding:clamp(1.2rem,2.5vw,2rem);transition:background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.12)'" onmouseout="this.style.background='rgba(255,255,255,0.07)'">
                <div style="width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;margin-bottom:1.2rem;">
                    <i data-lucide="{{ $v[0] }}" style="width:20px;height:20px;color:#FAF7F2;"></i>
                </div>
                <h3 style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.2rem,2vw,1.5rem);font-weight:700;color:#FAF7F2;margin-bottom:0.8rem;">{{ $v[1] }}</h3>
                <p style="font-size:0.875rem;color:rgba(250,247,242,0.6);line-height:1.7;">{{ $v[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── CTA ── --}}
<section style="background:#FAF7F2;padding:clamp(3rem,5vw,5rem) 1.25rem;text-align:center;">
    <p style="font-size:0.68rem;text-transform:uppercase;letter-spacing:0.3em;color:#6B1A2A;font-weight:600;margin-bottom:0.8rem;">Ready to Wear?</p>
    <h2 style="font-family:'Cormorant Garamond',serif;font-size:clamp(1.8rem,4vw,3rem);font-weight:700;color:#1a1a1a;margin-bottom:1rem;">Explore the Collection</h2>
    <p style="font-size:0.9rem;color:#7a6a5a;max-width:400px;margin:0 auto 2rem;line-height:1.7;">Ready-to-wear or custom-made — Skar Apparel has something for every style and every body.</p>
    <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
        <a href="{{ route('shop.index') }}" style="display:inline-flex;align-items:center;gap:8px;background:#6B1A2A;color:#FAF7F2;border-radius:999px;padding:12px 28px;font-size:0.875rem;font-weight:700;text-decoration:none;" onmouseover="this.style.background='#4e1220'" onmouseout="this.style.background='#6B1A2A'">
            <i data-lucide="shopping-bag" style="width:15px;height:15px;"></i> Shop Now
        </a>
        <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;gap:8px;border:2px solid #6B1A2A;color:#6B1A2A;border-radius:999px;padding:12px 28px;font-size:0.875rem;font-weight:600;text-decoration:none;" onmouseover="this.style.background='#6B1A2A';this.style.color='#FAF7F2'" onmouseout="this.style.background='';this.style.color='#6B1A2A'">
            Back to Home
        </a>
    </div>
</section>

@endsection

