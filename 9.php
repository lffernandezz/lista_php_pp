<?php
$numero = $_GET['numero'] ?? null;
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Exercício 9 – Tabuada</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Exercício 9 – Tabuada</h1>

<?php
if ($numero !== null && $numero !== ''):
    $numero = floatval($numero);
    echo "<h2>Tabuada do $numero:</h2>";
    for ($i = 1; $i <= 10; $i++) {
        echo "$numero x $i = " . ($numero * $i) . "<br>";
    }
endif;
?>

<form method="get" class="mt-3">
    <input type="number" name="numero" step="0.01" value="<?php echo htmlspecialchars($numero ?? ''); ?>" required>
    <button type="submit" class="btn btn-primary btn-sm">Gerar</button>
</form>

</body>
</html>
