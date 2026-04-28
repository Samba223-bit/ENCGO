@extends('layouts.fonctionnaire')
@section('title', 'Mes Demandes')

@section('content')
<div class="mb-6 flex flex-col md:flex-row justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100 gap-4">
    <!-- Filtres -->
    <form action="{{ route('demandes.mesdemandes') }}" method="GET" class="flex flex-wrap gap-3 items-center">
        <!-- Filtre Statut -->
        <div class="flex items-center gap-2">
            <label for="statut" class="font-medium text-gray-700 text-sm whitespace-nowrap">Statut :</label>
            <select name="statut" id="statut" class="rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" onchange="this.form.submit()">
                <option value="">Tous</option>
                <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                <option value="acceptee"   {{ request('statut') == 'acceptee'   ? 'selected' : '' }}>Acceptée</option>
                <option value="rejetee"    {{ request('statut') == 'rejetee'    ? 'selected' : '' }}>Rejetée</option>
            </select>
        </div>

        <!-- Filtre Année -->
        <div class="flex items-center gap-2">
            <label for="annee" class="font-medium text-gray-700 text-sm whitespace-nowrap">Année :</label>
            <select name="annee" id="annee" class="rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" onchange="this.form.submit()">
                <option value="">Toutes</option>
                @foreach($annees as $annee)
                    <option value="{{ $annee }}" {{ request('annee') == $annee ? 'selected' : '' }}>{{ $annee }}</option>
                @endforeach
            </select>
        </div>

        @if(request('statut') || request('annee'))
        <a href="{{ route('demandes.mesdemandes') }}" class="text-sm text-gray-500 hover:text-red-600 flex items-center gap-1">
            <i class="fas fa-times-circle"></i> Réinitialiser
        </a>
        @endif
    </form>

    <!-- Nouvelle Demande Button -->
    <a href="{{ route('demandes.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-5 rounded-lg shadow transition flex items-center gap-2 whitespace-nowrap">
        <i class="fas fa-plus"></i> Nouvelle Demande
    </a>
</div>

