<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        return view('user.profil');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($user->profile_photo);
            }

            $user->profile_photo = $request->file('profile_photo')
                ->store('profile-photos', 'public');
        }

        $user->save();

        return redirect()->route('user.profil')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Kata sandi berhasil diubah!');
    }

    public function updatePhoto(Request $request)
{
    $request->validate([
        'profile_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $user = Auth::user();

    if ($user->profile_photo) {
        \Illuminate\Support\Facades\Storage::disk('public')
            ->delete($user->profile_photo);
    }

    $user->profile_photo = $request->file('profile_photo')
        ->store('profile-photos', 'public');

    $user->save();

    return redirect()->route('user.profil.foto')
        ->with('success', 'Foto profil berhasil diperbarui!');
}

public function deletePhoto()
{
    $user = Auth::user();

    if ($user->profile_photo) {
        \Illuminate\Support\Facades\Storage::disk('public')
            ->delete($user->profile_photo);

        $user->profile_photo = null;
        $user->save();
    }

    return redirect()->route('user.profil.foto')
        ->with('success', 'Foto profil berhasil dihapus!');
}
}
