
@extends('admin.layout')

@section('content')

<h2 style="color:#17233d; margin-bottom:10px;">Manage Users</h2>

<form method="GET" action="{{ route('admin.users.index') }}" style="margin-bottom:20px;">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Search by name or email..."
           style="padding:10px; width:300px; border:1px solid #ccc; border-radius:7px;">
    <button type="submit"
            style="padding:10px 18px; background:#7655d9; color:#fff; border:none; border-radius:7px;">
        Search
    </button>
</form>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red;">{{ session('error') }}</p>
@endif

<table style="width:100%; border-collapse:collapse; background:#fff;">
    <tr style="background:#f0ebff; text-align:left;">
        <th style="padding:10px;">Name</th>
        <th style="padding:10px;">Email</th>
        <th style="padding:10px;">Role</th>
        <th style="padding:10px;">Joined</th>
        <th style="padding:10px;">Actions</th>
    </tr>

    @forelse($users as $user)
        <tr style="border-top:1px solid #eee;">
            <td style="padding:10px;">{{ $user->name }}</td>
            <td style="padding:10px;">{{ $user->email }}</td>

            <td style="padding:10px;">
                @if($user->role === 'admin')
                    <span style="color:#7655d9; font-weight:bold;">Admin</span>
                @else
                    <form method="POST" action="{{ route('admin.users.updateRole', $user) }}">
                        @csrf
                        @method('PATCH')

                        <select name="role" onchange="this.form.submit()">
                            <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>Customer</option>
                            <option value="vendor" {{ $user->role === 'vendor' ? 'selected' : '' }}>Vendor</option>
                        </select>
                    </form>
                @endif
            </td>

            <td style="padding:10px;">
                {{ $user->created_at->format('d M Y') }}
            </td>

            <td style="padding:10px;">
                @if($user->role === 'admin')
                    <span style="color:#777;">Protected</span>
                @else
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                          onsubmit="return confirm('Delete {{ $user->name }}?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" style="color:red; background:none; border:none; cursor:pointer;">
                            Delete
                        </button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" style="padding:10px; color:#777;">No users found.</td>
        </tr>
    @endforelse
</table>

<div style="margin-top:15px;">
    {{ $users->links() }}
</div>

@endsection
