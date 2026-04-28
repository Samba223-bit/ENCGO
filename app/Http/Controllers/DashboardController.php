<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Demande;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function fonctionnaireDashboard()
    {
        $user = auth()->user();

        $stats = [
            'total_articles'  => Article::count(),
            'mes_demandes'    => $user->demandes()->count(),
        ];

        $mesDemandes = $user->demandes()->latest()->take(5)->get();
        return view('fonctionnaire.index', compact('stats', 'mesDemandes', 'user'));
    }

    public function responsableDashboard()
    {
        $user = auth()->user();

        $stats = [
            'total_articles'  => Article::count(),
            'articles_faible' => Article::whereColumn('quantite', '<=', 'seuil_min')->count(),
            'demandes_attente' => Demande::where('statut', 'en_attente')->count(),
        ];

        $demandes = Demande::with('utilisateur')->latest()->take(5)->get();
        return view('responsable.index', compact('stats', 'demandes', 'user'));
    }
}
