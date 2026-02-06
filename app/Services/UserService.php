<?php

namespace App\Services;

use App\Models\User;
use App\Models\Document;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function listUsers()
    {
        return User::latest()->get();
    }

    public function createUser(array $data): User
    {
        return User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
        ]);
    }

    public function updateUser(User $user, array $data, User $authUser): User
    {
        $user->name  = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        if ($authUser->role === 'admin') {
            $user->role = $data['role'];
        }

        $user->save();

        return $user;
    }

    public function canDelete(User $user, User $authUser): bool|string
    {
        if ($user->id === $authUser->id) {
            return 'Anda tidak bisa menghapus akun sendiri.';
        }

        if ($user->role === 'admin') {
            return 'User dengan role ADMIN tidak boleh dihapus.';
        }

        $hasActiveDocuments = Document::where('user_id', $user->id)
            ->where('is_archived', false)
            ->exists();

        if ($hasActiveDocuments) {
            return 'User masih memiliki dokumen aktif. Arsipkan semua dokumen terlebih dahulu sebelum menghapus user.';
        }

        return true;
    }

    public function deleteUser(User $user)
    {
        DB::transaction(function () use ($user) {
            $user->delete();
        });
    }
}
