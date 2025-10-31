<?php
// Simple read-only Kanban preview from docs/trello-import.csv
// No auth required; intended for quick visualization.

function normalize_header($h) {
  $h = strtolower(trim($h));
  $h = str_replace([' ', '-'], '', $h);
  if ($h === 'listname' || $h === 'list') return 'list';
  if ($h === 'title' || $h === 'cardname' || $h === 'name') return 'title';
  if ($h === 'description' || $h === 'desc') return 'description';
  if ($h === 'labels' || $h === 'label' || $h === 'tag' || $h === 'tags') return 'labels';
  if ($h === 'due' || $h === 'duedate' || $h === 'due_date') return 'due';
  return $h;
}

$root = dirname(__DIR__);
$csvPath = $root . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'trello-import.csv';
$error = null;
$columns = [];
$rows = [];

if (!file_exists($csvPath)) {
  $error = 'Arquivo CSV não encontrado em docs/trello-import.csv.';
} else {
  if (($fh = fopen($csvPath, 'r')) !== false) {
    $header = fgetcsv($fh, 0, ',');
    if ($header === false) {
      $error = 'CSV sem cabeçalho.';
    } else {
      foreach ($header as $i => $h) {
        $columns[$i] = normalize_header($h);
      }
      while (($data = fgetcsv($fh, 0, ',')) !== false) {
        $row = [];
        foreach ($data as $i => $val) {
          $key = $columns[$i] ?? ('col' . $i);
          $row[$key] = $val;
        }
        $rows[] = $row;
      }
      fclose($fh);
    }
  } else {
    $error = 'Não foi possível abrir o CSV.';
  }
}

// Group by list
$groups = [];
foreach ($rows as $r) {
  $list = trim($r['list'] ?? 'Sem lista');
  if (!isset($groups[$list])) $groups[$list] = [];
  $groups[$list][] = $r;
}

$preferredOrder = [
  'Backlog',
  'Pronto para iniciar',
  'Em progresso',
  'Em revisão',
  'Em teste/UAT',
  'Bloqueado',
  'Concluído',
];

// Build ordered list keys
$ordered = [];
foreach ($preferredOrder as $name) {
  if (isset($groups[$name])) $ordered[$name] = $groups[$name];
}
foreach ($groups as $name => $cards) {
  if (!isset($ordered[$name])) $ordered[$name] = $cards;
}

function render_labels($labelsStr) {
  $labelsStr = trim((string)$labelsStr);
  if ($labelsStr === '') return '';
  $parts = preg_split('/[,;|]/', $labelsStr);
  $out = '';
  foreach ($parts as $p) {
    $p = trim($p);
    if ($p === '') continue;
    $out .= '<span class="badge">' . htmlspecialchars($p) . '</span>';
  }
  return $out;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kanban Demo (CSV)</title>
  <link rel="stylesheet" href="assets/styles.css" />
  <style>
    .kanban-wrapper { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; align-items: start; }
    .kanban-column { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; box-shadow: 0 1px 2px rgba(0,0,0,0.04); }
    .kanban-column h2 { font-size: 1rem; padding: 10px 12px; margin: 0; border-bottom: 1px solid #eef2f7; color: #374151; }
    .kanban-list { padding: 10px; }
    .card { background: #fafafa; border: 1px solid #ececec; border-radius: 8px; padding: 10px; margin-bottom: 10px; box-shadow: 0 1px 1px rgba(0,0,0,0.03); }
    .card h3 { margin: 0 0 6px 0; font-size: 0.95rem; color: #111827; }
    .card p { margin: 0; font-size: 0.9rem; color: #4b5563; }
    .meta { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 8px; }
    .badge { display: inline-block; background: #eef2ff; color: #3730a3; border: 1px solid #e0e7ff; border-radius: 999px; padding: 2px 8px; font-size: 0.75rem; }
    .due { display: inline-block; background: #fff7ed; color: #9a3412; border: 1px solid #fde68a; border-radius: 6px; padding: 2px 8px; font-size: 0.75rem; }
    .topbar { display:flex; align-items:center; justify-content:space-between; margin-bottom: 16px; }
    .topbar a { color:#2563eb; text-decoration:none; }
    .topbar a:hover { text-decoration:underline; }
    .empty { color: #6b7280; font-size: 0.9rem; }
  </style>
</head>
<body>
  <main class="container">
    <div class="topbar">
      <h1>Kanban Demo (CSV)</h1>
      <a href="/">Voltar</a>
    </div>
    <?php if ($error): ?>
      <div class="card">
        <h3>Não foi possível carregar o CSV</h3>
        <p><?php echo htmlspecialchars($error); ?></p>
      </div>
    <?php else: ?>
      <div class="kanban-wrapper">
        <?php foreach ($ordered as $listName => $cards): ?>
          <section class="kanban-column">
            <h2><?php echo htmlspecialchars($listName); ?></h2>
            <div class="kanban-list">
              <?php if (empty($cards)): ?>
                <div class="empty">Sem cards</div>
              <?php else: ?>
                <?php foreach ($cards as $c): ?>
                  <article class="card">
                    <h3><?php echo htmlspecialchars(trim($c['title'] ?? 'Sem título')); ?></h3>
                    <?php if (!empty($c['description'])): ?>
                      <p><?php echo nl2br(htmlspecialchars(trim($c['description']))); ?></p>
                    <?php endif; ?>
                    <div class="meta">
                      <?php echo render_labels($c['labels'] ?? ''); ?>
                      <?php if (!empty($c['due'])): ?>
                        <span class="due">Vencimento: <?php echo htmlspecialchars($c['due']); ?></span>
                      <?php endif; ?>
                    </div>
                  </article>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </section>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>