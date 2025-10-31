<?php
require_once __DIR__ . '/../src/helpers.php';
Auth::requireAuth();
require_once __DIR__ . '/../src/TaskRepository.php';
$repo = new TaskRepository();
$user = Auth::user();

$statuses = [
  'backlog' => 'Backlog',
  'in_progress' => 'Em progresso',
  'in_review' => 'Em revisão',
  'in_test' => 'Em teste',
  'blocked' => 'Bloqueado',
  'done' => 'Concluído'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['id'] ?? 0);
  $status = $_POST['status'] ?? 'backlog';
  if ($id > 0 && isset($statuses[$status])) {
    $task = $repo->getById($id);
    if ($task) {
      $repo->update($id, [
        'title' => $task['title'],
        'description' => $task['description'],
        'priority' => $task['priority'],
        'due_date' => $task['due_date'],
        'status' => $status,
        'assignee_user_id' => $task['assignee_user_id']
      ]);
    }
  }
  redirect('/kanban.php');
}

?><!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kanban</title>
  <link rel="stylesheet" href="/assets/styles.css" />
</head>
<body>
  <div class="nav">
    <a href="/">Início</a>
    <a href="/tasks.php">Tarefas</a>
    <span style="margin-left:auto;">Olá, <?= h($user['name']) ?> | <a href="/logout.php">Sair</a></span>
  </div>
  <div class="container">
    <div class="kanban">
      <?php foreach ($statuses as $key => $label): ?>
        <?php $items = $repo->listByStatus($key); ?>
        <div class="col">
          <h3><?= h($label) ?> (<?= count($items) ?>)</h3>
          <?php foreach ($items as $t): ?>
            <div class="task">
              <div class="title"><?= h($t['title']) ?></div>
              <?php if ($t['assignee_name']): ?><div class="badge">Resp.: <?= h($t['assignee_name']) ?></div><?php endif; ?>
              <div style="font-size:12px; color:#666; margin-top:4px;">Prazo: <?= h($t['due_date'] ?? '—') ?></div>
              <div class="actions">
                <form method="post" style="display:flex; gap:6px;">
                  <input type="hidden" name="id" value="<?= $t['id'] ?>" />
                  <select name="status" class="input">
                    <?= select_options($statuses, $t['status']) ?>
                  </select>
                  <button class="btn" type="submit">Mover</button>
                </form>
                <a class="btn link" href="/task_edit.php?id=<?= $t['id'] ?>">Editar</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>