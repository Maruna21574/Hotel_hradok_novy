<?php
require __DIR__ . '/inc/bootstrap.php';
global $SITE, $AMENITIES, $AMENITY_ORDER;
$meta = [
    'title' => 'O nás – rodinný horský hotel v Bystričke | Hotel Hrádok',
    'desc'  => 'Spoznajte príbeh Hotela Hrádok v Bystričke pod Malou Fatrou. Po kompletnej rekonštrukcii ponúkame exkluzívny prenájom celého hotela – súkromie, rodinný prístup a moderný komfort.',
    'path'  => '/o-nas', 'og' => 'hotel-den',
    'crumbs' => [['O nás']],
];
include ROOT . '/inc/header.php';
page_hero('Tradícia a moderný <em>komfort</em> v Malej Fatre', t_plain('o-nas.lead'), 'hotel-den', [['O nás']], 'Náš príbeh', 'Hotel Hrádok v Bystričke počas dňa');
?>

<section class="section">
  <div class="container split">
    <div class="split__text">
      <p class="eyebrow" data-reveal>Kto sme</p>
      <h2 class="h2" data-reveal>Pokojný prístav <em>pod horami</em></h2>
      <p class="lead" data-reveal>Hotel Hrádok je situovaný v krásnej lokalite Malej Fatry v dedinke Bystrička medzi Veľkou dolinou a dolinou Lázky. Naše tiché horské prostredie je len 10 minút od rušnej hlavnej cesty, čo z nás robí ľahko dostupný, no dokonale izolovaný prístav pokoja.</p>
      <p data-reveal>Po kompletnej rekonštrukcii sme sa rozhodli pre unikátny koncept exkluzívneho prenájmu celého objektu. Veríme, že tie najdôležitejšie životné a pracovné momenty si zaslúžia absolútne súkromie a nerušenú atmosféru.</p>
      <p data-reveal>Hotel sa nachádza v regióne Turiec, ktorý patrí medzi najkrajšie a turistami najvyhľadávanejšie regióny Slovenska. Z našej terasy je to na Martinské hole, do Gaderskej doliny aj k Veľkej Fatre len kúsok – a pritom budete mať pocit, že ste na celom svete sami.</p>
    </div>
    <div class="split__media" data-reveal><div class="frame"><?= pic('exterier-01', 'Hotel Hrádok – pohľad na budovu hotela', ['sizes' => '(min-width:900px) 45vw, 92vw']) ?></div></div>
  </div>
</section>

<section class="section section--forest quote-band">
  <div class="container"><blockquote data-reveal>„Miesto, kde sa čas spomaľuje.“</blockquote></div>
</section>

<section class="section">
  <div class="container">
    <header class="section-head" data-reveal>
      <p class="eyebrow">Prečo si vybrať nás</p>
      <h2 class="h2">Naše hodnoty: kvalita, súkromie a <em>individuálny prístup</em></h2>
    </header>
    <div class="features features--3">
      <article class="feature" data-reveal><span class="feature__icon"><?= icon('lock') ?></span><h3>Absolútne súkromie</h3><p>Celý objekt patrí počas vášho pobytu výhradne vám. Žiadni iní hostia, žiadne vyrušovanie.</p></article>
      <article class="feature" data-reveal style="--d:90ms"><span class="feature__icon"><?= icon('heart') ?></span><h3>Rodinný prístup</h3><p>Sme rodinný podnik a na každom detaile nám záleží. Budete sa u nás cítiť ako doma.</p></article>
      <article class="feature" data-reveal style="--d:180ms"><span class="feature__icon"><?= icon('home') ?></span><h3>Moderný komfort</h3><p>Kompletná rekonštrukcia priniesla moderné vybavenie pri zachovaní horského charakteru.</p></article>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container">
    <header class="section-head section-head--row" data-reveal>
      <div><p class="eyebrow">Čo nájdete v hoteli</p><h2 class="h2">Priestory, ktoré <em>môžete využiť</em></h2></div>
      <a class="link-arrow" href="/vybavenie">Celé vybavenie <?= icon('arrow-right') ?></a>
    </header>
    <ul class="chips chips--big">
      <?php foreach ($AMENITY_ORDER as $k): ?><li><a href="/vybavenie/<?= e($k) ?>"><?= icon($AMENITIES[$k]['icon']) ?><?= e($AMENITIES[$k]['name']) ?></a></li><?php endforeach; ?>
    </ul>
    <div class="stats stats--dark" style="margin-top:3rem">
      <div class="stat"><b>12</b><span>izieb</span></div><div class="stat"><b>39</b><span>lôžok</span></div><div class="stat"><b>4</b><span>prístelky</span></div><div class="stat"><b>12</b><span>mesiacov v roku v prevádzke</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <header class="section-head" data-reveal><p class="eyebrow">Atmosféra</p><h2 class="h2">Zopár <em>pohľadov</em> do hotela</h2></header>
    <?php gallery([['hotel-noc', 'Hotel Hrádok večer'], ['jedalen-05', 'Jedáleň'], ['wellness-03', 'Wellness'], ['svadba-1', 'Svadba pred hotelom'], ['bar-01', 'Bar'], ['zahrada-04', 'Záhrada'], ['herna-02', 'Herňa'], ['ubytovanie-05', 'Izba'], ['tabor-1', 'Detský tábor']]); ?>
  </div>
</section>

<?php cta_band('Pripravení na nezabudnuteľný zážitok?', 'Či už plánujete svadbu snov alebo dôležitý firemný teambuilding, sme tu pre vás.'); ?>
<?php include ROOT . '/inc/footer.php'; ?>
