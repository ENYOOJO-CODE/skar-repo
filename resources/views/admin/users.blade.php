@extends('layouts.admin')
@section('title', 'Users')
@section('content')

<div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:16px;overflow:hidden;">
    <div style="padding:1.2rem 1.5rem;border-bottom:1px solid rgba(255,255,255,0.06);">
        <h2 style="font-size:0.9rem;font-weight:600;color:#FAF7F2;">All Users ({{ $users->total() }})</h2>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Orders</th>
                <th>Role</th>
                <th>Joined</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:34px;height:34px;border-radius:50%;background:#6B1A2A;display:flex;align-items:center;justify-content:center;font-size:0.82rem;font-weight:700;flex-shrink:0;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <span style="font-weight:500;">{{ $user->name }}</span>
                    </div>
                </td>
                <td style="color:rgba(250,247,242,0.6);font-size:0.82rem;">{{ $user->email }}</td>
                <td style="color:rgba(250,247,242,0.5);font-size:0.82rem;">{{ $user->phone ?? '—' }}</td>
                <td style="color:rgba(250,247,242,0.5);font-size:0.82rem;">{{ $user->address ? Str::limit($user->address, 25) : '—' }}</td>
                <td style="text-align:center;">
                    <span style="background:rgba(107,26,42,0.2);color:#c4a0a8;border-radius:999px;padding:2px 10px;font-size:0.72rem;font-weight:700;">{{ $user->orders_count }}</span>
                </td>
                <td>
                    @if($user->is_admin)
                        <span class="badge badge-admin">Admin</span>
                    @else
                        <span class="badge" style="background:rgba(255,255,255,0.06);color:rgba(250,247,242,0.5);">Customer</span>
                    @endif
                </td>
                <td style="color:rgba(250,247,242,0.4);font-size:0.78rem;">{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    @if(!$user->is_admin)
                    <form method="POST" action="{{ route('admin.users.delete', $user) }}" onsubmit="return confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger">
                            <i data-lucide="trash-2" style="width:13px;height:13px;"></i>
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:rgba(250,247,242,0.3);padding:3rem;">No users yet</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:1rem 1.5rem;">{{ $users->links() }}</div>
</div>

@endsection

