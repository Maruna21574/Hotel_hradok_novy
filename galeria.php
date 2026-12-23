<?php
require __DIR__ . '/inc/bootstrap.php';
$g = gallery_data();
$counts = [];
foreach ($g['items'] as $i) $counts[$i['cat']] = ($counts[$i['cat']] ?? 0) + 1;
$cats = array_values(array_filter($g['cats'], fn($c) => !empty($counts[$c['id']])));
$meta = [
    'title' => 'Fotogaléria – interiér, wellness, svadby | Hotel Hrádok',
    'desc'  => 'Fotogaléria Hotela Hrádok v Malej Fatre: izby, wellness, jedáleň, vináreň, záhrada, svadby, oslavy a firemné akcie.',
    'path'  => '/galeria', 'og' => 'hotel-den',
    'crumbs' => [['Galéria']],
];
include ROOT . '/inc/header.php';
page_hero('Pozrite sa <em>dovnútra</em>', 'Izby, wellness, spoločenské priestory aj atmosféra našich akcií.', 'hotel-den', [['Galéria']], 'Fotogaléria', 'Hotel Hrádok počas dňa');
?>
<section class="section">
  <div class="container">
    <div class="tabs-filter" role="tablist" aria-label="Kategórie galérie" data-filter-tabs>
      <button type="button" class="chip is-active" role="tab" aria-selected="true" data-filter="*">Všetko <small><?= count($g['items']) ?></small></button>
      <?php foreach ($cats as $c): ?><button type="button" class="chip" role="tab" aria-selected="false" data-filter="<?= e($c['id']) ?>"><?= e($c['name']) ?> <small><?= $counts[$c['id']] ?></small></button><?php endforeach; ?>
    </div>
    <div class="gallery gallery--filter" data-gallery data-filter-grid>
      <?php foreach ($g['items'] as $i => $im): ?>
        <a class="gallery__item" href="<?= e(img_url($im['img'])) ?>" data-lightbox data-caption="<?= e($im['alt']) ?>" data-cat="<?= e($im['cat']) ?>">
          <?= pic($im['img'], $im['alt'], ['sizes' => '(min-width:900px) 33vw, 50vw']) ?><span class="gallery__zoom"><?= icon('plus') ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php cta_band(); include ROOT . '/inc/footer.php'; ?>
