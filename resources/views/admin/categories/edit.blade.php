@extends('admin.layout')

@section('content')

<h2 style="color:#17233d; margin-bottom:10px;">Edit Category</h2>

@if($errors->any())
    <div style="color:red; margin-bottom:15px;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('admin.categories.update', $category) }}">
    @csrf
    @method('PUT')

    <div style="margin-bottom:15px;">
        <label>Category Name</label><br>
        <input type="text" name="name" value="{{ old('name', $category->name) }}"
               style="padding:10px; width:300px; max-width:100%; border:1px solid #ccc; border-radius:7px; margin-top:5px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Description</label><br>
        <textarea name="description" rows="3"
                  style="padding:10px; width:300px; max-width:100%; border:1px solid #ccc; border-radius:7px; margin-top:5px;">{{ old('description', $category->description) }}</textarea>
    </div>

    <button type="submit"
            style="padding:10px 18px; background:#7655d9; color:#fff; border:none; border-radius:7px;">
        Update Category
    </button>
    <a href="{{ route('admin.categories.index') }}" style="margin-left:10px; color:#17233d;">Back</a>
</form>

@endsection