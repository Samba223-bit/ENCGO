<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::all();
        return view('responsable.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate(['nom' => 'required|string|max:255']);
        Categorie::create($request->all());
        return redirect()->back()->with('success', 'Catégorie ajoutée avec succès.');
    }

    public function update(Request $request, Categorie $categorie)
    {
        $request->validate(['nom' => 'required|string|max:255']);
        $categorie->update($request->all());
        return redirect()->back()->with('success', 'Catégorie modifiée avec succès.');
    }

    public function destroy(Categorie $categorie)
    {
        $categorie->delete();
        return redirect()->back()->with('success', 'Catégorie supprimée avec succès.');
    }
}
