<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index');
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:6|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // max 2MB
        ]);

        // update nama
        $user->name = $request->name;

        // update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // update foto profil
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time().'_'.$file->getClientOriginalName();
            $path = $file->storeAs('profile', $filename, 'public');

            // hapus foto lama jika ada
            if ($user->profile_photo && file_exists(storage_path('app/public/'.$user->profile_photo))) {
                unlink(storage_path('app/public/'.$user->profile_photo));
            }

            $user->profile_photo = $path;
        }

        $user->save();

        return back()->with('success', 'Profile berhasil diperbarui');
    }
}
