<?php
require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/db.php'; require_login(url('auth/login.php'));
$code=$_GET['code']??''; if(!$code){ header('Location: '.url('index.php')); exit; }
$pdo=db(); $st=$pdo->prepare("SELECT * FROM orders WHERE order_code=?"); $st->execute([$code]); $order=$st->fetch(); if(!$order){ header('Location: '.url('index.php')); exit; }
$page_title='Pago con Yape'; include __DIR__.'/partials/header.php';
?>
<div class="card" style="max-width:680px;margin:0 auto">
  <h2>Pago con Yape</h2>
  <p>Código de pedido: <strong><?= h($order['order_code']) ?></strong></p>
  <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:center">
    <img src="<?= url('assets/yape_qr.png') ?>" alt="QR Yape" style="width:220px;height:220px;object-fit:contain;border:1px solid var(--border);border-radius:12px;background:#fff">
    <div style="flex:1;min-width:240px">
      <div class="yape-amount">Monto: <?= money($order['total']) ?></div>
      <p class="muted" style="margin:8px 0 14px">Escanea el QR con Yape y realiza el pago por el monto exacto.</p>
      <form class="card" method="post" action="pay_yape_confirm.php">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="code" value="<?= h($order['order_code']) ?>">
        <label><strong>Ingresa tu código de validación (3 dígitos):</strong></label>
        <div class="code-3"><input type="text" name="d1" maxlength="1" pattern="[0-9]" required><input type="text" name="d2" maxlength="1" pattern="[0-9]" required><input type="text" name="d3" maxlength="1" pattern="[0-9]" required></div>
        <button class="btn primary" type="submit">Pago completado</button>
      </form>
      <p class="muted" style="margin-top:10px">Después de enviar, cambiaremos tu estado a <strong>Pago en verificación</strong>. Podrás ver el avance en <a href="<?= url('track.php') ?>">Seguimiento</a>.</p>
    </div>
  </div>
</div>
<?php include __DIR__.'/partials/footer.php'; ?>