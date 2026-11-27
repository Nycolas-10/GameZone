<?php
require_once __DIR__ . '/config/config.php';
$_SESSION['carrinho'] ??= [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['acao'] ?? '';
    $id = (int)($_POST['produto_id'] ?? 0);
    if ($action === 'adicionar') {
        $quantity = max(1, (int)($_POST['quantidade'] ?? 1));
        $stmt = db()->prepare('SELECT estoque FROM produtos WHERE id=?'); $stmt->execute([$id]); $stock = $stmt->fetchColumn();
        if ($stock === false || (int)$stock < $quantity) set_flash('Quantidade indisponível em estoque.', 'warning');
        else {
            $current = (int)($_SESSION['carrinho'][$id] ?? 0);
            if ($current + $quantity > (int)$stock) set_flash('A quantidade total ultrapassa o estoque disponível.', 'warning');
            else { $_SESSION['carrinho'][$id] = $current + $quantity; set_flash('Produto adicionado ao carrinho.'); }
        }
    } elseif ($action === 'atualizar') {
        foreach (($_POST['quantidades'] ?? []) as $productId => $qty) {
            $productId = (int)$productId; $qty = (int)$qty;
            $stmt = db()->prepare('SELECT estoque FROM produtos WHERE id=?'); $stmt->execute([$productId]); $stock = $stmt->fetchColumn();
            if ($stock === false || $qty <= 0) unset($_SESSION['carrinho'][$productId]);
            else $_SESSION['carrinho'][$productId] = min($qty, (int)$stock);
        }
        set_flash('Carrinho atualizado.');
    } elseif ($action === 'remover') {
        unset($_SESSION['carrinho'][$id]); set_flash('Produto removido do carrinho.');
    }
    redirect('carrinho.php');
}

$items = []; $total = 0;
if ($_SESSION['carrinho']) {
    $ids = array_keys($_SESSION['carrinho']);
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT * FROM produtos WHERE id IN ($marks)"); $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $p) {
        $qty = min((int)$_SESSION['carrinho'][$p['id']], (int)$p['estoque']);
        if ($qty < 1) { unset($_SESSION['carrinho'][$p['id']]); continue; }
        $_SESSION['carrinho'][$p['id']] = $qty;
        $p['quantidade'] = $qty; $p['subtotal'] = $qty * (float)$p['preco']; $total += $p['subtotal']; $items[] = $p;
    }
}
$pageTitle = 'Carrinho'; require __DIR__ . '/includes/header.php';
?>
<h1 class="section-title mt-0">Meu carrinho</h1>
<?php if (!$items): ?><div class="content-panel text-center"><p class="muted">Seu carrinho está vazio.</p><a class="btn btn-purple" href="<?= APP_URL ?>/index.php">Continuar comprando</a></div>
<?php else: ?>
<form method="post">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="acao" value="atualizar">
  <div class="content-panel">
    <div class="table-responsive"><table class="table align-middle">
      <thead><tr><th>Produto</th><th>Preço</th><th style="width:130px">Quantidade</th><th>Subtotal</th><th></th></tr></thead>
      <tbody><?php foreach ($items as $item): ?><tr>
        <td><?= e($item['nome']) ?></td><td><?= money($item['preco']) ?></td>
        <td><input class="form-control" type="number" min="0" max="<?= (int)$item['estoque'] ?>" name="quantidades[<?= $item['id'] ?>]" value="<?= $item['quantidade'] ?>"></td>
        <td><?= money($item['subtotal']) ?></td>
        <td><button class="btn btn-sm btn-outline-danger" type="submit" form="remove-<?= $item['id'] ?>">Remover</button></td>
      </tr><?php endforeach; ?></tbody>
    </table></div>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3"><button class="btn btn-outline-light">Atualizar quantidades</button><div class="text-end"><div class="muted">Total</div><div class="price fs-3"><?= money($total) ?></div><a class="btn btn-purple mt-2" href="<?= APP_URL ?>/checkout.php">Ir para o checkout</a></div></div>
  </div>
</form>
<?php foreach ($items as $item): ?><form id="remove-<?= $item['id'] ?>" method="post" class="d-none"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="acao" value="remover"><input type="hidden" name="produto_id" value="<?= $item['id'] ?>"></form><?php endforeach; ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
