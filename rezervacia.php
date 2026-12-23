<?php
require __DIR__ . '/inc/bootstrap.php';
global $SITE;
$meta = [
    'title' => 'Rezervácia a nezáväzný dopyt – prenájom hotela | Hotel Hrádok',
    'desc'  => 'Rezervujte si celý Hotel Hrádok v Malej Fatre. Vyplňte nezáväzný dopyt na svadbu, firemnú akciu, oslavu alebo detský tábor a pripravíme ponuku na mieru.',
    'path'  => '/rezervacia', 'og' => 'svadba-3',
    'crumbs' => [['Rezervácia']],
];
include ROOT . '/inc/header.php';
page_hero('Rezervujte si <em>celý objekt</em>', t_plain('rezervacia.lead'), 'svadba-3', [['Rezervácia']], 'Rezervácia', 'Svadobné stoly pred Hotelom Hrádok večer');
?>
<section class="section">
  <div class="container booking">
    <aside class="booking__side">
      <h2 class="h3" data-reveal>Ako rezervácia prebieha</h2>
      <ol class="steps steps--vertical">
        <li data-reveal><span class="steps__n">1</span><div><h3>Vyplníte dopyt</h3><p>Termín, typ podujatia a približný počet hostí.</p></div></li>
        <li data-reveal><span class="steps__n">2</span><div><h3>Pošleme ponuku</h3><p>Nezáväznú ponuku na mieru vrátane služieb a cateringu.</p></div></li>
        <li data-reveal><span class="steps__n">3</span><div><h3>Dohodneme detaily</h3><p>Po potvrdení termínu doladíme program, ubytovanie aj stravu.</p></div></li>
      </ol>
      <div class="callout callout--stack" data-reveal>
        <h3>Radšej telefonicky?</h3>
        <p>Zavolajte nám a termín overíme hneď.</p>
        <a class="btn btn--dark" href="tel:<?= e($SITE['phone_raw']) ?>"><?= icon('phone') ?> <?= e($SITE['phone']) ?></a>
      </div>
      <?php if ($SITE['price_from']): ?><div data-reveal><p class="price-pill"><?= e($SITE['price_from']) ?></p><p class="price-note"><?= e(t_plain('cennik.note')) ?></p></div><?php endif; ?>
      <ul class="ticks" data-reveal>
        <li><?= icon('check') ?>Dopyt je nezáväzný a bezplatný</li>
        <li><?= icon('check') ?>Celý objekt len pre vašu skupinu</li>
        <li><?= icon('check') ?>Ubytovanie až pre 43 hostí</li>
      </ul>
    </aside>
    <div class="form-card form-card--plain" data-reveal style="--d:100ms">
      <h2 class="h3">Nezáväzný dopyt</h2>
      <?php $form = ['id' => 'fr', 'variant' => 'light']; include ROOT . '/inc/form.php'; ?>
    </div>
  </div>
</section>
<?php include ROOT . '/inc/footer.php'; ?>
