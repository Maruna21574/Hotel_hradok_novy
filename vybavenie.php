<?php
require __DIR__ . '/inc/bootstrap.php';
global $AMENITIES, $AMENITY_ORDER;
$meta = [
    'title' => 'Vybavenie hotela – wellness, vináreň, herňa, záhrada | Hotel Hrádok',
    'desc'  => 'Vybavenie Hotela Hrádok: wellness so saunou a vírivkou, vináreň, bar, spoločenská miestnosť, jedáleň, kuchyňa, herňa, detský kútik a záhrada s ohniskom. Všetko len pre vašu skupinu.',
    'path'  => '/vybavenie', 'og' => 'wellness-03',
    'crumbs' => [['Vybavenie']],
    'schema' => [['@type' => 'ItemList', 'name' => 'Vybavenie Hotela Hrádok', 'itemListElement' => array_map(fn($k, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => SITE_URL . '/vybavenie/' . $k, 'name' => $AMENITIES[$k]['name']], $AMENITY_ORDER, array_keys($AMENITY_ORDER))]],
];
include ROOT . '/inc/header.php';
page_hero('Vybavenie <em>objektu</em>', 'Desať priestorov, ktoré počas pobytu patria výhradne vašej skupine – od wellness až po ohnisko v záhrade.', 'zahrada-04', [['Vybavenie']], 'Všetko pod jednou strechou', 'Zastrešené posedenie s krbom v záhrade hotela');
?>
<section class="section">
  <div class="container">
    <div class="amenity-list">
      <?php foreach ($AMENITY_ORDER as $i => $k): $a = $AMENITIES[$k]; $im = $a['img'] . '-' . str_pad((string)$a['hero'], 2, '0', STR_PAD_LEFT); ?>
        <a class="amenity <?= $i % 2 ? 'amenity--rev' : '' ?>" href="/vybavenie/<?= e($k) ?>" data-reveal>
          <span class="amenity__img"><?= pic($im, $a['name'] . ' v Hoteli Hrádok', ['sizes' => '(min-width:900px) 50vw, 92vw']) ?></span>
          <span class="amenity__body">
            <span class="amenity__num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <span class="amenity__icon"><?= icon($a['icon']) ?></span>
            <h2><?= e($a['name']) ?></h2>
            <p><?= e($a['short']) ?></p>
            <span class="link-arrow">Zobraziť viac <?= icon('arrow-right') ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php cta_band('Chcete si priestory pozrieť naživo?', 'Dohodnite si obhliadku alebo nám pošlite dopyt na váš termín.'); ?>
<?php include ROOT . '/inc/footer.php'; ?>
