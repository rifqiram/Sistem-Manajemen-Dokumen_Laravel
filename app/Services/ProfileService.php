<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    /**
     * Update profile user
     *
     * @param User $user
     * @param array $data
     * @return User
     */
    public function updateProfile(User $user, array $data): User
    {
        // Update nama
        $user->name = $data['name'];

        // Update password jika diisi
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        // Update foto profil jika ada
        if (!empty($data['profile_photo'])) {
            $file = $data['profile_photo'];
            $filename = time().'_'.$file->getClientOriginalName();
            $path = $file->storeAs('profile', $filename, 'public');

            // Hapus foto lama jika ada
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $user->profile_photo = $path;
        }

        $user->save();

        return $user;
    }
}
