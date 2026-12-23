<?php
require __DIR__ . '/inc/bootstrap.php';
global $SITE;
$meta = ['title' => 'Ďakujeme za dopyt | Hotel Hrádok', 'desc' => 'Váš dopyt sme prijali.', 'path' => '/dakujeme', 'noindex' => true, 'class' => 'is-thanks'];
include ROOT . '/inc/header.php';
page_hero('Ďakujeme za <em>váš dopyt</em>', 'Správu sme prijali a čoskoro sa vám ozveme s nezáväznou ponukou.', 'hotel-noc', [['Ďakujeme']], 'Dopyt odoslaný', 'Hotel Hrádok večer');
?>
<section class="section">
  <div class="container thanks" data-reveal>
    <span class="thanks__icon"><?= icon('check') ?></span>
    <h2 class="h2">Všetko prebehlo v poriadku</h2>
    <p class="lead">Potvrdenie sme vám poslali na e-mail. Ak sa nám nepodarí ozvať, pozrite si aj priečinok so spamom.</p>
    <div class="actions"><a class="btn btn--dark btn--lg" href="/">Späť na domovskú stránku</a><a class="btn btn--outline btn--lg" href="/vybavenie">Pozrieť vybavenie</a></div>
    <p>Potrebujete rýchlejšiu odpoveď? <a href="tel:<?= e($SITE['phone_raw']) ?>"><?= e($SITE['phone']) ?></a></p>
  </div>
</section>
<?php include ROOT . '/inc/footer.php'; ?>
