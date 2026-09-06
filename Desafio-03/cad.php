<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Desafio 03</title>
</head>
<body>
    <header>
        <h1>
            Conversão de Reais para Dólares
        </h1>
    </header>
    <section>
        <main>
            <?php 
            $numero = str_replace(",", ".", $_POST["numero"]);
            $doloar = $numero / 5.20;
            echo "<p>Seus R$".$numero ." equivalem a: U$" . number_format($doloar, 2, ',', '.') . "</p>";
            echo "<p>O valor do dólar fixo é de: R$5,20</p>";
            ?>
        </main>
        <p>
            <a    href="javascript:history.go(-1)">Voltar</a></a>
        </p>
    </section>
</body> 
</html>