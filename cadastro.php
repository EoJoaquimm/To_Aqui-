<?php
session_start();
include('conexao.php');

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['usuario']);
    $senha = $_POST['senha'];
    $tipo   = $_POST['tipo'];

    // Verificar se já existe usuário
    $sql = "SELECT id FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $erro = "Usuário já existe!";
    } else {
        // Criar hash da senha
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        // Inserir no banco
        $sql = "INSERT INTO usuarios (usuario, senha, tipo) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $usuario, $senha_hash, $tipo);

        if ($stmt->execute()) {
            $sucesso = "Cadastro realizado com sucesso!";
        } else {
            $erro = "Erro ao cadastrar usuário.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Usuário</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Cadastro de Usuário</h1>
    <form method="POST">
        <input type="text" name="usuario" placeholder="Usuário" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <select name="tipo" required>
            <option value="">Selecione o tipo</option>
            <option value="motorista">Motorista</option>
            <option value="aluno">Aluno</option>
            <option value="outros">Outros</option>
        </select>
        <button type="submit" class="box-orange">Cadastrar</button>
    </form>
    <?php 
    if (!empty($erro)) echo "<p style='color:red'>$erro</p>";
    if (!empty($sucesso)) echo "<p style='color:green'>$sucesso</p>";
    ?>
    <a href="login.php">Ir para Login</a>
</div>
</body>
</html>
