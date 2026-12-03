
@extends('customer.layout')

@section('content')

<style>
    .profile-page {
        max-width: 900px;
        margin: auto;
    }

    .profile-heading {
        margin-bottom: 25px;
    }

    .profile-heading h2 {
        color: #17233d;
        margin-bottom: 8px;
    }

    .profile-heading p {
        color: #777;
    }

    .profile-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    .profile-header {
        background: linear-gradient(135deg, #7655d9, #9b79ed);
        color: white;
        padding: 22px 25px;
    }

    .profile-body {
        padding: 25px;
    }

    .profile-image-section {
        text-align: center;
        margin-bottom: 25px;
    }

    .profile-image {
        width: 115px;
        height: 115px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #eee;
        margin-bottom: 12px;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .profile-field {
        margin-bottom: 5px;
    }

    .profile-field.full-width {
        grid-column: 1 / -1;
    }

    .profile-field label {
        display: block;
        color: #17233d;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .profile-field input,
    .profile-field textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-sizing: border-box;
        font-size: 14px;
        outline: none;
    }

    .profile-field input:focus,
    .profile-field textarea:focus {
        border-color: #7655d9;
    }

    .profile-error {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
    }

    .profile-actions {
        margin-top: 25px;
    }

    .profile-save {
        background: #7655d9;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }

    .profile-save:hover {
        background: #6040bd;
    }

    @media(max-width: 600px) {
        .profile-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .profile-field.full-width {
            grid-column: auto;
        }

        .profile-body {
            padding: 17px;
        }

        .profile-header {
            padding: 17px;
        }

        .profile-heading h2 {
            font-size: 21px;
        }

        .profile-save {
            width: 100%;
        }

        .profile-image {
            width: 100px;
            height: 100px;
        }
    }
</style>

<div class="profile-page">

    <div class="profile-heading">
        <h2>My Profile</h2>
        <p>Manage and update your personal information.</p>
    </div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:18px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="profile-card">

        <div class="profile-header">
            <h3 style="margin:0;">Personal Information</h3>
            <p style="margin:7px 0 0;">Update your account details below.</p>
        </div>

        <div class="profile-body">

            <form action="{{ route('customer.profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="profile-image-section">

                    @if($user->profile_image)
                        <img
                            src="{{ asset('storage/'.$user->profile_image) }}"
                            class="profile-image"
                            alt="Profile Picture">
                    @else
                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=7655d9&color=fff&size=150"
                            class="profile-image"
                            alt="Profile Picture">
                    @endif

                    <div class="profile-field">
                        <label for="profile_image">Change Profile Picture</label>

                        <input type="file"
                               name="profile_image"
                               id="profile_image"
                               accept="image/*">

                        @error('profile_image')
                            <div class="profile-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="profile-grid">

                    <div class="profile-field">
                        <label for="name">Full Name *</label>

                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name', $user->name) }}"
                               required>

                        @error('name')
                            <div class="profile-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="profile-field">
                        <label for="email">Email Address *</label>

                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email', $user->email) }}"
                               required>

                        @error('email')
                            <div class="profile-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="profile-field">
                        <label for="phone">Phone Number</label>

                        <input type="text"
                               name="phone"
                               id="phone"
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="Enter phone number">

                        @error('phone')
                            <div class="profile-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="profile-field full-width">
                        <label for="address">Address</label>

                        <textarea name="address"
                                  id="address"
                                  rows="3"
                                  placeholder="Enter your address">{{ old('address', $user->address) }}</textarea>

                        @error('address')
                            <div class="profile-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="profile-actions">
                    <button type="submit" class="profile-save">
                        Save Changes
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
<!-- Change Password Section -->

<div class="profile-card" style="margin-top:25px;">

    <div class="profile-header">
        <h3 style="margin:0;">Change Password</h3>
        <p style="margin:7px 0 0;">
            Update your account password securely.
        </p>
    </div>

    <div class="profile-body">

        @if(session('password_success'))
            <div style="background:#d4edda;color:#155724;
                        padding:12px;border-radius:8px;margin-bottom:18px;">
                {{ session('password_success') }}
            </div>
        @endif

        <form action="{{ route('customer.profile.password') }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="profile-field" style="margin-bottom:18px;">

                <label for="current_password">Current Password *</label>

                <input type="password"
                       name="current_password"
                       id="current_password"
                       required>

                @error('current_password')
                    <div class="profile-error">{{ $message }}</div>
                @enderror

            </div>

            <div class="profile-field" style="margin-bottom:18px;">

                <label for="new_password">New Password *</label>

                <input type="password"
                       name="new_password"
                       id="new_password"
                       required>

                @error('new_password')
                    <div class="profile-error">{{ $message }}</div>
                @enderror

            </div>

            <div class="profile-field">

                <label for="new_password_confirmation">
                    Confirm New Password *
                </label>

                <input type="password"
                       name="new_password_confirmation"
                       id="new_password_confirmation"
                       required>

            </div>

            <div class="profile-actions">

                <button type="submit" class="profile-save">
                    Change Password
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
