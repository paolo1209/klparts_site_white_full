<?php
require_once __DIR__.'/../../lib/helpers.php';
require_once __DIR__.'/../../lib/cart.php';
require_once __DIR__.'/../../lib/db.php';
$u=current_user();
$pdo=db();
$bellCount=0;
$returnCount=0;
if($u && $u['role']==='admin'){
  ensure_returns_schema();
  try{
    $pdo->exec("INSERT INTO stock_alerts(product_id, created_at, is_read)
      SELECT p.id, NOW(), 0 FROM products p
      LEFT JOIN stock_alerts s ON s.product_id=p.id AND s.is_read=0
      WHERE p.stock<10 AND s.id IS NULL");
  }catch(Exception $e){}
  $bellCount=(int)$pdo->query("SELECT COUNT(*) FROM stock_alerts WHERE is_read=0")->fetchColumn();
  try{
    $returnCount=(int)$pdo->query("SELECT COUNT(*) FROM order_returns WHERE status='pending'")->fetchColumn();
  }catch(Exception $e){$returnCount=0;}
}elseif($u){
  ensure_returns_schema();
}
?>
<!doctype html><html lang="es"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($page_title??'KLParts') ?></title>
<link rel="stylesheet" href="<?= url('assets/styles.css') ?>">
</head><body>
<div class="topbar"><div class="container"><span>Lima Norte · <?= h(COMPANY_PHONE) ?></span><span>RUC: <?= h(COMPANY_RUC) ?></span></div></div>
<div class="nav"><div class="container">
  <div class="brand">
  <a href="<?= url('index.php') ?>" class="logo-link" style="display:flex;align-items:center;gap:8px;text-decoration:none">
    <img src="<?= url('assets/logo.png') ?>" alt="KLParts" style="height:40px;border-radius:6px">
    <h1 style="margin:0;font-size:20px;color:#0f172a">KLParts</h1>
  </a>
</div>
  <div class="navlinks">
    <a href="<?= url('index.php') ?>">Inicio</a>
    <a href="<?= url('index.php#quienessomos') ?>">¿Quiénes somos?</a>
    <a href="<?= url('index.php#politicas') ?>">Políticas</a>
    <a href="<?= url('track.php') ?>">Seguimiento</a>
    <?php if($u && $u['role']==='admin'): ?>
      <a href="<?= url('admin/dashboard.php') ?>"><strong>Admin</strong></a>
      <a class="bell" href="<?= url('admin/returns.php') ?>" title="Devoluciones">↩️<?php if($returnCount>0): ?><span class="dot"><?= $returnCount ?></span><?php endif; ?></a>
      <a class="bell" href="<?= url('admin/alerts.php') ?>" title="Alertas de stock">🔔<?php if($bellCount>0): ?><span class="dot"><?= $bellCount ?></span><?php endif; ?></a>
    <?php endif; ?>
  </div>
  <div class="header-actions">
    <?php if($u): ?>
      <?php if($u['role']!=='admin'): ?>
        <?php $cc=cart_count(); ?>
        <a class="btn" href="<?= url('my_orders.php') ?>">Mis pedidos</a>
        <a class="btn" href="<?= url('cart.php') ?>" style="position:relative">🛒 Carrito
          <?php if($cc>0): ?><span style="position:absolute;top:-6px;right:-6px;background:#ef4444;color:#fff;border-radius:999px;padding:0 6px;font-size:12px;line-height:18px;min-width:18px;text-align:center"><?= $cc ?></span><?php endif; ?>
        </a>
      <?php endif; ?>
      <span class="muted">Hola, <?= h($u['name']) ?></span>
      <a class="btn" href="<?= url('auth/logout.php') ?>">Salir</a>
    <?php else: ?>
      <a class="btn" href="<?= url('auth/login.php') ?>">Ingresar</a>
      <a class="btn primary" href="<?= url('auth/register.php') ?>">Crear cuenta</a>
    <?php endif; ?>
  </div>
</div></div>
<main class="container page">
<a class="float-wa" href="<?= h(wa_link('Hola, quisiera una cotización.')) ?>">WhatsApp</a>
