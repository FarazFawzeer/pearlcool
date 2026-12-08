<!DOCTYPE html>
<html lang="en">
<head>
    @php($title = 'Sign in')
    @include('partials.head')
</head>
<body class="auth-bg">
    <main class="auth-wrap">
        <div class="auth-logo">
            <img src="/images/logo-ui.png" alt="Pearlcool Solutions" width="360" height="140">
        </div>

        <div class="auth-card">
            <h1>Sign in</h1>

            <form method="POST" action="{{ route('login.post') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                        value="{{ old('email') }}" autocomplete="username" inputmode="email" placeholder="you@example.com" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="pw-field">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                            name="password" autocomplete="current-password" placeholder="••••••••" required>
                        <button type="button" class="pw-toggle" data-pw-toggle="#password" aria-label="Show password"><i class="bx bx-show"></i></button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" checked>
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>

                <button class="btn btn-primary btn-lg w-100" type="submit" data-saving-text="Signing in…">Sign in</button>
            </form>
        </div>

        <p class="auth-foot">&copy; {{ date('Y') }} Pearlcool Solutions</p>
    </main>
</body>
</html>
