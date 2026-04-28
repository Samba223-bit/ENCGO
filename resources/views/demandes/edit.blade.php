@extends('layouts.' . (auth()->user()->role === 'admin' ? 'responsable' : auth()->user()->role))

@section('title', 'Modifier la demande #' . $demande->id)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-black text-gray-800 uppercase tracking-tight">
            <i class="fas fa-edit text-indigo-600 mr-2"></i> Modifier la demande #{{ $demande->id }}
        </h1>
        <a href="{{ url()->previous() }}" class="text-sm font-bold text-gray-500 hover:text-gray-700">
            <i class="fas fa-arrow-left mr-1"></i> Retour
        </a>
    </div>

    <form action="{{ route('demandes.update', $demande->id) }}" method="POST" class="space-y-6" x-data="editDemandeForm()">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 uppercase mb-2">Motif / Commentaire</label>
                <textarea name="motif" rows="3" class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 transition-shadow">{{ old('motif', $demande->motif) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 uppercase mb-4">Articles demandés</label>
                
                <div class="space-y-4">
                    <template x-for="(line, index) in lines" :key="index">
                        <div class="article-row flex items-center gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <!-- Catégorie -->
                            <div class="w-1/3">
                                <select x-model="line.categorie_id" @change="line.article_id = ''" required class="w-full rounded-lg border-gray-200 focus:ring-indigo-500 text-sm">
                                    <option value="">Catégorie...</option>
                                    <template x-for="cat in allCategories" :key="cat.id">
                                        <option :value="cat.id" x-text="cat.nom" :selected="line.categorie_id == cat.id"></option>
                                    </template>
                                </select>
                            </div>

                            <!-- Article -->
                            <div class="flex-grow">
                                <select :name="'articles[' + index + ']'" x-model="line.article_id" required :disabled="!line.categorie_id" class="w-full rounded-lg border-gray-200 focus:ring-indigo-500 text-sm disabled:bg-gray-100">
                                    <option value="">Article...</option>
                                    <template x-for="art in availableArticles(line)" :key="art.id">
                                        <option :value="art.id" x-text="art.nom" :selected="line.article_id == art.id"></option>
                                    </template>
                                </select>
                            </div>

                            <!-- Quantité -->
                            <div class="w-24">
                                <input type="number" :name="'quantites[' + index + ']'" x-model.number="line.quantite" min="1" required class="w-full rounded-lg border-gray-200 focus:ring-indigo-500 text-center text-sm font-bold">
                            </div>

                            <!-- Action -->
                            <button type="button" @click="removeLine(index)" x-show="lines.length > 1" class="text-red-500 hover:text-red-700 px-2">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </template>
                </div>

                <div class="mt-4">
                    <button type="button" @click="addLine()" class="inline-flex items-center text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors">
                        <i class="fas fa-plus-circle mr-1"></i> Ajouter un article
                    </button>
                </div>
            </div>
            <p x-show="errorMessage" x-text="errorMessage" class="text-red-600 font-semibold mt-3 text-sm"></p>
        </div>

        <div class="flex justify-end gap-3">
            <button type="submit" @click.prevent="submitForm($event)" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3 px-8 rounded-xl shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5">
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('editDemandeForm', () => ({
            allArticles: @json($articles),
            allCategories: @json($categories),
            lines: @json($demande->lignes->map(function($l) {
                return [
                    'id' => $l->id,
                    'categorie_id' => $l->article->categorie_id,
                    'article_id' => $l->article_id,
                    'quantite' => $l->quantite_demandee
                ];
            })),
            errorMessage: '',

            addLine() {
                this.lines.push({ categorie_id: '', article_id: '', quantite: 1 });
            },

            removeLine(index) {
                if (this.lines.length > 1) {
                    this.lines.splice(index, 1);
                }
            },

            availableArticles(currentLine) {
                return this.allArticles.filter(art => {
                    if (art.categorie_id != currentLine.categorie_id) return false;
                    if (art.id == currentLine.article_id) return true;
                    return !this.lines.some(l => l.article_id == art.id);
                });
            },

            submitForm(e) {
                this.errorMessage = '';
                for (let l of this.lines) {
                    if (!l.categorie_id || !l.article_id) {
                        this.errorMessage = "Tous les champs sont obligatoires.";
                        return;
                    }
                }
                e.target.closest('form').submit();
            }
        }));
    });
</script>
@endsection
