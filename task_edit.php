<?php
require_once __DIR__ . '/../src/helpers.php';
Auth::requireAuth();
require_once __DIR__ . '/../src/TaskRepository.php';
$repo = new TaskRepository();
$user = Auth::user();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) redirect('/tasks.php');
$task = $repo->getById($id);
if (!$task) redirect('/tasks.php');

$pdo = Database::getConnection();
$users = $pdo->query('SELECT id, name FROM users ORDER BY name')->fetchAll();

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
      'assignee_user_id' => $_POST['assignee_user_id'] !== '' ? (int)$_POST['assignee_user_id'] : null
    ];
    $repo->update($id, $data);
    $task = $repo->getById($id);
    $message = 'Tarefa atualizada';
  }
}
?><!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Editar tarefa</title>
  <link rel="stylesheet" href="/assets/styles.css" />
</head>
<body>
  <div class="nav">
    <a href="/">Início</a>
    <a href="/tasks.php">Tarefas</a>
    <span style="margin-left:auto;">Olá, <?= h($user['name']) ?> | <a href="/logout.php">Sair</a></span>
  </div>
  <div class="container">
    <div class="card">
      <h2>Editar tarefa</h2>
      <?php if ($message): ?><p style="color:#16a34a;"><?= h($message) ?></p><?php endif; ?>
      <?php if ($error): ?><p style="color:#b91c1c;"><?= h($error) ?></p><?php endif; ?>
      <form method="post">
        <label>Título</label>
        <input class="input" type="text" name="title" value="<?= h($task['title']) ?>" required />
        <label class="mt-2">Descrição</label>
        <textarea class="input" name="description" rows="3"><?= h($task['description']) ?></textarea>
        <div class="row mt-2">
          <div style="flex:1;">
            <label>Prioridade</label>
            <select name="priority" class="input">
              <?= select_options(['low'=>'Baixa','medium'=>'Média','high'=>'Alta'], $task['priority']) ?>
            </select>
          </div>
          <div style="flex:1;">
            <label>Prazo</label>
            <input class="input" type="date" name="due_date" value="<?= h($task['due_date']) ?>" />
          </div>
        </div>
        <div class="row mt-2">
          <div style="flex:1;">
            <label>Status</label>
            <select name="status" class="input">
              <?= select_options(['backlog'=>'Backlog','in_progress'=>'Em progresso','in_review'=>'Em revisão','in_test'=>'Em teste','blocked'=>'Bloqueado','done'=>'Concluído'], $task['status']) ?>
            </select>
          </div>
          <div style="flex:1;">
            <label>Responsável</label>
            <select name="assignee_user_id" class="input">
              <option value="">—</option>
              <?php foreach ($users as $u): ?>
                <option value="<?= $u['id'] ?>" <?= ($task['assignee_user_id'] == $u['id']) ? 'selected' : '' ?>><?= h($u['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <button class="btn mt-4" type="submit">Salvar</button>
        <a class="btn secondary mt-4" href="/tasks.php">Voltar</a>
      </form>
    </div>
  </div>
</body>
</html>