<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    echo "Usuário não logado";
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>logado</title>
</head>

<body>
    <h4>Bem-Vindo</h4>
    <p>Usuario Logado: <?php echo $_SESSION["usuario"] ?> </p>
    <p><a href="logout.php">Sair</a> </p>
</body>

</html>