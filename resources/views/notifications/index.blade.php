@extends('layouts.' . (auth()->user()->role === 'admin' ? 'responsable' : auth()->user()->role))

@section('title', 'Toutes les notifications')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-black text-gray-800 uppercase tracking-tight">
            <i class="fas fa-bell text-indigo-600 mr-2"></i> Toutes les notifications
        </h1>
        <div class="text-sm text-gray-500">
            {{ $notifications->total() }} notifications au total
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="max-h-[calc(100vh-320px)] overflow-y-auto custom-scrollbar">
            @forelse($notifications as $notif)
                <div x-data="{ showDelete: false, deleted: false }" 
                     x-show="!deleted"
                     @dblclick="showDelete = !showDelete" 
                     class="p-6 border-b border-gray-50 last:border-0 hover:bg-gray-50 transition-colors relative group {{ $notif->read_at ? 'opacity-75' : 'bg-blue-50/30' }}">
                    
                    <div class="flex items-start gap-4">
                        <div class="mt-1">
                            @if(($notif->data['type'] ?? '') === 'creation')
                                <div class="h-10 w-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                    <i class="fas fa-plus"></i>
                                </div>
                            @elseif(($notif->data['type'] ?? '') === 'validation')
                                <div class="h-10 w-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                                    <i class="fas fa-check"></i>
                                </div>
                            @else
                                <div class="h-10 w-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                                    <i class="fas fa-times"></i>
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex-grow">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-gray-900 font-bold leading-snug">
                                        {{ $notif->data['message'] ?? 'Notification système' }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        <i class="far fa-clock mr-1"></i> {{ $notif->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                @if(!$notif->read_at)
                                    <span class="px-2 py-1 bg-blue-600 text-white text-[10px] font-black rounded uppercase">Nouveau</span>
                                @endif
                            </div>
                            
                            <div class="mt-4 flex items-center gap-4">
                                <a href="{{ $notif->data['url'] ?? '#' }}" class="inline-flex items-center text-sm font-bold text-indigo-600 hover:text-indigo-800 group">
                                    Voir la demande
                                    <i class="fas fa-arrow-right ml-1 text-xs transition-transform group-hover:translate-x-1"></i>
                                </a>

                                <!-- Delete button revealed on dblclick -->
                                <button x-show="showDelete" 
                                        @click="if(confirm('Supprimer cette notification ?')) {
                                            fetch('{{ route('notifications.destroy', $notif->id) }}', {
                                                method: 'DELETE',
                                                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                                            }).then(() => deleted = true)
                                        }"
                                        class="bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white px-3 py-1 rounded-lg text-xs font-black transition-all flex items-center gap-2 border border-rose-100">
                                    <i class="fas fa-trash-alt"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-gray-400">
                    <i class="fas fa-bell-slash text-4xl mb-4 opacity-20"></i>
                    <p class="text-lg font-medium">Vous n'avez aucune notification.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-8">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
