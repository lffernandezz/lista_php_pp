<?php
$nome = $_GET['nome'] ?? '';
$email = $_GET['email'] ?? '';
$idade = $_GET['idade'] ?? '';
$mostra = false;

if ($nome && $email && $idade) {
    $mostra = true;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Exercício 14 – Cadastro</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Exercício 14 – Cadastro Simples</h1>

<?php if ($mostra): ?>
    <table class="table table-bordered">
        <tr><th>Nome</th><td><?php echo htmlspecialchars($nome); ?></td></tr>
        <tr><th>Email</th><td><?php echo htmlspecialchars($email); ?></td></tr>
        <tr><th>Idade</th><td><?php echo htmlspecialchars($idade); ?></td></tr>
    </table>
<?php endif; ?>

<form method="get">
    <input type="text" name="nome" class="form-control mb-2" placeholder="Nome" value="<?php echo htmlspecialchars($nome); ?>" required>
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required>
    <input type="number" name="idade" class="form-control mb-2" placeholder="Idade" value="<?php echo htmlspecialchars($idade); ?>" required>
    <button type="submit" class="btn btn-primary btn-sm">Cadastrar</button>
</form>

</body>
</html>
