<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Início';
$search = trim($_GET['q'] ?? '');
$category = (int)($_GET['categoria'] ?? 0);
$categories = db()->query('SELECT id,nome FROM categorias ORDER BY nome')->fetchAll();

$sql = 'SELECT p.*, c.nome AS categoria FROM produtos p JOIN categorias c ON c.id=p.categoria_id WHERE 1=1';
$params = [];
if ($search !== '') { $sql .= ' AND p.nome LIKE :q'; $params['q'] = "%{$search}%"; }
if ($category > 0) { $sql .= ' AND p.categoria_id = :categoria'; $params['categoria'] = $category; }
$sql .= ' ORDER BY p.id DESC';
$stmt = db()->prepare($sql); $stmt->execute($params); $products = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="row align-items-center">
    <div class="col-lg-8">
      <p class="text-uppercase fw-bold mb-2" style="color:#c5a8ff">Sua próxima partida começa aqui</p>
      <h1>Encontre seus próximos jogos e acessórios.</h1>
      <p class="mt-3 mb-4">Na GameZone você encontra produtos para montar seu espaço gamer e aproveitar cada partida.</p>
      <a href="#catalogo" class="btn btn-purple px-4">Ver produtos</a>
    </div>
    <div class="col-lg-4 d-none d-lg-block text-end"><span style="font-size:100px">🎮</span></div>
  </div>
</section>
<section id="catalogo">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <h2 class="section-title mt-0">Produtos em destaque</h2>
    <span class="muted"><?= count($products) ?> produto(s) encontrado(s)</span>
  </div>
  <form class="row g-2 mb-4" method="get">
    <div class="col-md-7"><input class="form-control" type="search" name="q" placeholder="Buscar produto..." value="<?= e($search) ?>"></div>
    <div class="col-md-3"><select class="form-select" name="categoria"><option value="0">Todas as categorias</option>
      <?php foreach ($categories as $cat): ?><option value="<?= $cat['id'] ?>" <?= $category===(int)$cat['id']?'selected':'' ?>><?= e($cat['nome']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-purple">Filtrar</button></div>
  </form>
  <div class="row g-3">
    <?php foreach ($products as $product): ?>
      <div class="col-sm-6 col-lg-4 col-xl-3">
        <article class="card product-card">
          <img class="product-img" src="<?= e($product['imagem'] ?: 'https://placehold.co/600x400/222238/ffffff?text=GameZone') ?>" alt="<?= e($product['nome']) ?>">
          <div class="card-body d-flex flex-column">
            <span class="small muted"><?= e($product['categoria']) ?></span>
            <h5 class="mt-1"><?= e($product['nome']) ?></h5>
            <p class="small flex-grow-1"><?= e(mb_strimwidth($product['descricao'],0,90,'...')) ?></p>
            <div class="price mb-3"><?= money($product['preco']) ?></div>
            <a class="btn btn-outline-light btn-sm" href="<?= APP_URL ?>/produto.php?id=<?= $product['id'] ?>">Ver produto</a>
          </div>
        </article>
      </div>
    <?php endforeach; ?>
    <?php if (!$products): ?><div class="col-12"><div class="content-panel text-center muted">Nenhum produto encontrado.</div></div><?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
