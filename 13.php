<?php
$palavra = $_GET['palavra'] ?? '';
$contador = null;

if ($palavra !== '') {
    preg_match_all('/[aeiouAEIOU]/', $palavra, $matches);
    $contador = count($matches[0]);
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Exercício 13 – Contador de Vogais</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Exercício 13 – Contador de Vogais</h1>

<?php if ($contador !== null): ?>
    <p>A palavra "<?php echo htmlspecialchars($palavra); ?>" tem <?php echo $contador; ?> vogais.</p>
<?php endif; ?>

<form method="get">
    <input type="text" name="palavra" class="form-control mb-2" value="<?php echo htmlspecialchars($palavra ?? ''); ?>" required>
    <button type="submit" class="btn btn-primary btn-sm">Contar Vogais</button>
</form>

</body>
</html>
