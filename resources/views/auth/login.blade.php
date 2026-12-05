<x-layouts.app title="Login">

<div style="max-width: 430px; margin: 30px auto;">

    <div style="text-align:center; margin-bottom:30px;">
        <h1 style="margin-bottom:8px;">Welcome Back!</h1>
        <p>Sign in to access your Laravel Workshop dashboard.</p>
    </div>

    <div style="background:#ffffff; padding:30px; border:1px solid #e2e8f0; border-radius:14px; box-shadow:0 8px 25px rgba(0,0,0,0.06);">

        @if ($errors->any())
            <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:7px; margin-bottom:20px;">
                @foreach ($errors->all() as $error)
                    <p style="color:#991b1b;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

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
                placeholder="Enter your password"
                required
            >

            <button type="submit" style="width:100%; padding:13px; margin-top:8px;">
                Sign In
            </button>
        </form>

        <p style="text-align:center; margin-top:22px;">
            Don't have an account?
            <a href="{{ route('register') }}">Create an account</a>
        </p>

    </div>
</div>

</x-layouts.app>
```