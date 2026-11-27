<?php $pageTitle = $pageTitle ?? 'Administração'; require __DIR__.'/../includes/header.php'; ?>
<div class="admin-nav d-flex flex-wrap gap-2 mb-4">
<a href="<?= APP_URL ?>/admin/index.php">Painel</a>
<a href="<?= APP_URL ?>/admin/produtos.php">Produtos</a>
<a href="<?= APP_URL ?>/admin/pedidos.php">Pedidos</a>
<a href="<?= APP_URL ?>/index.php">Ver loja</a>
</div>
