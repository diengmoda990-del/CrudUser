<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 🔹 Liste
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'))
        ->with('success', 'Utilisateur modifié avec succès ✅');
    }

    // 🔹 Formulaire ajout
    public function create()
    {
        return view('admin.users.create')
        ->with('success', 'Utilisateur modifié avec succès ✅');
    }

    // 🔹 Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'prenom' => 'required',
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);
     
        User::create([
            'prenom' => $request->prenom,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index');
    }

    // 🔹 Formulaire modification
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'))
        ->with('success', 'Utilisateur modifié avec succès ✅');

    }

    // 🔹 Mise à jour
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'prenom' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required'
        ]);

        $user->update([
            'prenom' => $request->prenom,
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')
        ->with('success', 'Utilisateur modifié avec succès ✅');

    }

    // 🔹 Supprimer
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')
        ->with('success', 'Utilisateur supprimé avec succès ✅');

    }
}
