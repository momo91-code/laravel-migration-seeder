<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Tabellone Treni</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #111;
            color: #fff;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .board {
            width: 100%;
            max-width: 1100px;
            margin: auto;
            border-collapse: collapse;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr;
            padding: 12px;
            border-bottom: 1px solid #333;
            align-items: center;
        }

        .header {
            font-weight: bold;
            background: #222;
            color: #ffd700;
        }

        .train {
            background: #1a1a1a;
        }

        .train:nth-child(even) {
            background: #141414;
        }

        .status-ok {
            color: lightgreen;
        }

        .status-no {
            color: red;
        }
    </style>
</head>

<body>

    <h1>Tabellone Treni</h1>
    <div class="board">
        <div class="row header">
            <div>Codice</div>
            <div>Azienda</div>
            <div>Partenza</div>
            <div>Arrivo</div>
            <div>Orario</div>
            <div>Carrozze</div>
            <div>Stato</div>
        </div>

        @foreach ($trains as $train)
        <div class="row train">
            <div>{{ $train->codice_treno }}</div>
            <div>{{ $train->azienda }}</div>
            <div>{{ $train->stazione_partenza }}</div>
            <div>{{ $train->stazione_arrivo }}</div>
            <div>{{ $train->orario_partenza }}</div>
            <div>{{ $train->numero_carrozze }}</div>
            <div>
                @if($train->cancellato)
                <span class="status-no">Cancellato</span>
                @elseif(!$train->in_orario)
                <span class="status-no">In ritardo</span>
                @else
                <span class="status-ok">In orario</span>
                @endif
            </div>
        </div>
        @endforeach

    </div>

</body>

</html>