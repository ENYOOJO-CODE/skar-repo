@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<style>
    /* ===== STATS GRID ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem;
        margin-bottom: 2rem;
    }
    .stat-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px;
        padding: 1.25rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        min-width: 0;
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, #6B1A2A, transparent);
        opacity: 0;
        transition: opacity 0.3s;
    }
    .stat-card:hover::before { opacity: 1; }
    .stat-card:hover {
        border-color: rgba(107,26,42,0.3);
        transform: translateY(-2px);
    }
    .stat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }
    .stat-label {
        font-size: 0.65rem;
        color: rgba(250,247,242,0.4);
        text-transform: uppercase;
        letter-spacing: 0.1em;
        font-weight: 600;
    }
    .stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .stat-value {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .stat-sub {
        font-size: 0.6rem;
        color: rgba(250,247,242,0.2);
        margin-top: 2px;
        letter-spacing: 0.05em;
    }

    /* ===== TABLES ===== */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
    }
    .table-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px;
        overflow: hidden;
        min-width: 0;
    }
    .table-card-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .table-card-header h2 {
        font-size: 0.8rem;
        font-weight: 600;
        color: #FAF7F2;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .table-card-header a {
        font-size: 0.65rem;
        color: #9a6a7a;
        text-decoration: none;
        transition: color 0.2s;
        font-weight: 500;
        flex-shrink: 0;
    }
    .table-card-header a:hover { color: #c48a9a; }
    .table-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .admin-table {
        width: 100%;
        min-width: 400px;
        border-collapse: collapse;
        font-size: 0.8rem;
    }
    .admin-table th {
        font-size: 0.6rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: rgba(250,247,242,0.3);
        padding: 10px 14px;
        text-align: left;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        font-weight: 600;
        white-space: nowrap;
    }
    .admin-table td {
        padding: 10px 14px;
        border-bottom: 1px solid rgba(255,255,255,0.03);
        vertical-align: middle;
    }
    .admin-table tbody tr:hover td {
        background: rgba(255,255,255,0.02);
    }
    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .user-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6B1A2A, #4e1220);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.65rem;
        font-weight: 700;
        color: #FAF7F2;
        flex-shrink: 0;
    }
    .badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 999px;
        font-size: 0.6rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
    }
    .badge-pending { background: rgba(251,191,36,0.15); color: #fbbf24; }
    .badge-processing { background: rgba(59,130,246,0.15); color: #60a5fa; }
    .badge-shipped { background: rgba(139,92,246,0.15); color: #a78bfa; }
    .badge-delivered { background: rgba(34,197,94,0.15); color: #4ade80; }
    .badge-cancelled { background: rgba(239,68,68,0.15); color: #f87171; }
    .text-muted { color: rgba(250,247,242,0.3); }
    .text-gold { color: #fbbf24; }
    .text-success { color: #4ade80; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }
        .stat-card { padding: 1rem; }
        .stat-value { font-size: 1.5rem; }
        .stat-label { font-size: 0.55rem; }
        .stat-icon { width: 30px; height: 30px; }
        .stat-icon svg { width: 14px; height: 14px; }
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
        .admin-table { font-size: 0.7rem; }
        .admin-table th, .admin-table td { padding: 6px 10px; }
        .table-card-header { padding: 0.75rem 1rem; }
        .table-card-header h2 { font-size: 0.7rem; }
        .hide-mobile { display: none; }
        .user-avatar { width: 22px; height: 22px; font-size: 0.55rem; }
    }
    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
        }
        .stat-card { padding: 0.75rem; }
        .stat-value { font-size: 1.2rem; }
        .stat-label { font-size: 0.5rem; }
        .stat-icon { width: 26px; height: 26px; }
        .stat-icon svg { width: 12px; height: 12px; }
        .admin-table { font-size: 0.6rem; }
        .admin-table th, .admin-table td { padding: 4px 6px; }
        .badge { font-size: 0.5rem; padding: 1px 6px; }
        .table-card-header { padding: 0.5rem 0.75rem; }
        .table-card-header h2 { font-size: 0.6rem; }
        .table-card-header a { font-size: 0.55rem; }
    }
</style>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Total Users</span>
            <div class="stat-icon" style="background:rgba(96,165,250,0.12);">
                <svg width="16" height="16" fill="none" stroke="#60a5fa" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
        </div>
        <p class="stat-value" style="color:#60a5fa;">{{ number_format($totalUsers) }}</p>
        <p class="stat-sub">registered users</p>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Products</span>
            <div class="stat-icon" style="background:rgba(167,139,250,0.12);">
                <svg width="16" height="16" fill="none" stroke="#a78bfa" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                </svg>
            </div>
        </div>
        <p class="stat-value" style="color:#a78bfa;">{{ number_format($totalProducts) }}</p>
        <p class="stat-sub">in catalogue</p>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Total Orders</span>
            <div class="stat-icon" style="background:rgba(74,222,128,0.12);">
                <svg width="16" height="16" fill="none" stroke="#4ade80" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <polyline points="17 11 19 13 23 9"/>
                </svg>
            </div>
        </div>
        <p class="stat-value" style="color:#4ade80;">{{ number_format($totalOrders) }}</p>
        <p class="stat-sub">total placed</p>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Total Revenue</span>
            <div class="stat-icon" style="background:rgba(251,191,36,0.12);">
                <svg width="16" height="16" fill="none" stroke="#fbbf24" stroke-width="2" viewBox="0 0 24 24">
                    <line x1="12" y1="1" x2="12" y2="23"/>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
            </div>
        </div>
        <p class="stat-value" style="color:#fbbf24;">₦{{ number_format($totalRevenue, 0) }}</p>
        <p class="stat-sub">total product value</p>
    </div>
</div>

{{-- Recent Tables --}}
<div class="dashboard-grid">

    {{-- Recent Orders --}}
    <div class="table-card">
        <div class="table-card-header">
            <h2>
                <svg width="16" height="16" fill="none" stroke="#6B1A2A" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <polyline points="17 11 19 13 23 9"/>
                </svg>
                Recent Orders
            </h2>
            <a href="{{ route('admin.orders') }}">View all</a>
        </div>
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th class="hide-mobile">Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td style="color:rgba(250,247,242,0.5);font-weight:500;">#{{ $order->id }}</td>
                        <td>{{ $order->user->name ?? 'N/A' }}</td>
                        <td class="hide-mobile text-gold" style="font-weight:600;">₦{{ number_format($order->total, 0) }}</td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:rgba(250,247,242,0.2);padding:2rem;">
                            <p style="font-size:0.8rem;">No orders yet</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Users --}}
    <div class="table-card">
        <div class="table-card-header">
            <h2>
                <svg width="16" height="16" fill="none" stroke="#6B1A2A" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                New Members
            </h2>
            <a href="{{ route('admin.users') }}">View all</a>
        </div>
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th class="hide-mobile">Email</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsers as $user)
                    <tr>
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                <span style="font-weight:500;">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="hide-mobile" style="color:rgba(250,247,242,0.4);font-size:0.7rem;">{{ $user->email }}</td>
                        <td style="color:rgba(250,247,242,0.35);font-size:0.7rem;">{{ $user->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align:center;color:rgba(250,247,242,0.2);padding:2rem;">
                            <p style="font-size:0.8rem;">No users yet</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection