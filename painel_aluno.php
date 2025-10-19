<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] != 'aluno') {
    header("Location: login.php");
    exit;
}

// Buscar todos os lugares
$sql = "SELECT l.numero_lugar, u.usuario AS aluno
        FROM lugares l
        LEFT JOIN usuarios u ON l.aluno_id = u.id
        ORDER BY l.numero_lugar ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel Aluno</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</h1>
<h2>Lugares Disponíveis</h2>
<table border="1" cellpadding="5">
<tr><th>Lugar</th><th>Aluno</th></tr>
<?php
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['numero_lugar']}</td><td>".($row['aluno'] ?? "Disponível")."</td></tr>";
}
?>
</table>
<a href="logout.php" class="box-orange">Sair</a>
</div>
</body>
</html>
