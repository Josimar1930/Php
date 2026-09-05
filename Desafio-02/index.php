<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <title>Desafio 02</title>

</head>

<body>

    <header>

        <h1>Trabalhando com números Aleatórios</h1>

    </header>

    <section>

        <form method="post" action="index.php">

            <?php

                $numero = rand(1, 100);

            ?>

            <label for="numero">Número sorteado:</label>

            <input type="number" name="numero" id="numero" value="<?= $numero ?>" readonly>

            <button type="submit">Sortear novamente</button>

        </form>

    </section>

</body>

</html>