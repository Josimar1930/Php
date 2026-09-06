<pre>
    <?php 

        $inicio = date("m-d-Y", strtotime("-7 days"));
        $fin = date("m-d-Y");
        $url = 'https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/CotacaoDolarPeriodo(dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)?@dataInicial=\''.$inicio.'\'&@dataFinalCotacao=\''.$fin.'\'&$top=1&$orderby=dataHoraCotacao%20desc&$format=json&$select=cotacaoCompra,dataHoraCotacao';

        $dados = json_decode(file_get_contents($url), true);

        //var_dump usado para pegar o caminho da cotação
        // var_dump($dados);

        $cotacao = $dados["value"][0]["cotacaoCompra"];
        echo"A cotação é: $cotacao";
    ?>
</pre>