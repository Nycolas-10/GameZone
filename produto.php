<?php
require_once __DIR__ . '/config/config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare('SELECT p.*,c.nome AS categoria FROM produtos p JOIN categorias c ON c.id=p.categoria_id WHERE p.id=?');
$stmt->execute([$id ?: 0]); $product = $stmt->fetch();
if (!$product) { http_response_code(404); exit('Produto não encontrado.'); }
$pageTitle = $product['nome'];
require __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
  <div class="col-md-6"><img class="img-fluid rounded-4 w-100" style="max-height:440px;object-fit:cover" src="<?= e($product['imagem'] ?: 'https://placehold.co/800x600/222238/ffffff?text=GameZone') ?>" alt="<?= e($product['nome']) ?>"></div>
  <div class="col-md-6">
    <span class="muted"><?= e($product['categoria']) ?></span>
    <h1 class="mt-2"><?= e($product['nome']) ?></h1>
    <p class="price fs-3"><?= money($product['preco']) ?></p>
    <p><?= nl2br(e($product['descricao'])) ?></p>
    <p>Estoque: <?php if ((int)$product['estoque'] > 0): ?><span class="badge badge-stock"><?= (int)$product['estoque'] ?> disponível(is)</span><?php else: ?><span class="badge badge-out">Indisponível</span><?php endif; ?></p>
    <?php if ((int)$product['estoque'] > 0): ?>
      <form action="<?= APP_URL ?>/carrinho.php" method="post" class="d-flex gap-2 align-items-center">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="acao" value="adicionar"><input type="hidden" name="produto_id" value="<?= $product['id'] ?>">
        <input class="form-control" style="max-width:90px" type="number" name="quantidade" min="1" max="<?= (int)$product['estoque'] ?>" value="1">
        <button class="btn btn-purple">Adicionar ao carrinho</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
