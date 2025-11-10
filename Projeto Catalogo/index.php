<?php
session_start();

// Se o usuário não estiver logado, redireciona para login
if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CatalogoFlix - Principal</title>
  <link rel="icon" href="./img/logo2.png" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <!-- Logo à esquerda -->
      <a class="navbar-brand fw-bold text-warning" href="index.php">🎬 CatalogoFlix</a>

      <!-- Saudação e botão de sair -->
      <div class="text-light">
        <span class="me-3">👋 Olá, <strong><?= $_SESSION['usuario_email']; ?></strong></span>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Sair</a>
      </div>
    </div>
  </nav>

  <!-- Conteúdo principal -->
  <main class="container my-5">
    <h2 class="text-center mb-4 text-warning">Bem-vindo ao CatalogoFlix!</h2>

    <div class="row g-4 justify-content-center">
      <div class="col-md-4">
        <a href="filmes.php" class="card-link">
          <div class="custom-card text-center">
            <h5 class="card-title text-warning">🎞️ Seleção de Filmes</h5>
            <p class="card-text text-light">Veja todos os filmes em cartaz e próximos lançamentos.</p>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="alimentos.php" class="card-link">
          <div class="custom-card text-center">
            <h5 class="card-title text-warning">🍿 Alimentos</h5>
            <p class="card-text text-light">Escolha pipoca, refrigerante e muito mais para seu filme.</p>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="promocoes.php" class="card-link">
          <div class="custom-card text-center">
            <h5 class="card-title text-warning">💥 Promoções</h5>
            <p class="card-text text-light">Aproveite as melhores ofertas e combos do cinema!</p>
          </div>
        </a>
      </div>
    </div>
  </main>

  <!-- Painel deslizante do carrinho -->
  <div id="cart-panel" class="cart-panel">
    <div class="cart-header d-flex justify-content-between align-items-center">
      <h5 class="text-warning mb-0">Seu Carrinho</h5>
      <button id="close-cart" class="btn btn-sm btn-outline-light">✖</button>
    </div>
    <hr class="bg-light">
    <p class="text-light">Nenhum item no carrinho.</p>
  </div>

  <!-- Botão do carrinho -->
  <button id="cart-btn" class="cart-btn">🛒</button>

  <script src="script.js"></script>
</body>
</html>
