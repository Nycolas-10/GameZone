<?php
require_once __DIR__ . '/config/config.php';
require_login();
$cart = $_SESSION['carrinho'] ?? [];
if (!$cart) { set_flash('Adicione produtos antes de finalizar a compra.', 'warning'); redirect('carrinho.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $payment = $_POST['pagamento'] ?? '';
    if (!in_array($payment, ['PIX','Boleto','Cartão'], true)) {
        set_flash('Selecione uma forma de pagamento válida.', 'danger'); redirect('checkout.php');
    }
    $pdo = db();
    try {
        $pdo->beginTransaction();
        $total = 0; $products = [];
        $lock = $pdo->prepare('SELECT id,nome,preco,estoque FROM produtos WHERE id=? FOR UPDATE');
        foreach ($cart as $id => $qty) {
            $lock->execute([(int)$id]); $p = $lock->fetch();
            if (!$p || (int)$p['estoque'] < (int)$qty || (int)$qty < 1) throw new RuntimeException('Estoque insuficiente para um dos produtos. Atualize seu carrinho.');
            $p['quantidade'] = (int)$qty; $total += (float)$p['preco'] * (int)$qty; $products[] = $p;
        }
        $order = $pdo->prepare('INSERT INTO pedidos (usuario_id,pagamento,total) VALUES (?,?,?)');
        $order->execute([current_user()['id'], $payment, $total]);
        $orderId = (int)$pdo->lastInsertId();
        $itemInsert = $pdo->prepare('INSERT INTO pedido_itens (pedido_id,produto_id,quantidade,preco_unitario) VALUES (?,?,?,?)');
        $stockUpdate = $pdo->prepare('UPDATE produtos SET estoque=estoque-? WHERE id=? AND estoque>=?');
        foreach ($products as $p) {
            $itemInsert->execute([$orderId,$p['id'],$p['quantidade'],$p['preco']]);
            $stockUpdate->execute([$p['quantidade'],$p['id'],$p['quantidade']]);
            if ($stockUpdate->rowCount() !== 1) throw new RuntimeException('Não foi possível atualizar o estoque.');
        }
        $pdo->commit();
        $_SESSION['carrinho'] = [];
        $_SESSION['ultimo_pedido'] = $orderId;
        redirect('checkout.php?sucesso=1');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        set_flash($e instanceof PDOException ? 'Não foi possível concluir o pedido.' : $e->getMessage(), 'danger');
        redirect('checkout.php');
    }
}
$pageTitle = 'Checkout'; require __DIR__ . '/includes/header.php';
if (isset($_GET['sucesso'])):
?>
<div class="content-panel text-center py-5"><div style="font-size:56px">✓</div><h1>Pedido confirmado!</h1><p class="muted">Seu pedido #<?= (int)($_SESSION['ultimo_pedido'] ?? 0) ?> foi registrado. O pagamento foi simulado para esta atividade.</p><a href="<?= APP_URL ?>/index.php" class="btn btn-purple">Voltar à loja</a></div>
<?php else:
$ids = array_keys($cart); $marks = implode(',', array_fill(0,count($ids),'?'));
$stmt = db()->prepare("SELECT id,nome,preco,estoque FROM produtos WHERE id IN ($marks)"); $stmt->execute($ids); $rows=$stmt->fetchAll(); $total=0;
foreach($rows as $r){$total += (float)$r['preco'] * (int)$cart[$r['id']];}
?>
<h1 class="section-title mt-0">Finalizar compra</h1>
<div class="row g-4"><div class="col-lg-7"><div class="content-panel">
<h4>Forma de pagamento</h4><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="form-check my-3"><input class="form-check-input" type="radio" name="pagamento" id="pix" value="PIX" checked><label class="form-check-label" for="pix">PIX</label></div>
<div class="form-check my-3"><input class="form-check-input" type="radio" name="pagamento" id="boleto" value="Boleto"><label class="form-check-label" for="boleto">Boleto</label></div>
<div class="form-check my-3"><input class="form-check-input" type="radio" name="pagamento" id="cartao" value="Cartão"><label class="form-check-label" for="cartao">Cartão</label></div>
<p class="small-note">Pagamento demonstrativo: nenhuma cobrança real será realizada.</p><button class="btn btn-purple">Confirmar pedido</button></form>
</div></div><div class="col-lg-5"><div class="content-panel"><h4>Resumo</h4><?php foreach($rows as $r): ?><div class="d-flex justify-content-between py-2 border-bottom"><span><?= e($r['nome']) ?> × <?= (int)$cart[$r['id']] ?></span><span><?= money((float)$r['preco']*(int)$cart[$r['id']]) ?></span></div><?php endforeach; ?><div class="d-flex justify-content-between mt-3"><strong>Total</strong><strong class="price"><?= money($total) ?></strong></div></div></div></div>
<?php endif; require __DIR__ . '/includes/footer.php'; ?>
