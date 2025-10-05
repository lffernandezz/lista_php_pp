<?php
$titulo = 'Exercício 7';

// Inicializa variáveis para evitar warnings
$nota1 = $nota2 = $media = $situacao = null;

if (isset($_GET['nota1'], $_GET['nota2'])) {
    // Recebe as notas
    $nota1 = floatval($_GET['nota1']);
    $nota2 = floatval($_GET['nota2']);

    // Calcula a média
    $media = ($nota1 + $nota2) / 2;

    // Define a situação do aluno
    if ($media >= 7) {
        $situacao = 'Aprovado';
    } elseif ($media >= 5) {
        $situacao = 'Recuperação';
    } else {
        $situacao = 'Reprovado';
    }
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
    <div class="container py-5">
        <h1><?php echo $titulo; ?></h1>

        <?php if ($media !== null): ?>
            <h2 class="mt-3">Média: <?php echo $media; ?></h2>
            <h3>Situação: <?php echo $situacao; ?></h3>
        <?php endif; ?>

        <form method="get">
            <label for="nota1" class="form-label">Nota 1</label>
            <input type="number" step="0.01" class="form-control mb-2" id="nota1" name="nota1" value="<?php echo htmlspecialchars($nota1 ?? ''); ?>" required>

            <label for="nota2" class="form-label">Nota 2</label>
            <input type="number" step="0.01" class="form-control mb-2" id="nota2" name="nota2" value="<?php echo htmlspecialchars($nota2 ?? ''); ?>" required>

            <button type="submit" class="btn btn-primary mt-2">Calcular Média</button>
            <a href="7.php" class="btn btn-dark mt-2">Limpar</a>
        </form>
    </div>
</body>
</html>
