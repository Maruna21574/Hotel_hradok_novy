<?php
require __DIR__ . '/inc/bootstrap.php';
global $AMENITIES, $AMENITY_ORDER, $SERVICES, $SERVICE_ORDER, $ROOMS, $SITE;

$slug = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['slug'] ?? ''));
if (!isset($AMENITIES[$slug])) { include ROOT . '/404.php'; exit; }
$a = $AMENITIES[$slug];
$pad = fn(int $n) => str_pad((string)$n, 2, '0', STR_PAD_LEFT);
$heroImg = $a['img'] . '-' . $pad($a['hero']);

$meta = [
    'title' => $a['title'], 'desc' => $a['desc'], 'path' => '/vybavenie/' . $slug, 'og' => $heroImg,
    'crumbs' => [['Vybavenie', '/vybavenie'], [$a['name']]],
];
$pos = array_search($slug, $AMENITY_ORDER, true);
$prev = $AMENITIES[$AMENITY_ORDER[($pos + count($AMENITY_ORDER) - 1) % count($AMENITY_ORDER)]]; $prevK = $AMENITY_ORDER[($pos + count($AMENITY_ORDER) - 1) % count($AMENITY_ORDER)];
$nextK = $AMENITY_ORDER[($pos + 1) % count($AMENITY_ORDER)]; $next = $AMENITIES[$nextK];

$related = array_filter($SERVICE_ORDER, fn($sk) => in_array($slug, $SERVICES[$sk]['rel'], true));

include ROOT . '/inc/header.php';
page_hero(e($a['name']), $a['lead'], $heroImg, [['Vybavenie', '/vybavenie'], [$a['name']]], 'Vybavenie hotela', $a['name'] . ' v Hoteli Hrádok');
?>

<section class="section">
  <div class="container split split--top">
    <div class="split__text">
      <p class="eyebrow" data-reveal><?= e($a['name']) ?></p>
      <h2 class="h2" data-reveal>Priestor len <em>pre vašu skupinu</em></h2>
      <?php foreach ($a['text'] as $i => $t): ?><p<?= $i === 0 ? ' class="lead"' : '' ?> data-reveal><?= e($t) ?></p><?php endforeach; ?>
      <?php if ($related): ?>
        <p class="used-for" data-reveal><strong>Využijete pri:</strong>
          <?php foreach ($related as $sk): ?><a class="chip" href="/sluzby/<?= e($sk) ?>"><?= e($SERVICES[$sk]['name']) ?></a><?php endforeach; ?>
        </p>
      <?php endif; ?>
    </div>
    <div class="features features--2" >
      <?php foreach ($a['features'] as $i => $f): ?>
        <article class="feature feature--compact" data-reveal style="--d:<?= $i * 70 ?>ms"><span class="feature__icon"><?= icon($f[0]) ?></span><h3><?= e($f[1]) ?></h3><p><?= e($f[2]) ?></p></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($slug === 'ubytovanie'): ?>
<section class="section section--sand" id="izby">
  <div class="container">
    <header class="section-head" data-reveal>
      <p class="eyebrow">Prehľad izieb a kapacít</p>
      <h2 class="h2">12 izieb, <em>39 lôžok</em> a 4 prístelky</h2>
    </header>
    <div class="table-wrap" data-reveal>
      <table class="rooms">
        <caption class="sr-only">Prehľad izieb a kapacít hotela Hrádok</caption>
        <thead><tr><th scope="col">Izba</th><th scope="col">Typ</th><th scope="col">Zloženie postelí</th><th scope="col" class="num">Lôžka</th><th scope="col" class="num">Prístelka</th></tr></thead>
        <tbody>
          <?php $tb = $te = 0; foreach ($ROOMS as $r): $tb += $r[3]; $te += $r[4]; ?>
            <tr><th scope="row">Izba č. <?= $r[0] ?></th><td data-label="Typ"><?= e($r[1]) ?></td><td data-label="Postele"><?= e($r[2]) ?></td><td class="num" data-label="Lôžka"><?= $r[3] ?></td><td class="num" data-label="Prístelka"><?= $r[4] ?: '–' ?></td></tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot><tr><th scope="row" colspan="3">Celková kapacita</th><td class="num"><?= $tb ?></td><td class="num"><?= $te ?></td></tr></tfoot>
      </table>
    </div>
    <div class="callout" data-reveal>
      <span class="callout__icon"><?= icon('home') ?></span>
      <div><h3>Potrebujete väčšiu kapacitu ubytovania?</h3><p>V prípade záujmu o väčší počet ubytovaných spolupracujeme s neďaleko vzdialeným Penziónom Eso (25 izieb, 50 pevných lôžok).</p></div>
      <div class="callout__btns"><a class="btn btn--dark" href="/konfigurator?krok=4&typ=svadba">Rozdeliť hostí do izieb</a><a class="btn btn--outline" href="/rezervacia">Opýtať sa na ubytovanie</a></div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section<?= $slug === 'ubytovanie' ? '' : ' section--sand' ?>">
  <div class="container">
    <header class="section-head" data-reveal>
      <p class="eyebrow">Fotogaléria</p>
      <h2 class="h2"><?= e($a['name']) ?> <em>v obrazoch</em></h2>
    </header>
    <?php
    $imgs = [];
    for ($i = 1; $i <= $a['count']; $i++) $imgs[] = [$a['img'] . '-' . $pad($i), $a['name'] . ' v Hoteli Hrádok – fotografia ' . $i];
    gallery($imgs);
    ?>
  </div>
</section>

<section class="section section--tight">
  <div class="container pager">
    <a class="pager__link" href="/vybavenie/<?= e($prevK) ?>"><small><?= icon('chevron-left') ?> Predchádzajúce</small><strong><?= e($prev['name']) ?></strong></a>
    <a class="pager__link pager__link--next" href="/vybavenie/<?= e($nextK) ?>"><small>Ďalšie <?= icon('chevron-right') ?></small><strong><?= e($next['name']) ?></strong></a>
  </div>
</section>

<?php cta_band(); ?>
<?php include ROOT . '/inc/footer.php'; ?>
