<?php
require __DIR__ . '/inc/bootstrap.php';
global $SITE, $AMENITIES, $AMENITY_ORDER, $SERVICES, $SERVICE_ORDER, $FAQ, $REVIEWS;

$meta = [
    'title' => 'Hotel Hrádok – prenájom hotela pre svadby a akcie | Malá Fatra',
    'desc'  => 'Prenajmite si celý Hotel Hrádok v Malej Fatre pre svadbu, firemnú akciu, oslavu alebo detský tábor. 12 izieb, 39 lôžok, wellness, vináreň a absolútne súkromie.',
    'path'  => '/',
    'og'    => 'hotel-noc',
    'class' => 'is-home',
    'schema' => [faq_schema(array_slice($FAQ, 0, 6))],
];
include ROOT . '/inc/header.php';
?>

<section class="hero" id="top">
  <?php $heroImg = hero_for('/', 'hotel-noc'); $heroAlt = 'Hotel Hrádok večer, osvetlený hotel uprostred lesov Malej Fatry'; ?>
  <div class="hero__media" data-parallax><?php if ($heroImg === 'hotel-noc'): ?><picture>
    <source media="(max-width: 899px)" srcset="/assets/img/hotel-noc-hd-m-900.webp 900w, /assets/img/hotel-noc-hd-m-1350.webp 1350w" sizes="100vw">
    <img src="/assets/img/hotel-noc-hd-2560.webp" alt="<?= e($heroAlt) ?>" width="2560" height="1707" fetchpriority="high" decoding="async">
  </picture><?php else: ?><?= pic($heroImg, $heroAlt, ['eager' => true, 'sizes' => '100vw']) ?><?php endif; ?></div>
  <div class="hero__shade"></div>
  <div class="container hero__inner">
    <div class="hero__grid">
      <div class="hero__copy">
        <p class="eyebrow eyebrow--light" data-reveal>Bystrička · Malá Fatra</p>
        <h1 class="hero__title" data-reveal style="--d:80ms"><?= t('home.hero.title') ?></h1>
        <p class="hero__lead" data-reveal style="--d:160ms"><?= t('home.hero.lead') ?></p>
        <ul class="hero__chips" data-reveal style="--d:220ms">
          <li><?= icon('check') ?>Celý objekt len pre vás</li>
          <li><?= icon('check') ?>Až 80 hostí na akcii</li>
          <?php if ($SITE['price_from']): ?><li class="is-price"><?= icon('check') ?><?= e($SITE['price_from']) ?></li><?php endif; ?>
        </ul>
        <div class="hero__actions" data-reveal style="--d:280ms">
          <a class="btn btn--gold btn--lg" href="/rezervacia">Rezervovať celý objekt <?= icon('arrow-right') ?></a>
          <a class="btn btn--ghost btn--lg" href="/konfigurator">Zostaviť akciu</a>
        </div>
      </div>
      <form class="quickbar" action="/konfigurator" method="get" data-reveal style="--d:300ms">
        <p class="quickbar__title">Zostavte si akciu<small>Vyberte základ a pokračujte v plánovači</small></p>
        <div><label for="qb-typ">Typ podujatia</label><div class="select"><select id="qb-typ" name="typ"><option value="svadba">Svadba</option><option value="firma">Firemná akcia</option><option value="oslava">Oslava / jubileum</option><option value="tabor">Detský tábor / sústredenie</option></select><?= icon('chevron-down') ?></div></div>
        <div class="quickbar__row">
          <div><label for="qb-od">Termín</label><input id="qb-od" name="dateFrom" type="date" min="<?= date('Y-m-d') ?>"></div>
          <div><label for="qb-hostia">Počet hostí</label><input id="qb-hostia" name="guests" type="number" min="1" max="200" placeholder="napr. 40" inputmode="numeric"></div>
        </div>
        <button class="btn btn--dark btn--lg" type="submit">Pokračovať <?= icon('arrow-right') ?></button>
      </form>
    </div>
  </div>
</section>

