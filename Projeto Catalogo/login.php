<?php
session_start();
include "banco.php";

$pdo = Banco::conectar();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Protege contra XSS e SQL Injection
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = filter_input(INPUT_POST, 'pass', FILTER_SANITIZE_SPECIAL_CHARS);

    // Busca o usuário pelo e-mail
    $stmt = $pdo->prepare("SELECT * FROM tb_user WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() === 1) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifica a senha (se for com hash)
        if (password_verify($senha, $usuario['pass']) || $senha === $usuario['pass']) {
            // Cria sessão do usuário
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_email'] = $usuario['email'];

            header('Location: index.php');
            exit();
        } else {
            $erro = "Senha incorreta.";
        }
    } else {
        $erro = "Usuário não encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - CatalogoFlix</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container-auth">
    <div class="left-panel">
      <img src="img/logo.png" alt="CatalogoFlix Logo">
    </div>

    <div class="right-side">
      <img src="img/logo2.png" alt="CatalogoFlix Logo" class="mobile-logo">
      <h2>Login</h2>

      <form action="login.php" method="post">
        <input type="text" name="email" placeholder="Usuário/Email" required>
        <input type="password" name="pass" placeholder="Senha" required>
        <button type="submit">Entrar</button>
      </form>

      <?php if (!empty($erro)): ?>
        <p style="color: red;"><?= $erro ?></p>
      <?php endif; ?>

      <p>Crie uma conta <a href="cadastro.php" style="color: #ddaf18;">Cadastrar</a></p>
      <a href="index.php" class="home-btn">🏠 Home</a>
    </div>
  </div>
</body>
</html>
