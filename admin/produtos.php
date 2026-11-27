<?php
require __DIR__.'/_auth.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf(); $action=$_POST['action']??'';
    if($action==='delete'){ $stmt=db()->prepare('DELETE FROM produtos WHERE id=?'); $stmt->execute([(int)$_POST['id']]); set_flash('Produto excluído.'); redirect('admin/produtos.php'); }
    $id=(int)($_POST['id']??0); $category=(int)($_POST['categoria_id']??0); $name=trim($_POST['nome']??''); $description=trim($_POST['descricao']??''); $price=(float)str_replace(',','.',$_POST['preco']??'0'); $stock=(int)($_POST['estoque']??0); $image=trim($_POST['imagem']??'');
    if($name===''||$category<1||$price<0||$stock<0){set_flash('Confira os dados do produto.','danger');redirect('admin/produtos.php');}
    if($id){$stmt=db()->prepare('UPDATE produtos SET categoria_id=?,nome=?,descricao=?,preco=?,estoque=?,imagem=? WHERE id=?');$stmt->execute([$category,$name,$description,$price,$stock,$image,$id]);set_flash('Produto atualizado.');}
    else{$stmt=db()->prepare('INSERT INTO produtos (categoria_id,nome,descricao,preco,estoque,imagem) VALUES (?,?,?,?,?,?)');$stmt->execute([$category,$name,$description,$price,$stock,$image]);set_flash('Produto cadastrado.');}
    redirect('admin/produtos.php');
}
$edit=null;if(isset($_GET['editar'])){$stmt=db()->prepare('SELECT * FROM produtos WHERE id=?');$stmt->execute([(int)$_GET['editar']]);$edit=$stmt->fetch();}
$categories=db()->query('SELECT * FROM categorias ORDER BY nome')->fetchAll();
$products=db()->query('SELECT p.*,c.nome categoria FROM produtos p JOIN categorias c ON c.id=p.categoria_id ORDER BY p.id DESC')->fetchAll();
require __DIR__.'/header.php';
?>
<h1 class="section-title mt-0">Produtos</h1>
<div class="content-panel mb-4"><h4><?= $edit?'Editar produto':'Novo produto' ?></h4>
<form method="post" class="row g-3"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
<div class="col-md-6"><label class="form-label">Nome</label><input class="form-control" name="nome" required value="<?= e($edit['nome']??'') ?>"></div>
<div class="col-md-6"><label class="form-label">Categoria</label><select class="form-select" name="categoria_id" required><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (int)($edit['categoria_id']??0)===(int)$c['id']?'selected':'' ?>><?= e($c['nome']) ?></option><?php endforeach; ?></select></div>
<div class="col-12"><label class="form-label">Descrição</label><textarea class="form-control" name="descricao" rows="2" required><?= e($edit['descricao']??'') ?></textarea></div>
<div class="col-md-4"><label class="form-label">Preço (ex.: 99.90)</label><input class="form-control" type="number" step="0.01" min="0" name="preco" required value="<?= e((string)($edit['preco']??'')) ?>"></div>
<div class="col-md-4"><label class="form-label">Estoque</label><input class="form-control" type="number" min="0" name="estoque" required value="<?= e((string)($edit['estoque']??0)) ?>"></div>
<div class="col-md-4"><label class="form-label">URL da imagem</label><input class="form-control" name="imagem" value="<?= e($edit['imagem']??'') ?>"></div>
<div class="col-12"><button class="btn btn-purple">Salvar produto</button> <?php if($edit): ?><a class="btn btn-outline-light" href="<?= APP_URL ?>/admin/produtos.php">Cancelar</a><?php endif; ?></div></form></div>
<div class="content-panel"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Produto</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr></thead><tbody>
<?php foreach($products as $p): ?><tr><td><?= e($p['nome']) ?></td><td><?= e($p['categoria']) ?></td><td><?= money($p['preco']) ?></td><td><?= (int)$p['estoque'] ?></td><td class="d-flex gap-2"><a class="btn btn-sm btn-outline-light" href="?editar=<?= $p['id'] ?>">Editar</a><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Excluir este produto?">Excluir</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
