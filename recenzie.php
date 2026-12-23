<?php
require __DIR__ . '/inc/bootstrap.php';
global $SITE;
$revs = reviews_approved(); $rs = reviews_stats();
$gUrl = $SITE['google_url'] ?: 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($SITE['maps_q']);
$meta = [
    'title' => 'Recenzie hostí | Hotel Hrádok, Malá Fatra',
    'desc'  => 'Prečítajte si skúsenosti hostí, ktorí si prenajali celý Hotel Hrádok pre svadbu, firemnú akciu alebo oslavu. Napíšte aj vy svoju recenziu.',
    'path'  => '/recenzie', 'og' => 'hotel-den',
    'crumbs' => [['Recenzie']],
];
include ROOT . '/inc/header.php';
page_hero('Čo o nás <em>hovoria hostia</em>', 'Úprimné skúsenosti ľudí, ktorí u nás oslavovali, pracovali a oddychovali.', 'svadba-3', [['Recenzie']], 'Recenzie', 'Svadba pri Hoteli Hrádok');
?>
<section class="section">
  <div class="container">
    <?php if ($revs): ?>
    <div class="rating rating--page" data-reveal>
      <b><?= e(number_format($rs['avg'], 1, ',', '')) ?></b>
      <div><?= stars_html((int)round($rs['avg'])) ?><small><?= (int)$rs['count'] ?> hodnotení<?= $rs['google'] ? ' na Google' : '' ?></small></div>
      <a class="btn btn--dark" href="<?= e($gUrl) ?>" target="_blank" rel="noopener noreferrer">Recenzie na Google <?= icon('arrow-up-right') ?></a>
    </div>
    <div class="review-wall">
      <?php foreach ($revs as $i => $r): ?>
        <article class="review-card" data-reveal style="--d:<?= ($i % 3) * 70 ?>ms">
          <?= stars_html((int)$r['rating']) ?>
          <p>„<?= e($r['text']) ?>“</p>
          <footer><?= avatar_html($r) ?><span><b><?= e($r['name']) ?></b><small><?= e(source_label($r)) ?><?= !empty($r['event']) ? ' · ' . e($r['event']) : '' ?></small></span>
            <?php if (!empty($r['url'])): ?><a class="review-card__link" href="<?= e($r['url']) ?>" target="_blank" rel="noopener noreferrer nofollow" aria-label="Pôvodná recenzia"><?= icon('arrow-up-right') ?></a><?php endif; ?></footer>
        </article>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <p class="lead center" data-reveal>Zatiaľ tu nie sú žiadne recenzie. Buďte prvý, kto napíše svoju skúsenosť.</p>
    <?php endif; ?>
  </div>
</section>
<section class="section section--sand" id="napisat">
  <div class="container form-narrow">
    <header class="section-head" data-reveal>
      <p class="eyebrow">Vaša skúsenosť</p>
      <h2 class="h2">Napíšte <em>recenziu</em></h2>
      <p>Bol(a) ste u nás? Podeľte sa o skúsenosť s ďalšími hosťami. Recenziu pred zverejnením skontrolujeme.</p>
    </header>
    <div class="form-card form-card--plain" data-reveal><?php include ROOT . '/inc/review-form.php'; ?></div>
  </div>
</section>
<?php include ROOT . '/inc/footer.php'; ?>
