@extends('admin.layout')

@section('content')

<h2 style="color:#17233d; margin-bottom:10px;">Manage Categories</h2>

<a href="{{ route('admin.categories.create') }}"
   style="display:inline-block; padding:10px 18px; background:#7655d9; color:#fff; text-decoration:none; border-radius:7px; margin-bottom:20px;">
    + Add New Category
</a>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif
@if(session('error'))
    <p style="color:red;">{{ session('error') }}</p>
@endif

<form method="GET" action="{{ route('admin.categories.index') }}" style="margin-bottom:20px;">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Search by category name..."
           style="padding:10px; width:300px; max-width:100%; border:1px solid #ccc; border-radius:7px;">
    <button type="submit"
            style="padding:10px 18px; background:#7655d9; color:#fff; border:none; border-radius:7px;">
        Search
    </button>
</form>

<table style="width:100%; border-collapse:collapse; background:#fff;">
    <tr style="background:#f0ebff; text-align:left;">
        <th style="padding:10px;">Name</th>
        <th style="padding:10px;">Description</th>
        <th style="padding:10px;">Created</th>
        <th style="padding:10px;">Actions</th>
    </tr>
    @forelse($categories as $category)
        <tr style="border-top:1px solid #eee;">
            <td style="padding:10px;">{{ $category->name }}</td>
            <td style="padding:10px;">{{ $category->description ?? '—' }}</td>
            <td style="padding:10px;">{{ $category->created_at->format('d M Y') }}</td>
            <td style="padding:10px;">
            <a href="{{ route('admin.categories.edit', $category) }}" style="color:#7655d9; text-decoration: none;">Edit</a>
            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                onsubmit="return confirm('Delete {{ $category->name }}?')"
                style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" style="color:red; background:none; border:none; cursor:pointer;">
                    Delete
                </button>
            </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" style="padding:10px; color:#777;">No categories found.</td></tr>
    @endforelse
</table>

<div style="margin-top:15px;">
    {{ $categories->links() }}
</div>

@endsection