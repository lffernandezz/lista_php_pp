<?php
$num1 = $_GET['num1'] ?? '';
$num2 = $_GET['num2'] ?? '';
$operacao = $_GET['operacao'] ?? '';
$resultado = null;

if ($num1 !== '' && $num2 !== '' && $operacao !== '') {
    $n1 = floatval($num1);
    $n2 = floatval($num2);
    switch ($operacao) {
        case 'soma': $resultado = $n1 + $n2; break;
        case 'subtracao': $resultado = $n1 - $n2; break;
        case 'multiplicacao': $resultado = $n1 * $n2; break;
        case 'divisao': $resultado = $n2 != 0 ? $n1 / $n2 : 'Erro: divisão por zero'; break;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Exercício 15 – Calculadora</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Exercício 15 – Calculadora Simples</h1>

<?php if ($resultado !== null): ?>
    <p>Resultado: <?php echo $resultado; ?></p>
<?php endif; ?>

<form method="get">
    <input type="number" step="0.01" name="num1" class="form-control mb-2" placeholder="Número 1" value="<?php echo htmlspecialchars($num1); ?>" required>
    <input type="number" step="0.01" name="num2" class="form-control mb-2" placeholder="Número 2" value="<?php echo htmlspecialchars($num2); ?>" required>
    <select name="operacao" class="form-control mb-2" required>
        <option value="">Selecione a operação</option>
        <option value="soma" <?php if($operacao=='soma') echo 'selected'; ?>>Soma</option>
        <option value="subtracao" <?php if($operacao=='subtracao') echo 'selected'; ?>>Subtração</option>
        <option value="multiplicacao" <?php if($operacao=='multiplicacao') echo 'selected'; ?>>Multiplicação</option>
        <option value="divisao" <?php if($operacao=='divisao') echo 'selected'; ?>>Divisão</option>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Calcular</button>
</form>

</body>
</html>
