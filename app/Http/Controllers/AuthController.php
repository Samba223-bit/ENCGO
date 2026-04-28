<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        $services = \App\Models\Service::all();
        return view('auth.register', compact('services'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'nom'      => 'required|string|max:255',
            'email'    => 'required|email|unique:utilisateurs',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required|in:fonctionnaire,responsable,admin',
            'service_id' => 'nullable|exists:services,id',
        ]);

        Utilisateur::create([
            'nom'         => $request->nom,
            'email'       => $request->email,
            'mot_de_passe' => Hash::make($request->password),
            'role'        => $request->role,
            'service_id'  => $request->service_id,
        ]);

        return redirect()->route('responsable.dashboard')->with('success', 'Nouveau compte créé avec succès !');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = Utilisateur::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->mot_de_passe)) {
            Auth::login($user);
            
            if ($user->role === 'responsable' || $user->role === 'admin') {
                return redirect()->route('responsable.dashboard');
            }
            return redirect()->route('fonctionnaire.dashboard');
        }

        return back()->with('error', 'Identifiants incorrects');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}