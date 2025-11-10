<?php
session_start();

// Protege a página caso o usuário não esteja logado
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
  <title>Alimentos - CatalogoFlix</title>
  <link rel="icon" href="./img/logo2.png" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

  <nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">CatalogoFlix 🎬</a>
      <a href="carrinho.php" class="btn btn-warning">🛒 Carrinho</a>
    </div>
  </nav>

  <div class="container mt-5">
    <h2 class="text-center mb-4">🍿 Nossos Alimentos</h2> 
    
    <div class="row" id="lista-alimentos">

      <!-- Pipoca -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="img/pipoca.jpg" class="card-img-top" alt="Pipoca" style="height: 200px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Pipoca Grande</h5>
            <p class="card-text">Pipoca salgada com a melhor manteiga.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-5 fw-bold text-success">R$ 20,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Pipoca Grande', 20.00, 'img/pipoca.jpg')">
                Adicionar 🛒
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Refrigerante -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="" class="card-img-top" alt="Refrigerante" style="height: 200px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Refrigerante 600ml</h5>
            <p class="card-text">Escolha seu sabor favorito bem gelado.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-5 fw-bold text-success">R$ 10,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Refrigerante 600ml', 10.00, 'img/refri.jpg')">
                Adicionar 🛒
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Chocolate -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="data:image/jpeg;base64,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" class="card-img-top" alt="Chocolate" style="height: 200px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Chocolate (Barra)</h5>
            <p class="card-text">Uma barra de chocolate ao leite.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-5 fw-bold text-success">R$ 8,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Chocolate (Barra)', 8.00, 'img/chocolate.jpg')">
                Adicionar 🛒
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Batata Frita -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://www.seara.com.br/wp-content/uploads/2025/09/esse-e-o-segredo-dos-chefs-para-uma-batata-frita-portal-minha-receita.webp" class="card-img-top" alt="Batata Frita" style="height: 200px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Batata Frita</h5>
            <p class="card-text">Porção crocante de batata frita com sal e ketchup.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-5 fw-bold text-success">R$ 15,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Batata Frita', 15.00, 'img/batata.jpg')">
                Adicionar 🛒
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Lanches Artesanais -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRz1BnxoNEknIivsjaFmr79ih5Nypvsu6NMMA&s" class="card-img-top" alt="Lanche Artesanal" style="height: 200px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Lanche Artesanal</h5>
            <p class="card-text">Hambúrguer artesanal com carne 100% bovina e queijo cheddar.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-5 fw-bold text-success">R$ 25,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Lanche Artesanal', 25.00, 'img/lanche.jpg')">
                Adicionar 🛒
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Sorvete -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://gelaboca.com.br/wp-content/uploads/2023/04/sabores-de-sorvete-heading.jpg" class="card-img-top" alt="Sorvete" style="height: 200px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Sorvete</h5>
            <p class="card-text">Delicioso sorvete cremoso em diversos sabores.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-5 fw-bold text-success">R$ 12,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('Sorvete', 12.00, 'img/sorvete.jpg')">
                Adicionar 🛒
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- KitKat -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="https://docesvaz.vtexassets.com/arquivos/ids/163104-800-auto?v=638362523350400000&width=800&height=auto&aspect=true" class="card-img-top" alt="KitKat" style="height: 200px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">KitKat</h5>
            <p class="card-text">Barra crocante com wafer e chocolate ao leite.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fs-5 fw-bold text-success">R$ 6,00</span>
              <button class="btn btn-warning" onclick="adicionarAoCarrinho('KitKat', 6.00, 'img/kitkat.jpg')">
                Adicionar 🛒
              </button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script src="script.js"></script>
</body>
</html>
