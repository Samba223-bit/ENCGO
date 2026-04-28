<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Décharge Magasin - #{{ $demande->id }}</title>
    <style>
        @page {
            margin: 1cm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
        }
        .header {
            width: 100%;
            margin-bottom: 20px;
        }
        .header table {
            width: 100%;
            border: none;
        }
        .header td {
            vertical-align: middle;
            border: none;
        }
        .header-left {
            width: 35%;
            text-align: left;
            font-size: 9pt;
            font-weight: bold;
        }
        .header-center {
            width: 30%;
            text-align: center;
        }
        .header-right {
            width: 35%;
            text-align: right;
            font-size: 11pt;
            font-weight: bold;
            direction: rtl;
        }
        .logo {
            max-width: 80px;
        }
        
        .title-box {
            text-align: center;
            margin: 20px 0;
        }
        .title-box span {
            border: 2px solid #000;
            padding: 8px 30px;
            font-size: 16pt;
            font-weight: bold;
            border-radius: 10px;
            display: inline-block;
        }

        .infos {
            margin-bottom: 20px;
            margin-left: 40px;
        }
        .info-row {
            margin-bottom: 8px;
        }
        .info-label {
            font-style: italic;
            font-weight: bold;
            display: inline-block;
            width: 250px;
        }
        .dots {
            border-bottom: 1px dotted #000;
            display: inline-block;
            width: 300px;
        }

        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .content-table th, .content-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        .content-table th {
            text-align: center;
            font-style: italic;
            background-color: #f2f2f2;
        }
        .col-qte { width: 10%; text-align: center !important; }
        .col-obs { width: 30%; }
        
        .empty-row td {
            height: 25px;
        }

        .signature {
            margin-top: 50px;
            width: 100%;
        }
        .sig-left {
            width: 50%;
            text-align: left;
            font-style: italic;
        }
        .sig-right {
            width: 50%;
            text-align: right;
            font-style: italic;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8pt;
            border-top: 1px solid #999;
            padding-top: 5px;
        }
        .footer p {
            margin: 2px 0;
        }
    </style>
</head>
<body>

    <div class="header">
        <table>
            <tr>
                <td class="header-left">
                    Université Mohammed 1er<br>
                    Ecole Nationale de Commerce<br>
                    et de Gestion<br>
                    OUJDA
                </td>
                <td class="header-center">
                    <img src="{{ public_path('images/logo1.jpg') }}" class="logo">
                </td>
                <td class="header-right">
                    {!! $texts['univ'] !!}<br>
                    {!! $texts['school'] !!}<br>
                    {!! $texts['city'] !!}
                </td>
            </tr>
        </table>
    </div>

    <div class="title-box">
        <span>DECHARGE MAGASIN</span>
    </div>

    <div class="infos">
        <div class="info-row">
            <span class="info-label">Utilisateur :</span>
            <span class="dots">{!! $texts['nom'] !!}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Service / Equipe / Département :</span>
            <span class="dots">{!! $texts['service'] !!}</span>
        </div>
        <div class="info-row">
            <span class="info-label">N° Demande :</span>
            <span class="dots">{{ $demande->id }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Date de la demande :</span>
            <span class="dots">{{ \Carbon\Carbon::parse($demande->date)->format('d/m/Y') }}</span>
        </div>
    </div>

    <table class="content-table">
        <thead>
            <tr>
                <th style="width: 60%;">Désignation</th>
                <th class="col-qte">Qte</th>
                <th class="col-obs">Observation</th>
            </tr>
        </thead>
        <tbody>
            @foreach($demande->lignes as $ligne)
            <tr>
                <td>{{ $ligne->article->nom }}</td>
                <td class="col-qte">{{ $ligne->quantite_demandee }}</td>
                <td class="col-obs">{{ $ligne->observation }}</td>
            </tr>
            @endforeach
            
            {{-- Ajouter exactement 4 lignes vides après le dernier article --}}
            @for ($i = 0; $i < 4; $i++)
                <tr class="empty-row">
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endfor
        </tbody>
    </table>

    <table class="signature">
        <tr>
            <td class="sig-left">
                Date: Oujda le ..............................
            </td>
            <td class="sig-right">
                Nom et signature : ..............................
            </td>
        </tr>
    </table>

    <div class="footer">
        <p style="direction: rtl;">{!! $texts['footer'] !!}</p>
        <p>Ecole Nationale de Commerce et de Gestion d'Oujda - BP 658 Oujda 60000 -Tél: 0536506989 | Fax:0536506984</p>
        <p>E-mail: encgo@ump.ac.ma Site : http://encgo.ump.ac.ma/</p>
    </div>

</body>
</html>