<section class="section" id="uvod">
  <div class="container split split--img-last">
    <div class="split__media" data-reveal>
      <div class="stack-img">
        <?= pic('hotel-den', 'Hotel Hrádok počas dňa, obklopený lúkou a lesom pod Malou Fatrou', ['sizes' => '(min-width:900px) 45vw, 90vw']) ?>
      </div>
    </div>
    <div class="split__text">
      <p class="eyebrow" data-reveal>O našom hoteli</p>
      <h2 class="h2" data-reveal><?= t('home.intro.title') ?></h2>
      <p class="lead" data-reveal><?= t('home.intro.lead') ?></p>
      <p data-reveal><?= t('home.intro.text') ?></p>
      <ul class="ticks" data-reveal>
        <li><?= icon('check') ?>Celý objekt počas pobytu len pre vašu skupinu</li>
        <li><?= icon('check') ?>Po kompletnej rekonštrukcii: moderný komfort v horskom štýle</li>
        <li><?= icon('check') ?>Wellness, vináreň, herňa, detský kútik aj ohnisko v cene priestorov</li>
      </ul>
      <a class="link-arrow" href="/o-nas" data-reveal>Náš príbeh <?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>

<section class="section section--forest videosec" id="video">
  <div class="container">
    <header class="section-head section-head--light" data-reveal>
      <p class="eyebrow eyebrow--light">Z vtáčej perspektívy</p>
      <h2 class="h2">Pozrite si <em>Hrádok z dronu</em></h2>
      <p>Areál, okolité lesy aj výhľad do doliny – ako vyzerá miesto, ktoré bude počas vašej akcie patriť len vám.</p>
    </header>
    <div class="vbox" data-vbox data-reveal>
      <button class="vposter" type="button" data-video-play aria-label="Prehrať video z dronu">
        <?= pic('video-poster', 'Hotel Hrádok z dronu – náhľad videa', ['sizes' => '(min-width:1200px) 1200px, 94vw']) ?>
        <span class="vposter__play"><?= icon('play') ?></span>
        <span class="vposter__label">Prehrať video <small>0:17</small></span>
      </button>
      <video class="vinline" controls playsinline preload="none" hidden data-src="/assets/video/hotel-hradok.mp4" poster="/assets/img/video-poster-1600.webp" aria-label="Video z dronu: Hotel Hrádok v Malej Fatre"></video>
      <button class="vbox__expand" type="button" data-video-open aria-label="Otvoriť video vo veľkom okne"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M12 3h5v5M8 17H3v-5M17 3l-5.5 5.5M3 17l5.5-5.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Veľké okno</button>
    </div>
  </div>
</section>

<dialog class="vdialog" data-video-dialog aria-label="Video z dronu">
  <button class="vdialog__close" type="button" data-video-close aria-label="Zavrieť"><?= icon('close') ?></button>
  <video controls playsinline preload="none" data-src="/assets/video/hotel-hradok.mp4" poster="/assets/img/video-poster-1600.webp" aria-label="Video z dronu: Hotel Hrádok v Malej Fatre"></video>
</dialog>

