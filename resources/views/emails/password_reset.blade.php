<x-mail::message>
# Bonjour {{ $user->nom }},

Suite à votre demande, votre mot de passe a été réinitialisé par un administrateur.

Voici vos nouveaux identifiants :
**Email :** {{ $user->email }}
**Nouveau mot de passe :** `{{ $newPassword }}`

<x-mail::button :url="route('login')">
Se connecter
</x-mail::button>

Pour des raisons de sécurité, nous vous recommandons de modifier ce mot de passe dès votre première connexion via votre profil.

Merci,<br>
{{ config('app.name') }}
</x-mail::message>
