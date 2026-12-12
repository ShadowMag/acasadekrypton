<?php
session_start();
require 'functions.php';
verificar_sessao();

$arquivo_adotantes = 'adotantes.json';
$adotantes = ler_json($arquivo_adotantes);

$erro = '';
$sucesso = '';
$editando = null;

// Excluir adotante
if (isset($_GET['excluir'])) {
  $id = $_GET['excluir'];
  $adotantes = array_values(array_filter($adotantes, function ($a) use ($id) {
    return $a['id'] !== $id;
  }));
  salvar_json($arquivo_adotantes, $adotantes);
  header('Location: adotantes');
  exit;
}

// Carregar adotante para edição
if (isset($_GET['editar'])) {
  $idEditar = $_GET['editar'];
  foreach ($adotantes as $a) {
    if ($a['id'] === $idEditar) {
      $editando = $a;
      break;
    }
  }
}

// Salvar (novo ou edição)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = trim($_POST['nome'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $telefone = trim($_POST['telefone'] ?? '');
  $endereco = trim($_POST['endereco'] ?? '');
  $id = trim($_POST['id'] ?? '');

  if ($nome === '' || $email === '' || $telefone === '' || $endereco === '') {
    $erro = 'Preencha todos os campos obrigatórios.';
    if ($id !== '') {
      foreach ($adotantes as $a) {
        if ($a['id'] === $id) {
          $editando = $a;
          break;
        }
      }
    }
  } elseif (!validar_email($email)) {
    $erro = 'Informe um e-mail válido.';
    if ($id !== '') {
      foreach ($adotantes as $a) {
        if ($a['id'] === $id) {
          $editando = $a;
          break;
        }
      }
    }
  } else {
    if ($id !== '') {
      foreach ($adotantes as &$a) {
        if ($a['id'] === $id) {
          $a['nome'] = $nome;
          $a['email'] = $email;
          $a['telefone'] = $telefone;
          $a['endereco'] = $endereco;
          break;
        }
      }
      unset($a);
      $sucesso = 'Adotante atualizado com sucesso.';
    } else {
      $adotantes[] = [
        'id' => gerar_id(),
        'nome' => $nome,
        'email' => $email,
        'telefone' => $telefone,
        'endereco' => $endereco,
      ];
      $sucesso = 'Adotante cadastrado com sucesso.';
    }
    salvar_json($arquivo_adotantes, $adotantes);
    $editando = null;
    $adotantes = ler_json($arquivo_adotantes);
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Adotantes — AdotaPet</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="layout">
  <?php include 'sidebar.php'; ?>
  <main class="conteudo">
    <div class="page-header">
      <h1>👥 Adotantes</h1>
      <p>Gerencie o cadastro de pessoas interessadas em adotar animais.</p>
    </div>

    <?php if ($erro): ?>
      <div class="alerta alerta-erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <?php if ($sucesso): ?>
      <div class="alerta alerta-sucesso"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <div class="card">
      <h2><?= $editando ? 'Editar Adotante' : 'Cadastrar Novo Adotante' ?></h2>
      <form method="POST" action="adotantes" class="form">
        <input type="hidden" name="id" value="<?= htmlspecialchars($editando['id'] ?? '') ?>">

        <div class="form-group">
          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($editando['nome'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($editando['email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="telefone">Telefone</label>
          <input type="text" id="telefone" name="telefone" value="<?= htmlspecialchars($editando['telefone'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="endereco">Endereço</label>
          <input type="text" id="endereco" name="endereco" value="<?= htmlspecialchars($editando['endereco'] ?? '') ?>" required>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary"><?= $editando ? 'Salvar Alterações' : 'Cadastrar Adotante' ?></button>
          <?php if ($editando): ?>
            <a href="adotantes" class="btn btn-secundario">Cancelar</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <div class="card">
      <h2>Adotantes Cadastrados</h2>
      <?php if (empty($adotantes)): ?>
        <div class="empty-state">
          <div class="empty-icon">👥</div>
          <h2>Nenhum adotante cadastrado</h2>
          <p>Use o formulário acima para cadastrar o primeiro adotante.</p>
        </div>
      <?php else: ?>
        <table class="tabela">
          <thead>
            <tr>
              <th>Nome</th>
              <th>Email</th>
              <th>Telefone</th>
              <th>Endereço</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($adotantes as $a): ?>
              <tr>
                <td><?= htmlspecialchars($a['nome']) ?></td>
                <td><?= htmlspecialchars($a['email']) ?></td>
                <td><?= htmlspecialchars($a['telefone']) ?></td>
                <td><?= htmlspecialchars($a['endereco']) ?></td>
                <td class="acoes">
                  <a href="adotantes?editar=<?= urlencode($a['id']) ?>" class="btn btn-small btn-editar">Editar</a>
                  <a href="adotantes?excluir=<?= urlencode($a['id']) ?>" class="btn btn-small btn-excluir" onclick="return confirm('Deseja realmente excluir este adotante?');">Excluir</a>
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