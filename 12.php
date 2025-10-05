<?php
$numeros = $_GET['numeros'] ?? null;
$maior = null;

if ($numeros) {
    $array = array_map('floatval', explode(',', $numeros));
    $maior = max($array);
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Exercício 12 – Maior Número</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Exercício 12 – Maior Número</h1>

<?php if ($maior !== null): ?>
    <p>O maior número é: <?php echo $maior; ?></p>
<?php endif; ?>

<form method="get">
    <label>Números separados por vírgula:</label>
    <input type="text" name="numeros" class="form-control mb-2" value="<?php echo htmlspecialchars($numeros ?? ''); ?>" required>
    <button type="submit" class="btn btn-primary btn-sm">Calcular</button>
</form>

</body>
</html>
