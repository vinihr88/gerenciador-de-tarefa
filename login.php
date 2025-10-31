<?php
require_once __DIR__ . '/../src/helpers.php';
Auth::initSession();
if (Auth::user()) redirect('/');

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  $res = Auth::login($email, $password);
  if ($res['success']) { redirect('/'); }
  else { $error = $res['message']; }
}
?><!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login</title>
  <link rel="stylesheet" href="/assets/styles.css" />
</head>
<body>
  <div class="nav">
    <a href="/">Início</a>
    <span style="margin-left:auto;"><a href="/register.php">Cadastrar</a></span>
  </div>
  <div class="container">
    <div class="card">
      <h2>Entrar</h2>
      <?php if ($error): ?><p style="color:#b91c1c;"><?= h($error) ?></p><?php endif; ?>
      <form method="post">
        <label>E-mail</label>
        <input class="input" type="email" name="email" required />
        <label class="mt-3">Senha</label>
        <input class="input" type="password" name="password" required />
        <button class="btn mt-4" type="submit">Entrar</button>
      </form>
    </div>
  </div>
</body>
</html>