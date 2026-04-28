@extends('layouts.responsable')
@section('title', 'Tableau de bord Responsable')

@section('content')
<div class="mb-8">
    <h2 class="text-xl font-semibold text-gray-800 mb-2">Aperçu du système</h2>
    <p class="text-gray-600 text-xl font-bold mb-4">Vue globale sur l'état du stock et des demandes de fournitures.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Stat 1 -->
    <div class=" bg-red-600 rounded-xl shadow-lg p-6 text-white flex items-center  transition-transform transform hover:scale-105">
        <div class="p-4 rounded-full bg-indigo-100 text-indigo-600 mr-4">
            <i class="fas fa-cubes text-2xl"></i>
        </div>
        <div>
            <p class="text-lg  font-semibold text-white mb-2">Total Articles</p>
            <p class="text-3xl font-bold text-white">{{ $stats['total_articles'] }}</p>
        </div>
    </div>
    
    <!-- Stat 2 -->
    @if($stats['articles_faible'] > 0)
    <a href="{{ route('articles.index', ['filter' => 'faibles']) }}" class=" bg-red-600 rounded-xl shadow-lg p-6 text-white flex items-center transition-transform transform hover:scale-105 block">
    @else
    <div class=" bg-red-600 rounded-xl shadow-lg p-6 text-white flex items-center transition-transform transform hover:scale-105">
    @endif
        <div class="p-4 rounded-full bg-rose-100 text-rose-600 mr-4">
            <i class="fas fa-exclamation-triangle text-2xl"></i>
        </div>
        <div>
            <p class="text-lg font-semibold text-white mb-2">Stock Faible</p>
            <p class="text-3xl font-bold text-white">{{ $stats['articles_faible'] }}</p>
        </div>
    @if($stats['articles_faible'] > 0)
    </a>
    @else
    </div>
    @endif

    <!-- Stat 3 -->
    <div class=" bg-red-600 rounded-xl shadow-lg p-6 text-white flex items-center transition-transform transform hover:scale-105">
        <div class="p-4 rounded-full bg-amber-100 text-amber-600 mr-4">
            <i class="fas fa-clipboard-list text-2xl"></i>
        </div>
        <div>
            <p class="text-lg font-semibold text-white mb-2">Demandes D'attente</p>
            <p class="text-3xl font-bold text-white">{{ $stats['demandes_attente'] }}</p>
        </div>
    </div>
</div>

<div class="mt-8">
    <h3 class="text-xl font-bold text-gray-800 border-b pb-2 mb-4">Dernières Demandes</h3>
    @if($demandes->count() > 0)
        <div class="overflow-x-auto rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fonctionnaire</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($demandes as $demande)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $demande->date->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $demande->utilisateur->nom ?? 'Inconnu' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $demande->service->nom ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($demande->statut === 'en_attente')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">En attente</span>
                                @elseif($demande->statut === 'acceptee')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Acceptée</span>
                                @else
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Rejetée</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-right">
            <a href="{{ route('demandes.index') }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-lg">Voir toutes les demandes &rarr;</a>
        </div>
    @else
        <div class="bg-gray-50 rounded-lg p-8 text-center text-lg font-semibold text-gray-500">
            Aucune demande récente.
        </div>
    @endif
</div>
@endsection
