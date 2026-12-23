<?php
/**
 * Dopytový formulár. Použitie:
 *   $form = ['id' => 'f1', 'variant' => 'light'|'dark', 'preselect' => 'Svadba'];
 *   include ROOT.'/inc/form.php';
 */
global $EVENT_TYPES, $meta;
$f = ($form ?? []) + ['id' => 'f' . substr(md5((string)microtime(true)), 0, 4), 'variant' => 'light', 'preselect' => ''];
$map = ['svadba' => 0, 'firma' => 1, 'oslava' => 2, 'tabor' => 3];
$pre = $f['preselect'];
if (!$pre && isset($_GET['typ'], $map[$_GET['typ']])) $pre = $EVENT_TYPES[$map[$_GET['typ']]];
$id = $f['id'];
?>
<form class="form form--<?= e($f['variant']) ?>" method="post" action="/send" data-form novalidate>
  <?= form_token_input() ?>
  <input type="hidden" name="source" value="<?= e($meta['path'] ?? '/') ?>">
  <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

  <div class="form__grid">
    <div class="field">
      <label for="<?= $id ?>-name">Meno a priezvisko <span aria-hidden="true">*</span></label>
      <input id="<?= $id ?>-name" name="name" type="text" autocomplete="name" required maxlength="120">
    </div>
    <div class="field">
      <label for="<?= $id ?>-email">E-mail <span aria-hidden="true">*</span></label>
      <input id="<?= $id ?>-email" name="email" type="email" autocomplete="email" required maxlength="160">
    </div>
    <div class="field">
      <label for="<?= $id ?>-phone">Telefón</label>
      <input id="<?= $id ?>-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" placeholder="+421 …">
    </div>
    <div class="field">
      <label for="<?= $id ?>-type">Typ podujatia</label>
      <div class="select">
        <select id="<?= $id ?>-type" name="eventType">
          <option value="">Vyberte…</option>
          <?php foreach ($EVENT_TYPES as $t): ?><option<?= $t === $pre ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
        </select>
        <?= icon('chevron-down') ?>
      </div>
    </div>
    <div class="field">
      <label for="<?= $id ?>-from">Termín od</label>
      <input id="<?= $id ?>-from" name="dateFrom" type="date" min="<?= date('Y-m-d') ?>" value="<?= e(preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['dateFrom'] ?? '') ? $_GET['dateFrom'] : '') ?>">
    </div>
    <div class="field">
      <label for="<?= $id ?>-to">Termín do</label>
      <input id="<?= $id ?>-to" name="dateTo" type="date" min="<?= date('Y-m-d') ?>">
    </div>
    <div class="field">
      <label for="<?= $id ?>-guests">Počet hostí</label>
      <input id="<?= $id ?>-guests" name="guests" type="number" min="1" max="200" inputmode="numeric" placeholder="napr. 40" value="<?= e(ctype_digit($_GET['guests'] ?? '') ? $_GET['guests'] : '') ?>">
    </div>
    <div class="field field--full">
      <label for="<?= $id ?>-msg">Vaša správa</label>
      <textarea id="<?= $id ?>-msg" name="message" rows="4" maxlength="3000" placeholder="Predstavy o programe, catering, ubytovanie, špeciálne požiadavky…"></textarea>
    </div>
  </div>

  <label class="check">
    <input type="checkbox" name="consent" value="1" required>
    <span>Súhlasím so spracovaním osobných údajov za účelom vybavenia dopytu. <a href="/gdpr" target="_blank">Viac informácií</a></span>
  </label>

  <div class="form__actions">
    <button class="btn btn--gold btn--lg" type="submit"><span class="btn__label">Odoslať dopyt</span> <?= icon('arrow-right') ?></button>
    <p class="form__note"><?= icon('lock') ?> Údaje použijeme len na odpoveď na váš dopyt.</p>
  </div>
  <div class="form__status" role="status" aria-live="polite" data-status></div>
</form>
