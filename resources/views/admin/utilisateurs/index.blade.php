@extends('layouts.responsable') {{-- Admin uses responsable layout --}}

@section('title', 'Gestion des Utilisateurs')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-gray-800 uppercase tracking-tight">
                <i class="fas fa-users text-indigo-600 mr-2"></i> Gestion des Utilisateurs
            </h1>
            <p class="text-sm text-gray-500 mt-1">Gérez les comptes, rôles et services des employés.</p>
        </div>
        <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-2.5 px-6 rounded-xl shadow-lg shadow-indigo-100 transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Nouveau Compte
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-lg flex items-center gap-3">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-6 py-4 text-xs font-black text-gray-500 uppercase tracking-wider">Utilisateur</th>
                    <th class="px-6 py-4 text-xs font-black text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-xs font-black text-gray-500 uppercase tracking-wider">Rôle</th>
                    <th class="px-6 py-4 text-xs font-black text-gray-500 uppercase tracking-wider">Service</th>
                    <th class="px-6 py-4 text-xs font-black text-gray-500 uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($utilisateurs as $user)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-indigo-100 px-2  text-indigo-600 flex items-center justify-center font-bold">
                                {{ substr($user->nom, 0, 1) }}
                            </div>
                            <span class="font-bold text-gray-900">{{ $user->nom }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        @php
                            $roleColors = [
                                'admin' => 'bg-red-100 text-red-700',
                                'responsable' => 'bg-indigo-100 text-indigo-700',
                                'fonctionnaire' => 'bg-green-100 text-green-700',
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $roleColors[$user->role] ?? 'bg-gray-100' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-700">
                        {{ $user->service->nom ?? 'Aucun' }}
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('utilisateurs.edit', $user->id) }}" class="text-indigo-600 hover:text-indigo-900 p-2 rounded-lg hover:bg-indigo-50 transition-colors">
                            <i class="fas fa-edit"></i>
                        </a>
                        @if(auth()->id() !== $user->id)
                        <form action="{{ route('utilisateurs.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50 transition-colors">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
