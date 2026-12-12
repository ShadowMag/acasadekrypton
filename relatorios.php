<?php
session_start();
require 'functions.php';
verificar_sessao();

$dados = ler_json('db.json');
if (!isset($dados['adocoes']) || !is_array($dados['adocoes'])) {
  $dados['adocoes'] = [];
}
if (!isset($dados['estoque']) || !is_array($dados['estoque'])) {
  $dados['estoque'] = [];
}

$animais = ler_json('animais.json');
$adotantes = ler_json('adotantes.json');

$erro = '';
$sucesso = '';

// Excluir registro de adoção
if (isset($_GET['excluir'])) {
  $id_excluir = $_GET['excluir'];
  $dados['adocoes'] = array_values(array_filter($dados['adocoes'], function ($ad) use ($id_excluir) {
    return $ad['id'] !== $id_excluir;
  }));
  salvar_json('db.json', $dados);
  header('Location: relatorios');
  exit;
}

// Processar novo vínculo de adoção
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $animal_id = trim($_POST['animal_id'] ?? '');
  $adotante_id = trim($_POST['adotante_id'] ?? '');
  $data_adocao = trim($_POST['data_adocao'] ?? '');

  if ($animal_id === '' || $adotante_id === '' || $data_adocao === '') {
    $erro = 'Preencha todos os campos para registrar a adoção.';
  } else {
    $dados['adocoes'][] = [
      'id' => gerar_id(),
      'animal_id' => $animal_id,
      'adotante_id' => $adotante_id,
      'data_adocao' => $data_adocao,
    ];
    salvar_json('db.json', $dados);
    $sucesso = 'Adoção registrada com sucesso.';
    $dados = ler_json('db.json');
    if (!isset($dados['adocoes']) || !is_array($dados['adocoes'])) {
      $dados['adocoes'] = [];
    }
    if (!isset($dados['estoque']) || !is_array($dados['estoque'])) {
      $dados['estoque'] = [];
    }
  }
}

function buscar_por_id($lista, $id) {
  foreach ($lista as $item) {
    if ($item['id'] === $id) {
      return $item;
    }
  }
  return null;
}

// Filtro do Relatório de Gastos
$mes_ano_selecionado = trim($_GET['mes_ano'] ?? '');
$estoque_filtrado = $dados['estoque'];
if ($mes_ano_selecionado !== '') {
  $estoque_filtrado = array_values(array_filter($dados['estoque'], function ($item) use ($mes_ano_selecionado) {
    return isset($item['mes_ano']) && $item['mes_ano'] === $mes_ano_selecionado;
  }));
}

