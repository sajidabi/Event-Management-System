
<x-guest-layout>

<style>
    body {
        background: #f5f2ff;
    }

    .login-wrapper {
        min-height: 90vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px 15px;
    }

    .login-container {
        width: 100%;
        max-width: 1000px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        background: white;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 15px 45px rgba(23,35,61,0.12);
    }

    .login-image {
        min-height: 580px;
        background:
            linear-gradient(rgba(23,35,61,0.35), rgba(23,35,61,0.65)),
            url("{{ asset('images/3_eXKLatFwq_c2VfnhpbZ4JfX8iFSU9w1FXqhjvXcQy1U7LqDr8Rjhm0TqqOLn7yODGJynVIVYNnqO2VcWBOJ0u0bXrwLKByBLthhc5ls9-WDR1FbtjMZqMdNv4yiLgftjWLEnETpWiqZmt_p8wtEevygcyEoAiJBVou9LfDAUKsVKbkgVC5dDhDrtvloTX.jfif') }}");
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 45px;
        color: white;
    }

    .login-image h2 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .login-image p {
        font-size: 15px;
        line-height: 1.7;
    }

    .login-form-area {
        padding: 55px 45px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-logo {
        color: #7655d9;
        font-size: 29px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .login-heading {
        color: #17233d;
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .login-subtitle {
        color: #888;
        font-size: 14px;
        margin-bottom: 28px;
    }

    .login-field {
        margin-top: 18px;
    }

    .login-field label {
        display: block;
        color: #17233d;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .login-field input {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #e3def2;
        border-radius: 10px;
        outline: none;
        font-size: 14px;
    }

    .login-field input:focus {
        border-color: #7655d9;
        box-shadow: 0 0 0 3px rgba(118,85,217,0.10);
    }

    .login-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
        font-size: 13px;
    }

    .login-options a {
        color: #7655d9;
        text-decoration: none;
    }

    .login-button {
        width: 100%;
        margin-top: 25px;
        padding: 14px;
        border: none;
        border-radius: 10px;
        background: #7655d9;
        color: white;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-button:hover {
        background: #6240c3;
        transform: translateY(-2px);
    }

    .login-register {
        text-align: center;
        margin-top: 25px;
        font-size: 14px;
        color: #777;
    }

    .login-register a {
        color: #7655d9;
        font-weight: 700;
        text-decoration: none;
    }

    @media(max-width: 750px) {
        .login-container {
            grid-template-columns: 1fr;
        }

        .login-image {
            min-height: 240px;
            padding: 30px;
        }

        .login-image h2 {
            font-size: 25px;
        }

        .login-form-area {
            padding: 35px 25px;
        }
    }
</style>

<div class="login-wrapper">

    <div class="login-container">

        <!-- Left Image Section -->
        <div class="login-image">
            <h2>Welcome to EventEase!</h2>
            <p>
                Make your special moments unforgettable.
                Discover trusted event vendors and plan
                your celebrations with ease.
            </p>
        </div>

        <!-- Right Login Form -->
        <div class="login-form-area">

            <div class="login-logo">EventEase.</div>

            <h1 class="login-heading">Welcome Back!</h1>

            <p class="login-subtitle">
                Please login to continue to your account.
            </p>

            <x-auth-session-status class="mb-4"
                :status="session('status')" />

            @if (session('error'))
                <div class="mb-4 p-3 rounded-md"
                     style="background:#fee2e2; color:#991b1b;">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="login-field">
                    <label for="email">Email Address</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        required
                        autofocus
                        autocomplete="username">

                    <x-input-error :messages="$errors->get('email')"
                        class="mt-2" />
                </div>

                <div class="login-field">
                    <label for="password">Password</label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password">

                    <x-input-error :messages="$errors->get('password')"
                        class="mt-2" />
                </div>

                <div class="login-options">

                    <label for="remember_me"
                        style="display:flex; align-items:center; gap:7px; color:#666;">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            style="width:15px; height:15px;">
                        Remember me
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">
                            Forgot Password?
                        </a>
                    @endif

                </div>

                <button type="submit" class="login-button">
                    Login to Account
                </button>

            </form>

            <div class="login-register">
                Don't have an account?
                <a href="{{ route('register') }}">Create Account</a>
            </div>

        </div>

    </div>

</div>

</x-guest-layout>