<section class="section section--tight">
  <div class="container">
    <header class="section-head" data-reveal>
      <p class="eyebrow">Deň a noc</p>
      <h2 class="h2">Hrádok <em>od rána do noci</em></h2>
      <p>Potiahnite posuvník a pozrite sa, ako sa hotel mení z denného svetla do večerného osvetlenia.</p>
    </header>
    <div class="dn" data-dn data-reveal>
      <div class="dn__layer"><?= pic('hotel-den', 'Hotel Hrádok počas dňa, obklopený lúkou a lesom', ['sizes' => '(min-width:1280px) 1240px, 94vw']) ?></div>
      <div class="dn__layer dn__layer--night"><?= pic('hotel-noc', 'Hotel Hrádok večer, osvetlený hotel v lese', ['sizes' => '(min-width:1280px) 1240px, 94vw']) ?></div>
      <span class="dn__tag dn__tag--day"><?= icon('sun') ?> Deň</span>
      <span class="dn__tag dn__tag--night"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/></svg> Noc</span>
      <div class="dn__handle" aria-hidden="true"><span><?= icon('chevron-left') ?><?= icon('chevron-right') ?></span></div>
      <input class="dn__range" type="range" min="0" max="100" value="50" step="0.1" aria-label="Posuvník deň a noc">
    </div>
    <div class="dn__captions" data-reveal>
      <p><b>Cez deň</b> výhľad na Malú Fatru a okolité lesy, lúka okolo hotela.</p>
      <p><b>Večer</b> osvetlený hotel uprostred lesov, dokonalá nálada na oslavu.</p>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container">
    <header class="section-head" data-reveal>
      <p class="eyebrow">Čo ponúkame</p>
      <h2 class="h2">Priestor pre každú <em>udalosť</em></h2>
      <p class="lead">Kompletný prenájom pre vaše podujatia, od ubytovania až po zabezpečenie cateringu.</p>
    </header>
    <div class="cards4">
      <?php foreach ($SERVICE_ORDER as $i => $k): $s = $SERVICES[$k]; ?>
        <a class="event-card" href="/sluzby/<?= e($k) ?>" data-reveal style="--d:<?= $i * 80 ?>ms">
          <?= pic($s['hero'], $s['name'] . ' v Hoteli Hrádok', ['sizes' => '(min-width:1100px) 24vw, (min-width:640px) 48vw, 92vw']) ?>
          <span class="event-card__body">
            <span class="event-card__icon"><?= icon($s['icon']) ?></span>
            <span class="event-card__title"><?= e($s['name']) ?></span>
            <span class="event-card__text"><?= e($s['short']) ?></span>
            <span class="event-card__more">Zobraziť detail <?= icon('arrow-right') ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--forest numbers">
  <div class="container">
    <header class="section-head section-head--light" data-reveal>
      <p class="eyebrow eyebrow--light">Kapacita hotela</p>
      <h2 class="h2">Dosť miesta pre celú <em>skupinu</em></h2>
    </header>
    <div class="stats">
      <div class="stat" data-reveal><b data-count="12">12</b><span>izieb</span></div>
      <div class="stat" data-reveal style="--d:80ms"><b data-count="39">39</b><span>lôžok</span></div>
      <div class="stat" data-reveal style="--d:160ms"><b data-count="4">4</b><span>prístelky</span></div>
      <div class="stat" data-reveal style="--d:240ms"><b data-count="80">80</b><span>hostí na akcii</span></div>
    </div>
    <p class="numbers__note" data-reveal>Pri väčšej skupine spolupracujeme s neďalekým Penziónom Eso (25 izieb, 50 pevných lôžok). <a href="/vybavenie/ubytovanie">Prehľad izieb →</a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <header class="section-head section-head--row" data-reveal>
      <div>
        <p class="eyebrow">Vybavenie</p>
        <h2 class="h2">Všetko, čo potrebuje <em>vaša akcia</em></h2>
      </div>
      <a class="link-arrow" href="/vybavenie">Celé vybavenie <?= icon('arrow-right') ?></a>
    </header>
    <div class="slider" data-slider>
      <div class="slider__track" data-slider-track tabindex="0" aria-label="Vybavenie hotela – posúvajte do strany">
        <?php foreach ($AMENITY_ORDER as $i => $k): $a = $AMENITIES[$k]; $im = $a['img'] . '-' . str_pad((string)$a['hero'], 2, '0', STR_PAD_LEFT); ?>
          <a class="slide" href="/vybavenie/<?= e($k) ?>">
            <?= pic($im, $a['name'] . ' v Hoteli Hrádok', ['sizes' => '(min-width:900px) 28vw, 80vw']) ?>
            <span class="slide__body">
              <span class="slide__icon"><?= icon($a['icon']) ?></span>
              <strong><?= e($a['name']) ?></strong>
              <span class="slide__text"><?= e($a['short']) ?></span>
              <span class="slide__more">Zobraziť detail <?= icon('arrow-right') ?></span>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="slider__bar">
        <div class="slider__progress"><span data-slider-progress></span></div>
        <div class="slider__btns">
          <button type="button" class="slider__btn" data-slider-prev aria-label="Predchádzajúce"><?= icon('chevron-left') ?></button>
          <button type="button" class="slider__btn" data-slider-next aria-label="Ďalšie"><?= icon('chevron-right') ?></button>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="config-cta" data-reveal>
      <div class="config-cta__text">
        <p class="eyebrow eyebrow--light">Nový plánovač</p>
        <h2 class="h2">Zostavte si akciu <em>za dve minúty</em></h2>
        <p>Vyberte typ podujatia, termín, priestory aj služby. Na konci nám pošlete hotový návrh a my sa ozveme s ponukou na mieru. Bez záväzkov.</p>
        <a class="btn btn--gold btn--lg" href="/konfigurator">Spustiť plánovač <?= icon('arrow-right') ?></a>
      </div>
      <ul class="config-cta__steps">
        <li><span>1</span>Typ podujatia</li><li><span>2</span>Termín a hostia</li><li><span>3</span>Priestory a vybavenie</li><li><span>4</span>Služby a ubytovanie</li><li><span>5</span>Váš návrh</li>
      </ul>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container">
    <header class="section-head" data-reveal>
      <p class="eyebrow">Ako to funguje</p>
      <h2 class="h2">Od dopytu k <em>akcii</em> v troch krokoch</h2>
    </header>
    <ol class="steps">
      <li data-reveal><span class="steps__n">1</span><h3>Pošlete dopyt</h3><p>Napíšte termín, typ podujatia a počet hostí. Stačí pár viet.</p></li>
      <li data-reveal style="--d:90ms"><span class="steps__n">2</span><h3>Dostanete ponuku</h3><p>Ozveme sa vám s nezáväznou ponukou na mieru vrátane služieb a cateringu.</p></li>
      <li data-reveal style="--d:180ms"><span class="steps__n">3</span><h3>Užijete si akciu</h3><p>Hotel je od príchodu až po odchod výhradne váš. Zvyšok necháte na nás.</p></li>
    </ol>
  </div>
