<?php
// (abs) Retorna o valor absoluto de um número.
$numero = abs(-10);
echo "<p>O valor absoluto de $numero é: $numero</p>";

// (base_convert) Converte decimal para binário, hexadecimal e octal e vice-versa.
$resultado = base_convert(255, 10, 2);
echo "<p>O resultado da conversão de decimal para binário é: $resultado</p>";

// (ceil) Arredonda um número para cima.
$numero = ceil(5.1);
echo "<p>O número 5.1 arredondado para cima é: $numero</p>";

// (floor) Arredonda um número para baixo.
$numero = floor(5.9);
echo "<p>O número 5.9 arredondado para baixo é: $numero</p>";

// (round) Arredonda um número para o inteiro mais próximo.
$numero = round(5.5);
echo "<p>O número 5.5 arredondado para o inteiro mais próximo é: $numero</p>";

// (hypot) Retorna a hipotenusa de um triângulo retângulo.
$hipotenusa = hypot(3, 4);
echo "<p>A hipotenusa de um triângulo retângulo com catetos 3 e 4 é: $hipotenusa</p>";

// intdiv() Retorna o quociente inteiro da divisão de dois números.
$numero= intdiv(5, 2);
echo "<p>O quociente inteiro da divisão de 5 por 2 é: $numero</p>";

// (min) Retorna o menor valor de um array ou de uma lista de argumentos.
$menor = min(5, 10, 15);
echo "<p>O menor valor entre 5, 10 e 15 é: $menor</p>";

// (max) Retorna o maior valor de um array ou de uma lista de argumentos.
$maior = max(5, 10, 15);
echo "<p>O maior valor entre 5, 10 e 15 é: $maior</p>";

//(pi) Retorna o valor de pi.
$pi = pi();
echo "<p>O valor de pi é: $pi</p>";

//(sqrt) Retorna a raiz quadrada de um número.
$raiz = sqrt(16);
echo "<p>A raiz quadrada de 16 é: $raiz</p>";
?>