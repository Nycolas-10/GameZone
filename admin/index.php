<?php
require __DIR__.'/_auth.php';
$products=(int)db()->query('SELECT COUNT(*) FROM produtos')->fetchColumn();
$orders=(int)db()->query('SELECT COUNT(*) FROM pedidos')->fetchColumn();
$customers=(int)db()->query("SELECT COUNT(*) FROM usuarios WHERE tipo='cliente'")->fetchColumn();
require __DIR__.'/header.php';
?>
<h1 class="section-title mt-0">Painel administrativo</h1><div class="row g-3">
<?php foreach([['Produtos',$products],['Pedidos',$orders],['Clientes',$customers]] as [$label,$value]): ?><div class="col-md-4"><div class="content-panel"><div class="muted"><?= $label ?></div><div class="display-5 fw-bold"><?= $value ?></div></div></div><?php endforeach; ?>
</div><div class="content-panel mt-4"><h4>Bem-vindo à administração</h4><p class="muted mb-0">Use o menu para cadastrar produtos e acompanhar os pedidos da loja.</p></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