</section>

<section class="section">
  <div class="container">
    <header class="section-head section-head--row" data-reveal>
      <div>
        <p class="eyebrow">Galéria</p>
        <h2 class="h2"><?= t('home.gallery.title') ?></h2>
      </div>
    </header>
    <?php
    $gd = gallery_data();
    $homeImgs = [];
    foreach ($gd['items'] as $gi) if (!empty($gi['home'])) $homeImgs[] = [$gi['img'], $gi['alt']];
    gallery($homeImgs ?: [['hotel-den', 'Hotel Hrádok počas dňa']], 'gallery--home'); ?>
    <p class="center-cta" data-reveal><a class="btn btn--dark" href="/galeria">Celá galéria <?= icon('arrow-right') ?></a></p>
  </div>
</section>

<?php
$revs = reviews_approved(); $rs = reviews_stats();
$gUrl = $SITE['google_url'] ?: 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($SITE['maps_q']);
$qText = t_plain('home.quote.text'); $qWho = ''; // vlastný citát z administrácie; recenzia sa sem automaticky nedopĺňa (opakovala by sa hneď nad tým)
?>
<?php if ($revs): ?>
<section class="section section--forest reviews" id="recenzie">
  <div class="container">
    <div class="reviews__grid">
      <div data-reveal>
        <p class="eyebrow eyebrow--light">Recenzie hostí</p>
        <h2 class="h2"><?= t('home.reviews.title') ?></h2>
        <div class="rating">
          <b><?= e(number_format($rs['avg'], 1, ',', '')) ?></b>
          <div><?= stars_html((int)round($rs['avg'])) ?><small><?= (int)$rs['count'] ?> <?= $rs['count'] === 1 ? 'hodnotenie' : ($rs['count'] < 5 ? 'hodnotenia' : 'hodnotení') ?><?= $rs['google'] ? ' na Google' : '' ?></small></div>
        </div>
        <div class="reviews__actions">
          <a class="btn btn--gold" href="/recenzie#napisat">Napísať recenziu <?= icon('arrow-right') ?></a>
          <a class="btn btn--ghost" href="<?= e($gUrl) ?>" target="_blank" rel="noopener noreferrer">Google <?= icon('arrow-up-right') ?></a>
        </div>
      </div>
      <div class="quotes-wrap">
        <?php
          $qList = array_slice($revs, 0, 12);
          $roll = count($qList) >= 2;
          $base = $qList;
          while ($roll && count($base) < 6) $base = array_merge($base, $qList); // doplnenie, aby sa posun plynule opakoval
          $copies = $roll ? [false, true] : [false];
        ?>
        <div class="quotes<?= $roll ? ' quotes--roll' : '' ?>"<?= $roll ? ' style="--dur:' . max(24, count($base) * 7) . 's"' : '' ?>>
          <div class="quotes__track">
            <?php foreach ($copies as $hide): foreach ($roll ? $base : $qList as $i => $r): ?>
              <blockquote class="quote"<?= $hide ? ' aria-hidden="true"' : '' ?>><p>„<?= e($r['text']) ?>“</p><footer><?= avatar_html($r) ?><span><b><?= e($r['name']) ?></b><small><?= stars_html((int)$r['rating'], 'stars--sm') ?> · <?= e(source_label($r)) ?></small></span></footer></blockquote>
            <?php endforeach; endforeach; ?>
          </div>
        </div>
        <?php if (count($revs) > 3): ?><a class="link-arrow link-arrow--light" href="/recenzie">Všetky recenzie (<?= count($revs) ?>) <?= icon('arrow-right') ?></a><?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($qText): ?>
