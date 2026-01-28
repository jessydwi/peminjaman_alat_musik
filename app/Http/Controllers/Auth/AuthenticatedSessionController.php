<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\LogAktivitas;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi masuk.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();

        // --- CATAT LOG LOGIN ---
        // Menggunakan helper now() lebih singkat dan efisien
        LogAktivitas::create([
            'id_user'   => $user->id,
            'aktivitas' => 'User Login', 
            'waktu'     => now()
        ]);

        // --- REDIRECT BERDASARKAN ROLE ---
        // Menggunakan match expression agar kode lebih scannable & rapi
        return match($user->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'petugas'  => redirect()->route('petugas.dashboard'),
            'peminjam' => redirect()->route('peminjam.dashboard'),
            default    => redirect('/'),
        };
    }

    /**
     * Proses keluar (logout).
     */
    public function destroy(Request $request): RedirectResponse
    {
        // --- CATAT LOG LOGOUT SEBELUM SESSION DIHAPUS ---
        if (Auth::check()) {
            LogAktivitas::create([
                'id_user'   => Auth::id(),
                'aktivitas' => 'User Logout',
                'waktu'     => now()
            ]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}