<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Peminjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $users = User::query()
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
                });
            })
            ->when($status !== null, function ($query) use ($status) {
                if ($status === 'active') return $query->where('is_active', true);
                if ($status === 'inactive' || $status === 'pending') return $query->where('is_active', false);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggleStatus(User $user)
    {
        $user->update([
            'is_active' => !$user->is_active
        ]);

        $pesan = $user->is_active ? 'Akun berhasil diaktifkan!' : 'Akun berhasil dinonaktifkan!';
        return back()->with('success', $pesan);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email'    => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:admin,petugas,peminjam',
            'alamat'   => 'required_if:role,peminjam|nullable|string|max:255',
            'no_hp'    => 'required_if:role,peminjam|nullable|string|max:20',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'      => $request->name,
                'username'  => $request->username,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'role'      => $request->role,
                'is_active' => true,
            ]);

            if ($request->role === 'peminjam') {
                Peminjam::create([
                    'user_id' => $user->id,
                    'alamat'  => $request->alamat,
                    'no_hp'   => $request->no_hp,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->withErrors(['error' => 'Gagal simpan data.']);
        }
    }

    public function show(User $user)
    {
        $user->load('peminjam');
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $user->load('peminjam');
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'username'  => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'email'     => ['required', 'email', 'max:100', Rule::unique('users')->ignore($user->id)],
            'password'  => 'nullable|string|min:8|confirmed',
            'role'      => 'required|in:admin,petugas,peminjam',
            'is_active' => 'required|boolean', // PERBAIKAN 1: Tambahkan validasi status
            'alamat'    => 'required_if:role,peminjam|nullable|string|max:255',
            'no_hp'     => 'required_if:role,peminjam|nullable|string|max:20',
        ]);

        DB::beginTransaction();
        try {
            // PERBAIKAN 2: Masukkan is_active ke dalam update
            $user->update([
                'name'      => $request->name,
                'username'  => $request->username,
                'email'     => $request->email,
                'role'      => $request->role,
                'is_active' => $request->is_active, 
            ]);

            if ($request->filled('password')) {
                $user->update(['password' => Hash::make($request->password)]);
            }

            if ($request->role === 'peminjam') {
                Peminjam::updateOrCreate(
                    ['user_id' => $user->id],
                    ['alamat' => $request->alamat, 'no_hp' => $request->no_hp]
                );
            } else {
                // Hapus data peminjam jika role diubah dari peminjam ke admin/petugas
                $user->peminjam()->delete();
            }

            DB::commit();
            return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->withErrors(['error' => 'Gagal update data.']);
        }
    }

    public function destroy(User $user)
    {
        // Gunakan transaction untuk penghapusan
        DB::transaction(function () use ($user) {
            $user->peminjam()->delete();
            $user->delete();
        });

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus');
    }
}