<x-guest-layout>
    <h2 style="font-size: 24px; font-weight: 700; color: #111827; margin-bottom: 24px; text-align: center; position: relative; padding-bottom: 12px;">Buat Akun Baru</h2>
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

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="form-group">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input id="name" class="form-input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" />
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" class="form-input" type="password" name="password" required autocomplete="new-password" />
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input id="password_confirmation" class="form-input" type="password" name="password_confirmation" required autocomplete="new-password" />
            @error('password_confirmation')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>



        <button type="submit" class="btn btn-block">
            Daftar Sekarang
        </button>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="{{ route('login') }}" class="form-link" style="display: inline-block; padding: 8px 16px; border-radius: 8px; transition: all 0.3s ease; background-color: #f0f9ff;">
                Sudah memiliki akun? Masuk
            </a>
        </div>
        <style>
            .form-link:hover {
                background-color: #e0f2fe;
                transform: translateY(-2px);
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }
        </style>
    </form>
    <style>
        a[href="#"]:hover {
            color: #1d4ed8;
            border-bottom-style: solid;
        }
    </style>
</x-guest-layout>