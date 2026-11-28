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
    // 1. Memeriksa email dan password pengguna
    $request->authenticate();

    // 2. Memperbarui session setelah login berhasil
    $request->session()->regenerate();

    // 3. Mengambil data pengguna yang berhasil login
    $user = $request->user();

    // 4. Mengarahkan pengguna berdasarkan role
    $tujuan = match ($user->role) {

        'admin' => url('/admin/dashboard'),

        'penjual' => route('penjual.dashboard'),

        'pembeli', 'calon_penjual' => route('pembeli.dashboard'),

        default => url('/index'),
    };

    // 5. Mengarahkan pengguna ke halaman sesuai role
    return redirect()->to($tujuan);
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
}
