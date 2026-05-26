<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bulletin Semestre {{ $semestre }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h1, h2, h3 {
            text-align: center;
            color: #2C3E50;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid #333;
        }

        th {
            background-color: #f2f2f2;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        .footer {
            text-align: right;
            margin-top: 30px;
            font-size: 10px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Bulletin de notes - Semestre {{ $semestre }}</h2>
        <p>Année universitaire : {{ $anneeUniversitaire }}</p>
    </div>

    <div class="info">
        <strong>Nom :</strong> {{ $etudiant->user->nom }} {{ $etudiant->user->prenom }}<br>
        <strong>Code Massar :</strong> {{ $etudiant->codeMassar }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Module</th>
                <th>Élément</th>
                <th>Note</th>
                <th>Session</th>
            </tr>
        </thead>
        <tbody>
           
            @foreach($notes as $note)
                <tr>
                    <td>{{ $note->module->intitule ?? 'N/A' }}</td>
                    <td>{{ $note->elementModule->nom ?? 'N/A' }}</td>
                    <td>{{ $note->note }}</td>
                    <td>{{ ucfirst($note->session) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Prise le {{ now()->format('d/m/Y') }}
        <h3>Signature </h3>
<img src="{{ public_path('images/cache.png') }}" alt="" width="300">


    </div>
</body>
</html>
  