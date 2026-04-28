<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi de votre Demande</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 30px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header-accepted { background: linear-gradient(135deg, #16a34a, #14532d); padding: 30px; text-align: center; }
        .header-rejected  { background: linear-gradient(135deg, #dc2626, #7f1d1d); padding: 30px; text-align: center; }
        .header-accepted h1, .header-rejected h1 { color: white; margin: 0; font-size: 22px; }
        .header-accepted p, .header-rejected p { color: rgba(255,255,255,0.85); margin: 8px 0 0; font-size: 14px; }
        .body { padding: 30px; }
        .info-box { background: #f8f9fa; border-left: 4px solid #6b7280; padding: 15px 20px; border-radius: 0 8px 8px 0; margin: 20px 0; }
        .info-box p { margin: 6px 0; font-size: 14px; color: #374151; }
        .info-box strong { color: #111827; }
        .badge-accepted { display:inline-block; background:#dcfce7; color:#166534; padding:4px 14px; border-radius:20px; font-size:13px; font-weight:bold; }
        .badge-rejected  { display:inline-block; background:#fee2e2; color:#991b1b; padding:4px 14px; border-radius:20px; font-size:13px; font-weight:bold; }
        .articles-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .articles-table th { background: #374151; color: white; padding: 10px 14px; text-align: left; font-size: 13px; }
        .articles-table td { padding: 10px 14px; border-bottom: 1px solid #e5e7eb; font-size: 13px; color: #374151; }
        .articles-table tr:last-child td { border-bottom: none; }
        .btn { display: inline-block; margin-top: 25px; background: #1d4ed8; color: white; text-decoration: none; padding: 12px 28px; border-radius: 8px; font-weight: bold; font-size: 15px; }
        .footer { background: #f9fafb; border-top: 1px solid #e5e7eb; padding: 16px 30px; text-align: center; color: #6b7280; font-size: 12px; }
    </style>
</head>
<body>
<div class="container">
    @if($demande->statut === 'acceptee')
    <div class="header-accepted">
        <h1>✅ Demande Acceptée</h1>
        <p>ENCGO — Système de Gestion de Stock</p>
    </div>
    @else
    <div class="header-rejected">
        <h1>❌ Demande Rejetée</h1>
        <p>ENCGO — Système de Gestion de Stock</p>
    </div>
    @endif

    <div class="body">
        <p style="color:#374151; font-size:15px;">
            Bonjour <strong>{{ $demande->utilisateur->nom ?? 'Fonctionnaire' }}</strong>,
        </p>
        <p style="color:#374151; font-size:15px;">
            @if($demande->statut === 'acceptee')
                Nous avons le plaisir de vous informer que votre demande a été <strong style="color:#16a34a;">acceptée</strong>. Les articles seront mis à votre disposition.
            @else
                Nous vous informons que votre demande a été <strong style="color:#dc2626;">rejetée</strong>. Veuillez consulter le motif ci-dessous.
            @endif
        </p>

        <div class="info-box">
            <p><strong>N° Demande :</strong> #{{ $demande->id }}</p>
            <p><strong>Service :</strong> {{ $demande->service->nom ?? 'N/A' }}</p>
            <p><strong>Date de soumission :</strong> {{ \Carbon\Carbon::parse($demande->date)->format('d/m/Y à H:i') }}</p>
            <p><strong>Date de décision :</strong> {{ \Carbon\Carbon::parse($demande->date_decision)->format('d/m/Y à H:i') }}</p>
            <p><strong>Statut :</strong>
                @if($demande->statut === 'acceptee')
                    <span class="badge-accepted">✅ Acceptée</span>
                @else
                    <span class="badge-rejected">❌ Rejetée</span>
                @endif
            </p>
            @if($demande->motif)
            <p><strong>Motif de la décision :</strong> {{ $demande->motif }}</p>
            @endif
        </div>

        <p style="font-weight:bold; color:#111827; font-size:14px;">Articles concernés :</p>
        <table class="articles-table">
            <thead>
                <tr>
                    <th>Article</th>
                    <th>Quantité demandée</th>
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
            <a href="{{ url('/fonctionnaire') }}" class="btn">🔗 Accéder à mes demandes</a>
        </div>
    </div>
    <div class="footer">
        © {{ date('Y') }} ENCGO Stock — Cet email est envoyé automatiquement, merci de ne pas y répondre.
    </div>
</div>
</body>
</html>
