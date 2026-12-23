<?php
require __DIR__ . '/inc/bootstrap.php';
global $SITE, $AMENITIES, $AMENITY_ORDER, $ROOMS;
$meta = [
    'title' => 'Plánovač akcie – svadba, oslava, firemná akcia | Hotel Hrádok',
    'desc'  => 'Zostavte si svadbu, oslavu, firemnú akciu alebo detský tábor v Hoteli Hrádok: vyberte termín, priestory, služby a ubytovanie a pošlite nezáväzný dopyt.',
    'path'  => '/konfigurator', 'og' => 'svadba-1', 'class' => 'is-konfigurator',
    'crumbs' => [['Plánovač']],
];
include ROOT . '/inc/header.php';
page_hero('Zostavte si <em>svoju akciu</em>', 'Vyklikajte termín, priestory, služby aj ubytovanie. Na konci nám pošlete hotový návrh a ozveme sa s ponukou na mieru.', 'svadba-1', [['Plánovač']], 'Plánovač', 'Svadobná hostina pred Hotelom Hrádok');

$types = [
  'svadba' => ['Svadba', 'heart', 'svadba-1', 'Obrad, hostina a tanec v súkromí.'],
  'firma'  => ['Firemná akcia', 'briefcase', 'firma-1', 'Konferencia, workshop alebo teambuilding.'],
  'oslava' => ['Oslava / jubileum', 'party', 'oslava-1', 'Narodeniny, výročie, rodinné stretnutie.'],
  'tabor'  => ['Detský tábor', 'tent', 'tabor-1', 'Tábor alebo športové sústredenie.'],
];
$spaces = array_values(array_filter($AMENITY_ORDER, fn($k) => $k !== 'ubytovanie'));
$services = [
  ['catering', 'Catering na mieru', 'utensils', 'Zabezpečíme stravu pre vašu skupinu.'],
  ['ranajky', 'Raňajky pre ubytovaných', 'cup', 'Ráno pre všetkých hostí v jedálni.'],
  ['vlastny', 'Vlastný dodávateľ cateringu', 'key', 'Využijete plne vybavenú kuchyňu.'],
  ['program', 'Pomoc s programom', 'target', 'Poradíme s plánom a organizáciou.'],
  ['technika', 'Prezentačná technika', 'presentation', 'Pre prednášky a firemné akcie.'],
];
?>
<section class="section cfg-section">
  <div class="container">
    <div class="cfg" data-cfg data-rooms='<?= e(json_encode(array_map(fn($r) => ['n' => $r[0], 'type' => $r[1], 'beds' => $r[3], 'extra' => $r[4]], $ROOMS))) ?>' data-presets='<?= e(json_encode([
      'svadba' => ['spaces' => ['spolocenska-miestnost', 'jedalen', 'vinaren', 'wellness', 'zahrada-gril'], 'services' => ['catering', 'ranajky'], 'guests' => 60, 'sleep' => 30],
      'firma'  => ['spaces' => ['spolocenska-miestnost', 'jedalen', 'bar'], 'services' => ['catering', 'technika', 'program'], 'guests' => 30, 'sleep' => 20],
      'oslava' => ['spaces' => ['spolocenska-miestnost', 'jedalen', 'vinaren', 'bar', 'zahrada-gril'], 'services' => ['catering', 'ranajky'], 'guests' => 40, 'sleep' => 20],
      'tabor'  => ['spaces' => ['jedalen', 'herna', 'detsky-kutik', 'zahrada-gril', 'kuchyna'], 'services' => ['vlastny'], 'guests' => 40, 'sleep' => 40],
    ], JSON_UNESCAPED_UNICODE)) ?>'>
      <div class="cfg__main">
        <ol class="cfg__nav" data-cfg-nav>
          <li class="is-active"><button type="button" data-go="0"><b>1</b><span>Podujatie</span></button></li>
          <li><button type="button" data-go="1"><b>2</b><span>Termín</span></button></li>
          <li><button type="button" data-go="2"><b>3</b><span>Priestory</span></button></li>
          <li><button type="button" data-go="3"><b>4</b><span>Izby</span></button></li>
          <li><button type="button" data-go="4"><b>5</b><span>Služby</span></button></li>
          <li><button type="button" data-go="5"><b>6</b><span>Odoslanie</span></button></li>
        </ol>

        <form class="cfg__form" method="post" action="/send" data-form novalidate>
          <?= form_token_input() ?>
          <input type="hidden" name="source" value="/konfigurator">
          <input type="hidden" name="eventType" data-out="type">
          <input type="hidden" name="dateFrom" data-out="from">
          <input type="hidden" name="dateTo" data-out="to">
          <input type="hidden" name="guests" data-out="guests">
          <input type="hidden" name="message" data-out="message">
          <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

          <!-- 1 -->
          <div class="cfg__step is-active" data-step>
            <h2 class="h3">Aké podujatie plánujete?</h2>
            <p class="cfg__hint">Podľa výberu vám predvyberieme odporúčané priestory a služby. Všetko môžete zmeniť.</p>
            <div class="cfg__types">
              <?php foreach ($types as $k => [$n, $ic, $im, $d]): ?>
                <label class="type-card">
                  <input type="radio" name="_type" value="<?= $k ?>" data-type<?= (($_GET['typ'] ?? 'svadba') === $k) ? ' checked' : '' ?>>
                  <span class="type-card__box">
                    <?= pic($im, $n, ['sizes' => '(min-width:700px) 25vw, 45vw']) ?>
                    <span class="type-card__body"><?= icon($ic) ?><strong><?= e($n) ?></strong><small><?= e($d) ?></small></span>
                    <span class="type-card__tick"><?= icon('check') ?></span>
                  </span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- 2 -->
          <div class="cfg__step" data-step hidden>
            <h2 class="h3">Kedy a koľko vás bude?</h2>
            <p class="cfg__hint">Termín môže byť orientačný, overíme ho hneď po odoslaní.</p>
            <div class="cfg__grid">
              <div class="field"><label for="cf-od">Príchod</label><input id="cf-od" type="date" min="<?= date('Y-m-d') ?>" data-in="from" value="<?= preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['dateFrom'] ?? '') ? e($_GET['dateFrom']) : '' ?>"></div>
              <div class="field"><label for="cf-do">Odchod</label><input id="cf-do" type="date" min="<?= date('Y-m-d') ?>" data-in="to"></div>
            </div>
            <div class="counter-grid">
              <div class="counter">
                <div><b>Hostia na akcii</b><small>Kapacita sály a priestorov do 80 osôb</small></div>
                <div class="stepper"><button type="button" data-dec="guests" aria-label="Menej">−</button><input type="number" min="1" max="300" data-in="guests" value="<?= ctype_digit($_GET['guests'] ?? '') ? (int)$_GET['guests'] : 40 ?>" aria-label="Počet hostí"><button type="button" data-inc="guests" aria-label="Viac">+</button></div>
                <div class="meter"><span data-meter="guests"></span></div>
                <p class="counter__note" data-note="guests"></p>
              </div>
              <div class="counter">
                <div><b>Hostia na prenocovanie</b><small>V hoteli je 39 lôžok a 4 prístelky</small></div>
                <div class="stepper"><button type="button" data-dec="sleep" aria-label="Menej">−</button><input type="number" min="0" max="300" data-in="sleep" value="20" aria-label="Počet hostí na prenocovanie"><button type="button" data-inc="sleep" aria-label="Viac">+</button></div>
                <div class="meter"><span data-meter="sleep"></span></div>
                <p class="counter__note" data-note="sleep"></p>
              </div>
            </div>
          </div>

          <!-- 3 -->
          <div class="cfg__step" data-step hidden>
            <h2 class="h3">Ktoré priestory chcete využiť?</h2>
            <p class="cfg__hint">Celý hotel je počas akcie váš, vyberte, čo budete určite potrebovať.</p>
            <label class="opt opt--all">
              <input type="checkbox" data-all data-label="Celý areál">
              <span class="opt__box"><?= pic('hotel-den', 'Celý areál Hotela Hrádok', ['sizes' => '(min-width:700px) 60vw, 92vw']) ?><span class="opt__all"><b>Celý areál</b><small>Hotel, všetky priestory, záhrada aj ohnisko. Celý objekt je len váš.</small></span><span class="opt__tick"><?= icon('check') ?></span></span>
            </label>
            <div class="opt-grid">
              <?php foreach ($spaces as $k): $a = $AMENITIES[$k]; $im = $a['img'] . '-' . str_pad((string)$a['hero'], 2, '0', STR_PAD_LEFT); ?>
                <label class="opt">
                  <input type="checkbox" value="<?= e($k) ?>" data-space data-label="<?= e($a['name']) ?>">
                  <span class="opt__box"><?= pic($im, $a['name'], ['sizes' => '(min-width:700px) 20vw, 45vw']) ?><span class="opt__label"><?= icon($a['icon']) ?><?= e($a['name']) ?></span><span class="opt__tick"><?= icon('check') ?></span></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Izby -->
          <div class="cfg__step" data-step hidden>
            <h2 class="h3">Rozdeľte hostí do izieb</h2>
            <p class="cfg__hint">Nepovinné, ale pomôže nám pripraviť presnú ponuku. Pridajte skupiny (rodina, partia kolegov…) a ťahaním ich presuňte do izby. Na telefóne klepnite na skupinu a potom na izbu.</p>
            <div class="plan" data-plan>
              <div class="plan__none" data-plan-none hidden>
                <p>Ubytovanie ste zatiaľ nezvolili. Nastavte počet hostí na prenocovanie v kroku Termín, alebo tento krok preskočte.</p>
                <button type="button" class="btn btn--outline btn--sm" data-go="1">Upraviť počet hostí</button>
              </div>
              <div class="plan__main" data-plan-main>
                <div class="plan__add">
                  <input type="text" class="plan__name" data-g-name maxlength="30" placeholder="Názov skupiny, napr. Rodina Nováková" aria-label="Názov skupiny">
                  <div class="stepper stepper--sm"><button type="button" data-g-dec aria-label="Menej">−</button><input type="number" min="1" max="8" value="2" data-g-n aria-label="Počet osôb v skupine"><button type="button" data-g-inc aria-label="Viac">+</button></div>
                  <button type="button" class="btn btn--dark btn--sm" data-g-add><?= icon('plus') ?> Pridať skupinu</button>
                </div>
                <div class="plan__pool" data-pool>
                  <span class="plan__label">Nepridelení hostia</span>
                  <div class="plan__chips" data-pool-chips></div>
                </div>
                <div class="plan__rooms" data-room-grid></div>
                <div class="plan__bar">
                  <p class="plan__status" data-plan-status role="status" aria-live="polite"></p>
                  <div class="plan__btns">
                    <button type="button" class="btn btn--outline btn--sm" data-plan-auto>Rozdeliť automaticky</button>
                    <button type="button" class="btn btn--outline btn--sm" data-plan-clear>Vymazať</button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- 4 -->
          <div class="cfg__step" data-step hidden>
            <h2 class="h3">Služby a ubytovanie</h2>
            <p class="cfg__hint">Čo za vás máme vyriešiť?</p>
            <div class="svc-grid">
              <?php foreach ($services as [$k, $n, $ic, $d]): ?>
                <label class="svc">
                  <input type="checkbox" value="<?= e($k) ?>" data-service data-label="<?= e($n) ?>">
                  <span class="svc__box"><span class="svc__icon"><?= icon($ic) ?></span><span><strong><?= e($n) ?></strong><small><?= e($d) ?></small></span><span class="svc__tick"><?= icon('check') ?></span></span>
                </label>
              <?php endforeach; ?>
            </div>
            <div class="field field--full" style="margin-top:1.4rem"><label for="cf-note">Poznámka, špeciálne požiadavky</label><textarea id="cf-note" rows="3" data-in="note" placeholder="Napríklad diétne obmedzenia, detský program, príchod deň vopred…"></textarea></div>
          </div>

          <!-- 5 -->
          <div class="cfg__step" data-step hidden>
            <h2 class="h3">Skoro hotovo, kam máme poslať ponuku?</h2>
            <p class="cfg__hint">Návrh vašej akcie pošleme spolu s kontaktom. Ozveme sa s nezáväznou ponukou na mieru.</p>
            <div class="form__grid">
              <div class="field"><label for="cf-name">Meno a priezvisko *</label><input id="cf-name" name="name" type="text" autocomplete="name" required maxlength="120"></div>
              <div class="field"><label for="cf-email">E-mail *</label><input id="cf-email" name="email" type="email" autocomplete="email" required maxlength="160"></div>
              <div class="field"><label for="cf-phone">Telefón</label><input id="cf-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" placeholder="+421 …"></div>
            </div>
            <label class="check"><input type="checkbox" name="consent" value="1" required><span>Súhlasím so spracovaním osobných údajov za účelom vybavenia dopytu. Viac informácií nájdete v <a href="/gdpr">zásadách ochrany osobných údajov</a>.</span></label>
            <div class="form__actions">
              <button class="btn btn--dark btn--lg" type="submit"><span class="btn__label">Odoslať návrh akcie</span> <?= icon('arrow-right') ?></button>
              <span class="form__note"><?= icon('lock') ?>Nezáväzné a bezplatné</span>
            </div>
            <div class="form__status" data-status role="status" aria-live="polite"></div>
          </div>

          <div class="cfg__footer">
            <button type="button" class="btn btn--outline" data-prev hidden><?= icon('chevron-left') ?> Späť</button>
            <button type="button" class="btn btn--dark" data-next>Pokračovať <?= icon('arrow-right') ?></button>
          </div>
        </form>
      </div>

      <aside class="cfg__side" data-cfg-side>
        <div class="summary">
          <p class="summary__title">Vaša akcia</p>
          <div class="summary__hero" data-sum-img></div>
          <dl class="summary__list">
            <div><dt>Podujatie</dt><dd data-sum="type">—</dd></div>
            <div><dt>Termín</dt><dd data-sum="date">Neurčený</dd></div>
            <div><dt>Hostia</dt><dd data-sum="guests">—</dd></div>
            <div><dt>Prenocovanie</dt><dd data-sum="sleep">—</dd></div>
            <div><dt>Priestory</dt><dd data-sum="spaces">—</dd></div>
            <div><dt>Izby</dt><dd data-sum="plan">—</dd></div>
            <div><dt>Služby</dt><dd data-sum="services">—</dd></div>
          </dl>
          <div class="summary__rooms"><?= icon('bed') ?><span data-sum="rooms"></span></div>
          <div class="summary__acts"><button type="button" class="btn btn--ghost btn--sm" data-share><?= icon('arrow-up-right') ?><span>Skopírovať odkaz</span></button><button type="button" class="btn btn--ghost btn--sm" data-print><?= icon('presentation') ?>Vytlačiť</button></div>
          <p class="summary__foot">Celý hotel patrí počas akcie len vám.</p>
        </div>
        <div class="callout callout--stack">
          <h3>Radšej telefonicky?</h3>
          <a class="btn btn--dark btn--sm" href="tel:<?= e($SITE['phone_raw']) ?>"><?= icon('phone') ?> <?= e($SITE['phone']) ?></a>
        </div>
      </aside>
    </div>
  </div>
</section>
<script src="/assets/js/konfigurator.js?v=<?= @filemtime(ROOT . '/assets/js/konfigurator.js') ?: 1 ?>" defer></script>
<?php include ROOT . '/inc/footer.php'; ?>
