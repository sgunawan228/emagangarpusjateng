<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();
        
        // Periksa status verifikasi
        $response = $this->authenticated($request, $user);
        if ($response) {
            return $response;
        }

        // Jika diterima
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'mahasiswa') {
            $mahasiswaDetail = $user->mahasiswaDetail;
            if ($mahasiswaDetail && $mahasiswaDetail->status_verifikasi === 'pending') {
                Auth::logout();
                return redirect('/login')->withErrors(['email' => 'Akun Anda belum diverifikasi.']);
            }

            if ($mahasiswaDetail && $mahasiswaDetail->status_verifikasi === 'ditolak') {
                Auth::logout();
                return redirect('/login')->withErrors(['email' => 'Akun Anda ditolak.']);
            }
        }

        return redirect()->intended('/dashboard');
    }

}


