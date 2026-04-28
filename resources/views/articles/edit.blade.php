@extends('layouts.responsable')
@section('title', $article ?? null ? 'Modifier Article' : 'Nouvel Article')

@section('content')
<h2 class="text-xl font-semibold mb-8">{{ isset($article) ? 'Modifier' : 'Ajouter' }} un Article</h2>

<form method="POST" action="{{ isset($article) ? route('articles.update', $article->id) : route('articles.store') }}"
      class="bg-white p-8 rounded-3xl shadow max-w-2xl">
    @csrf
    @if(isset($article)) @method('PUT') @endif

    <div class="grid grid-cols-1 gap-6">
        <div>
            <label class="block text-xl font-bold mt-4 mb-2">Catégorie</label>
            <select name="categorie_id" class="w-full border border-gray-300 rounded-2xl px-5 py-3 focus:outline-none focus:border-indigo-500 text-lg font-bold mt2 mb-1" required>
                <option value="">Sélectionnez une catégorie</option>
                @foreach($categories as $categorie)
                    <option value="{{ $categorie->id }}" {{ (isset($article) && $article->categorie_id == $categorie->id) ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xl font-bold mt-4 mb-2">Nom de l'article</label>
            <input type="text" name="nom" value="{{ $article->nom ?? old('nom') }}" 
                   class="w-full border border-gray-300 rounded-2xl px-5 py-3 focus:outline-none focus:border-indigo-500 text-lg font-bold mt-2 mb-1" required>
        </div>

        <div>
            <label class="block text-xl font-bold mt-4 mb-2">Description</label>
            <textarea name="description" rows="4" 
                      class="w-full border border-gray-300 rounded-2xl px-5 py-3 focus:outline-none focus:border-indigo-500 text-lg font-bold mt-2 mb-1" required>{{ $article->description ?? old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-xl font-bold mt-4 mb-2">Quantité disponible</label>
                <input type="number" name="quantite" value="{{ $article->quantite ?? old('quantite') }}" 
                       class="w-full border border-gray-300 rounded-2xl px-5 py-3 focus:outline-none focus:border-indigo-500" required min="0">
            </div>
            <div>
                <label class="block text-xl font-bold mt-4 mb-2">Seuil minimum</label>
                <input type="number" name="seuil_min" value="{{ $article->seuil_min ?? old('seuil_min') }}" 
                       class="w-full border border-gray-300 rounded-2xl px-5 py-3 focus:outline-none focus:border-indigo-500 text-lg font-bold mt-2 mb-1" required min="0">
            </div>
        </div>
    </div>

    <div class="mt-10 flex gap-4 mt-2">
        <button type="submit" 
                class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-lg font-semibold text-white rounded-lg shadow-md px-2 py-2 transition">
            {{ isset($article) ? 'Enregistrer les modifications' : 'Ajouter l\'article' }}
        </button>
        <a href="{{ route('articles.index') }}" 
           class="flex-1 flex items-center justify-center border border-gray-300 hover:bg-gray-50 text-lg font-semibold text-gray-600 rounded-lg shadow-md px-2 py-2 transition">
            Annuler
        </a>
    </div>
</form>
@endsection
