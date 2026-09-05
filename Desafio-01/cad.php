<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Resultado</title>
</head>
<body>
    <header>
        <h1>Resultado Final</h1>
    </header>

    <main>
        <?php
        $numero = $_POST["numero"];
        echo "<p>O número informado é: ". ($numero) . "</p>";
        echo"<p>O seu antecessor é: " . ($numero -1) . "</p>";
        echo"<p>O seu sucessor é: " . ($numero +1) . "</p>";
         ?>
    </main>
</body>
</html>