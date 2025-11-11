<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
    // Afficher la page de profil
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    // Mettre à jour le profil
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        // Mise à jour des champs
        $user->name = $request->name;
        $user->email = $request->email;

        // Mise à jour du mot de passe si rempli
        if ($request->filled('password')) {
            $user->password = $request->password; // le mutator hash automatiquement
        }

        // Sauvegarde du profil
        $user->save(); // ✅ plus d'erreur IDE

        return redirect()->route('profile.edit')->with('success', 'Profil mis à jour avec succès.');
    }
}
