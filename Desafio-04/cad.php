<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Desafio 04</title>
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

            $inicio = date("m-d-Y", strtotime("-7 days"));
            $fin = date("m-d-Y");
            $url = 'https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/CotacaoDolarPeriodo(dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)?@dataInicial=\''.$inicio.'\'&@dataFinalCotacao=\''.$fin.'\'&$top=1&$orderby=dataHoraCotacao%20desc&$format=json&$select=cotacaoCompra,dataHoraCotacao';

            $dados = json_decode(file_get_contents($url), true);
            $cotacao = $dados["value"][0]["cotacaoCompra"];  
            $numero = str_replace(",", ".", $_POST["numero"]);
            $doloar = $numero / $cotacao;
            echo "<p>Seus R$".$numero ." equivalem a: U$" . number_format($doloar, 2, ',', '.') . "</p>";
            echo "<p>Dolar Hoje". $cotacao ."</p>";
        ?>
        </main>
        <p>
            <a    href="javascript:history.go(-1)">Voltar</a></a>
        </p>
    </section>
</body> 
</html>