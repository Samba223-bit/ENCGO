@extends('layouts.fonctionnaire')
@section('title', 'Catalogue des Articles')

@section('content')
<div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200" x-data="{ search: '' }">
    <div class="p-6 border-b border-gray-200 bg-gray-50 flex flex-col md:flex-row justify-between items-center gap-4">
        <h3 class="text-sm font-bold text-gray-800"><i class="fas fa-boxes mr-2 text-indigo-600"></i> Liste des Articles Disponibles</h3>
        <div class="relative w-1000 md:w-50 group">
            <span class="text-sm font-bold text-gray-800">Rechercher d'article par nom ou categorie: </span>
            <input type="text" x-model="search" placeholder="Recherche..." class="pl-12 pr-4 py-3 w-full bg-white border-2 border-gray-200 rounded-xl outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all text-gray-700 shadow-sm font-medium placeholder-gray-400">
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-bold text-gray-600 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-left text-sm font-bold text-gray-600 uppercase tracking-wider">Nom de l'article</th>
                    <th class="px-6 py-4 text-left text-sm font-bold text-gray-600 uppercase tracking-wider">Description</th>
                    <th class="px-6 py-4 text-left text-sm font-bold text-gray-600 uppercase tracking-wider">Catégorie</th>
                    <th class="px-6 py-4 text-center text-sm font-bold text-gray-600 uppercase tracking-wider">Quantité en Stock</th>
                    <th class="px-6 py-4 text-right text-sm font-bold text-gray-600 uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($articles as $article)
                <tr class="hover:bg-blue-50 transition-colors" x-show="search === '' || '{{ addslashes(strtolower($article->nom)) }}'.includes(search.toLowerCase()) || '{{ addslashes(strtolower($article->categorie->nom ?? '')) }}'.includes(search.toLowerCase())">
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 font-medium">#{{ $article->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 font-bold text-lg">{{ $article->nom }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $article->description }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-sm font-medium">{{ $article->categorie->nom ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="px-4 py-2 rounded-full text-md font-bold {{ $article->quantite > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $article->quantite }} {{ $article->quantite > 0 ? 'Disponibles' : 'Rupture' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        @if($article->quantite > 0)
                        <a href="{{ route('demandes.create', ['article_id' => $article->id]) }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm transition">
                            <i class="fas fa-paper-plane mr-1"></i> Demander
                        </a>
                        @else
                        <button disabled class="inline-block bg-gray-300 text-gray-500 font-bold py-2 px-4 rounded-lg cursor-not-allowed">
                            Indisponible
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 text-lg">Aucun article enregistré.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
