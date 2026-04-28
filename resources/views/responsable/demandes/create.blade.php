@extends('layouts.responsable')
@section('title', 'Saisir une Nouvelle Demande')

@section('content')
<div class="bg-white rounded-xl shadow-md border border-gray-100 p-8 max-w-5xl mx-auto" x-data="demandeForm()">
    
    <div class="mb-8 border-b pb-4">
        <h2 class="text-2xl font-bold text-gray-800"><i class="fas fa-file-invoice mr-3 text-indigo-600"></i>Formulaire de Demande</h2>
        <p class="text-gray-500 mt-2">Sélectionnez les articles dont vous avez besoin. Votre service sera automatiquement associé.</p>
    </div>

    <form action="{{ route('demandes.store.responsable') }}" method="POST" id="formDemande" @submit.prevent="submitForm">
        @csrf
        
        <!-- Motif -->
        <div class="mb-8">
            <label for="motif" class="block text-sm font-semibold text-gray-700 mb-2">Motif de la demande *</label>
            <textarea name="motif" id="motif" rows="3" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Ex: Fournitures pour le département..."></textarea>
        </div>

        <!-- Section Articles -->
        <div class="mb-8 p-6 bg-indigo-50 rounded-xl border border-indigo-100">
            <div class="flex justify-between items-center mb-4 border-b border-indigo-200 pb-4">
                <h3 class="text-xl font-bold text-indigo-900"><i class="fas fa-box-open mr-2"></i>Articles demandés</h3>
                <button type="button" @click="addLine()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm transition">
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
                                    <select x-model="line.categorie_id" @change="line.article_id = ''" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Sélectionnez une catégorie...</option>
                                        <template x-for="cat in allCategories" :key="cat.id">
                                            <option :value="cat.id" x-text="cat.nom"></option>
                                        </template>
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <select :name="'articles[' + index + ']'" x-model="line.article_id" required :disabled="!line.categorie_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:bg-gray-50 disabled:text-gray-400">
                                        <option value="">Sélectionnez un article...</option>
                                        <template x-for="article in availableArticles(line)" :key="article.id">
                                            <option :value="article.id" x-text="article.nom + ' (En stock: ' + article.quantite + ')'"></option>
                                        </template>
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" :name="'quantites[' + index + ']'" x-model.number="line.quantite" min="1" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Qté">
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" @click="removeLine(index)" x-show="lines.length > 1" class="text-red-500 hover:text-red-700 p-2 bg-red-50 rounded-md transition">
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
            <a href="{{ route('demandes.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 font-bold rounded-lg mr-4 hover:bg-gray-50 transition">Annuler</a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg shadow-md transition text-lg">
                <i class="fas fa-check-circle mr-2"></i> Valider la Demande
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('demandeForm', () => ({
            allArticles: @json($articles),
            allCategories: @json($categories),
            lines: [{ categorie_id: '', article_id: '', quantite: 1 }],
            errorMessage: '',
            
            addLine() {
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
                    if (article.categorie_id != currentLine.categorie_id) return false;
                    if (article.id == currentLine.article_id) return true;
                    return !this.lines.some(l => l.article_id == article.id);
                });
            },
            
            submitForm(e) {
                this.errorMessage = '';
                if (this.lines.length === 0) {
                    this.errorMessage = "Veuillez ajouter au moins un article.";
                    return;
                }
                for (let ligne of this.lines) {
                    if (!ligne.categorie_id) {
                        this.errorMessage = "Veuillez sélectionner une catégorie pour chaque ligne.";
                        return;
                    }
                    if (!ligne.article_id) {
                        this.errorMessage = "Veuillez sélectionner un article pour chaque ligne.";
                        return;
                    }
                    if (ligne.quantite < 1) {
                        this.errorMessage = "La quantité doit être supérieure à zéro.";
                        return;
                    }
                }
                e.target.submit();
            }
        }));
    });
</script>
@endsection
