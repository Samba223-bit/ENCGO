@extends('layouts.responsable')

@section('title', 'Demandes de Mot de Passe')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-black text-gray-800 uppercase tracking-tight">
            <i class="fas fa-key text-indigo-600 mr-2"></i> Demandes de réinitialisation
        </h1>
        <span class="bg-indigo-100 text-indigo-800 text-xs font-black px-3 py-1 rounded-full uppercase tracking-widest">
            {{ $requests->count() }} Demandes en attente
        </span>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-3"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-3"></i>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Date</th>
                    <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Email Utilisateur</th>
                    <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Statut</th>
                    <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($requests as $req)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-6 py-4">
                        <span class="text-sm font-bold text-gray-800">
                            {{ $req->created_at->format('d/m/Y') }}
                        </span>
                        <span class="block text-xs text-gray-400 font-medium">
                            {{ $req->created_at->format('H:i') }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 mr-3">
                                <i class="fas fa-envelope text-xs"></i>
                            </div>
                            <span class="text-sm font-black text-gray-700">{{ $req->email }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-black uppercase tracking-widest rounded-full">
                            En attente
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right flex items-center justify-end gap-2 text-right">
                        <form action="{{ route('admin.password.reset', $req->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                onclick="return confirm('Voulez-vous vraiment réinitialiser le mot de passe de cet utilisateur ? Un nouvel identifiant lui sera envoyé par email.')"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-black py-2 px-3 rounded-lg shadow-lg shadow-indigo-100 transition-all flex items-center inline-flex">
                                <i class="fas fa-sync-alt mr-2"></i> Réinitialiser & Envoyer
                            </button>
                        </form>

                        <form action="{{ route('admin.password.destroy', $req->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                onclick="return confirm('Supprimer cette demande de réinitialisation ?')"
                                class="bg-rose-50 hover:bg-rose-100 text-rose-600 text-[10px] font-black py-2 px-3 rounded-lg transition-all flex items-center inline-flex border border-rose-100">
                                <i class="fas fa-trash-alt mr-2"></i> Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-check-double text-4xl text-gray-100 mb-4"></i>
                            <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">Aucune demande en attente</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
