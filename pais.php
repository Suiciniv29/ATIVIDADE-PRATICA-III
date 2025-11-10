<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Informações sobre Países</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 40px;
        }
        .card {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            width: 400px;
            margin: 0 auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        img {
            width: 250px;
            margin-top: 20px;
            border: 1px solid #ccc;
        }
        input[type="text"] {
            padding: 10px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="submit"] {
            padding: 10px 15px;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<h2>Buscar informações de um país</h2>

<form method="GET">
    <input type="text" name="pais" placeholder="Digite o nome do país" required>
    <input type="submit" value="Buscar">
</form>

<?php
if (isset($_GET['pais'])) {
    $pais = urlencode($_GET['pais']);
    $url = "https://restcountries.com/v3.1/name/{$pais}?fullText=true";

    $response = @file_get_contents($url);

    if ($response) {
        $data = json_decode($response, true);

        if (!empty($data)) {
            $paisInfo = $data[0];
            $nome = $paisInfo['name']['common'] ?? 'N/A';
            $capital = $paisInfo['capital'][0] ?? 'N/A';
            $regiao = $paisInfo['region'] ?? 'N/A';
            $populacao = number_format($paisInfo['population'], 0, ',', '.');
            $bandeira = $paisInfo['flags']['png'] ?? '';

            echo "<div class='card'>";
            echo "<h3>Informações sobre: {$nome}</h3>";
            echo "<p><strong>Capital:</strong> {$capital}</p>";
            echo "<p><strong>Região:</strong> {$regiao}</p>";
            echo "<p><strong>População:</strong> {$populacao} habitantes</p>";
            echo "<img src='{$bandeira}' alt='Bandeira de {$nome}'>";
            echo "</div>";
        } else {
            echo "<p>Nenhum país encontrado.</p>";
        }
    } else {
        echo "<p>Erro ao buscar dados. Verifique o nome e tente novamente.</p>";
    }
}
?>

</body>
</html>