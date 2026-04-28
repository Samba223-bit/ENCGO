<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    public function index()
    {
        $utilisateurs = Utilisateur::with('service')->get();
        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }

    public function edit($id)
    {
        $utilisateur = Utilisateur::findOrFail($id);
        $services = Service::all();
        return view('admin.utilisateurs.edit', compact('utilisateur', 'services'));
    }

    public function update(Request $request, $id)
    {
        $utilisateur = Utilisateur::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $id,
            'role' => 'required|in:admin,responsable,fonctionnaire',
            'service_id' => 'required|exists:services,id',
            'password' => 'nullable|string|min:8',
        ]);

        $data = $request->only(['nom', 'email', 'role', 'service_id']);
        
        if ($request->filled('password')) {
            $data['mot_de_passe'] = Hash::make($request->password);
        }

        $utilisateur->update($data);

        return redirect()->route('utilisateurs.index')->with('success', "Informations de {$utilisateur->nom} mises à jour.");
    }

    public function destroy($id)
    {
        if (auth()->id() == $id) {
            return back()->with('error', "Vous ne pouvez pas supprimer votre propre compte.");
        }

        $utilisateur = Utilisateur::findOrFail($id);
        $utilisateur->delete();

        return redirect()->route('utilisateurs.index')->with('success', "L'utilisateur a été supprimé.");
    }
}
