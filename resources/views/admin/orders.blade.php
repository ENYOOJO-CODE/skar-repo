@extends('layouts.admin')
@section('title', 'Orders')
@section('content')

<div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:16px;overflow:hidden;">
    <div style="padding:1.2rem 1.5rem;border-bottom:1px solid rgba(255,255,255,0.06);">
        <h2 style="font-size:0.9rem;font-weight:600;color:#FAF7F2;">All Orders ({{ $orders->total() }})</h2>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Ship To</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td style="color:rgba(250,247,242,0.4);">{{ $order->id }}</td>
                <td>
                    <p style="font-weight:500;">{{ $order->user->name ?? 'Deleted User' }}</p>
                    <p style="font-size:0.72rem;color:rgba(250,247,242,0.4);">{{ $order->user->email ?? '' }}</p>
                </td>
                <td style="font-size:0.8rem;color:rgba(250,247,242,0.6);">{{ $order->shipping_city }}, {{ $order->shipping_state }}</td>
                <td style="color:#fbbf24;font-weight:600;">₦{{ number_format($order->total, 0) }}</td>
                <td><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></td>
                <td style="color:rgba(250,247,242,0.4);font-size:0.78rem;">{{ $order->created_at->format('d M Y') }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" style="display:flex;gap:6px;align-items:center;">
                        @csrf @method('PATCH')
                        <select name="status" class="form-input" style="padding:6px 10px;font-size:0.78rem;width:130px;">
                            @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" style="background:#6B1A2A;color:#FAF7F2;border:none;border-radius:8px;padding:6px 10px;font-size:0.75rem;font-weight:600;cursor:pointer;white-space:nowrap;">
                            Save
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:rgba(250,247,242,0.3);padding:3rem;">No orders yet</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:1rem 1.5rem;">{{ $orders->links() }}</div>
</div>

@endsection

