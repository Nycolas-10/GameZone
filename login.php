<?php
require_once __DIR__ . '/config/config.php';
if (current_user()) redirect('index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf(); $email=trim($_POST['email']??''); $password=$_POST['senha']??'';
    $stmt=db()->prepare('SELECT id,nome,email,senha,tipo FROM usuarios WHERE email=?'); $stmt->execute([$email]); $user=$stmt->fetch();
    if($user && password_verify($password,$user['senha'])){
        session_regenerate_id(true); unset($user['senha']); $_SESSION['user']=$user;
        redirect($user['tipo']==='admin'?'admin/index.php':'index.php');
    } else $error='E-mail ou senha incorretos.';
}
$pageTitle='Entrar'; require __DIR__.'/includes/header.php';
?>
<div class="auth-box content-panel"><h1 class="h3 mb-4">Entrar na GameZone</h1>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label class="form-label">E-mail</label><input class="form-control mb-3" type="email" name="email" required>
<label class="form-label">Senha</label><input class="form-control mb-3" type="password" name="senha" required>
<button class="btn btn-purple w-100">Entrar</button></form>
<p class="small-note mt-3 mb-0">Conta de demonstração: admin@gamezone.com / password</p>
<p class="small-note mt-2">Não tem conta? <a href="<?= APP_URL ?>/cadastro.php">Cadastre-se</a></p></div>
<?php require __DIR__.'/includes/footer.php'; ?>
