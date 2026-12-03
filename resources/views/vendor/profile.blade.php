
@extends('vendor.layout')

@section('title', 'My Profile')

@section('page-heading', 'My Business Profile')

@section('content')

<style>
    .profile-box {
        background: white;
        padding: 30px;
        border-radius: 12px;
        max-width: 850px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .profile-box h3 {
        color: #17233d;
        margin-bottom: 8px;
    }

    .profile-box p {
        color: #777;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: bold;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 7px;
        font-size: 14px;
    }

    .form-group textarea {
        height: 120px;
        resize: vertical;
    }

    .save-btn {
        background: #7655d9;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    .save-btn:hover {
        background: #6242c4;
    }

    .success {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .error {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
    }
</style>

<div class="profile-box">

    <h3>Business Information</h3>
    <p>Add your business details so customers can know more about your services.</p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('vendor.profile.update') }}"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label>Business Name</label>
            <input type="text"
                   name="business_name"
                   value="{{ old('business_name', $profile?->business_name) }}"
                   placeholder="Enter your business name">

            @error('business_name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text"
                   name="phone"
                   value="{{ old('phone', $profile?->phone) }}"
                   placeholder="Enter your phone number">

            @error('phone')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Business Address</label>
            <input type="text"
                   name="address"
                   value="{{ old('address', $profile?->address) }}"
                   placeholder="Enter your business address">

            @error('address')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Business Description</label>
            <textarea name="description"
                      placeholder="Describe your business">{{ old('description', $profile?->description) }}</textarea>

            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Business Profile Image</label>
              
@if($profile && $profile->profile_image)
    <div style="margin-bottom: 15px;">
        <img src="{{ asset('storage/' . $profile->profile_image) }}"
             alt="Business Profile Image"
             style="width: 130px; height: 130px; object-fit: cover; border-radius: 10px;">
    </div>
@endif

            <input type="file" name="profile_image" accept="image/*">

            @error('profile_image')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="save-btn">
            Save Profile
        </button>

    </form>

</div>

<!-- Change Password Section -->

<div style="background:white; padding:25px; border-radius:12px;
            box-shadow:0 3px 15px rgba(0,0,0,0.06); margin-top:25px;">

    <h3 style="color:#17233d; margin-top:0;">Change Password</h3>

    <p style="color:#777;">
        Update your account password securely.
    </p>

    @if(session('password_success'))
        <div style="background:#d4edda; color:#155724;
                    padding:12px; border-radius:8px; margin-bottom:18px;">
            {{ session('password_success') }}
        </div>
    @endif

    <form action="{{ route('vendor.profile.password') }}" method="POST">

        @csrf
        @method('PUT')

        <div style="margin-bottom:18px;">

            <label for="current_password"
                   style="display:block; font-weight:600; margin-bottom:8px;">
                Current Password *
            </label>

            <input type="password"
                   name="current_password"
                   id="current_password"
                   required
                   style="width:100%; padding:12px; border:1px solid #ddd;
                          border-radius:8px; box-sizing:border-box;">

            @error('current_password')
                <div style="color:#dc3545; font-size:13px; margin-top:5px;">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div style="margin-bottom:18px;">

            <label for="new_password"
                   style="display:block; font-weight:600; margin-bottom:8px;">
                New Password *
            </label>

            <input type="password"
                   name="new_password"
                   id="new_password"
                   required
                   style="width:100%; padding:12px; border:1px solid #ddd;
                          border-radius:8px; box-sizing:border-box;">

            @error('new_password')
                <div style="color:#dc3545; font-size:13px; margin-top:5px;">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div style="margin-bottom:18px;">

            <label for="new_password_confirmation"
                   style="display:block; font-weight:600; margin-bottom:8px;">
                Confirm New Password *
            </label>

            <input type="password"
                   name="new_password_confirmation"
                   id="new_password_confirmation"
                   required
                   style="width:100%; padding:12px; border:1px solid #ddd;
                          border-radius:8px; box-sizing:border-box;">

        </div>

        <button type="submit"
                style="background:#7655d9; color:white; padding:12px 25px;
                       border:none; border-radius:8px; font-weight:600;
                       cursor:pointer;">
            Change Password
        </button>

    </form>

</div>


@endsection
