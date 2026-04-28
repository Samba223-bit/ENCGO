<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Categorie;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::query();
        
        if ($request->query('filter') === 'faibles') {
            $query->whereColumn('quantite', '<', 'seuil_min');
        }

        return view('articles.index', ['articles' => $query->get()]);
    }

    public function create()
    {
        $categories = Categorie::all();
        return view('articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:255',
            'categorie_id'=> 'required|exists:categories,id',
            'description' => 'required|string',
            'quantite'    => 'required|integer|min:0',
            'seuil_min'   => 'required|integer|min:0',
        ]);

        Article::create($request->only(['nom', 'description', 'quantite', 'seuil_min', 'categorie_id']));

        return redirect()->route('articles.index')->with('success', 'Article ajouté avec succès');
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $categories = Categorie::all();
        return view('articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'nom'         => 'required|string|max:255',
            'categorie_id'=> 'required|exists:categories,id',
            'description' => 'required|string',
            'quantite'    => 'required|integer|min:0',
            'seuil_min'   => 'required|integer|min:0',
        ]);

        $article->update($request->only(['nom', 'description', 'quantite', 'seuil_min', 'categorie_id']));

        return redirect()->route('articles.index')->with('success', 'Article mis à jour');
    }

    public function destroy(Article $article)
    {
        if (\App\Models\LigneDemande::where('article_id', $article->id)->exists()) {
            return redirect()->route('articles.index')
                ->with('error', 'Impossible de supprimer cet article car il est présent dans une ou plusieurs demandes. <a href="'.route('demandes.index', ['article_id' => $article->id]).'" class="underline font-bold text-blue-600 ml-2">Voir les demandes</a>');
        }

        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Article supprimé');
    }

    public function fonctionnaireIndex()
    {
        return view('fonctionnaire.articles.index', ['articles' => Article::all()]);
    }
}