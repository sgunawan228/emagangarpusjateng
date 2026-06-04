<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan halaman registrasi.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Tangani request pendaftaran user baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Role dan status verifikasi otomatis
        $role = 'mahasiswa';
        $statusVerifikasi = 'pending';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
        ]);

        // Create MahasiswaDetail record with minimal info
        $user->mahasiswaDetail()->create([
            'status_verifikasi' => $statusVerifikasi,
        ]);

        // Assign role mahasiswa (pakai spatie)
        $user->assignRole($role);

        event(new Registered($user));

        return redirect(route('login'))->with('success', 'Akun berhasil dibuat. Silakan tunggu verifikasi oleh admin.');
    }
}
