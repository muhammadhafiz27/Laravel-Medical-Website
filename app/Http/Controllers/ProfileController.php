<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserProfile;

class ProfileController extends Controller
{
    // Tampilkan halaman profil jika sudah ada, arahkan ke create jika belum
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'Unauthorized');
        }

        if (!$user->profile) {
            return redirect()->route('profile.create');
        }

        return redirect()->route('profile.show', $user->profile->id);
    }

    // Form input profil
    public function create()
    {
        return view('profile.create');
    }

    // Simpan data profil
    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'address' => 'required|string',
            'birthdate' => 'required|date',
        ]);

        $user = Auth::user();

        // Cegah duplikasi jika user sudah punya profil
        if ($user->profile) {
            return redirect()->route('profile.edit', $user->profile->id)->with('info', 'Profile already exists. You can edit it.');
        }

        $profile = $user->profile()->create($request->all());

        return redirect()->route('profile.show', $profile->id)->with('success', 'Profile created!');
    }

    // Tampilkan profil
    public function show($id)
    {
        $profile = UserProfile::findOrFail($id);
        return view('profile.show', compact('profile'));
    }

    // Form edit profil
    public function edit($id)
    {
        $profile = UserProfile::findOrFail($id);
        return view('profile.edit', compact('profile'));
    }

    // Update profil
    public function update(Request $request, $id)
    {
        $request->validate([
            'phone' => 'required|string',
            'address' => 'required|string',
            'birthdate' => 'required|date',
        ]);

        $profile = UserProfile::findOrFail($id);
        $profile->update($request->all());

        return redirect()->route('profile.show', $profile->id)->with('success', 'Profile updated!');
    }

    // Opsional: hapus profil
    public function destroy($id)
    {
        $profile = UserProfile::findOrFail($id);
        $profile->delete();

        return redirect()->route('dashboard')->with('success', 'Profile deleted.');
    }
}
