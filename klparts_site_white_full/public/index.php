<?php
$page_title='Inicio';
require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/db.php'; require_once __DIR__.'/../lib/cart.php';
include __DIR__.'/partials/header.php';
$pdo=db();
$q=trim($_GET['q']??''); $cat_id=isset($_GET['cat'])?(int)$_GET['cat']:0;
$cats=$pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll();
$promos=$pdo->query("SELECT id,name,description,image_url,discount_percent FROM promotions WHERE is_active=1 ORDER BY id DESC")->fetchAll();
$sql="SELECT p.*,c.name as category FROM products p LEFT JOIN categories c ON c.id=p.category_id"; $where=[];$params=[];
if($q!==''){ $like='%'.$q.'%'; $where[]="(p.name LIKE ? OR p.sku LIKE ? OR p.brand LIKE ?)"; $params=[$like,$like,$like]; }
if($cat_id>0){ $where[]="p.category_id=?"; $params[]=$cat_id; }
if($where){ $sql.=' WHERE '.implode(' AND ',$where); }
$sql.=" ORDER BY p.id DESC LIMIT 12"; $st=$pdo->prepare($sql); $st->execute($params); $items=$st->fetchAll();
?>
<div class="hero">
  <aside class="sidebar">
    <h3>Promociones</h3>
    <?php if($promos): ?>
    <div class="promo-wrap" id="promoWrap">
      <div class="promo-slider" id="promoSlider">
        <?php foreach($promos as $p): ?>
          <div class="promo-card">
            <div><?php if(!empty($p['image_url'])): ?><img src="<?= url($p['image_url']) ?>" alt=""><?php endif; ?></div>
            <div>
              <h4><?= h($p['name']) ?></h4>
              <div class="muted" style="margin:4px 0"><?= h($p['description']) ?></div>
              <?php if($p['discount_percent']>0): ?><div class="badge">Descuento: <?= (float)$p['discount_percent'] ?>%</div><?php endif; ?>
              <div style="margin-top:8px"><a class="btn" href="<?= url('promo_add.php?pid='.(int)$p['id'].'&return='.urlencode($_SERVER['REQUEST_URI'])) ?>">Agregar promo</a></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="promo-nav">
        <button type="button" onclick="promoPrev()">‹</button>
        <button type="button" onclick="promoNext()">›</button>
      </div>
    </div>
    <script>
      let promoIndex=0;
      const slider=document.getElementById('promoSlider');
      function renderPromo(){ slider.style.transform='translateX(' + (-promoIndex*100) + '%)'; slider.style.transition='transform .3s ease'; }
      function promoPrev(){ promoIndex=Math.max(0,promoIndex-1); renderPromo(); }
      function promoNext(){ const total=slider.children.length; promoIndex=Math.min(total-1,promoIndex+1); renderPromo(); }
      renderPromo();
    </script>
    <?php else: ?><div class="muted">No hay promociones activas.</div><?php endif; ?>
    <hr>
    <h3>Categorías</h3>
    <ul style="list-style:none;padding-left:0;margin:6px 0">
      <li><a href="<?= url('index.php') ?>" class="badge">Todas</a></li>
      <?php foreach($cats as $c): ?><li style="margin-top:6px"><a class="badge" href="<?= url('index.php?cat='.(int)$c['id']) ?>"><?= h($c['name']) ?><?= $cat_id===(int)$c['id']?' ★':'' ?></a></li><?php endforeach; ?>
    </ul>
  </aside>
  <section>
    <div class="card" style="margin-bottom:12px">
      <form class="row" action="index.php" method="get" style="gap:8px">
        <input class="input" type="text" name="q" placeholder="Buscar por pieza, marca o código OEM…" value="<?= h($q) ?>"><?php if($cat_id): ?><input type="hidden" name="cat" value="<?= (int)$cat_id ?>"><?php endif; ?>
        <button class="btn primary">Buscar</button>
      </form>
    </div>
    <div class="grid">
      <?php foreach($items as $p): ?>
      <div class="card">
        <div class="product-img">
          <?php if(!empty($p['image_url'])): ?><img src="<?= url($p['image_url']) ?>" alt="" style="max-width:100%;max-height:100%;object-fit:contain;border-radius:8px"><?php else: ?><?= h($p['sku']) ?><?php endif; ?>
        </div>
        <h3><?= h($p['name']) ?></h3>
        <div class="muted"><?= h($p['brand']) ?> · <?= h($p['category']??'Sin categoría') ?></div>
        <div class="price"><?= money($p['price']) ?></div>
        <?php if(current_user() && current_user()['role']!=='admin'): ?>
          <form action="cart_add.php" method="post" class="row" style="gap:8px;margin-top:8px">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
            <input type="hidden" name="return" value="<?= h($_SERVER['REQUEST_URI']) ?>">
            <input class="input" type="number" name="qty" min="1" value="1" style="max-width:90px">
            <button class="btn primary" type="submit">Añadir</button>
          </form>
        <?php else: ?><div class="muted" style="margin-top:8px">Inicia sesión para comprar.</div><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>
<div class="section card" id="quienessomos"><h2>¿Quiénes somos?</h2><p>Somos <?= h(COMPANY_NAME) ?>, especialistas en repuestos automotrices para Lima Norte. Atendemos a talleres y particulares con stock inmediato y asesoría experta.</p></div>
<div class="section card" id="politicas"><h2>Políticas</h2><p><strong>Ventas:</strong> precios en soles; stock sujeto a confirmación.</p><p><strong>Cambios/Devoluciones:</strong> 7 días con boleta/factura y sin uso.</p><p><strong>Privacidad:</strong> tus datos se usan solo para atención y entrega.</p></div>
<?php include __DIR__.'/partials/footer.php'; ?>