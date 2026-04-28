@extends('layouts.responsable')
@section('title', 'Gestion des Demandes')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-800">Toutes les Demandes</h2>
    <a href="{{ route('demandes.create.responsable') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-indigo-700 flex items-center gap-2 shadow">
        <i class="fas fa-plus"></i> Nouvelle Demande
    </a>
</div>
<!-- Filtres -->
<div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
    <form action="{{ route('demandes.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">

        <!-- Statut -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Statut</label>
            <select name="statut" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Tous les statuts</option>
                <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                <option value="acceptee"   {{ request('statut') == 'acceptee'   ? 'selected' : '' }}>Acceptée</option>
                <option value="rejetee"    {{ request('statut') == 'rejetee'    ? 'selected' : '' }}>Rejetée</option>
            </select>
        </div>

        <!-- Service -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Service</label>
            <select name="service_id" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Tous les services</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" {{ request('service_id') == $service->id ? 'selected' : '' }}>{{ $service->nom }}</option>
                @endforeach
            </select>
        </div>

        <!-- Année -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Année</label>
            <select name="annee" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Toutes les années</option>
                @foreach($annees as $annee)
                    <option value="{{ $annee }}" {{ request('annee') == $annee ? 'selected' : '' }}>{{ $annee }}</option>
                @endforeach
            </select>
        </div>

        <!-- Boutons -->
        <div class="flex gap-2">
            <button type="submit" class="bg-indigo-600 text-white py-2 px-5 rounded-md text-sm font-semibold hover:bg-indigo-700 flex items-center gap-2">
                <i class="fas fa-filter"></i> Filtrer
            </button>
            <a href="{{ route('demandes.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50">
                <i class="fas fa-times mr-1"></i> Réinitialiser
            </a>
        </div>
    </form>
</div>

