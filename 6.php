<?php
$titulo = 'Exercício 6';

$maiorOuMenor = null;

$idade = $_GET['idade'] ?? null;

if (isset($idade)) {
    // verificar maioridade
    $maiorOuMenor = ($idade >= 18) ? 'maior de idade' : 'menor de idade';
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

        <?php if ($maiorOuMenor): ?>
            <h2 class="mt-3"><?php echo sprintf('O indivíduo é %s', $maiorOuMenor); ?></h2>
        <?php endif; ?>

        <form method="get">
            <label for="idade" class="form-label">Idade</label>
            <input type="number" class="form-control" id="idade" name="idade" step="1" value="<?php echo htmlspecialchars($idade ?? ''); ?>" required>
            <button type="submit" class="btn btn-primary mt-2">Enviar</button>
            <a href="6.php" class="btn btn-dark mt-2">Limpar</a>
        </form>
    </div>
</body>
</html>
