
@extends('vendor.layout')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
    <div>
        <h2>My Gallery</h2>
        <p style="color:#777;">Upload and manage your event pictures.</p>
    </div>
</div>

@if(session('success'))
    <div style="background:#d4edda; color:#155724; padding:12px; border-radius:6px; margin-bottom:20px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:6px; margin-bottom:20px;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div style="background:#f8f9fc; padding:25px; border-radius:10px; margin-bottom:30px;">

    <h3 style="margin-bottom:20px;">Upload New Image</h3>

    <form action="{{ route('vendor.gallery.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div style="margin-bottom:15px;">
            <label>Choose Image</label>
            <input type="file"
                   name="image"
                   accept="image/*"
                   required
                   style="display:block; margin-top:8px;">
        </div>

        <div style="margin-bottom:20px;">
            <label>Image Caption (Optional)</label>
            <input type="text"
                   name="caption"
                   placeholder="Enter image caption"
                   style="display:block; width:100%; padding:10px; margin-top:8px; border:1px solid #ddd; border-radius:6px;">
        </div>

        <button type="submit"
                style="background:#7655d9; color:white; border:none; padding:12px 22px; border-radius:6px; cursor:pointer;">
            Upload Image
        </button>

    </form>
</div>

<h3 style="margin-bottom:20px;">Gallery Images</h3>

@if($images->count() > 0)

    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:20px;">

        @foreach($images as $image)

            <div style="background:white; border:1px solid #eee; border-radius:10px; overflow:hidden;">

                <img src="{{ asset('storage/' . $image->image_path) }}"
                     alt="Gallery Image"
                     style="width:100%; height:180px; object-fit:cover;">

                <div style="padding:15px;">

                    <p style="margin-bottom:12px;">
                        {{ $image->caption ?? 'No caption' }}
                    </p>

                    <form action="{{ route('vendor.gallery.destroy', $image->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this image?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                style="background:#dc3545; color:white; border:none; padding:9px 15px; border-radius:5px; cursor:pointer;">
                            Delete
                        </button>

                    </form>

                </div>
            </div>

        @endforeach

    </div>

    <div style="margin-top:25px;">
        {{ $images->links() }}
    </div>

@else

    <div style="background:#f8f9fc; padding:35px; text-align:center; border-radius:10px;">
        <h3>No Gallery Images Yet</h3>
        <p style="color:#777; margin-top:10px;">
            Upload your first event picture to display it here.
        </p>
    </div>

@endif

@endsection
