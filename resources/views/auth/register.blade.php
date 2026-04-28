<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Messages d'erreur globaux --}}
        @if (session('error'))
            <div class="mb-4 text-sm text-red-600">
                {{ session('error') }}
            </div>
        @endif

        <!-- Nom -->
        <div>
            <x-input-label for="nom" :value="__('Nom complet')" />
            <x-text-input id="nom" class="block mt-1 w-full" type="text" name="nom"
                :value="old('nom')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('nom')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Rôle -->
        <div class="mt-4">
            <x-input-label for="role" :value="__('Rôle')" />
            <select id="role" name="role" required onchange="toggleServiceSelect()"
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="">-- Choisir un rôle --</option>
                <option value="fonctionnaire" {{ old('role') == 'fonctionnaire' ? 'selected' : '' }}>Fonctionnaire</option>
                <option value="responsable" {{ old('role') == 'responsable' ? 'selected' : '' }}>Responsable</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Service -->
        <div class="mt-4" id="service_container">
            <x-input-label for="service_id" :value="__('Service')" />
            <select id="service_id" name="service_id"
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="">-- Choisir un service --</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>{{ $service->nom }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('service_id')" class="mt-2" />
        </div>

        <!-- Mot de passe -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Mot de passe')" />
            <x-text-input id="password" class="block mt-1 w-full"
                type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirmation mot de passe -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-8 pt-4 border-t border-gray-100">
            <a href="{{ route('utilisateurs.index') }}">
                <x-secondary-button type="button">
                    <i class="fas fa-arrow-left mr-2"></i> {{ __('Retour à la liste') }}
                </x-secondary-button>
            </a>

            <div class="flex items-center">
                <x-primary-button class="ms-4">
                    <i class="fas fa-user-plus mr-2"></i> {{ __('Créer le Compte') }}
                </x-primary-button>
            </div>
        </div>
    </form>
    
    <script>
        function toggleServiceSelect() {
            const roleSelect = document.getElementById('role');
            const serviceContainer = document.getElementById('service_container');
            if(roleSelect.value === 'admin') {
                serviceContainer.style.display = 'none';
                document.getElementById('service_id').value = '';
            } else {
                serviceContainer.style.display = 'block';
            }
        }
        toggleServiceSelect(); // On load
    </script>
</x-guest-layout>
