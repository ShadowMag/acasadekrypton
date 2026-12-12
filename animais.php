<?php
session_start();
require 'functions.php';
verificar_sessao();

$arquivo_animais = 'animais.json';
$animais = ler_json($arquivo_animais);

$erro = '';
$sucesso = '';
$editando = null;

// Excluir animal
if (isset($_GET['excluir'])) {
  $id = $_GET['excluir'];
  $animais = array_values(array_filter($animais, function ($a) use ($id) {
    return $a['id'] !== $id;
  }));
  salvar_json($arquivo_animais, $animais);
  header('Location: animais');
  exit;
}

// Carregar animal para edição
if (isset($_GET['editar'])) {
  $idEditar = $_GET['editar'];
  foreach ($animais as $a) {
    if ($a['id'] === $idEditar) {
      $editando = $a;
      break;
    }
  }
}

// Salvar (novo ou edição)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = trim($_POST['nome'] ?? '');
  $especie = trim($_POST['especie'] ?? '');
  $raca = trim($_POST['raca'] ?? '');
  $idade = trim($_POST['idade'] ?? '');
  $descricao = trim($_POST['descricao'] ?? '');
  $id = trim($_POST['id'] ?? '');

  if ($nome === '' || $especie === '' || $raca === '' || $idade === '') {
    $erro = 'Preencha todos os campos obrigatórios.';
    if ($id !== '') {
      foreach ($animais as $a) {
        if ($a['id'] === $id) {
          $editando = $a;
          break;
        }
      }
    }
  } else {
    if ($id !== '') {
      foreach ($animais as &$a) {
        if ($a['id'] === $id) {
          $a['nome'] = $nome;
          $a['especie'] = $especie;
          $a['raca'] = $raca;
          $a['idade'] = $idade;
          $a['descricao'] = $descricao;
          break;
        }
      }
      unset($a);
      $sucesso = 'Animal atualizado com sucesso.';
    } else {
      $animais[] = [
        'id' => gerar_id(),
        'nome' => $nome,
        'especie' => $especie,
        'raca' => $raca,
        'idade' => $idade,
        'descricao' => $descricao,
      ];
      $sucesso = 'Animal cadastrado com sucesso.';
    }
    salvar_json($arquivo_animais, $animais);
    $editando = null;
    $animais = ler_json($arquivo_animais);
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Animais — AdotaPet</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="layout">
  <?php include 'sidebar.php'; ?>
  <main class="conteudo">
    <div class="page-header">
      <h1>🐾 Animais</h1>
      <p>Gerencie o cadastro de animais disponíveis para adoção.</p>
    </div>

    <?php if ($erro): ?>
      <div class="alerta alerta-erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <?php if ($sucesso): ?>
      <div class="alerta alerta-sucesso"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <div class="card">
      <h2><?= $editando ? 'Editar Animal' : 'Cadastrar Novo Animal' ?></h2>
      <form method="POST" action="animais" class="form">
        <input type="hidden" name="id" value="<?= htmlspecialchars($editando['id'] ?? '') ?>">

        <div class="form-group">
          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($editando['nome'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="especie">Espécie</label>
          <select id="especie" name="especie" required>
            <option value="" <?= empty($editando['especie']) ? 'selected' : '' ?> disabled>Selecione...</option>
            <option value="Cão" <?= (isset($editando['especie']) && $editando['especie'] === 'Cão') ? 'selected' : '' ?>>Cão</option>
            <option value="Gato" <?= (isset($editando['especie']) && $editando['especie'] === 'Gato') ? 'selected' : '' ?>>Gato</option>
          </select>
        </div>

        <div class="form-group">
          <label for="raca">Raça</label>
          <input type="text" id="raca" name="raca" value="<?= htmlspecialchars($editando['raca'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="idade">Idade</label>
          <input type="text" id="idade" name="idade" value="<?= htmlspecialchars($editando['idade'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="descricao">Descrição</label>
          <textarea id="descricao" name="descricao" rows="3"><?= htmlspecialchars($editando['descricao'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary"><?= $editando ? 'Salvar Alterações' : 'Cadastrar Animal' ?></button>
          <?php if ($editando): ?>
            <a href="animais" class="btn btn-secundario">Cancelar</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <div class="card">
      <h2>Animais Cadastrados</h2>
      <?php if (empty($animais)): ?>
        <div class="empty-state">
          <div class="empty-icon">🐾</div>
          <h2>Nenhum animal cadastrado</h2>
          <p>Use o formulário acima para cadastrar o primeiro animal.</p>
        </div>
      <?php else: ?>
        <table class="tabela">
          <thead>
            <tr>
              <th>Nome</th>
              <th>Espécie</th>
              <th>Raça</th>
              <th>Idade</th>
              <th>Descrição</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($animais as $a): ?>
              <tr>
                <td><?= htmlspecialchars($a['nome']) ?></td>
                <td><?= htmlspecialchars($a['especie']) ?></td>
                <td><?= htmlspecialchars($a['raca']) ?></td>
                <td><?= htmlspecialchars($a['idade']) ?></td>
                <td><?= htmlspecialchars($a['descricao']) ?></td>
                <td class="acoes">
                  <a href="animais?editar=<?= urlencode($a['id']) ?>" class="btn btn-small btn-editar">Editar</a>
                  <a href="animais?excluir=<?= urlencode($a['id']) ?>" class="btn btn-small btn-excluir" onclick="return confirm('Deseja realmente excluir este animal?');">Excluir</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>