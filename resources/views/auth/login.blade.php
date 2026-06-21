@extends('layouts.app')
@section('title', 'Login — Skar Apparel')
@section('content')

<div style="
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    background-image: url('{{ asset('images/auth-bg.jpg') }}');
    background-size: cover;
    background-position: center;
    background-color: #2a0a12;
    position: relative;
">
    {{-- Dark overlay --}}
    <div style="position:absolute;inset:0;background:rgba(30,5,12,0.55);backdrop-filter:blur(2px);"></div>

    {{-- Glass card --}}
    <div style="
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 560px;
        background: rgba(250,247,242,0.10);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid rgba(255,255,255,0.18);
        border-radius: 24px;
        padding: 2.8rem 2.5rem;
        box-shadow: 0 24px 60px rgba(0,0,0,0.45);
        text-align: center;
    ">
        {{-- Logo mark --}}
        <div style="width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;font-family:'Cormorant Garamond',serif;font-size:1.2rem;font-weight:700;color:#FAF7F2;">S</div>

        <h1 style="font-family:'Cormorant Garamond',serif;font-size:2.4rem;font-weight:700;color:#FAF7F2;margin-bottom:0.5rem;">Welcome back!</h1>
        <p style="font-size:0.85rem;color:rgba(250,247,242,0.65);margin-bottom:2rem;line-height:1.5;">Sign in to your Skar Apparel account<br>and continue shopping.</p>

        <form method="POST" action="{{ route('login') }}" style="text-align:left;">
            @csrf

            <div style="margin-bottom:1.2rem;">
                <label style="display:block;font-size:0.75rem;color:rgba(250,247,242,0.6);margin-bottom:6px;letter-spacing:0.05em;">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="Enter your email"
                       style="width:100%;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:10px;padding:12px 16px;color:#FAF7F2;font-size:0.9rem;outline:none;transition:border 0.2s;"
                       onfocus="this.style.borderColor='rgba(255,255,255,0.5)'" onblur="this.style.borderColor='rgba(255,255,255,0.2)'">
                @error('email')<p style="color:#f87171;font-size:0.75rem;margin-top:4px;">{{ $message }}</p>@enderror
            </div>

            <div style="margin-bottom:1rem;">
                <label style="display:block;font-size:0.75rem;color:rgba(250,247,242,0.6);margin-bottom:6px;letter-spacing:0.05em;">Password</label>
                <input type="password" name="password" required
                       placeholder="••••••••"
                       style="width:100%;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:10px;padding:12px 16px;color:#FAF7F2;font-size:0.9rem;outline:none;transition:border 0.2s;"
                       onfocus="this.style.borderColor='rgba(255,255,255,0.5)'" onblur="this.style.borderColor='rgba(255,255,255,0.2)'">
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
                <label style="display:flex;align-items:center;gap:8px;font-size:0.82rem;color:rgba(250,247,242,0.7);cursor:pointer;">
                    <input type="checkbox" name="remember" style="accent-color:#6B1A2A;width:15px;height:15px;">
                    Remember me
                </label>
            </div>

            <button type="submit" style="
                width:100%;background:#FAF7F2;color:#6B1A2A;border:none;border-radius:999px;
                padding:13px;font-size:0.9rem;font-weight:700;cursor:pointer;
                letter-spacing:0.03em;transition:background 0.2s;margin-bottom:1.2rem;
            " onmouseover="this.style.background='#EDE6D6'" onmouseout="this.style.background='#FAF7F2'">
                Log In
            </button>
        </form>

        <div style="display:flex;align-items:center;gap:12px;margin-bottom:1.2rem;">
            <div style="flex:1;height:1px;background:rgba(255,255,255,0.15);"></div>
            <span style="font-size:0.75rem;color:rgba(250,247,242,0.4);">Or</span>
            <div style="flex:1;height:1px;background:rgba(255,255,255,0.15);"></div>
        </div>

        <p style="font-size:0.82rem;color:rgba(250,247,242,0.55);margin-top:1.5rem;">
            Don't have an account?
            <a href="{{ route('register') }}" style="color:#FAF7F2;font-weight:600;text-decoration:underline;text-underline-offset:3px;">Sign Up</a>
        </p>
    </div>
</div>

@endsection

