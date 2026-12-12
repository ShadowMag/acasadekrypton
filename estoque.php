<?php
session_start();
require 'functions.php';
verificar_sessao();

$dados = ler_json('db.json');
if (!isset($dados['estoque']) || !is_array($dados['estoque'])) {
  $dados['estoque'] = [];
}

$erro = '';
$item_edicao = null;

// Processar exclusão
if (isset($_GET['excluir'])) {
  $id_excluir = $_GET['excluir'];
  $dados['estoque'] = array_values(array_filter($dados['estoque'], function($item) use ($id_excluir) {
    return $item['id'] !== $id_excluir;
  }));
  salvar_json('db.json', $dados);
  header('Location: estoque');
  exit;
}

// Carregar item para edição
if (isset($_GET['editar'])) {
  $id_editar = $_GET['editar'];
  foreach ($dados['estoque'] as $item) {
    if ($item['id'] === $id_editar) {
      $item_edicao = $item;
      break;
    }
  }
}

// Processar envio do formulário (adicionar ou atualizar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = trim($_POST['nome'] ?? '');
  $quantidade = $_POST['quantidade'] ?? '';
  $valor_unitario = $_POST['valor_unitario'] ?? '';
  $mes_ano = trim($_POST['mes_ano'] ?? '');
  $id_item = $_POST['id'] ?? '';

  if ($nome === '' || $quantidade === '' || $valor_unitario === '' || $mes_ano === '') {
    $erro = 'Por favor, preencha todos os campos.';
  } elseif (!is_numeric($quantidade) || (float)$quantidade < 0) {
    $erro = 'Quantidade inválida.';
  } elseif (!is_numeric($valor_unitario) || (float)$valor_unitario < 0) {
    $erro = 'Valor unitário inválido.';
  } else {
    if ($id_item !== '') {
      // Atualizar item existente
      foreach ($dados['estoque'] as &$item) {
        if ($item['id'] === $id_item) {
          $item['nome'] = $nome;
          $item['quantidade'] = (float)$quantidade;
          $item['valor_unitario'] = (float)$valor_unitario;
          $item['mes_ano'] = $mes_ano;
          break;
        }
      }
      unset($item);
    } else {
      // Adicionar novo item
      $dados['estoque'][] = [
        'id' => gerar_id(),
        'nome' => $nome,
        'quantidade' => (float)$quantidade,
        'valor_unitario' => (float)$valor_unitario,
        'mes_ano' => $mes_ano
      ];
    }
    salvar_json('db.json', $dados);
    header('Location: estoque');
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Estoque — AdotaPet</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="layout">
  <?php include 'sidebar.php'; ?>
  <main class="conteudo">
    <div class="page-header">
      <h1>📦 Estoque</h1>
      <p>Controle os insumos e suprimentos do abrigo.</p>
    </div>

    <?php if ($erro): ?>
      <div class="alerta alerta-erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <div class="form-card">
      <h2><?= $item_edicao ? 'Editar Item' : 'Adicionar Item ao Estoque' ?></h2>
      <form method="POST" action="estoque" class="form">
        <input type="hidden" name="id" value="<?= htmlspecialchars($item_edicao['id'] ?? '') ?>">
        <div class="form-grupo">
          <label for="nome">Nome do Item</label>
          <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($item_edicao['nome'] ?? '') ?>" required>
        </div>
        <div class="form-grupo">
          <label for="quantidade">Quantidade</label>
          <input type="number" id="quantidade" name="quantidade" step="0.01" min="0" value="<?= htmlspecialchars($item_edicao['quantidade'] ?? '') ?>" required>
        </div>
        <div class="form-grupo">
          <label for="valor_unitario">Valor Unitário</label>
          <input type="number" id="valor_unitario" name="valor_unitario" step="0.01" min="0" value="<?= htmlspecialchars($item_edicao['valor_unitario'] ?? '') ?>" required>
        </div>
        <div class="form-grupo">
          <label for="mes_ano">Mês/Ano de Aquisição</label>
          <input type="month" id="mes_ano" name="mes_ano" value="<?= htmlspecialchars($item_edicao['mes_ano'] ?? '') ?>" required>
        </div>
        <div class="form-acoes">
          <button type="submit" class="btn btn-primario"><?= $item_edicao ? 'Salvar Alterações' : 'Adicionar Item' ?></button>
          <?php if ($item_edicao): ?>
            <a href="estoque" class="btn btn-secundario">Cancelar</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <?php if (empty($dados['estoque'])): ?>
      <div class="empty-state">
        <div class="empty-icon">📦</div>
        <h2>Nenhum item cadastrado</h2>
        <p>Use o formulário acima para adicionar itens ao estoque.</p>
      </div>
    <?php else: ?>
      <div class="tabela-card">
        <table class="tabela">
          <thead>
            <tr>
              <th>Nome do Item</th>
              <th>Quantidade</th>
              <th>Valor Unitário</th>
              <th>Valor Total</th>
              <th>Mês/Ano</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($dados['estoque'] as $item): ?>
              <?php
                $valor_total = (float)$item['quantidade'] * (float)$item['valor_unitario'];
                $mes_ano_formatado = '—';
                if (!empty($item['mes_ano'])) {
                  $partes = explode('-', $item['mes_ano']);
                  if (count($partes) === 2) {
                    $mes_ano_formatado = $partes[1] . '/' . $partes[0];
                  }
                }
              ?>
              <tr>
                <td><?= htmlspecialchars($item['nome']) ?></td>
                <td><?= htmlspecialchars($item['quantidade']) ?></td>
                <td><?= formatar_moeda($item['valor_unitario']) ?></td>
                <td><?= formatar_moeda($valor_total) ?></td>
                <td><?= htmlspecialchars($mes_ano_formatado) ?></td>
                <td class="acoes-tabela">
                  <a href="estoque?editar=<?= urlencode($item['id']) ?>" class="btn btn-pequeno btn-editar">Editar</a>
                  <a href="estoque?excluir=<?= urlencode($item['id']) ?>" class="btn btn-pequeno btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este item?');">Excluir</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>