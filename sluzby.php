<?php
require __DIR__ . '/inc/bootstrap.php';
global $SERVICES, $SERVICE_ORDER, $FAQ;
$meta = [
    'title' => 'Služby – svadby, firemné akcie, oslavy, tábory | Hotel Hrádok',
    'desc'  => 'Prenájom celého hotela v Malej Fatre pre svadby, firemné akcie a teambuildingy, rodinné oslavy aj detské tábory a športové sústredenia. Súkromie, catering a kompletné zázemie.',
    'path'  => '/sluzby', 'og' => 'svadba-2',
    'crumbs' => [['Služby']],
];
include ROOT . '/inc/header.php';
page_hero('Služby na mieru <em>vašim potrebám</em>', t_plain('sluzby.lead'), 'svadba-2', [['Služby']], 'Naše služby', 'Svadba pred Hotelom Hrádok večer');
?>
<section class="section">
  <div class="container">
    <header class="section-head" data-reveal>
      <p class="eyebrow">Čo ponúkame</p>
      <h2 class="h2">Váš súkromný priestor <em>pre akcie</em></h2>
      <p class="lead">Ponúkame kompletný prenájom pre vaše podujatia, od ubytovania až po zabezpečenie cateringu. Naše služby sú navrhnuté tak, aby vám poskytli maximálny komfort a súkromie v nádhernom prírodnom prostredí Turca.</p>
    </header>
    <div class="service-list">
      <?php foreach ($SERVICE_ORDER as $i => $k): $s = $SERVICES[$k]; ?>
        <a class="service <?= $i % 2 ? 'service--rev' : '' ?>" href="/sluzby/<?= e($k) ?>" data-reveal>
          <span class="service__img"><?= pic($s['hero'], $s['name'] . ' v Hoteli Hrádok', ['sizes' => '(min-width:900px) 55vw, 92vw']) ?></span>
          <span class="service__body">
            <span class="service__num">0<?= $i + 1 ?></span>
            <span class="eyebrow">Kategória</span>
            <h2><?= e($s['name']) ?></h2>
            <p><?= e($s['short']) ?></p>
            <ul class="chips"><?php foreach (array_slice($s['chips'], 0, 3) as $c): ?><li><span><?= e($c) ?></span></li><?php endforeach; ?></ul>
            <span class="link-arrow">Zobraziť detail <?= icon('arrow-right') ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container split">
    <div class="split__media" data-reveal><div class="frame"><?= pic('jedalen-04', 'Jedáleň s tradičným drevením obložením', ['sizes' => '(min-width:900px) 45vw, 92vw']) ?></div></div>
    <div class="split__text">
      <p class="eyebrow" data-reveal>Gastronómia a vináreň</p>
      <h2 class="h2" data-reveal>Chuť Turca v <em>autentickom prostredí</em></h2>
      <p class="lead" data-reveal>K exkluzívnemu prenájmu patrí aj možnosť využitia našej štýlovej vinárne a zabezpečenie cateringu. Spolupracujeme s lokálnymi dodávateľmi, aby sme vám priniesli tie najlepšie chute Turca.</p>
      <ul class="ticks" data-reveal>
        <li><?= icon('check') ?>Domáca kuchyňa</li>
        <li><?= icon('check') ?>Degustácie vín vo vinárni</li>
        <li><?= icon('check') ?>Grilovačky na terase</li>
        <li><?= icon('check') ?>Coffee breaky pre firmy</li>
      </ul>
      <a class="link-arrow" href="/vybavenie/vinaren" data-reveal>Pozrieť vináreň <?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container faq-wrap">
    <header class="section-head" data-reveal><p class="eyebrow">Garancia súkromia</p><h2 class="h2">100 % hotela <em>len pre vás</em></h2><p>Dôležité informácie o prenájme na jednom mieste.</p></header>
    <?php faq_block(array_slice($FAQ, 0, 4)); ?>
  </div>
</section>
<?php cta_band(); ?>
<?php include ROOT . '/inc/footer.php'; ?>
