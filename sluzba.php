<?php
require __DIR__ . '/inc/bootstrap.php';
global $SERVICES, $SERVICE_ORDER, $AMENITIES, $SITE;

$slug = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['slug'] ?? ''));
if (!isset($SERVICES[$slug])) { include ROOT . '/404.php'; exit; }
$s = $SERVICES[$slug];
$typ = ['svadby' => 'svadba', 'firmy' => 'firma', 'oslavy' => 'oslava', 'tabory' => 'tabor'][$slug];

$meta = [
    'title' => $s['title'], 'desc' => $s['desc'], 'path' => '/sluzby/' . $slug, 'og' => $s['hero'],
    'crumbs' => [['Služby', '/sluzby'], [$s['name']]],
    'schema' => [
        ['@type' => 'Service', 'name' => $s['name'] . ' – ' . SITE_NAME, 'serviceType' => $s['name'], 'description' => $s['desc'], 'provider' => ['@id' => SITE_URL . '/#hotel'], 'areaServed' => 'Malá Fatra, Turiec, Slovensko', 'url' => SITE_URL . '/sluzby/' . $slug],
        faq_schema($s['faq']),
    ],
];
$imgs = [];
foreach ($s['imgs'] as $i => $im) $imgs[] = [$im, $s['name'] . ' v Hoteli Hrádok – fotografia ' . ($i + 1)];

include ROOT . '/inc/header.php';
page_hero($s['h1'], $s['lead'], $s['hero'], [['Služby', '/sluzby'], [$s['name']]], 'Exkluzívny prenájom celého objektu', $s['name'] . ' v Hoteli Hrádok');
?>

<section class="facts">
  <div class="container facts__row">
    <div><small>Model prenájmu</small><strong>Exkluzívny a súkromný</strong></div>
    <div><small>Kapacita</small><strong>Až 80 hostí</strong></div>
    <div><small>Ubytovanie</small><strong>39 lôžok + 4 prístelky</strong></div>
    <div><small>Lokalita</small><strong>Srdce hôr, bez susedov</strong></div>
  </div>
</section>

<section class="section">
  <div class="container split split--top">
    <div class="split__text">
      <p class="eyebrow" data-reveal>Detailný popis</p>
      <h2 class="h2" data-reveal><?= e($s['name']) ?> v <em>absolútnom súkromí</em></h2>
      <?php foreach ($s['text'] as $i => $t): ?><p<?= $i === 0 ? ' class="lead"' : '' ?> data-reveal><?= e($t) ?></p><?php endforeach; ?>
      <ul class="chips" data-reveal><?php foreach ($s['chips'] as $c): ?><li><span><?= icon('check') ?><?= e($c) ?></span></li><?php endforeach; ?></ul>
      <div class="actions" data-reveal><a class="btn btn--dark btn--lg" href="/rezervacia?typ=<?= e($typ) ?>">Nezáväzný dopyt <?= icon('arrow-right') ?></a><a class="btn btn--outline btn--lg" href="tel:<?= e($SITE['phone_raw']) ?>"><?= icon('phone') ?> Zavolať</a></div>
    </div>
    <div class="split__media" data-reveal>
      <div class="frame"><?= pic($s['imgs'][0], $s['name'] . ' v Hoteli Hrádok', ['sizes' => '(min-width:900px) 45vw, 92vw']) ?></div>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container">
    <header class="section-head" data-reveal><p class="eyebrow">Čo je súčasťou</p><h2 class="h2">Všetko pre <em><?= e(mb_strtolower($s['name'])) ?></em> na jednom mieste</h2></header>
    <div class="features features--3">
      <?php foreach ($s['features'] as $i => $f): ?>
        <article class="feature" data-reveal style="--d:<?= ($i % 3) * 80 ?>ms"><span class="feature__icon"><?= icon($f[0]) ?></span><h3><?= e($f[1]) ?></h3><p><?= e($f[2]) ?></p></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <header class="section-head" data-reveal><p class="eyebrow">Fotogaléria</p><h2 class="h2">Ako to u nás <em>vyzerá</em></h2></header>
    <?php gallery($imgs, 'gallery--wide'); ?>
  </div>
</section>

<section class="section section--sand">
  <div class="container">
    <header class="section-head section-head--row" data-reveal>
      <div><p class="eyebrow">Priestory</p><h2 class="h2">Čo využijete <em>pri tejto akcii</em></h2></div>
      <a class="link-arrow" href="/vybavenie">Všetko vybavenie <?= icon('arrow-right') ?></a>
    </header>
    <div class="cards4">
      <?php foreach ($s['rel'] as $i => $k): $a = $AMENITIES[$k]; $im = $a['img'] . '-' . str_pad((string)$a['hero'], 2, '0', STR_PAD_LEFT); ?>
        <a class="event-card event-card--sm" href="/vybavenie/<?= e($k) ?>" data-reveal style="--d:<?= $i * 70 ?>ms">
          <?= pic($im, $a['name'] . ' v Hoteli Hrádok', ['sizes' => '(min-width:1100px) 24vw, (min-width:640px) 48vw, 92vw']) ?>
          <span class="event-card__body"><span class="event-card__icon"><?= icon($a['icon']) ?></span><span class="event-card__title"><?= e($a['name']) ?></span></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container faq-wrap">
    <header class="section-head" data-reveal><p class="eyebrow">Časté otázky</p><h2 class="h2"><?= e($s['name']) ?> – <em>čo vás zaujíma</em></h2></header>
    <?php faq_block($s['faq'], 'faq-' . $slug); ?>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <p class="eyebrow" data-reveal>Ďalšie služby</p>
    <ul class="chips chips--big">
      <?php foreach ($SERVICE_ORDER as $k): if ($k === $slug) continue; ?><li><a href="/sluzby/<?= e($k) ?>"><?= icon($SERVICES[$k]['icon']) ?><?= e($SERVICES[$k]['name']) ?></a></li><?php endforeach; ?>
    </ul>
  </div>
</section>

<?php cta_band('Poďme naplánovať váš termín', 'Napíšte nám dátum a počet hostí. Pripravíme nezáväznú ponuku na mieru.'); ?>
<?php include ROOT . '/inc/footer.php'; ?>
