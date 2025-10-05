<?php
$titulo = 'Exercício 5';

// Inicializa a variável para evitar warning
$parOuImpar = null;

$numero = $_GET['numero'] ?? null;

if (isset($numero)) {
    // verificar se é par ou impar
    $parOuImpar = ($numero % 2 == 0) ? 'Par' : 'Ímpar';
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $titulo; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1><?php echo $titulo; ?></h1>

        <?php if ($parOuImpar): ?>
            <h2><?php echo sprintf('O número %s é: %s', $numero, $parOuImpar); ?></h2>
        <?php endif; ?>

        <form>
            <label for="numero" class="form-label">Número</label>
            <input type="number" class="form-control" id="numero" name="numero" step="0.01" required>
            <button type="submit" class="btn btn-primary mt-2">Enviar</button>
            <a href="5.php" class="btn btn-dark mt-2">Limpar</a>
        </form>
    </div>
</body>

</html>