<!-- Tableau principal et Modals avec AlpineJS -->
<div x-data="{ 
    modalOpen: false, 
    demande: null,
    openModal(demandeData) {
        this.demande = demandeData;
        this.modalOpen = true;
    }
}">

    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm  font-semibold text-gray-500 uppercase">Date demande</th>
                    <th class="px-6 py-3 text-left text-sm  font-semibold text-gray-500 uppercase">Fonctionnaire</th>
                    <th class="px-6 py-3 text-left text-sm  font-semibold text-gray-500 uppercase">Service</th>
                    <th class="px-6 py-3 text-left text-sm  font-semibold text-gray-500 uppercase">Statut</th>
                    <th class="px-6 py-3 text-left text-sm  font-semibold text-gray-500 uppercase">Date décision</th>
                    <th class="px-6 py-3 text-left text-sm  font-semibold text-gray-500 uppercase">Motif</th>
                    <th class="px-6 py-3 text-right text-sm  font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($demandes as $demande)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm  font-bold text-gray-900">{{ $demande->date ? $demande->date->format('d/m/Y') : '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 font-medium">{{ $demande->utilisateur->nom ?? 'Inconnu' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">{{ $demande->service->nom ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($demande->statut === 'en_attente')
                            <span class="px-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">En attente</span>
                        @elseif($demande->statut === 'acceptee')
                            <span class="px-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">Acceptée</span>
                        @else
                            <span class="px-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">Rejetée</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm  font-bold text-gray-500">{{ $demande->date_decision ? $demande->date_decision->format('d/m/Y') : '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $demande->motif }}">{{ $demande->motif ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm  font-bold">
                        <!-- Convert collection to json for Alpine -->
                        @php
                            $demandeData = [
                                'id' => $demande->id,
                                'date' => $demande->date ? $demande->date->format('d/m/Y') : '-',
                                'statut' => $demande->statut,
                                'date_decision' => $demande->date_decision ? $demande->date_decision->format('d/m/Y') : '-',
                                'motif' => $demande->motif,
                                'fonctionnaire' => $demande->utilisateur->nom ?? 'Inconnu',
                                'lignes' => $demande->lignes->map(function($ligne) {
                                    return [
                                        'id' => $ligne->id,
                                        'article_nom' => $ligne->article->nom ?? 'Article supprimé',
                                        'categorie_nom' => $ligne->article->categorie->nom ?? 'N/A',
                                        'quantite' => $ligne->quantite_demandee,
                                        'disponible' => $ligne->article->quantite ?? 0,
                                        'observation' => $ligne->observation ?? ''
                                    ];
                                })->toArray()
                            ];
                        @endphp
                        @if($demande->statut === 'acceptee')
                        <a href="{{ route('demandes.pdf', $demande->id) }}" class="text-emerald-600 hover:text-emerald-900 border border-emerald-200 bg-emerald-50 px-3 py-1 rounded inline-flex items-center">
                            <i class="fas fa-print mr-1"></i> Imprimer
                        </a>
                        @endif

                        <button type="button" @click="openModal({{ json_encode($demandeData) }})" class="text-indigo-600 hover:text-indigo-900 border border-indigo-200 bg-indigo-50 px-3 py-1 rounded tooltip" title="Voir détails">
                            <i class="fas fa-eye"></i>
                        </button>

                        @if(auth()->id() === $demande->utilisateur_id && $demande->statut === 'en_attente')
                            <a href="{{ route('demandes.edit', $demande->id) }}" class="text-amber-600 hover:text-amber-900 border border-amber-200 bg-amber-50 px-3 py-1 rounded tooltip" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('demandes.destroy', $demande->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Supprimer définitivement cette demande ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-900 border border-rose-200 bg-rose-50 px-3 py-1 rounded tooltip" title="Supprimer">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 whitespace-nowrap text-sm  font-semibold text-gray-500 text-center">
                        <i class="fas fa-folder-open text-xl font-bold text-gray-300 mb-3 block"></i>
                        Aucune demande trouvée avec ces critères.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Détail -->
    <div x-show="modalOpen" class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div x-show="modalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="modalOpen = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="modalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                            <h3 class="text-xl leading-6 font-bold text-gray-900 mb-4 border-b pb-2" id="modal-title">
                                Détails de la demande #<span x-text="demande?.id"></span>
                            </h3>
                            
                            <!-- Infos demande -->
                            <div class="grid grid-cols-2 gap-4 mb-6 bg-gray-50 p-4 rounded-lg">
                                <div><span class="text-xs text-gray-500 font-bold uppercase block">Date Demande</span> <span class="font-medium text-sm" x-text="demande?.date"></span></div>
                                <div><span class="text-xs text-gray-500 font-bold uppercase block">Fonctionnaire</span> <span class="font-medium text-indigo-600 text-sm" x-text="demande?.fonctionnaire"></span></div>
                                <div><span class="text-xs text-gray-500 font-bold uppercase block">Statut</span> 
                                    <span class="font-bold text-sm" 
                                          :class="{'text-yellow-600': demande?.statut === 'en_attente', 'text-green-600': demande?.statut === 'acceptee', 'text-red-600': demande?.statut === 'rejetee'}" 
                                          x-text="demande?.statut"></span>
                                </div>
                                <div><span class="text-xs text-gray-500 font-bold uppercase block">Date Décision</span> <span class="font-medium text-sm" x-text="demande?.date_decision"></span></div>
                                <div class="col-span-2"><span class="text-xs text-gray-500 font-bold uppercase block">Motif</span> <span class="text-sm italic" x-text="demande?.motif || '-'"></span></div>
                            </div>

                            <!-- Table articles -->
                            <h4 class="font-bold text-gray-700 mb-2">Articles demandés</h4>
                            <div class="border rounded-lg overflow-hidden mb-4">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Catégorie</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Article</th>
                                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500">Quantité Demandée</th>
                                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500">Stock Actuel</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Observation</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        <template x-for="ligne in demande?.lignes" :key="ligne.id">
                                            <tr>
                                                <td class="px-4 py-2 text-sm text-gray-500 italic" x-text="ligne.categorie_nom"></td>
                                                <td class="px-4 py-2 text-sm text-gray-900" x-text="ligne.article_nom"></td>
                                                <td class="px-4 py-2 text-sm text-center font-bold text-indigo-600" x-text="ligne.quantite"></td>
                                                <td class="px-4 py-2 text-sm text-center" :class="(ligne.disponible < ligne.quantite) ? 'text-red-600 font-bold' : 'text-green-600'" x-text="ligne.disponible"></td>
                                                <td class="px-4 py-2">
                                                    <input type="text" :name="'observations[' + ligne.id + ']'" 
                                                           x-model="ligne.observation"
                                                           class="w-full text-xs rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1" 
                                                           placeholder="Observation...">
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Formulaire traitement -->
                            <template x-if="demande?.statut === 'en_attente'">
                                <form :action="'/demandes/' + demande?.id + '/traiter'" method="POST" class="mt-4 border-t pt-4">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Motif de la décision</label>
                                        <textarea name="motif" rows="2" class="w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md" placeholder="Obligatoire en cas de rejet, optionnel pour l'acceptation"></textarea>
                                    </div>
                                    <div class="flex justify-end gap-3 placeholder-div">
                                        <button type="submit" name="action" value="rejetee" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                            <i class="fas fa-times mr-2 mt-1"></i> Rejeter
                                        </button>
                                        <button type="submit" name="action" value="accepter" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                            <i class="fas fa-check mr-2 mt-1"></i> Valider
                                        </button>
                                    </div>
                                </form>
                            </template>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-200">
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="modalOpen = false">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