<section class="fullquote" aria-label="Citát">
  <div class="fullquote__bg" data-pfx><?= pic('zahrada-04', 'Zastrešené posedenie s krbom pri hoteli Hrádok', ['sizes' => '100vw']) ?></div>
  <div class="fullquote__shade"></div>
  <div class="container fullquote__inner" data-reveal>
    <?= icon('quote', 'fullquote__mark') ?>
    <blockquote><p><?= e($qText) ?></p><?php if ($qWho): ?><footer>— <?= e($qWho) ?></footer><?php endif; ?></blockquote>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="container split split--top">
    <div class="split__text" data-reveal>
      <p class="eyebrow">Lokalita</p>
      <h2 class="h2">V srdci <em>Turčianskej záhradky</em></h2>
      <p class="lead"><?= t('home.location.lead') ?></p>
      <ul class="ticks">
        <li><?= icon('check') ?>Len 10 minút od hlavnej cesty a mesta Martin</li>
        <li><?= icon('check') ?>Martinské hole, Gaderská dolina aj Veľká Fatra na dosah</li>
        <li><?= icon('check') ?>Kúpele Turčianske Teplice, skanzen, hrady a lanový park v okolí</li>
      </ul>
      <a class="link-arrow" href="/lokalita">Tipy na výlety <?= icon('arrow-right') ?></a>
    </div>
    <div data-reveal style="--d:120ms"><?php $mapId = 'map-home'; include ROOT . '/inc/map.php'; ?></div>
  </div>
</section>

<section class="section section--sand">
  <div class="container faq-wrap">
    <header class="section-head" data-reveal>
      <p class="eyebrow">Časté otázky</p>
      <h2 class="h2">Na čo sa nás <em>pýtate</em></h2>
      <p>Nenašli ste odpoveď? <a href="/caste-otazky">Pozrite všetky otázky</a> alebo nám zavolajte.</p>
    </header>
    <?php faq_block(array_slice($FAQ, 0, 6)); ?>
  </div>
</section>

<section class="section section--form" id="dopyt">
  <div class="section--form__bg"><?= pic('svadba-3', '', ['sizes' => '100vw']) ?></div>
  <div class="container form-wrap">
    <div class="form-wrap__intro" data-reveal>
      <p class="eyebrow eyebrow--light">Máte záujem o prenájom?</p>
      <h2 class="h2">Napíšte nám, <em>pripravíme ponuku</em></h2>
      <p>Či už plánujete svadbu, firemnú akciu alebo rodinnú oslavu, sme tu, aby sme vám pomohli s každým detailom. Vyplňte formulár a my sa vám ozveme s nezáväznou ponukou.</p>
      <ul class="ticks ticks--light"><li><?= icon('check') ?>Individuálny prístup</li><li><?= icon('check') ?>Kompletné zázemie</li><li><?= icon('check') ?>Nezáväzne a bez poplatkov</li></ul>
      <p class="form-wrap__contact"><a href="tel:<?= e($SITE['phone_raw']) ?>"><?= icon('phone') ?><?= e($SITE['phone']) ?></a><a href="mailto:<?= e($SITE['email']) ?>"><?= icon('mail') ?><?= e($SITE['email']) ?></a></p>
    </div>
    <div class="form-card" data-reveal style="--d:120ms"><?php $form = ['id' => 'fh', 'variant' => 'light']; include ROOT . '/inc/form.php'; ?></div>
  </div>
</section>

<?php include ROOT . '/inc/footer.php'; ?>
