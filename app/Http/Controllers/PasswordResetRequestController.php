<?php

namespace App\Http\Controllers;

use App\Models\PasswordResetRequest;
use App\Models\Utilisateur;
use App\Mail\PasswordResetMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetRequestController extends Controller
{
    /**
     * Show the forgot password form (for guests).
     */
    public function create()
    {
        return view('auth.forgot-password');
    }

    /**
     * Submit a reset request (for guests).
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:utilisateurs,email',
        ], [
            'email.exists' => "Cet email n'est pas enregistré dans notre base de données.",
        ]);

        PasswordResetRequest::create([
            'email' => $request->email,
            'status' => 'en_attente',
        ]);

        return back()->with('status', 'Votre demande de réinitialisation a été envoyée à l\'administrateur. Vous recevrez un email une fois traitée.');
    }

    /**
     * List requests (for admin).
     */
    public function index()
    {
        $requests = PasswordResetRequest::where('status', 'en_attente')->latest()->get();
        return view('admin.password_requests.index', compact('requests'));
    }

    /**
     * Process a reset request (for admin).
     */
    public function reset(Request $request, $id)
    {
        $passwordRequest = PasswordResetRequest::findOrFail($id);
        
        $user = Utilisateur::where('email', $passwordRequest->email)->firstOrFail();
        
        // Générer un mot de passe aléatoire
        $newPassword = Str::random(10);
        
        // Mettre à jour l'utilisateur
        $user->update([
            'mot_de_passe' => Hash::make($newPassword)
        ]);
        
        // Envoyer l'email
        try {
            Mail::to($user->email)->send(new PasswordResetMail($user, $newPassword));
            
            // Marquer comme traitée
            $passwordRequest->update(['status' => 'traitee']);
            
            return back()->with('success', "Le mot de passe de {$user->nom} a été réinitialisé et envoyé par email.");
        } catch (\Exception $e) {
            \Log::error("Erreur envoi email réinitialisation : " . $e->getMessage());
            return back()->with('error', "Le mot de passe a été changé, mais l'email n'a pas pu être envoyé. Nouveau mot de passe (temporaire) : " . $newPassword);
        }
    }

    /**
     * Delete a reset request (for admin).
     */
    public function destroy($id)
    {
        $passwordRequest = PasswordResetRequest::findOrFail($id);

        if ($passwordRequest->status !== 'en_attente') {
            return back()->with('error', "Vous ne pouvez supprimer que les demandes en attente.");
        }

        $passwordRequest->delete();

        return back()->with('success', "La demande de réinitialisation a été supprimée.");
    }
}
