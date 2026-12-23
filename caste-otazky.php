<?php
require __DIR__ . '/inc/bootstrap.php';
global $FAQ, $SERVICES, $SERVICE_ORDER;
$all = faq_flat() ?: $FAQ;
foreach ($SERVICE_ORDER as $k) foreach ($SERVICES[$k]['faq'] as $f) $all[] = $f;
$meta = [
    'title' => 'Časté otázky o prenájme hotela | Hotel Hrádok',
    'desc'  => 'Odpovede na najčastejšie otázky o exkluzívnom prenájme Hotela Hrádok: kapacita, ubytovanie, catering, wellness, svadby, firemné akcie a tábory v Malej Fatre.',
    'path'  => '/caste-otazky', 'og' => 'hotel-den',
    'crumbs' => [['Časté otázky']],
    'schema' => [faq_schema($all)],
];
include ROOT . '/inc/header.php';
page_hero('Časté <em>otázky</em>', 'Všetko dôležité o prenájme hotela na jednom mieste.', 'hotel-noc', [['Časté otázky']], 'FAQ', 'Hotel Hrádok večer');
?>
<?php $groups = faq_grouped(); $total = 0; foreach ($groups as $_i) $total += count($_i); foreach ($SERVICE_ORDER as $k) $total += count($SERVICES[$k]['faq']); ?>
<section class="section">
  <div class="container faq-wrap">
    <div class="tabs-filter" role="tablist" aria-label="Kategórie otázok" data-filter-tabs>
      <button type="button" class="chip is-active" role="tab" aria-selected="true" data-filter="*">Všetko <small><?= $total ?></small></button>
      <?php $n = 0; foreach ($groups as $cat => $items): ?><button type="button" class="chip" role="tab" aria-selected="false" data-filter="c<?= ++$n ?>"><?= e($cat) ?> <small><?= count($items) ?></small></button><?php endforeach; ?>
      <?php foreach ($SERVICE_ORDER as $k): ?><button type="button" class="chip" role="tab" aria-selected="false" data-filter="<?= e($k) ?>"><?= e($SERVICES[$k]['name']) ?> <small><?= count($SERVICES[$k]['faq']) ?></small></button><?php endforeach; ?>
    </div>
    <div data-filter-grid>
      <?php $n = 0; foreach ($groups as $cat => $items): $n++; ?>
        <div data-cat="c<?= $n ?>">
          <header class="section-head faq-sub" data-reveal><p class="eyebrow"><?= e($cat) ?></p></header>
          <?php faq_block($items, 'faq-c' . $n); ?>
        </div>
      <?php endforeach; ?>
      <?php foreach ($SERVICE_ORDER as $k): ?>
        <div data-cat="<?= e($k) ?>">
          <header class="section-head faq-sub" data-reveal><p class="eyebrow"><?= e($SERVICES[$k]['name']) ?></p></header>
          <?php faq_block($SERVICES[$k]['faq'], 'faq-' . $k); ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php cta_band('Nenašli ste odpoveď?', 'Napíšte nám alebo zavolajte, radi poradíme.'); ?>
<?php include ROOT . '/inc/footer.php'; ?>
