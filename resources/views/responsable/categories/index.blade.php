@extends('layouts.responsable')
@section('title', 'Gestion des Catégories')

@section('content')
<div class="flex flex-col md:flex-row gap-8">
    <!-- Formulaire d'ajout -->
    <div class="w-full md:w-1/3">
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Ajouter une catégorie</h3>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="nom" class="block text-xl font-bold text-gray-700 mb-1">Nom de la catégorie</label>
                    <input type="text" name="nom" id="nom" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 border border-transparent rounded-md shadow-sm text-lg font-semibold hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <i class="fas fa-plus mr-2"></i> Ajouter
                </button>
            </form>
        </div>
    </div>

    <!-- Liste des catégories -->
    <div class="w-full md:w-2/3">
        <div class="overflow-x-auto rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-lg font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-lg font-semibold text-gray-500 uppercase tracking-wider">Nom de la catégorie</th>
                        <th class="px-6 py-3 text-right text-lg font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($categories as $categorie)
                    <tr x-data="{ editing: false, nom: '{{ addslashes($categorie->nom) }}' }">
                        <td class="px-6 py-4 whitespace-nowrap text-lg text-gray-500">{{ $categorie->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-lg text-gray-900 font-medium">
                            <span x-show="!editing">{{ $categorie->nom }}</span>
                            <form x-show="editing" action="{{ route('categories.update', $categorie->id) }}" method="POST" class="flex gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="nom" x-model="nom" class="rounded border-gray-300 text-lg px-2 py-1 w-full focus:ring-indigo-500 focus:border-indigo-500">
                                <button type="submit" class="text-green-600 hover:text-green-800"><i class="fas fa-check"></i></button>
                                <button type="button" @click="editing = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
                            </form>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button x-show="!editing" @click="editing = true" class="text-indigo-600 hover:text-indigo-900 mr-3" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </button> <span class="p-4"> | </span>
                            <form action="{{ route('categories.destroy', $categorie->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                @csrf
                                @method('DELETE') 
                                <button type="submit" class="text-red-600 hover:text-red-900" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Aucune catégorie trouvée.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
