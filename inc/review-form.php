<?php
/** Formulár na odoslanie recenzie (zverejní sa až po schválení). */
$rid = 'rv' . substr(md5((string)microtime(true)), 0, 4);
?>
<form class="form form--light review-form" method="post" action="/review-send" data-form novalidate>
  <?= form_token_input() ?>
  <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="form__grid">
    <div class="field field--full">
      <span class="field__label" id="<?= $rid ?>-l">Vaše hodnotenie <span aria-hidden="true">*</span></span>
      <div class="starpick" role="radiogroup" aria-labelledby="<?= $rid ?>-l">
        <?php for ($i = 5; $i >= 1; $i--): ?>
          <input type="radio" name="rating" id="<?= $rid ?>-r<?= $i ?>" value="<?= $i ?>" required<?= $i === 5 ? ' checked' : '' ?>>
          <label for="<?= $rid ?>-r<?= $i ?>" title="<?= $i ?> z 5"><?= icon('star') ?><span class="sr-only"><?= $i ?> z 5</span></label>
        <?php endfor; ?>
      </div>
    </div>
    <div class="field">
      <label for="<?= $rid ?>-n">Meno <span aria-hidden="true">*</span></label>
      <input id="<?= $rid ?>-n" name="name" type="text" required maxlength="80" autocomplete="name" placeholder="napr. Jana K.">
    </div>
    <div class="field">
      <label for="<?= $rid ?>-t">Typ akcie</label>
      <div class="select">
        <select id="<?= $rid ?>-t" name="eventType"><option value="">Nepovinné…</option><?php foreach ($GLOBALS['EVENT_TYPES'] as $t): ?><option><?= e($t) ?></option><?php endforeach; ?></select>
        <?= icon('chevron-down') ?>
      </div>
    </div>
    <div class="field field--full">
      <label for="<?= $rid ?>-x">Vaša skúsenosť <span aria-hidden="true">*</span></label>
      <textarea id="<?= $rid ?>-x" name="text" rows="4" required minlength="20" maxlength="1200" placeholder="Ako sa vám u nás páčilo? Čo by ste odporučili ďalším hosťom?"></textarea>
    </div>
  </div>
  <label class="check"><input type="checkbox" name="consent" value="1" required><span>Súhlasím so zverejnením recenzie s uvedeným menom po schválení hotelom. <a href="/gdpr" target="_blank">Viac informácií</a></span></label>
  <div class="form__actions">
    <button class="btn btn--gold btn--lg" type="submit"><span class="btn__label">Odoslať recenziu</span> <?= icon('arrow-right') ?></button>
    <p class="form__note"><?= icon('lock') ?> Recenzia sa zobrazí až po schválení.</p>
  </div>
  <div class="form__status" role="status" aria-live="polite" data-status></div>
</form>
