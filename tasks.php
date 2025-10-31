<?php
require_once __DIR__ . '/../src/helpers.php';
Auth::requireAuth();
require_once __DIR__ . '/../src/TaskRepository.php';
$repo = new TaskRepository();
$user = Auth::user();

$message = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  if ($title === '') { $error = 'Título é obrigatório'; }
  else {
    $data = [
      'title' => $title,
      'description' => $_POST['description'] ?? '',
      'priority' => $_POST['priority'] ?? 'medium',
      'due_date' => $_POST['due_date'] ?? null,
      'status' => $_POST['status'] ?? 'backlog',
      'assignee_user_id' => $_POST['assignee_user_id'] !== '' ? (int)$_POST['assignee_user_id'] : null,
      'created_by_user_id' => $user['id']
    ];
    $repo->create($data);
    $message = 'Tarefa criada';
  }
}

// Filtros
$filters = [
  'status' => $_GET['status'] ?? '',
  'priority' => $_GET['priority'] ?? '',
  'assignee_user_id' => $_GET['assignee_user_id'] ?? '',
  'query' => $_GET['q'] ?? ''
];
if ($filters['assignee_user_id'] === '') unset($filters['assignee_user_id']);

// Lista de usuários p/ atribuição
$pdo = Database::getConnection();
$users = $pdo->query('SELECT id, name FROM users ORDER BY name')->fetchAll();
$tasks = $repo->list($filters);

function priorityLabel($p) { return ['low'=>'Baixa','medium'=>'Média','high'=>'Alta'][$p] ?? $p; }
function statusLabel($s) {
  return [
    'backlog' => 'Backlog',
    'in_progress' => 'Em progresso',
    'in_review' => 'Em revisão',
    'in_test' => 'Em teste',
    'blocked' => 'Bloqueado',
    'done' => 'Concluído'
  ][$s] ?? $s;
}
?><!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tarefas</title>
  <link rel="stylesheet" href="/assets/styles.css" />
</head>
<body>
  <div class="nav">
    <a href="/">Início</a>
    <a href="/kanban.php">Kanban</a>
    <span style="margin-left:auto;">Olá, <?= h($user['name']) ?> | <a href="/logout.php">Sair</a></span>
  </div>
  <div class="container">
    <div class="grid grid-2">
      <div class="card">
        <h2>Nova tarefa</h2>
        <?php if ($message): ?><p style="color:#16a34a;"><?= h($message) ?></p><?php endif; ?>
        <?php if ($error): ?><p style="color:#b91c1c;"><?= h($error) ?></p><?php endif; ?>
        <form method="post">
          <label>Título</label>
          <input class="input" type="text" name="title" required />
          <label class="mt-2">Descrição</label>
          <textarea class="input" name="description" rows="3"></textarea>
          <div class="row mt-2">
            <div style="flex:1;">
              <label>Prioridade</label>
              <select name="priority" class="input">
                <?= select_options(['low'=>'Baixa','medium'=>'Média','high'=>'Alta'], 'medium') ?>
              </select>
            </div>
            <div style="flex:1;">
              <label>Prazo</label>
              <input class="input" type="date" name="due_date" />
            </div>
          </div>
          <div class="row mt-2">
            <div style="flex:1;">
              <label>Status</label>
              <select name="status" class="input">
                <?= select_options(['backlog'=>'Backlog','in_progress'=>'Em progresso','in_review'=>'Em revisão','in_test'=>'Em teste','blocked'=>'Bloqueado','done'=>'Concluído'], 'backlog') ?>
              </select>
            </div>
            <div style="flex:1;">
              <label>Responsável</label>
              <select name="assignee_user_id" class="input">
                <option value="">—</option>
                <?php foreach ($users as $u): ?>
                  <option value="<?= $u['id'] ?>"><?= h($u['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <button class="btn mt-4" type="submit">Criar</button>
        </form>
      </div>
      <div class="card">
        <h2>Filtros</h2>
        <form method="get">
          <div class="row">
            <div style="flex:1;">
              <label>Status</label>
              <select name="status" class="input">
                <option value="">Todos</option>
                <?= select_options(['backlog'=>'Backlog','in_progress'=>'Em progresso','in_review'=>'Em revisão','in_test'=>'Em teste','blocked'=>'Bloqueado','done'=>'Concluído'], $filters['status']) ?>
              </select>
            </div>
            <div style="flex:1;">
              <label>Prioridade</label>
              <select name="priority" class="input">
                <option value="">Todas</option>
                <?= select_options(['low'=>'Baixa','medium'=>'Média','high'=>'Alta'], $filters['priority']) ?>
              </select>
            </div>
          </div>
          <div class="row mt-2">
            <div style="flex:1;">
              <label>Responsável</label>
              <select name="assignee_user_id" class="input">
                <option value="">Todos</option>
                <?php foreach ($users as $u): ?>
                  <option value="<?= $u['id'] ?>" <?= ($filters['assignee_user_id'] ?? '') == $u['id'] ? 'selected' : '' ?>><?= h($u['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div style="flex:1;">
              <label>Busca</label>
              <input class="input" type="text" name="q" value="<?= h($filters['query']) ?>" placeholder="Título ou descrição" />
            </div>
          </div>
          <button class="btn mt-4" type="submit">Aplicar</button>
          <a class="btn secondary mt-4" href="/tasks.php">Limpar</a>
        </form>
      </div>
    </div>

    <div class="card mt-4">
      <h2>Lista de tarefas</h2>
      <table style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th style="text-align:left; padding:8px; border-bottom:1px solid #e5e7eb;">Título</th>
            <th style="text-align:left; padding:8px; border-bottom:1px solid #e5e7eb;">Responsável</th>
            <th style="text-align:left; padding:8px; border-bottom:1px solid #e5e7eb;">Prioridade</th>
            <th style="text-align:left; padding:8px; border-bottom:1px solid #e5e7eb;">Status</th>
            <th style="text-align:left; padding:8px; border-bottom:1px solid #e5e7eb;">Prazo</th>
            <th style="text-align:left; padding:8px; border-bottom:1px solid #e5e7eb;">Ações</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($tasks as $t): ?>
          <tr>
            <td style="padding:8px;">
              <div class="title"><?= h($t['title']) ?></div>
              <?php if ($t['description']): ?><div style="color:#666; font-size:12px;"><?= h($t['description']) ?></div><?php endif; ?>
            </td>
            <td style="padding:8px;"><?= h($t['assignee_name'] ?? '—') ?></td>
            <td style="padding:8px;"><span class="badge priority-<?= h($t['priority']) ?>"><?= h(priorityLabel($t['priority'])) ?></span></td>
            <td style="padding:8px;"><?= h(statusLabel($t['status'])) ?></td>
            <td style="padding:8px;"><?= h($t['due_date'] ?? '—') ?></td>
            <td style="padding:8px;">
              <a class="btn link" href="/task_edit.php?id=<?= $t['id'] ?>">Editar</a>
              <a class="btn link" href="/task_delete.php?id=<?= $t['id'] ?>" onclick="return confirm('Excluir esta tarefa?')">Excluir</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>