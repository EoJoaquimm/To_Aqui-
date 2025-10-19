<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] != 'motorista') {
    header("Location: login.php");
    exit;
}

// Buscar todos os alunos e seus lugares
$sql = "SELECT u.usuario, l.numero_lugar
        FROM usuarios u
        LEFT JOIN lugares l ON u.id = l.aluno_id
        WHERE u.tipo = 'aluno'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel Motorista</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</h1>
<h2>Lista de Alunos</h2>
<table border="1" cellpadding="5">
<tr><th>Aluno</th><th>Lugar</th></tr>
<?php
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>".htmlspecialchars($row['usuario'])."</td><td>".($row['numero_lugar'] ?? "Não alocado")."</td></tr>";
}
?>
</table>
<a href="logout.php" class="box-orange">Sair</a>
</div>
</body>
</html>
