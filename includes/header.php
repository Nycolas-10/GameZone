<?php
require_once __DIR__ . '/../config/config.php';
$pageTitle = $pageTitle ?? 'GameZone';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | GameZone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= APP_URL ?>/index.php"><span class="brand-mark">G</span> GameZone</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/index.php">Início</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/carrinho.php">Carrinho</a></li>
        <?php if (current_user()): ?>
          <?php if (current_user()['tipo'] === 'admin'): ?><li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/admin/index.php">Administração</a></li><?php endif; ?>
          <li class="nav-item"><span class="nav-link small">Olá, <?= e(current_user()['nome']) ?></span></li>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="<?= APP_URL ?>/logout.php">Sair</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/login.php">Entrar</a></li>
          <li class="nav-item"><a class="btn btn-purple btn-sm" href="<?= APP_URL ?>/cadastro.php">Criar conta</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php if ($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
    <?= e($flash['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
