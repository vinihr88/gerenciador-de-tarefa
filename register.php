<?php
require_once __DIR__ . '/../src/helpers.php';
Auth::initSession();
if (Auth::user()) redirect('/');

$error = null; $ok = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  if ($name === '') { $error = 'Nome é obrigatório'; }
  else {
    $res = Auth::register($name, $email, $password);
    if ($res['success']) { $ok = 'Cadastro realizado, faça login.'; }
    else { $error = $res['message']; }
  }
}
?><!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cadastro</title>
  <link rel="stylesheet" href="/assets/styles.css" />
</head>
<body>
  <div class="nav">
    <a href="/">Início</a>
    <span style="margin-left:auto;"><a href="/login.php">Entrar</a></span>
  </div>
  <div class="container">
    <div class="card">
      <h2>Cadastrar</h2>
      <?php if ($error): ?><p style="color:#b91c1c;"><?= h($error) ?></p><?php endif; ?>
      <?php if ($ok): ?><p style="color:#16a34a;"><?= h($ok) ?></p><?php endif; ?>
      <form method="post">
        <label>Nome</label>
        <input class="input" type="text" name="name" required />
        <label class="mt-3">E-mail</label>
        <input class="input" type="email" name="email" required />
        <label class="mt-3">Senha</label>
        <input class="input" type="password" name="password" required />
        <button class="btn mt-4" type="submit">Cadastrar</button>
      </form>
    </div>
  </div>
</body>
</html>