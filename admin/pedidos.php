<?php
require __DIR__.'/_auth.php';
$orders=db()->query('SELECT p.*,u.nome cliente,u.email FROM pedidos p JOIN usuarios u ON u.id=p.usuario_id ORDER BY p.data_pedido DESC')->fetchAll();
$selected=null;$items=[];
if(isset($_GET['id'])){$stmt=db()->prepare('SELECT p.*,u.nome cliente,u.email FROM pedidos p JOIN usuarios u ON u.id=p.usuario_id WHERE p.id=?');$stmt->execute([(int)$_GET['id']]);$selected=$stmt->fetch();if($selected){$stmt=db()->prepare('SELECT pi.*,pr.nome FROM pedido_itens pi JOIN produtos pr ON pr.id=pi.produto_id WHERE pi.pedido_id=?');$stmt->execute([$selected['id']]);$items=$stmt->fetchAll();}}
require __DIR__.'/header.php';
?>
<h1 class="section-title mt-0">Pedidos</h1>
<?php if($selected): ?><div class="content-panel mb-4"><div class="d-flex justify-content-between"><h4>Pedido #<?= $selected['id'] ?></h4><a href="<?= APP_URL ?>/admin/pedidos.php">Voltar</a></div><p class="muted">Cliente: <?= e($selected['cliente']) ?> (<?= e($selected['email']) ?>)<br>Data: <?= e($selected['data_pedido']) ?><br>Pagamento: <?= e($selected['pagamento']) ?></p>
<table class="table"><thead><tr><th>Item</th><th>Quantidade</th><th>Preço unitário</th><th>Subtotal</th></tr></thead><tbody><?php foreach($items as $it): ?><tr><td><?= e($it['nome']) ?></td><td><?= (int)$it['quantidade'] ?></td><td><?= money($it['preco_unitario']) ?></td><td><?= money((float)$it['preco_unitario']*(int)$it['quantidade']) ?></td></tr><?php endforeach; ?></tbody></table><div class="text-end price">Total: <?= money($selected['total']) ?></div></div><?php endif; ?>
<div class="content-panel"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Pedido</th><th>Cliente</th><th>Data</th><th>Pagamento</th><th>Total</th><th></th></tr></thead><tbody>
<?php foreach($orders as $o): ?><tr><td>#<?= $o['id'] ?></td><td><?= e($o['cliente']) ?></td><td><?= e($o['data_pedido']) ?></td><td><?= e($o['pagamento']) ?></td><td><?= money($o['total']) ?></td><td><a class="btn btn-sm btn-outline-light" href="?id=<?= $o['id'] ?>">Detalhes</a></td></tr><?php endforeach; ?>
<?php if(!$orders): ?><tr><td colspan="6" class="muted">Ainda não há pedidos.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
