@extends('layouts.responsable')

@section('title', 'Modifier l\'utilisateur ' . $utilisateur->nom)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-black text-gray-800 uppercase tracking-tight">
            <i class="fas fa-user-edit text-indigo-600 mr-2"></i> Modifier l'utilisateur
        </h1>
        <a href="{{ route('utilisateurs.index') }}" class="text-sm font-bold text-gray-500 hover:text-gray-700">
            <i class="fas fa-arrow-left mr-1"></i> Retour
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form action="{{ route('utilisateurs.update', $utilisateur->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Nom Complet</label>
                    <input type="text" name="nom" value="{{ old('nom', $utilisateur->nom) }}" required
                        class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 transition-shadow">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $utilisateur->email) }}" required
                        class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 transition-shadow">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Rôle</label>
                    <select name="role" required class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="fonctionnaire" {{ $utilisateur->role === 'fonctionnaire' ? 'selected' : '' }}>Fonctionnaire</option>
                        <option value="responsable" {{ $utilisateur->role === 'responsable' ? 'selected' : '' }}>Responsable</option>
                        <option value="admin" {{ $utilisateur->role === 'admin' ? 'selected' : '' }}>Administrateur</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Service Affecté</label>
                    <select name="service_id" required class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ $utilisateur->service_id == $service->id ? 'selected' : '' }}>
                                {{ $service->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">
                        Nouveau Mot de Passe <span class="text-gray-400 font-normal lowercase">(Laisser vide pour ne pas modifier)</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password" 
                            class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 transition-shadow">
                        <i class="fas fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-6 flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3 px-10 rounded-xl shadow-lg shadow-indigo-100 transition-all transform hover:-translate-y-0.5">
                    Mettre à jour le compte
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
