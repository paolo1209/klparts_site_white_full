<?php
$page_title='Crear cuenta'; require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; ensure_session();
$err=''; if($_SERVER['REQUEST_METHOD']==='POST'){ if(!csrf_check($_POST['csrf']??'')){ die('CSRF'); }
$name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $pass=$_POST['password']??''; $phone=trim($_POST['phone']??'');
if(!$name||!$email||!$pass){ $err='Completa todos los campos.'; } else { $pdo=db(); $st=$pdo->prepare('SELECT id FROM users WHERE email=?'); $st->execute([$email]);
if($st->fetch()){ $err='Ya existe una cuenta con ese email.'; } else { $hash=password_hash($pass,PASSWORD_BCRYPT); $pdo->prepare('INSERT INTO users(name,email,password_hash,role,phone) VALUES (?,?,?,?,?)')->execute([$name,$email,$hash,'customer',$phone]);
$st=$pdo->prepare('SELECT * FROM users WHERE email=?'); $st->execute([$email]); $_SESSION['user']=$st->fetch(); header('Location: '.url('index.php')); exit; }}} include __DIR__.'/../partials/header.php'; ?>
<h2>Crear cuenta</h2><?php if($err): ?><div class="alert"><?= h($err) ?></div><?php endif; ?>
<form class="card" method="post" style="max-width:520px"><input type="hidden" name="csrf" value="<?= csrf_token() ?>">
<label>Nombre completo<input class="input" name="name" required></label><label>Email<input class="input" type="email" name="email" required></label>
<label>Teléfono<input class="input" name="phone"></label><label>Contraseña<input class="input" type="password" name="password" required></label>
<button class="btn primary" style="margin-top:8px">Crear cuenta</button></form><?php include __DIR__.'/../partials/footer.php'; ?>