<?php

$titulo = 'Olá, Mundo!';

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

    <?php echo sprintf('<h1>%s</h1>', $titulo); ?>

</body>

</html>