<?php
require_once __DIR__ . '/config/config.php';
if (current_user()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['nome'] ?? ''); $email = trim($_POST['email'] ?? ''); $password = $_POST['senha'] ?? '';
    if ($name === '' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password) < 6) $error = 'Preencha os campos corretamente. A senha deve ter pelo menos 6 caracteres.';
    else {
        try {
            $stmt = db()->prepare('INSERT INTO usuarios (nome,email,senha,tipo) VALUES (?,?,?,?)');
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),'cliente']);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id'=>(int)db()->lastInsertId(),'nome'=>$name,'email'=>$email,'tipo'=>'cliente'];
            redirect('index.php');
        } catch (PDOException $e) { $error = 'Este e-mail já está cadastrado ou não foi possível criar a conta.'; }
    }
}
$pageTitle='Cadastro'; require __DIR__.'/includes/header.php';
?>
<div class="auth-box content-panel"><h1 class="h3 mb-4">Criar conta</h1>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label class="form-label">Nome</label><input class="form-control mb-3" name="nome" required maxlength="120" value="<?= e($_POST['nome'] ?? '') ?>">
<label class="form-label">E-mail</label><input class="form-control mb-3" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
<label class="form-label">Senha</label><input class="form-control mb-3" type="password" name="senha" minlength="6" required>
<button class="btn btn-purple w-100">Cadastrar</button></form><p class="small-note mt-3 mb-0">Já tem conta? <a href="<?= APP_URL ?>/login.php">Entrar</a></p></div>
<?php require __DIR__.'/includes/footer.php'; ?>
