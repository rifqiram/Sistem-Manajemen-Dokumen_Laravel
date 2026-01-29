<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // =============================
    // LIST SEMUA USER (ADMIN ONLY)
    // =============================
    public function index()
    {
        $this->authorizeAdmin();

        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    // =============================
    // FORM TAMBAH USER
    // =============================
    public function create()
    {
        $this->authorizeAdmin();
        return view('users.create');
    }

    // =============================
    // SIMPAN USER BARU
    // =============================
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|in:admin,staff',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    // =============================
    // FORM EDIT USER
    // =============================
    public function edit(User $user)
    {
        $this->authorizeAdmin();
        return view('users.edit', compact('user'));
    }

    // =============================
    // UPDATE USER
    // =============================
    public function update(Request $request, User $user)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role'     => 'required|in:admin,staff',
        ]);

        $authUser = Auth::user();

        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // hanya admin yang boleh ubah role
        if ($authUser && $authUser->role === 'admin') {
            $user->role = $request->role;
        }

        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui');
    }

    // =============================
    // HAPUS USER (VALIDASI DOKUMEN)
    // =============================
    public function destroy(User $user)
    {
        $this->authorizeAdmin();
        $authUser = Auth::user();

        // ❌ Tidak boleh hapus diri sendiri
        if ($user->id === $authUser->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        // ❌ Tidak boleh hapus admin
        if ($user->role === 'admin') {
            return back()->with('error', 'User dengan role ADMIN tidak boleh dihapus.');
        }

        // ❌ Cek dokumen aktif (belum diarsipkan)
        $hasActiveDocuments = Document::where('user_id', $user->id)
            ->where('is_archived', false)
            ->exists();

        if ($hasActiveDocuments) {
            return back()->with(
                'error',
                'User masih memiliki dokumen aktif. Arsipkan semua dokumen terlebih dahulu sebelum menghapus user.'
            );
        }

        // ✅ Aman dihapus
        DB::transaction(function () use ($user) {
            $user->delete();
        });

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    // =============================
    // HELPER: CEK HANYA ADMIN
    // =============================
    private function authorizeAdmin()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
        }
    }
}
