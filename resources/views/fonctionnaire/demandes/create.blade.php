@extends('layouts.fonctionnaire')
@section('title', 'Saisir une Nouvelle Demande')

@section('content')
<div class="bg-white rounded-xl shadow-md border border-gray-100 p-8 max-w-5xl mx-auto" x-data="demandeForm()">
    
    <div class="mb-8 border-b pb-4">
        <h2 class="text-2xl font-bold text-gray-800"><i class="fas fa-file-invoice mr-3 text-blue-600"></i>Formulaire de Demande</h2>
        <p class="text-gray-500 mt-2">Veuillez sélectionner votre service et les articles dont vous avez besoin.</p>
    </div>

    <form action="{{ route('demandes.store') }}" method="POST" id="formDemande" @submit.prevent="submitForm">
        @csrf
        
        <!-- Informations Générales -->
        <div class="mb-8">
            <div class="md:col-span-2">
                <label for="motif" class="block text-sm font-semibold text-gray-700 mb-2">Motif de la demande *</label>
                <textarea name="motif" id="motif" rows="3" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Ex: Fournitures pour le nouveau semestre..."></textarea>
            </div>
        </div>

        <!-- Section Articles Dynamique via Alpine -->
        <div class="mb-8 p-6 bg-blue-50 rounded-xl border border-blue-100">
            <div class="flex justify-between items-center mb-4 border-b border-blue-200 pb-4">
                <h3 class="text-xl font-bold text-blue-900"><i class="fas fa-box-open mr-2"></i>Articles demandés</h3>
                <button type="button" @click="addLine()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm transition">
                    <i class="fas fa-plus mr-2"></i> Ajouter Article
                </button>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 font-semibold text-gray-700 w-1/3">Catégorie</th>
                            <th class="px-4 py-3 font-semibold text-gray-700 w-1/3">Article</th>
                            <th class="px-4 py-3 font-semibold text-gray-700 w-1/4">Quantité</th>
                            <th class="px-4 py-3 font-semibold text-gray-700 w-1/12 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="(line, index) in lines" :key="index">
                            <tr>
                                <td class="px-4 py-3">
                                    <select x-model="line.categorie_id" @change="line.article_id = ''" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Sélectionnez une catégorie...</option>
                                        <template x-for="cat in allCategories" :key="cat.id">
                                            <option :value="cat.id" x-text="cat.nom"></option>
                                        </template>
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <select :name="'articles[' + index + ']'" x-model="line.article_id" required :disabled="!line.categorie_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-50 disabled:text-gray-400">
                                        <option value="">Sélectionnez un article...</option>
                                        <template x-for="article in availableArticles(line)" :key="article.id">
                                            <option :value="article.id" x-text="article.nom + (userRole !== 'fonctionnaire' ? ' (En stock: ' + article.quantite + ')' : '')"></option>
                                        </template>
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" :name="'quantites[' + index + ']'" x-model.number="line.quantite" min="1" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 placeholder-gray-400" placeholder="Qte">
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" @click="removeLine(index)" x-show="lines.length > 1" class="text-red-500 hover:text-red-700 p-2 bg-red-50 rounded-md transition" title="Supprimer la ligne">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <p x-show="errorMessage" x-text="errorMessage" class="text-red-600 font-semibold mt-3 text-sm"></p>
        </div>

        <div class="flex justify-end pt-4 border-t border-gray-200">
            <a href="{{ route('demandes.mesdemandes') }}" class="px-6 py-3 border border-gray-300 text-gray-700 font-bold rounded-lg mr-4 hover:bg-gray-50 transition">Annuler</a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg shadow-md transition text-lg">
                <i class="fas fa-check-circle mr-2"></i> Valider la Demande
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        let urlParams = new URLSearchParams(window.location.search);
        let initialArticleId = urlParams.get('article_id') ? parseInt(urlParams.get('article_id')) : '';
        
        Alpine.data('demandeForm', () => ({
            allArticles: @json($articles),
            allCategories: @json($categories),
            userRole: '{{ auth()->user()->role ?? 'fonctionnaire' }}',
            lines: [],
            errorMessage: '',

            init() {
                let initialCatId = '';
                if (initialArticleId) {
                    let art = this.allArticles.find(a => a.id == initialArticleId);
                    if (art) initialCatId = art.categorie_id;
                }
                this.lines = [{ categorie_id: initialCatId, article_id: initialArticleId, quantite: 1 }];
            },
            
            addLine() {
                // S'il n'y a plus d'articles à choisir, on bloque
                if (this.lines.length >= this.allArticles.length) {
                    this.errorMessage = "Vous avez sélectionné tous les articles disponibles.";
                    return;
                }
                this.lines.push({ categorie_id: '', article_id: '', quantite: 1 });
            },
            
            removeLine(index) {
                if (this.lines.length > 1) {
                    this.lines.splice(index, 1);
                    this.errorMessage = '';
                }
            },
            
            availableArticles(currentLine) {
                return this.allArticles.filter(article => {
                    // Filtrer par catégorie d'abord
                    if (article.categorie_id != currentLine.categorie_id) return false;

                    if (article.id == currentLine.article_id) return true;
                    // Vérifier si l'article est choisi ailleurs
                    let isChosen = this.lines.some(l => l.article_id == article.id);
                    return !isChosen;
                });
            },
            
            submitForm(e) {
                // Validation simple avant d'envoyer
                this.errorMessage = '';
                if(this.lines.length === 0) {
                    this.errorMessage = "Veuillez ajouter au moins un article.";
                    return;
                }
                
                for(let ligne of this.lines) {
                    if(!ligne.categorie_id) {
                        this.errorMessage = "Veuillez sélectionner une catégorie pour chaque ligne.";
                        return;
                    }
                    if(!ligne.article_id || ligne.article_id === '') {
                        this.errorMessage = "Veuillez sélectionner un article pour chaque ligne.";
                        return;
                    }
                    if(ligne.quantite < 1) {
                        this.errorMessage = "La quantité doit être supérieure à zéro.";
                        return;
                    }
                }
                
                // Soumettre le vrai form 
                e.target.submit();
            }
        }));
    });
</script>
@endsection
