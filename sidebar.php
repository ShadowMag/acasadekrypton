<?php
$pagina_atual = basename($_SERVER['PHP_SELF'], '.php');
?>
<aside class="sidebar">
  <div class="sidebar-logo">
    <span class="sidebar-logo-icon">🐾</span>
    <span class="sidebar-logo-text">AdotaPet</span>
  </div>
  <nav class="sidebar-nav">
    <a href="index" class="nav-item <?= $pagina_atual === 'index' ? 'ativo' : '' ?>">
      <span class="nav-icon">🏠</span>
      <span class="nav-label">Painel</span>
    </a>
    <a href="animais" class="nav-item <?= $pagina_atual === 'animais' ? 'ativo' : '' ?>">
      <span class="nav-icon">🐾</span>
      <span class="nav-label">Animais</span>
    </a>
    <a href="adotantes" class="nav-item <?= $pagina_atual === 'adotantes' ? 'ativo' : '' ?>">
      <span class="nav-icon">👥</span>
      <span class="nav-label">Adotantes</span>
    </a>
    <a href="estoque" class="nav-item <?= $pagina_atual === 'estoque' ? 'ativo' : '' ?>">
      <span class="nav-icon">📦</span>
      <span class="nav-label">Estoque</span>
    </a>
    <a href="relatorios" class="nav-item <?= $pagina_atual === 'relatorios' ? 'ativo' : '' ?>">
      <span class="nav-icon">📊</span>
      <span class="nav-label">Relatórios</span>
    </a>
  </nav>
  <div class="sidebar-footer">
    <a href="logout" class="nav-item nav-logout">
      <span class="nav-icon">🚪</span>
      <span class="nav-label">Sair</span>
    </a>
    <div class="sidebar-assinatura">Desenvolvido por: Patricia</div>
  </div>
</aside>
