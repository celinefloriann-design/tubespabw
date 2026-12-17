<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Menampilkan halaman profil
    public function index(Request $request)
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        return view('penyewa.profile');
    }

    // Menampilkan halaman edit profil
    public function edit(Request $request)
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        return view('penyewa.edit-profile');
    }

    // Memperbarui data profil
    public function update(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Menyimpan foto profil baru
        if ($request->hasFile('photo')) {

            $newPhoto = $request->file('photo')
                ->store('profiles', 'public');

            // Menghapus foto profil lama
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }

            $user->photo = $newPhoto;
        }

        $user->save();

        return redirect()->route('penyewa.profile')
            ->with('success', 'Your profile has been updated successfully!');
    }
}