<div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-4 font-semibold text-gray-600">ID</th>
                <th class="px-4 py-4 font-semibold text-gray-600">Date Demande</th>
                <th class="px-4 py-4 font-semibold text-gray-600">Service</th>
                <th class="px-4 py-4 font-semibold text-gray-600 text-center">Statut</th>
                <th class="px-4 py-4 font-semibold text-gray-600">Date de Décision</th>
                <th class="px-4 py-4 font-semibold text-gray-600">Motif</th>
                <th class="px-4 py-4 font-semibold text-gray-600 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($demandes as $demande)
            <tr class="hover:bg-blue-50 transition-colors" x-data="{ modalOpen: false }">
                <td class="px-4 py-2 font-medium text-gray-900">#{{ $demande->id }}</td>
                <td class="px-4 py-2 text-gray-600">{{ $demande->date ? \Carbon\Carbon::parse($demande->date)->format('d/m/Y H:i') : '-' }}</td>
                <td class="px-4 py-2 text-gray-600">{{ $demande->service->nom ?? 'N/A' }}</td>
                <td class="px-4 py-2 text-center">
                    <span class="px-4 py-2 rounded-full text-sm font-bold
                        {{ $demande->statut === 'acceptee' ? 'bg-green-100 text-green-800' : 
                           ($demande->statut === 'rejetee' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                        @if($demande->statut == 'en_attente') En attente
                        @elseif($demande->statut == 'acceptee') Acceptée
                        @else Rejetée
                        @endif
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $demande->date_decision ? \Carbon\Carbon::parse($demande->date_decision)->format('d/m/Y H:i') : 'Non traitée' }}</td>
                <td class="px-6 py-4 text-gray-500 truncate max-w-xs">{{ $demande->motif }}</td>
                <td class="px-6 py-4 text-right space-x-2">
                    @if($demande->statut === 'acceptee')
                    <a href="{{ route('demandes.pdf', $demande->id) }}" class="text-emerald-600 hover:text-emerald-900 font-semibold bg-emerald-50 px-3 py-1 rounded-md transition-colors inline-flex items-center">
                        <i class="fas fa-print mr-1"></i> Imprimer
                    </a>
                    @endif

                    <button @click="modalOpen = true" class="text-indigo-600 hover:text-indigo-900 font-semibold bg-indigo-50 px-3 py-1 rounded-md transition-colors tooltip" title="Voir détails">
                        <i class="fas fa-eye"></i>
                    </button>

                    @if(auth()->id() === $demande->utilisateur_id)
                        @if($demande->statut === 'en_attente')
                        <a href="{{ route('demandes.edit', $demande->id) }}" class="text-amber-600 hover:text-amber-900 font-semibold bg-amber-50 px-3 py-1 rounded-md transition-colors tooltip" title="Modifier">
                            <i class="fas fa-edit"></i>
                        </a>
                        @endif

                        @if($demande->statut === 'en_attente')
                        <form action="{{ route('demandes.destroy', $demande->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Supprimer définitivement cette demande ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:text-rose-900 font-semibold bg-rose-50 px-3 py-1 rounded-md transition-colors tooltip" title="Supprimer">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                        @endif
                    @endif

                    <!-- MODAL DÉTAIL -->
                    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                            
                            <div x-show="modalOpen" x-transition.opacity class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                            
                            <div x-show="modalOpen" 
                                x-transition:enter="ease-out duration-300" 
                                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                                x-transition:leave="ease-in duration-200" 
                                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                                @click.away="modalOpen = false"
                                class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                                
                                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                                    <h3 class="text-2xl font-bold text-gray-800" id="modal-title">Détail de la Demande #{{ $demande->id }}</h3>
                                    <button @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                        <i class="fas fa-times text-xl"></i>
                                    </button>
                                </div>
                                
                                <div class="bg-white px-6 py-6">
                                    <div class="grid grid-cols-2 gap-4 mb-6">
                                        <div>
                                            <p class="text-sm text-gray-500 mb-1">Service Demandeur</p>
                                            <p class="font-bold text-gray-800">{{ $demande->service->nom ?? 'N/A' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500 mb-1">Date Demande</p>
                                            <p class="font-bold text-gray-800">{{ $demande->date ? \Carbon\Carbon::parse($demande->date)->format('d/m/Y H:i') : '-' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500 mb-1">Statut actuel</p>
                                            <span class="inline-block px-3 py-1 mt-1 rounded-full text-xs font-bold
                                                {{ $demande->statut === 'acceptee' ? 'bg-green-100 text-green-800' : 
                                                   ($demande->statut === 'rejetee' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ ucfirst(str_replace('_', ' ', $demande->statut)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500 mb-1">Décision le</p>
                                            <p class="font-bold text-gray-800">{{ $demande->date_decision ? \Carbon\Carbon::parse($demande->date_decision)->format('d/m/Y H:i') : '-' }}</p>
                                        </div>
                                        <div class="col-span-2">
                                            <p class="text-sm text-gray-500 mb-1">Motif</p>
                                            <p class="font-medium text-gray-800 p-3 bg-gray-50 rounded-lg border border-gray-100">{{ $demande->motif }}</p>
                                        </div>
                                    </div>
                                    
                                    <h4 class="text-lg font-bold text-gray-800 mb-3 border-b pb-2"><i class="fas fa-list-ul mr-2 text-blue-600"></i> Articles demandés</h4>
                                    
                                    <div class="border rounded-lg overflow-hidden">
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-100">
                                                <tr>
                                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Catégorie</th>
                                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Article</th>
                                                    <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase">Quantité demandée</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-200">
                                                @foreach($demande->lignes as $ligne)
                                                <tr>
                                                    <td class="px-4 py-3 text-sm text-gray-500 italic">{{ $ligne->article->categorie->nom ?? 'N/A' }}</td>
                                                    <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ $ligne->article->nom ?? 'Article supprimé' }}</td>
                                                    <td class="px-4 py-3 text-sm text-gray-900 text-center font-bold">{{ $ligne->quantite_demandee }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-right">
                                    <button @click="modalOpen = false" type="button" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-bold py-2 px-6 rounded-lg transition-colors">
                                        Fermer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-12 text-center text-gray-500 text-lg">Aucune demande trouvée.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
