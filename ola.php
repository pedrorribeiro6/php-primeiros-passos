<?php
// Comentário em linha
/* Comentário em 
bloco */
    $nome = "Pedro";
    $sobrenome = "Rossi Ribeiro";
    define('MAX', 10);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Olá Mundo</title>
</head>
<body>
    <h1>Olá Mundo! Tudo bem <?php echo $nome, $sobrenome ?> <?php echo $sobrenome ?>?</h1>
</body>
</html>