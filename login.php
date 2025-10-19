<?php
session_start();
include('conexao.php');

$erro = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $senha   = $_POST['senha'];
    
    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($senha, $row['senha'])) { // funciona se usar hash
            $_SESSION['usuario'] = $usuario;
            $_SESSION['tipo'] = $row['tipo'];

            // Redireciona conforme tipo
            if ($row['tipo'] === 'motorista') {
                header("Location: painel_motorista.php");
            } elseif ($row['tipo'] === 'aluno') {
                header("Location: painel_aluno.php");
            } else {
                header("Location: painel_outros.php");
            }
            exit;
        } else {
            $erro = "Usuário ou senha incorretos!";
        }
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>Login</h1>
  <form method="POST">
    <input type="text" name="usuario" placeholder="Usuário" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button type="submit" class="box-orange">Entrar</button>
  </form>
  <?php if (!empty($erro)) echo "<p style='color:red'>$erro</p>"; ?>
  <a href="cadastro.php">Cadastrar novo usuário</a>
</div>
</body>
</html>
