@extends('layouts.app')
@section('title', 'Mes Demandes')

@section('content')
<h2 class="text-3xl font-bold mb-8">Historique de mes demandes</h2>

<div class="bg-white rounded-3xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-5 text-left">Date</th>
                <th class="px-6 py-5 text-left">Service</th>
                <th class="px-6 py-5 text-left">Articles</th>
                <th class="px-6 py-5 text-center">Statut</th>
                <th class="px-6 py-5 text-left">Motif</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($demandes as $demande)
            <tr>
                <td class="px-6 py-5">{{ $demande->date->format('d/m/Y H:i') }}</td>
                <td class="px-6 py-5">{{ $demande->service }}</td>
                <td class="px-6 py-5">
                    @foreach($demande->lignes as $ligne)
                        • {{ $ligne->article->nom ?? '' }} ({{ $ligne->quantité_demandée }})<br>
                    @endforeach
                </td>
                <td class="px-6 py-5 text-center">
                    <span class="px-4 py-1 rounded-full text-sm
                        {{ $demande->statut === 'acceptée' ? 'bg-emerald-100 text-emerald-700' : 
                           ($demande->statut === 'rejetée' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                        {{ ucfirst($demande->statut) }}
                    </span>
                </td>
                <td class="px-6 py-5 text-gray-600">{{ $demande->motif }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-16 text-center text-gray-500">Vous n'avez pas encore fait de demande</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection