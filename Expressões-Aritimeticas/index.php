// Ordem de precedência dos operadores aritméticos
// 1. Parênteses
// 2. Exponenciação (potencia)
// 3. Multiplicação e Divisão
// 4. Adição e Subtração

<?php 
    $resultado1 = 50/(2 + 3)**2;
    echo "<p>O resultado da expressão é: $resultado1</p>";

    $resultado2 = 50/2 + 3**2;
    echo "<p>O resultado da expressão é: $resultado2</p>";
?>