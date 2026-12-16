
<x-guest-layout>

<style>
    .register-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px 15px;
        background: #f5f2ff;
    }

    .register-container {
        width: 100%;
        max-width: 1050px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        background: white;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 15px 45px rgba(23,35,61,0.12);
    }

   
.register-image {
    min-height: 650px;

    background-image:
        linear-gradient(rgba(23,35,61,0.25), rgba(23,35,61,0.55)),
        url("{{ asset('images/wedding.jfif') }}");

    background-size: 100% 100%;
    background-position: center;
    background-repeat: no-repeat;

    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 45px;
    color: white;
}


    .register-image h2 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .register-image p {
        font-size: 15px;
        line-height: 1.7;
    }

    .register-form-area {
        padding: 40px 45px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .register-logo {
        color: #7655d9;
        font-size: 29px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .register-heading {
        color: #17233d;
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .register-subtitle {
        color: #888;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .register-field {
        margin-top: 14px;
    }

    .register-field label {
        display: block;
        color: #17233d;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 7px;
    }

    .register-field input,
    .register-field select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #e3def2;
        border-radius: 10px;
        outline: none;
        background: white;
        font-size: 14px;
    }

    .register-field input:focus,
    .register-field select:focus {
        border-color: #7655d9;
        box-shadow: 0 0 0 3px rgba(118,85,217,0.10);
    }

    .register-button {
        width: 100%;
        margin-top: 23px;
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

    .register-button:hover {
        background: #6240c3;
        transform: translateY(-2px);
    }

    .register-login {
        text-align: center;
        margin-top: 20px;
        font-size: 14px;
        color: #777;
    }

    .register-login a {
        color: #7655d9;
        font-weight: 700;
        text-decoration: none;
    }

    @media(max-width: 750px) {
        .register-container {
            grid-template-columns: 1fr;
        }

        .register-image {
            min-height: 230px;
            padding: 25px;
        }

        .register-image h2 {
            font-size: 25px;
        }

        .register-form-area {
            padding: 30px 25px;
        }
    }
</style>

<div class="register-wrapper">

    <div class="register-container">

        <!-- Left Image Section -->
        <div class="register-image">
            <h2>Join EventEase!</h2>

            <p>
                Start planning beautiful celebrations with us.
                Explore trusted vendors, discover event services
                and make every special moment memorable.
            </p>
        </div>

        <!-- Right Registration Form -->
        <div class="register-form-area">

            <div class="register-logo">EventEase.</div>

            <h1 class="register-heading">Create Your Account</h1>

            <p class="register-subtitle">
                Sign up and start your journey with EventEase.
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="register-field">
                    <label for="name">Full Name</label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                        autofocus
                        autocomplete="name">

                    <x-input-error :messages="$errors->get('name')"
                        class="mt-2" />
                </div>

                <!-- Email -->
                <div class="register-field">
                    <label for="email">Email Address</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        required
                        autocomplete="username">

                    <x-input-error :messages="$errors->get('email')"
                        class="mt-2" />
                </div>

                <!-- Role -->
                <div class="register-field">
                    <label for="role">Register As</label>

                    <select id="role" name="role" required>
                        <option value="customer"
                            {{ old('role', 'customer') == 'customer' ? 'selected' : '' }}>
                            Customer
                        </option>

                        <option value="vendor"
                            {{ old('role') == 'vendor' ? 'selected' : '' }}>
                            Vendor
                        </option>
                    </select>

                    <x-input-error :messages="$errors->get('role')"
                        class="mt-2" />
                </div>

                <!-- Password -->
                <div class="register-field">
                    <label for="password">Password</label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Create a password"
                        required
                        autocomplete="new-password">

                    <x-input-error :messages="$errors->get('password')"
                        class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="register-field">
                    <label for="password_confirmation">
                        Confirm Password
                    </label>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        required
                        autocomplete="new-password">

                    <x-input-error
                        :messages="$errors->get('password_confirmation')"
                        class="mt-2" />
                </div>

                <button type="submit" class="register-button">
                    Create Account
                </button>

            </form>

            <div class="register-login">
                Already have an account?
                <a href="{{ route('login') }}">Login Here</a>
            </div>

        </div>

    </div>

</div>

</x-guest-layout>
