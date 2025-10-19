<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] != 'outros') {
    header("Location: login.php");
    exit;
}

// Buscar todos os alunos
$sql = "SELECT id, usuario FROM usuarios WHERE tipo='aluno'";
$alunos = $conn->query($sql);

// Buscar todos os lugares
$sql = "SELECT l.id, l.numero_lugar, u.usuario AS aluno FROM lugares l LEFT JOIN usuarios u ON l.aluno_id = u.id ORDER BY l.numero_lugar ASC";
$lugares = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Painel Admin</h1>

<h2>Lugares</h2>
<table border="1" cellpadding="5">
<tr><th>Lugar</th><th>Aluno</th></tr>
<?php
while ($row = $lugares->fetch_assoc()) {
    echo "<tr><td>{$row['numero_lugar']}</td><td>".($row['aluno'] ?? "Disponível")."</td></tr>";
}
?>
</table>

<h2>Alunos Cadastrados</h2>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Aluno</th></tr>
<?php
while ($row = $alunos->fetch_assoc()) {
    echo "<tr><td>{$row['id']}</td><td>{$row['usuario']}</td></tr>";
}
?>
</table>

<a href="logout.php" class="box-orange">Sair</a>
</div>
</body>
</html>
