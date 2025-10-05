<?php

$titulo = 'Exercício 2';

$variavel1 = $_GET['num1'] ?? 10;
$variavel2 = $_GET['num2'] ?? 5;

?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $titulo; ?></title>
    <meta name="description" content="<?php echo $titulo; ?>">
</head>

<body>

    <h1><?php echo $titulo; ?></h1>
    <h3>Número 1: <?php echo $variavel1; ?></h3>
    <h3>Número 2: <?php echo $variavel2; ?></h3>
    <ul>
        <li><?php echo sprintf('Soma: %.2f' . PHP_EOL, $variavel1 + $variavel2); ?></li>
        <li><?php echo sprintf('Subtração: %.2f' . PHP_EOL, $variavel1 - $variavel2); ?></li>
        <li><?php echo sprintf('Multiplicação: %.2f' . PHP_EOL, $variavel1 * $variavel2); ?></li>
        <li><?php echo sprintf('Divisão: %.2f' . PHP_EOL, $variavel1 / $variavel2); ?></li>
    </ul>

</body>

</html>