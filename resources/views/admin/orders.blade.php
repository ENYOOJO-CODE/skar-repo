@extends('layouts.admin')
@section('title', 'Orders')
@section('content')

<div style="background:linear-gradient(145deg, #0f0a0a, #1a0f0f);border:1px solid #2a1010;border-radius:20px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,0.8), inset 0 1px 0 rgba(107,26,42,0.3);">
    <!-- Header -->
    <div style="padding:1.5rem 2rem;border-bottom:1px solid #2a1010;background:linear-gradient(90deg, rgba(107,26,42,0.15), transparent);display:flex;justify-content:space-between;align-items:center;">
        <div>
            <h2 style="font-size:0.95rem;font-weight:700;color:#FAF7F2;letter-spacing:1px;text-transform:uppercase;display:flex;align-items:center;gap:10px;">
                <span style="display:inline-block;width:4px;height:20px;background:#6B1A2A;border-radius:4px;box-shadow:0 0 12px rgba(107,26,42,0.5);"></span>
                All Orders
                <span style="background:#1a0f0f;border:1px solid #2a1010;border-radius:100px;padding:0.15rem 0.9rem;font-size:0.7rem;font-weight:600;color:#6B1A2A;letter-spacing:0.5px;">{{ $orders->total() }}</span>
            </h2>
            <p style="font-size:0.72rem;color:rgba(250,247,242,0.25);margin-top:2px;letter-spacing:0.3px;">MANAGE YOUR ORDER KILL LIST</p>
        </div>
        <div style="display:flex;gap:8px;">
            <span style="background:rgba(107,26,42,0.15);border:1px solid rgba(107,26,42,0.2);border-radius:8px;padding:0.3rem 1rem;font-size:0.65rem;color:#6B1A2A;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;"> SKAR</span>
        </div>
    </div>

    <!-- Table -->
    <div style="overflow-x:auto;padding:0 0.5rem;">
        <table style="width:100%;border-collapse:collapse;font-size:0.82rem;">
            <thead>
                <tr style="border-bottom:1px solid #1a0f0f;">
                    <th style="padding:1rem 0.75rem;text-align:left;font-weight:600;font-size:0.65rem;text-transform:uppercase;letter-spacing:1.2px;color:rgba(250,247,242,0.15);background:transparent;">#</th>
                    <th style="padding:1rem 0.75rem;text-align:left;font-weight:600;font-size:0.65rem;text-transform:uppercase;letter-spacing:1.2px;color:rgba(250,247,242,0.15);background:transparent;">Customer</th>
                    <th style="padding:1rem 0.75rem;text-align:left;font-weight:600;font-size:0.65rem;text-transform:uppercase;letter-spacing:1.2px;color:rgba(250,247,242,0.15);background:transparent;">Ship To</th>
                    <th style="padding:1rem 0.75rem;text-align:left;font-weight:600;font-size:0.65rem;text-transform:uppercase;letter-spacing:1.2px;color:rgba(250,247,242,0.15);background:transparent;">Total</th>
                    <th style="padding:1rem 0.75rem;text-align:left;font-weight:600;font-size:0.65rem;text-transform:uppercase;letter-spacing:1.2px;color:rgba(250,247,242,0.15);background:transparent;">Status</th>
                    <th style="padding:1rem 0.75rem;text-align:left;font-weight:600;font-size:0.65rem;text-transform:uppercase;letter-spacing:1.2px;color:rgba(250,247,242,0.15);background:transparent;">Date</th>
                    <th style="padding:1rem 0.75rem;text-align:left;font-weight:600;font-size:0.65rem;text-transform:uppercase;letter-spacing:1.2px;color:rgba(250,247,242,0.15);background:transparent;">Update</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr style="border-bottom:1px solid rgba(42,16,16,0.5);transition:all 0.2s ease;hover:background:rgba(107,26,42,0.05);">
                    <td style="padding:0.9rem 0.75rem;color:rgba(250,247,242,0.15);font-weight:600;font-size:0.75rem;">#{{ $order->id }}</td>
                    <td style="padding:0.9rem 0.75rem;">
                        <p style="font-weight:600;color:#FAF7F2;font-size:0.82rem;margin-bottom:2px;">{{ $order->user->name ?? 'Deleted User' }}</p>
                        <p style="font-size:0.65rem;color:rgba(250,247,242,0.2);letter-spacing:0.3px;">{{ $order->user->email ?? '' }}</p>
                    </td>
                    <td style="padding:0.9rem 0.75rem;font-size:0.75rem;color:rgba(250,247,242,0.35);">
                        <span style="display:inline-flex;align-items:center;gap:6px;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="rgba(250,247,242,0.1)" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            {{ $order->shipping_city }}, {{ $order->shipping_state }}
                        </span>
                    </td>
                    <td style="padding:0.9rem 0.75rem;color:#fbbf24;font-weight:700;font-size:0.9rem;text-shadow:0 0 20px rgba(251,191,36,0.05);">₦{{ number_format($order->total, 0) }}</td>
                    <td style="padding:0.9rem 0.75rem;">
                        @php
                            $statusColors = [
                                'pending' => ['bg' => 'rgba(251,191,36,0.08)', 'border' => 'rgba(251,191,36,0.2)', 'text' => '#fbbf24'],
                                'processing' => ['bg' => 'rgba(59,130,246,0.08)', 'border' => 'rgba(59,130,246,0.2)', 'text' => '#60a5fa'],
                                'shipped' => ['bg' => 'rgba(139,92,246,0.08)', 'border' => 'rgba(139,92,246,0.2)', 'text' => '#a78bfa'],
                                'delivered' => ['bg' => 'rgba(52,211,153,0.08)', 'border' => 'rgba(52,211,153,0.2)', 'text' => '#34d399'],
                                'cancelled' => ['bg' => 'rgba(239,68,68,0.08)', 'border' => 'rgba(239,68,68,0.2)', 'text' => '#f87171'],
                            ];
                            $colors = $statusColors[$order->status] ?? $statusColors['pending'];
                        @endphp
                        <span style="display:inline-block;background:{{ $colors['bg'] }};border:1px solid {{ $colors['border'] }};border-radius:100px;padding:0.2rem 1rem;font-size:0.65rem;font-weight:700;color:{{ $colors['text'] }};text-transform:uppercase;letter-spacing:0.8px;">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td style="padding:0.9rem 0.75rem;color:rgba(250,247,242,0.15);font-size:0.7rem;font-weight:500;">{{ $order->created_at->format('d M Y') }}</td>
                    <td style="padding:0.9rem 0.75rem;">
                        <form method="POST" action="{{ route('admin.orders.status', $order) }}" style="display:flex;gap:6px;align-items:center;">
                            @csrf @method('PATCH')
                            <select name="status" style="background:#0f0a0a;border:1px solid #2a1010;border-radius:8px;padding:0.4rem 0.6rem;font-size:0.7rem;color:#FAF7F2;font-weight:500;outline:none;cursor:pointer;width:120px;transition:all 0.2s;hover:border-color:#6B1A2A;focus:border-color:#6B1A2A;box-shadow:focus 0 0 20px rgba(107,26,42,0.1);">
                                @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                                <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }} style="background:#0f0a0a;color:#FAF7F2;">{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" style="background:linear-gradient(135deg, #6B1A2A, #4a1220);color:#FAF7F2;border:none;border-radius:8px;padding:0.4rem 0.9rem;font-size:0.65rem;font-weight:700;cursor:pointer;white-space:nowrap;text-transform:uppercase;letter-spacing:0.8px;transition:all 0.2s;hover:box-shadow:0 0 25px rgba(107,26,42,0.3);hover:transform:scale(1.02);">
                                 TERMINATE
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:4rem 2rem;color:rgba(250,247,242,0.1);font-weight:600;letter-spacing:2px;text-transform:uppercase;font-size:0.8rem;">☠️ No orders yet. The void is empty.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer / Pagination -->
    <div style="padding:1rem 2rem;border-top:1px solid #1a0f0f;background:linear-gradient(90deg, rgba(107,26,42,0.05), transparent);display:flex;justify-content:space-between;align-items:center;">
        <div style="font-size:0.65rem;color:rgba(250,247,242,0.1);letter-spacing:0.5px;text-transform:uppercase;">
            ⚡ SKAR // ORDER MANAGEMENT
        </div>
        <div style="display:flex;gap:4px;align-items:center;">
            {{ $orders->links() }}
        </div>
    </div>
</div>

{{-- Custom Pagination Styling (put in your main CSS or add to style block) --}}
<style>
    /* Skar-themed pagination override */
    .pagination {
        display: flex;
        gap: 4px;
        align-items: center;
        flex-wrap: wrap;
    }
    .pagination .page-item .page-link {
        background: transparent !important;
        border: 1px solid rgba(42,16,16,0.5) !important;
        color: rgba(250,247,242,0.2) !important;
        font-size: 0.7rem !important;
        font-weight: 600 !important;
        padding: 0.3rem 0.8rem !important;
        border-radius: 8px !important;
        transition: all 0.2s !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
    }
    .pagination .page-item .page-link:hover {
        background: rgba(107,26,42,0.1) !important;
        border-color: #6B1A2A !important;
        color: #FAF7F2 !important;
        box-shadow: 0 0 20px rgba(107,26,42,0.05) !important;
    }
    .pagination .page-item.active .page-link {
        background: #6B1A2A !important;
        border-color: #6B1A2A !important;
        color: #FAF7F2 !important;
        box-shadow: 0 0 30px rgba(107,26,42,0.2) !important;
    }
    .pagination .page-item.disabled .page-link {
        opacity: 0.2 !important;
        pointer-events: none !important;
    }
    /* Scrollbar styling */
    ::-webkit-scrollbar {
        height: 4px;
    }
    ::-webkit-scrollbar-track {
        background: #0f0a0a;
    }
    ::-webkit-scrollbar-thumb {
        background: #2a1010;
        border-radius: 100px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #6B1A2A;
    }
</style>

@endsection
