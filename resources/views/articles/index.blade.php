@extends('layouts.responsable')
@section('title', 'Gestion des Articles')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div class="flex items-center gap-4">
        <h2 class="text-xl font-semibold">Articles en Stock</h2>
        <div class="flex bg-gray-200 rounded-lg p-1">
            <a href="{{ route('articles.index') }}" class="px-4 py-1 rounded-md text-sm font-medium {{ !request()->has('filter') ? 'bg-white shadow text-indigo-600' : 'text-gray-600 hover:bg-gray-300' }}">Tous</a>
            <a href="{{ route('articles.index', ['filter' => 'faibles']) }}" class="px-4 py-1 rounded-md text-sm font-medium {{ request('filter') === 'faibles' ? 'bg-white shadow text-red-600' : 'text-gray-600 hover:bg-gray-300' }}">Stock Faible</a>
        </div>
    </div>
    <a href="{{ route('articles.create') }}" 
       class="bg-indigo-600 text-lg font-semibold text-white rounded-lg shadow-md px-2 py-2 mb-4 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl flex items-center gap-2">
        <i class="fas fa-plus"></i> Nouvel Article
    </a>
</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-4 text-left text-lg font-semibold">Nom</th>
                <th class="px-6 py-4 text-left text-lg font-semibold">Description</th>
                <th class="px-6 py-4 text-center text-lg font-semibold">Quantité</th>
                <th class="px-6 py-4 text-center text-lg font-semibold">Seuil Min</th>
                <th class="px-6 py-4 text-center text-lg font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($articles as $article)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-5 text-lg font-semibold">{{ $article->nom }}</td>
                <td class="px-6 py-5 text-lg font-semibold text-gray-600">{{ $article->description }}</td>
                <td class="px-6 py-5 text-center">
                    <span class="text-lg font-semibold {{ $article->quantite <= $article->seuil_min ? 'text-red-600 font-bold' : 'text-emerald-600' }}">
                        {{ $article->quantite }}
                    </span>
                </td>
                <td class="px-6 py-5 text-center text-lg font-semibold">{{ $article->seuil_min }}</td>
                <td class="px-6 py-5 text-center">
                    <a href="{{ route('articles.edit', $article->id) }}" 
                       class="text-blue-600 hover:text-blue-800 mr-4">
                        <i class="fas fa-edit"></i>
                    </a>
                    
                    <form method="POST" action="{{ route('articles.destroy', $article->id) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <span> | </span>
                        <button onclick="return confirm('Supprimer cet article ?')" 
                                class="text-red-600 hover:text-red-800">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Aucun article enregistré</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection