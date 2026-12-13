<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Tampilkan daftar seluruh pengguna (Khusus Admin).
     */
    public function index(Request $request)
    {
        $users = User::when($request->filled('q'), function ($query) use ($request) {
                $q = trim($request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    /**
     * Formulir penambahan pengguna baru (Khusus Admin).
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Simpan pengguna baru ke basis data (Khusus Admin).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:100'],
            'username' => ['nullable', 'string', 'max:50', 'unique:users,username'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'role'     => ['required', 'in:admin,staff,customer'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required'     => 'Nama pengguna wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar.',
            'role.required'     => 'Pilih role akun pengguna.',
            'password.required' => 'Password wajib diisi minimal 6 karakter.',
        ]);

        User::create([
            'name'     => $validated['name'],
            'username' => $validated['username'] ?: strtolower(explode('@', $validated['email'])[0]),
            'email'    => strtolower($validated['email']),
            'role'     => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('users.index')
            ->with('success', "Akun pengguna '{$validated['name']}' ({$validated['role']}) berhasil dibuat.");
    }

    /**
     * Formulir edit akun pengguna (Khusus Admin).
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Perbarui data akun pengguna (Khusus Admin).
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:100'],
            'username' => ['nullable', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'role'     => ['required', 'in:admin,staff,customer'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $updateData = [
            'name'     => $validated['name'],
            'username' => $validated['username'] ?: $user->username,
            'email'    => strtolower($validated['email']),
            'role'     => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('users.index')
            ->with('success', "Data akun pengguna '{$user->name}' berhasil diperbarui.");
    }

    /**
     * Hapus akun pengguna (Khusus Admin).
     * Mencegah admin menghapus akunnya sendiri yang sedang aktif.
     */
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('users.index')
                ->with('error', 'Keamanan: Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', "Akun pengguna '{$name}' berhasil dihapus.");
    }
}
