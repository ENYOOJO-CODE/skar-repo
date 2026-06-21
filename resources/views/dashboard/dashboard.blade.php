@extends('layouts.app')

@section('content')
<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes slideDown {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(20px); }
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.03); }
    }
    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
    @keyframes wave {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(-5px); }
    }

    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem 1rem;
        animation: fadeIn 0.6s ease-out;
    }
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem 0.5rem;
        }
    }

    .header {
        text-align: center;
        margin-bottom: 3rem;
        animation: slideUp 0.6s ease-out;
    }

    .hero {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        align-items: center;
        margin-bottom: 3rem;
        background: rgba(255, 255, 255, 0.8);
        padding: 2rem;
        border-radius: 24px;
        border: 1px solid rgba(20, 20, 20, 0.05);
        box-shadow: 0 12px 40px rgba(0, 0, 20, 0.06);
        animation: slideUp 0.6s ease-out;
    }
    @media (max-width: 768px) {
        .hero {
            grid-template-columns: 1fr;
            gap: 1.5rem;
            padding: 1.5rem;
        }
    }

    .hero-content {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .hero-title {
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1.2;
        background: linear-gradient(to right, #141414, #3a3a3a);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -1px;
    }
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2rem;
        }
    }

    .hero-description {
        font-size: 1.1rem;
        line-height: 1.6;
        color: #333;
    }

    .hero-stats {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .stat-card {
        flex: 1;
        padding: 1.25rem;
        background: white;
        border-radius: 16px;
        border: 1px solid rgba(20, 20, 20, 0.06);
        box-shadow: 0 4px 15px rgba(0, 0, 20, 0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(0, 0, 20, 0.08);
    }

    .stat-label {
        font-size: 0.85rem;
        color: #666;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 800;
        color: #141414;
        margin-top: 0.5rem;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-primary {
        padding: 1rem 2rem;
        background: #141414;
        color: white;
        border: none;
        border-radius: 14px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        background: #000;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    }

    .btn-secondary {
        padding: 1rem 2rem;
        background: white;
        color: #141414;
        border: 1px solid #e0e0e0;
        border-radius: 14px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    .btn-secondary:hover {
        border-color: #141414;
        background: #f8f8f8;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }
    }

    .stat-block {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        border: 1px solid rgba(20, 20, 20, 0.05);
        box-shadow: 0 8px 25px rgba(0, 0, 20, 0.05);
        text-align: center;
        transition: all 0.3s ease;
    }
    .stat-block:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 16px 40px rgba(0, 0, 20, 0.1);
    }

    .stat-block .label {
        font-size: 0.95rem;
        color: #666;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .stat-block .value {
        font-size: 2.5rem;
        font-weight: 800;
        color: #141414;
        margin-top:
