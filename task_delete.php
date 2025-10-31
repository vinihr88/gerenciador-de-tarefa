<?php
require_once __DIR__ . '/../src/helpers.php';
Auth::requireAuth();
require_once __DIR__ . '/../src/TaskRepository.php';
$repo = new TaskRepository();
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) { $repo->delete($id); }
redirect('/tasks.php');