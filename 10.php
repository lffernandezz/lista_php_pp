<?php
$n = $_GET['n'] ?? null;
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Exercício 10 – Somatório</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Exercício 10 – Somatório</h1>

<?php
if ($n !== null && $n !== ''):
    $n = intval($n);
    $soma = 0;
    for ($i = 1; $i <= $n; $i++) {
        $soma += $i;
    }
    echo "<p>Somatório de 1 até $n = $soma</p>";
endif;
?>

<form method="get" class="mt-3">
    <input type="number" name="n" step="1" value="<?php echo htmlspecialchars($n ?? ''); ?>" required>
    <button type="submit" class="btn btn-primary btn-sm">Calcular</button>
</form>

</body>
</html>
