<?php
require_once __DIR__ . '/inc/bootstrap.php';
global $SITE;
http_response_code(404);
$meta = ['title' => 'Stránka sa nenašla | Hotel Hrádok', 'desc' => 'Stránka sa nenašla.', 'path' => '/404', 'noindex' => true];
include ROOT . '/inc/header.php';
page_hero('Stránka sa <em>nenašla</em>', 'Možno sa odkaz zmenil alebo ste sa preklepli. Vráťte sa na začiatok alebo si pozrite našu ponuku.', 'hotel-noc', [['Chyba 404']], 'Chyba 404', 'Hotel Hrádok večer');
?>
<section class="section">
  <div class="container thanks">
    <h2 class="h2">Kam <em>ďalej</em>?</h2>
    <div class="actions"><a class="btn btn--dark btn--lg" href="/">Domov</a><a class="btn btn--outline btn--lg" href="/sluzby">Služby</a><a class="btn btn--outline btn--lg" href="/vybavenie">Vybavenie</a><a class="btn btn--outline btn--lg" href="/kontakt">Kontakt</a></div>
  </div>
</section>
<?php include ROOT . '/inc/footer.php'; ?>
