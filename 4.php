<?php

$titulo = 'Exercício 4';

$numero = $_GET['numero'] ?? null;

if (isset($numero)) {
    // numero arredondado pra cima
    $arredondadoCima = floor($numero);
    // numero arredondado pra baixo
    $arredondadoBaixo = ceil($numero);
    // numero convertido em inteiro
    $inteiro = intval($numero);
}

?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $titulo; ?></title>
    <meta name="description" content="<?php echo $titulo; ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <h1><?php echo $titulo; ?></h1>

        <?php if (isset($numero)): ?>
            <ul>
                <li><?php echo sprintf('Arredondado para cima: %s', $arredondadoBaixo); ?></li>
                <li><?php echo sprintf('Arredondado para baixo: %s', $arredondadoCima); ?></li>
                <li><?php echo sprintf('Convertido para inteiro: %s', $inteiro); ?></li>
            </ul>
        <?php endif; ?>

        <form>
            <div class="row">
                <div class="col-3">
                    <div class="mb-3">
                        <label for="numero" class="form-label">Número Decimal</label>
                        <input type="number" class="form-control" id="numero" name="numero" step="0.01" required>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
            <a href="/4.php" class="btn btn-dark">Limpar</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>