<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Peminjam;
use App\Models\LogAktivitas; // Import model LogAktivitas
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi harus dilakukan pertama kali sebelum menyimpan apa pun
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:100', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
        ]);

        DB::beginTransaction();

        try {
            // 2. Simpan ke tabel users
            $user = User::create([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'peminjam',
                'is_active' => false, // Menunggu konfirmasi admin
            ]);

            // 3. Simpan data detail ke tabel peminjam
            Peminjam::create([
                'user_id' => $user->id,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
            ]);

            // 4. Catat Log Aktivitas Registrasi
            LogAktivitas::create([
                'id_user'   => $user->id,
                'aktivitas' => 'User Registrasi Baru',
                'waktu'     => now()
            ]);

            DB::commit();

            event(new Registered($user));

            // User tidak di-login-kan secara otomatis karena is_active masih false
            return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Akun Anda sedang menunggu konfirmasi admin.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
        }
    }
}