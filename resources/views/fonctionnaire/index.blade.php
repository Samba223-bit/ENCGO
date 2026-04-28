@extends('layouts.fonctionnaire')
@section('title', 'Tableau de bord')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
    <!-- Statistique: Total Articles -->
    <div class="bg-blue-600 rounded-xl shadow-lg p-6 text-white flex items-center justify-between transition-transform transform hover:scale-105">
        <div>
            <p class="text-indigo-100 text-lg mb-1 font-medium">Total Articles Stockés</p>
            <h3 class="text-5xl font-extrabold">{{ $stats['total_articles'] }}</h3>
        </div>
        <div class="bg-white bg-opacity-20 p-5 rounded-full">
            <i class="fas fa-boxes text-4xl"></i>
        </div>
    </div>

    <!-- Statistique: Mes Demandes -->
    <div class="bg-blue-600 rounded-xl shadow-lg p-6 text-white flex items-center justify-between transition-transform transform hover:scale-105">
        <div>
            <p class="text-blue-100 text-lg mb-1 font-medium">Mes Demandes Effectuées</p>
            <h3 class="text-5xl font-extrabold">{{ $stats['mes_demandes'] }}</h3>
        </div>
        <div class="bg-white bg-opacity-20 p-5 rounded-full">
            <i class="fas fa-clipboard-check text-4xl"></i>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8 text-center max-w-2xl mx-auto">
    <div >
        <a href="{{ route('demandes.create') }}" class="inline-block bg-indigo-100 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-xl shadow-md transition duration-300"><i class="fas fa-plus text-3xl text-white"></i></a>
    </div>
    <h3 class="text-2xl font-bold text-gray-800 mb-4">Besoin de matériel ?</h3>
    <p class="text-gray-600 mb-8 text-lg">Créez facilement une nouvelle demande de fournitures ou d'équipements pour votre service.</p>
    <a href="{{ route('demandes.create') }}" class="inline-block bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 px-8 rounded-lg shadow-md transition duration-300">
        <i class="fas fa-paper-plane mr-2"></i> Nouvelle Demande
    </a>
</div>
@endsection
