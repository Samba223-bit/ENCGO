<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Demande de Stock</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 30px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #dc2626, #991b1b); padding: 30px; text-align: center; }
        .header h1 { color: white; margin: 0; font-size: 22px; }
        .header p { color: rgba(255,255,255,0.85); margin: 8px 0 0; font-size: 14px; }
        .body { padding: 30px; }
        .info-box { background: #f8f9fa; border-left: 4px solid #dc2626; padding: 15px 20px; border-radius: 0 8px 8px 0; margin: 20px 0; }
        .info-box p { margin: 6px 0; font-size: 14px; color: #374151; }
        .info-box strong { color: #111827; }
        .badge { display: inline-block; background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: bold; }
        .articles-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .articles-table th { background: #1d4ed8; color: white; padding: 10px 14px; text-align: left; font-size: 13px; }
        .articles-table td { padding: 10px 14px; border-bottom: 1px solid #e5e7eb; font-size: 13px; color: #374151; }
        .articles-table tr:last-child td { border-bottom: none; }
        .btn { display: inline-block; margin-top: 25px; background: #1d4ed8; color: white; text-decoration: none; padding: 12px 28px; border-radius: 8px; font-weight: bold; font-size: 15px; }
        .footer { background: #f9fafb; border-top: 1px solid #e5e7eb; padding: 16px 30px; text-align: center; color: #6b7280; font-size: 12px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>📋 Nouvelle Demande de Stock</h1>
        <p>ENCGO — Système de Gestion de Stock</p>
    </div>
    <div class="body">
        <p style="color:#374151; font-size:15px;">Bonjour,</p>
        <p style="color:#374151; font-size:15px;">
            Le fonctionnaire <strong>{{ $demande->utilisateur->nom ?? 'Inconnu' }}</strong>
            a soumis une nouvelle demande d'articles qui nécessite votre traitement.
        </p>

        <div class="info-box">
            <p><strong>N° Demande :</strong> #{{ $demande->id }}</p>
            <p><strong>Demandeur :</strong> {{ $demande->utilisateur->nom ?? 'Inconnu' }}</p>
            <p><strong>Email :</strong> {{ $demande->utilisateur->email ?? '-' }}</p>
            <p><strong>Service :</strong> {{ $demande->service->nom ?? 'N/A' }}</p>
            <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($demande->date)->format('d/m/Y à H:i') }}</p>
            <p><strong>Statut :</strong> <span class="badge">⏳ En attente</span></p>
            @if($demande->motif)
            <p><strong>Motif :</strong> {{ $demande->motif }}</p>
            @endif
        </div>

        <p style="font-weight:bold; color:#111827; font-size:14px;">Articles demandés :</p>
        <table class="articles-table">
            <thead>
                <tr>
                    <th>Article</th>
                    <th>Quantité</th>
                </tr>
            </thead>
            <tbody>
                @foreach($demande->lignes as $ligne)
                <tr>
                    <td>{{ $ligne->article->nom ?? 'Article supprimé' }}</td>
                    <td><strong>{{ $ligne->quantite_demandee }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="text-align:center;">
            <a href="{{ url('/responsable') }}" class="btn">🔗 Accéder à l'application</a>
        </div>
    </div>
    <div class="footer">
        © {{ date('Y') }} ENCGO Stock — Cet email est envoyé automatiquement, merci de ne pas y répondre.
    </div>
</div>
</body>
</html>
