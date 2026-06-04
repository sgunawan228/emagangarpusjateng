<x-guest-layout>
    <h2 style="font-size: 24px; font-weight: 700; color: #111827; margin-bottom: 24px; text-align: center; position: relative; padding-bottom: 12px;">
        Masuk ke Akun Anda
    </h2>
    <style>
        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            border-radius: 3px;
        }
    </style>

    {{-- Menampilkan pesan status sukses (seperti logout berhasil) --}}
    @if (session('status'))
        <div style="background-color: #f0fdf4; border-left: 4px solid #22c55e; padding: 12px; margin-bottom: 20px; color: #166534;">
            {{ session('status') }}
        </div>
    @endif

    {{-- Menampilkan pesan error (seperti verifikasi ditolak atau gagal login) --}}
    @if ($errors->any())
        <div style="background-color: #fef2f2; border-left: 4px solid #dc2626; padding: 12px; margin-bottom: 20px; color: #991b1b;">
            <ul class="mb-0" style="list-style: none; padding-left: 0;">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" class="form-input" type="password" name="password" required autocomplete="current-password" />
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-checkbox">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me">Ingat saya</label>
        </div>

        <div class="form-footer">
            @if (Route::has('password.request'))
                <a class="form-link" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif

            <button type="submit" class="btn">
                Masuk
            </button>
        </div>
    </form>

    <div style="text-align: center; margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
        <p style="color: #6b7280; margin-bottom: 12px;">Belum memiliki akun?</p>
        <a href="{{ route('register') }}" style="color: #2563eb; font-weight: 600; display: inline-block; padding: 8px 16px; background-color: #f0f9ff; border-radius: 8px; transition: all 0.3s ease;">Daftar Sekarang</a>
    </div>

    <style>
        a[href*="register"]:hover {
            background-color: #e0f2fe;
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    </style>
</x-guest-layout>
