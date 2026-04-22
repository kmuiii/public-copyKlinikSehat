<x-guest-layout>
    <!-- Session Status -->
    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="mb-3 form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label class="form-check-label text-muted-custom" for="remember_me" style="font-size: 0.9rem;">
                Ingat Saya
            </label>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-brand w-100">
                Masuk
            </button>
        </div>

        <div class="text-center mt-3" style="font-size: 0.9rem;">
            @if (Route::has('password.request'))
                <a class="text-brand-link" href="{{ route('password.request') }}">Lupa password?</a>
                <br>
            @endif
            @if (Route::has('register'))
                <span class="text-muted-custom">Belum punya akun?</span> <a class="text-brand-link" href="{{ route('register') }}">Daftar di sini</a>
            @endif
        </div>
    </form>
</x-guest-layout>
