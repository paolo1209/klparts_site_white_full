<?php
$page_title='Carrito'; require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/cart.php'; require_login(url('cart.php'));
include __DIR__.'/partials/header.php';
$items=cart_items(); $sub=0; foreach($items as $it){ $sub += $it['qty']*$it['price']; }
$promos = $_SESSION['promo_discounts'] ?? [];
$promo_total = 0; foreach($promos as $d){ $promo_total += $d['amount']; }
$subtotal = max(0, $sub - $promo_total);
$ship=shipping_get();
?>
<h2>Carrito</h2>
<form class="card" method="post" action="set_shipping.php" style="margin-bottom:12px">
  <div class="row">
    <label><input type="radio" name="method" value="pickup" <?= $ship['method']==='pickup'?'checked':'' ?>> Retiro en tienda</label>
    <label><input type="radio" name="method" value="delivery" <?= $ship['method']==='delivery'?'checked':'' ?> style="margin-left:18px"> Delivery</label>
  </div>
  <button class="btn" style="margin-top:8px">Actualizar</button>
  <p class="muted" style="margin-top:6px">Delivery: S/ 10 (gratis desde S/ 150).</p>
</form>
<div class="checkout-steps"><span class="step active">1 Carrito</span><span class="step">2 Datos</span><span class="step">3 Pago</span></div>
<?php if(!$items): ?><div class="alert">Tu carrito está vacío.</div><?php else: ?>
<table class="table"><thead><tr><th>Producto</th><th>SKU</th><th>Cant.</th><th>Precio</th><th>Subtotal</th><th></th></tr></thead><tbody>
<?php foreach($items as $it): $line=$it['qty']*$it['price']; ?>
<tr>
  <td><?= h($it['name']) ?></td><td><?= h($it['sku']) ?></td><td><?= (int)$it['qty'] ?></td><td><?= money($it['price']) ?></td><td><?= money($line) ?></td>
  <td>
    <form method="post" action="cart_remove.php" onsubmit="return confirm('Quitar este producto?')">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="item_id" value="<?= (int)$it['item_id'] ?>">
      <input type="hidden" name="product_id" value="<?= (int)$it['id'] ?>">
      <button class="btn">Eliminar</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
<?php if($promo_total>0): ?>
<tr><td colspan="4" style="text-align:right"><strong>Descuentos</strong></td><td><strong>-<?= money($promo_total) ?></strong></td><td></td></tr>
<?php endif; ?>
<tr><td colspan="4" style="text-align:right"><strong>Subtotal</strong></td><td><strong><?= money($subtotal) ?></strong></td><td></td></tr>
</tbody></table>
<div class="row" style="margin-top:10px"><a class="btn" href="<?= url('index.php') ?>">← Seguir comprando</a><a class="btn primary" href="<?= url('checkout_info.php') ?>">Continuar</a></div>
<?php endif; ?>
<?php include __DIR__.'/partials/footer.php'; ?>