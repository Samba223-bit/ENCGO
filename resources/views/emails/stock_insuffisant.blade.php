<x-mail::message>
# Bonjour {{ $demande->utilisateur->nom }},

Nous avons tenté de valider votre demande de stock **#{{ $demande->id }}**, mais certains articles présentent un stock insuffisant.

<x-mail::panel>
**Articles concernés :**
@foreach($articlesInsuffisants as $article)
- **{{ $article['nom'] }}** (Demandé : {{ $article['demande'] }}, Disponible : {{ $article['actuel'] }})
@endforeach
</x-mail::panel>

### Que faire ?
Vous pouvez soit :
- Attendre que le stock soit renouvelé.
- [Modifier votre demande]({{ route('demandes.edit', $demande->id) }}) pour ajuster les quantités ou supprimer les articles manquants.

<x-mail::button :url="route('demandes.mesdemandes')">
Voir mes demandes
</x-mail::button>

Merci,<br>
{{ config('app.name') }}
</x-mail::message>
