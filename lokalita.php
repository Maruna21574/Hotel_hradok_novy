<?php
require __DIR__ . '/inc/bootstrap.php';
global $SITE, $ATTRACTIONS;
$meta = [
    'title' => 'Lokalita a tipy na výlety v okolí Martina | Hotel Hrádok',
    'desc'  => 'Hotel Hrádok leží v Bystričke pod Malou Fatrou, 10 minút od Martina. Tipy na výlety: Martinské hole, Gaderská dolina, Veľká Fatra, skanzen, Turčianske Teplice a hrady.',
    'path'  => '/lokalita', 'og' => 'hotel-den',
    'crumbs' => [['Lokalita']],
];
include ROOT . '/inc/header.php';
page_hero('V srdci <em>Turčianskej záhradky</em>', 'Malebná dedinka Bystrička na úpätí Malej Fatry. Dokonalá rovnováha medzi dostupnosťou a úplným tichom.', 'hotel-den', [['Lokalita']], 'Kde nás nájdete', 'Hotel Hrádok v Bystričke pod Malou Fatrou');
?>
<section class="section">
  <div class="container">
    <div class="features features--3">
      <article class="feature" data-reveal><span class="feature__icon"><?= icon('tree') ?></span><h3>Príroda</h3><p>Situovaný medzi Veľkou dolinou a dolinou Lázky v tichom horskom prostredí.</p></article>
      <article class="feature" data-reveal style="--d:90ms"><span class="feature__icon"><?= icon('pin') ?></span><h3>Dostupnosť</h3><p>Len 10 minút od hlavnej cesty a mesta Martin.</p></article>
      <article class="feature" data-reveal style="--d:180ms"><span class="feature__icon"><?= icon('mountain') ?></span><h3>Región Turiec</h3><p>Jeden z najkrajších a turistami najvyhľadávanejších regiónov Slovenska.</p></article>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container split split--top">
    <div class="split__text" data-reveal>
      <p class="eyebrow">Poloha</p>
      <h2 class="h2">Ako sa k nám <em>dostanete</em></h2>
      <p class="lead">Hotel Hrádok sa nachádza v obci Bystrička v Malej Fatre, medzi Veľkou dolinou a dolinou Lázky. Od hlavnej cesty a mesta Martin je to približne 10 minút.</p>
      <ul class="ticks">
        <li><?= icon('check') ?>Obec Bystrička, Malá Fatra, Slovensko</li>
        <li><?= icon('check') ?>Kľudné prostredie mimo hlavnej cesty – bezpečné aj pre deti</li>
        <li><?= icon('check') ?>Navigáciu vám po kliknutí na mape otvoríme v Google Maps</li>
      </ul>
      <p>Presný príjazd a parkovanie vám radi vysvetlíme pri potvrdení rezervácie. <a href="tel:<?= e($SITE['phone_raw']) ?>"><?= e($SITE['phone']) ?></a></p>
    </div>
    <div data-reveal style="--d:100ms"><?php $mapId = 'map-loc'; include ROOT . '/inc/map.php'; ?></div>
  </div>
</section>

<?php $places = places_all(); $pc = []; foreach ($places as $pl) $pc[$pl['cat']] = ($pc[$pl['cat']] ?? 0) + 1; ?>
<section class="section" id="okolie">
  <div class="container">
    <header class="section-head" data-reveal>
      <p class="eyebrow">Tipy na výlety v okolí</p>
      <h2 class="h2">Čo vidieť a robiť <em>v Turci</em></h2>
      <p class="lead">Turistika, relax, história aj zábava – skvelý doplnok k svadbe, tímovému výjazdu či rodinnému pobytu. Kliknutím na kartu otvoríte miesto v mape.</p>
    </header>
    <div class="tabs-filter" role="tablist" aria-label="Kategórie výletov" data-filter-tabs>
      <button type="button" class="chip is-active" role="tab" aria-selected="true" data-filter="*">Všetko <small><?= count($places) ?></small></button>
      <?php foreach (places_cats() as $c): if (empty($pc[$c])) continue; ?><button type="button" class="chip" role="tab" aria-selected="false" data-filter="<?= e(strtr(mb_strtolower($c), [' ' => '-', 'ú' => 'u', 'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o'])) ?>"><?= e($c) ?> <small><?= $pc[$c] ?></small></button><?php endforeach; ?>
    </div>
    <div class="place-grid" data-filter-grid>
      <?php foreach ($places as $i => $pl): $slug = strtr(mb_strtolower($pl['cat']), [' ' => '-', 'ú' => 'u', 'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o']); ?>
        <article class="place<?= $pl['img'] ? '' : ' place--ph place--' . e($slug) ?>" data-cat="<?= e($slug) ?>">
          <a class="place__media" href="<?= e($pl['link'] ?: place_map_url($pl)) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($pl['name']) ?> – otvoriť">
            <?php if ($pl['img'] && is_file(ROOT . '/assets/img/' . $pl['img'] . '-800.webp')): ?><?= pic($pl['img'], $pl['name'], ['sizes' => '(min-width:1000px) 30vw, 90vw']) ?>
            <?php else: ?><span class="place__icon"><?= icon($pl['icon'] ?: 'mountain') ?></span><?php endif; ?>
            <span class="place__cat"><?= e($pl['tag'] ?: $pl['cat']) ?></span>
          </a>
          <?php if (!empty($pl['credit']) && $pl['img']): ?><p class="place__credit"><?php if (!empty($pl['credit_url'])): ?><a href="<?= e($pl['credit_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($pl['credit']) ?></a><?php else: ?><?= e($pl['credit']) ?><?php endif; ?></p><?php endif; ?>
          <div class="place__body">
            <h3><?= e($pl['name']) ?></h3>
            <p><?= e($pl['text']) ?></p>
            <div class="place__links">
              <a href="<?= e(place_map_url($pl)) ?>" target="_blank" rel="noopener noreferrer"><?= icon('pin') ?> V mape</a>
              <?php if ($pl['link']): ?><a href="<?= e($pl['link']) ?>" target="_blank" rel="noopener noreferrer"><?= icon('arrow-up-right') ?> Web</a><?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--forest seasons">
  <div class="container">
    <header class="section-head section-head--light" data-reveal><p class="eyebrow eyebrow--light">Celoročná prevádzka</p><h2 class="h2">Malá Fatra v <em>každom ročnom období</em></h2></header>
    <div class="seasons__grid">
      <div data-reveal><?= icon('sun') ?><h3>Leto</h3><p>Turistika, cyklistika, jazero Zelená voda, lanový park a grilovačky pri ohnisku.</p></div>
      <div data-reveal style="--d:80ms"><?= icon('tree') ?><h3>Jeseň</h3><p>Farebné lesy Veľkej a Malej Fatry, výlety na hrady a pokojné víkendy bez davov.</p></div>
      <div data-reveal style="--d:160ms"><?= icon('mountain') ?><h3>Zima</h3><p>Lyžovanie na Martinských holiach a večer sauna a vírivka vo wellness hotela.</p></div>
      <div data-reveal style="--d:240ms"><?= icon('droplets') ?><h3>Jar</h3><p>Prebúdzajúca sa príroda, kúpele v Turčianskych Tepliciach a svadobná sezóna.</p></div>
    </div>
  </div>
</section>
<?php cta_band('Radi vám poradíme s plánom pobytu', 'Povedzte nám, aký program plánujete, a odporučíme trasy aj aktivity v okolí.'); ?>
<?php include ROOT . '/inc/footer.php'; ?>