$total_geral_gastos = 0;
foreach ($estoque_filtrado as $item) {
  $total_geral_gastos += (float)($item['quantidade'] ?? 0) * (float)($item['valor_unitario'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Relatórios — AdotaPet</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="layout">
  <?php include 'sidebar.php'; ?>
  <main class="conteudo">
    <div class="page-header">
      <h1>📊 Relatórios</h1>
      <p>Visualize relatórios e estatísticas do abrigo.</p>
    </div>

    <?php if ($erro): ?>
      <div class="alerta alerta-erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <?php if ($sucesso): ?>
      <div class="alerta alerta-sucesso"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <div class="card">
      <h2>Vincular Animal a Adotante</h2>
      <?php if (empty($animais) || empty($adotantes)): ?>
        <p>É necessário ter ao menos um animal e um adotante cadastrados para registrar uma adoção.</p>
      <?php else: ?>
        <form method="POST" action="relatorios" class="form">
          <div class="form-group">
            <label for="animal_id">Animal</label>
            <select id="animal_id" name="animal_id" required>
              <option value="" selected disabled>Selecione um animal...</option>
              <?php foreach ($animais as $a): ?>
                <option value="<?= htmlspecialchars($a['id']) ?>"><?= htmlspecialchars($a['nome']) ?> (<?= htmlspecialchars($a['especie']) ?> - <?= htmlspecialchars($a['raca']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="adotante_id">Adotante</label>
            <select id="adotante_id" name="adotante_id" required>
              <option value="" selected disabled>Selecione um adotante...</option>
              <?php foreach ($adotantes as $ad): ?>
                <option value="<?= htmlspecialchars($ad['id']) ?>"><?= htmlspecialchars($ad['nome']) ?> (<?= htmlspecialchars($ad['email']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="data_adocao">Data da Adoção</label>
            <input type="date" id="data_adocao" name="data_adocao" required>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Registrar Adoção</button>
          </div>
        </form>
      <?php endif; ?>
    </div>

    <div class="card">
      <h2>Relatório de Adoções</h2>
      <?php if (empty($dados['adocoes'])): ?>
        <div class="empty-state">
          <div class="empty-icon">📊</div>
          <h2>Nenhuma adoção registrada</h2>
          <p>Utilize o formulário acima para vincular um animal a um adotante.</p>
        </div>
      <?php else: ?>
        <table class="tabela">
          <thead>
            <tr>
              <th>Nome do Animal</th>
              <th>Espécie</th>
              <th>Raça</th>
              <th>Nome do Adotante</th>
              <th>Email do Adotante</th>
              <th>Data da Adoção</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($dados['adocoes'] as $adocao): ?>
              <?php
                $animal = buscar_por_id($animais, $adocao['animal_id']);
                $adotante = buscar_por_id($adotantes, $adocao['adotante_id']);
                $data_formatada = $adocao['data_adocao'];
                $timestamp = strtotime($adocao['data_adocao']);
                if ($timestamp !== false) {
                  $data_formatada = date('d/m/Y', $timestamp);
                }
              ?>
              <tr>
                <td><?= $animal ? htmlspecialchars($animal['nome']) : '—' ?></td>
                <td><?= $animal ? htmlspecialchars($animal['especie']) : '—' ?></td>
                <td><?= $animal ? htmlspecialchars($animal['raca']) : '—' ?></td>
                <td><?= $adotante ? htmlspecialchars($adotante['nome']) : '—' ?></td>
                <td><?= $adotante ? htmlspecialchars($adotante['email']) : '—' ?></td>
                <td><?= htmlspecialchars($data_formatada) ?></td>
                <td class="acoes">
                  <a href="relatorios?excluir=<?= urlencode($adocao['id']) ?>" class="btn btn-small btn-excluir" onclick="return confirm('Deseja realmente excluir este registro de adoção?');">Excluir</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <div class="card">
      <h2>Relatório de Gastos</h2>
      <form method="GET" action="relatorios" class="form filtro-form">
        <div class="form-group">
          <label for="mes_ano">Selecione o Mês/Ano</label>
          <input type="month" id="mes_ano" name="mes_ano" value="<?= htmlspecialchars($mes_ano_selecionado) ?>">
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Filtrar</button>
          <?php if ($mes_ano_selecionado !== ''): ?>
            <a href="relatorios" class="btn btn-secondary">Limpar Filtro</a>
          <?php endif; ?>
        </div>
      </form>

      <?php if (empty($estoque_filtrado)): ?>
        <div class="empty-state">
          <div class="empty-icon">📦</div>
          <h2>Nenhum item encontrado</h2>
          <p><?= $mes_ano_selecionado !== '' ? 'Não há itens de estoque cadastrados para o período selecionado.' : 'Não há itens de estoque cadastrados.' ?></p>
        </div>
      <?php else: ?>
        <table class="tabela">
          <thead>
            <tr>
              <th>Nome</th>
              <th>Quantidade</th>
              <th>Valor Unitário</th>
              <th>Valor Total</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($estoque_filtrado as $item): ?>
              <?php $valor_total_item = (float)($item['quantidade'] ?? 0) * (float)($item['valor_unitario'] ?? 0); ?>
              <tr>
                <td><?= htmlspecialchars($item['nome']) ?></td>
                <td><?= htmlspecialchars($item['quantidade']) ?></td>
                <td><?= formatar_moeda($item['valor_unitario']) ?></td>
                <td><?= formatar_moeda($valor_total_item) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="3" style="text-align:right;"><strong>Total Geral</strong></td>
              <td><strong><?= formatar_moeda($total_geral_gastos) ?></strong></td>
            </tr>
          </tfoot>
        </table>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>