<?php
session_start();
require 'functions.php';
verificar_sessao();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema de Adoção Animal</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="layout">
  <?php include 'sidebar.php'; ?>
  <main class="conteudo">
    <div class="page-header">
      <h1>🏠 Painel Inicial</h1>
      <p>Bem-vindo ao Sistema de Adoção Animal. Utilize o menu lateral para navegar.</p>
    </div>
    <div class="cards-grid">
      <a href="animais" class="card-link">
        <div class="card-dash">
          <div class="card-dash-icon">🐾</div>
          <div class="card-dash-label">Animais</div>
          <div class="card-dash-desc">Cadastro e gestão de animais</div>
        </div>
      </a>
      <a href="adotantes" class="card-link">
        <div class="card-dash">
          <div class="card-dash-icon">👥</div>
          <div class="card-dash-label">Adotantes</div>
          <div class="card-dash-desc">Cadastro de adotantes</div>
        </div>
      </a>
      <a href="estoque" class="card-link">
        <div class="card-dash">
          <div class="card-dash-icon">📦</div>
          <div class="card-dash-label">Estoque</div>
          <div class="card-dash-desc">Controle de insumos</div>
        </div>
      </a>
      <a href="relatorios" class="card-link">
        <div class="card-dash">
          <div class="card-dash-icon">📊</div>
          <div class="card-dash-label">Relatórios</div>
          <div class="card-dash-desc">Visualize relatórios</div>
        </div>
      </a>
    </div>
  </main>
</body>
</html>
