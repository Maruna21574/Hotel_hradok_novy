<?php
require __DIR__ . '/inc/bootstrap.php';
global $SITE;
$meta = [
    'title' => 'Kontakt – Hotel Hrádok, Bystrička, Malá Fatra',
    'desc'  => 'Kontaktujte Hotel Hrádok v Bystričke: telefón +421 905 500 950, e-mail info@hotelhradok.eu. Napíšte nám alebo zavolajte, radi pripravíme ponuku na váš termín.',
    'path'  => '/kontakt', 'og' => 'hotel-den',
    'crumbs' => [['Kontakt']],
];
include ROOT . '/inc/header.php';
page_hero('Sme tu <em>pre vás</em>', t_plain('kontakt.lead'), 'hotel-den', [['Kontakt']], 'Kontakt', 'Hotel Hrádok počas dňa');
?>
<section class="section">
  <div class="container contact">
    <div class="contact__info">
      <h2 class="h3" data-reveal>Kontaktné informácie</h2>
      <ul class="contact-list">
        <li data-reveal><span><?= icon('phone') ?></span><div><small>Telefón</small><a href="tel:<?= e($SITE['phone_raw']) ?>"><?= e($SITE['phone']) ?></a></div></li>
        <li data-reveal style="--d:60ms"><span><?= icon('mail') ?></span><div><small>E-mail</small><a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></div></li>
        <li data-reveal style="--d:120ms"><span><?= icon('pin') ?></span><div><small>Adresa</small><address><?= $SITE['street'] ? e($SITE['street']) . '<br>' : '' ?>Bystrička, Malá Fatra, Slovensko<br><em>Medzi Veľkou dolinou a dolinou Lázky</em></address></div></li>
        <li data-reveal style="--d:180ms"><span><?= icon('clock') ?></span><div><small>Odpovedáme</small><strong><?= e(t_plain('kontakt.reply')) ?></strong></div></li>
      </ul>
      <div class="social social--dark" data-reveal>
        <span>Sledujte nás</span>
        <a href="<?= e($SITE['facebook']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Hotel Hrádok na Facebooku"><?= icon('facebook') ?></a>
        <a href="<?= e($SITE['instagram']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Hotel Hrádok na Instagrame"><?= icon('instagram') ?></a>
      </div>
    </div>
    <div class="form-card form-card--plain" data-reveal style="--d:100ms">
      <h2 class="h3">Napíšte nám</h2>
      <?php $form = ['id' => 'fk', 'variant' => 'light']; include ROOT . '/inc/form.php'; ?>
    </div>
  </div>
</section>
<section class="section section--tight">
  <div class="container" data-reveal><?php $mapId = 'map-contact'; include ROOT . '/inc/map.php'; ?></div>
</section>
<?php include ROOT . '/inc/footer.php'; ?>
