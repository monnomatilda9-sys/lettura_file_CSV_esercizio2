<?php
// 1. Apertura del file CSV in modalità sola lettura ('r')
$file = fopen('pokemon.csv', 'r');

// Controllo di sicurezza per verificare che il file esista e sia stato aperto
if ($file !== false) {
    
    // Leggo la prima riga (intestazione) per saltarla, passando il separatore ';'
    $intestazioni = fgetcsv($file, 0, ';');
    
    $data = [];

    // 2. Ciclo di lettura riga per riga fino alla fine del file
    while (($row = fgetcsv($file, 0, ';')) !== false) {
        
        // Controllo che la riga non sia vuota e abbia tutte e 13 le colonne
        if (count($row) >= 13) {
            
            // Inserisco i dati nell'array associativo convertendo ogni campo nel tipo opportuno
            $data[] = [
                '#'          => (int) $row[0],            // Intero (o intval($row[0]))
                'Name'       => (string) $row[1],         // Stringa
                'Type 1'     => (string) $row[2],         // Stringa
                'Type 2'     => (string) $row[3],         // Stringa (può essere vuota)
                'Total'      => (int) $row[4],            // Intero
                'HP'         => (int) $row[5],            // Intero
                'Attack'     => (int) $row[6],            // Intero
                'Defense'    => (int) $row[7],            // Intero
                'Sp. Atk'    => (int) $row[8],            // Intero
                'Sp. Def'    => (int) $row[9],            // Intero
                'Speed'      => (int) $row[10],           // Intero
                'Generation' => (int) $row[11],           // Intero
                // Conversione in booleano tramite filter_var (converte "True"/"False" in true/false reali)
                'Legendary'  => filter_var($row[12], FILTER_VALIDATE_BOOLEAN)
            ];
        }
    }

    // 3. Chiusura del file per liberare risorse
    fclose($file);
} else {
    die("Errore: impossibile aprire il file pokemon.csv");
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elenco Pokémon - Lettura CSV</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f9;
        }
        h1 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: center;
        }
        th {
            background-color: #2c3e50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>

    <h1>Database Pokémon</h1>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Type 1</th>
                <th>Type 2</th>
                <th>Total</th>
                <th>HP</th>
                <th>Attack</th>
                <th>Defense</th>
                <th>Sp. Atk</th>
                <th>Sp. Def</th>
                <th>Speed</th>
                <th>Generation</th>
                <th>Legendary</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $pokemon): ?>
                <tr>
                    <td><?= $pokemon['#'] ?></td>
                    <!-- htmlspecialchars evita problemi con caratteri speciali nei nomi -->
                    <td><?= htmlspecialchars($pokemon['Name']) ?></td>
                    <td><?= htmlspecialchars($pokemon['Type 1']) ?></td>
                    <!-- Se Type 2 è vuoto stampo un trattino per pulizia visiva -->
                    <td><?= $pokemon['Type 2'] !== '' ? htmlspecialchars($pokemon['Type 2']) : '-' ?></td>
                    <td><strong><?= $pokemon['Total'] ?></strong></td>
                    <td><?= $pokemon['HP'] ?></td>
                    <td><?= $pokemon['Attack'] ?></td>
                    <td><?= $pokemon['Defense'] ?></td>
                    <td><?= $pokemon['Sp. Atk'] ?></td>
                    <td><?= $pokemon['Sp. Def'] ?></td>
                    <td><?= $pokemon['Speed'] ?></td>
                    <td><?= $pokemon['Generation'] ?></td>
                    <!-- Essendo un booleano reale, uso l'operatore ternario per stamparlo in modo leggibile -->
                    <td><?= $pokemon['Legendary'] ? 'Sì' : 'No' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>