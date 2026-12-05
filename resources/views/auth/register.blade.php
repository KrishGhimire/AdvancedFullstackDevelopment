<x-layouts.app title="Register">

<div style="max-width: 470px; margin: 20px auto;">

    <div style="text-align:center; margin-bottom:25px;">
        <h1 style="margin-bottom:8px;">Create Your Account</h1>
        <p>Join the Laravel Workshop management system.</p>
    </div>

    <div style="background:#ffffff; padding:30px; border:1px solid #e2e8f0; border-radius:14px; box-shadow:0 8px 25px rgba(0,0,0,0.06);">

        @if ($errors->any())
            <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:7px; margin-bottom:20px;">
                @foreach ($errors->all() as $error)
                    <p style="color:#991b1b;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter your full name"
                required
            >

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Minimum 8 characters"
                required
            >

            <label for="password_confirmation">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Re-enter your password"
                required
            >

            <button type="submit" style="width:100%; padding:13px; margin-top:8px;">
                Create Account
            </button>
        </form>

        <p style="text-align:center; margin-top:22px;">
            Already have an account?
            <a href="{{ route('login') }}">Sign in</a>
        </p>

    </div>
</div>

</x-layouts.app>
