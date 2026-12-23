<?php
/**
 * Interaktívna mapa (Google Maps). Načíta sa hneď (iframe s loading=lazy – stiahne sa až pri približení k mape).
 * Ovládanie: Satelit/Mapa, plánovač trasy, navigácia (Google/Apple/Waze), kopírovanie súradníc.
 */
global $SITE;
$mapId = $mapId ?? 'map';
$lat = '49.0541498'; $lng = '18.8669067';
// Odkaz so súradnicami (bez „place“ karty Google, takže nad mapou nie je biely box); t=k satelit, t=m mapa.
$src = 'https://maps.google.com/maps?q=' . rawurlencode($lat . ',' . $lng) . '&z=16&t=k&hl=sk&output=embed';
$dest = rawurlencode($lat . ',' . $lng);
$addr = trim(($SITE['street'] ? $SITE['street'] . ', ' : '') . ($SITE['zip'] ? $SITE['zip'] . ' ' : '') . 'Bystrička');
?>
<div class="map" data-map-wrap>
  <div class="map__bar">
    <div class="seg" role="group" aria-label="Typ mapy">
      <button type="button" class="is-on" data-map-type="sat" aria-pressed="true">Satelit</button>
      <button type="button" data-map-type="road" aria-pressed="false">Mapa</button>
    </div>
    <button type="button" class="map__copy" data-copy="<?= e($lat . ', ' . $lng) ?>" title="Skopírovať súradnice"><?= icon('pin') ?><span>GPS <?= e($lat) ?>, <?= e($lng) ?></span></button>
  </div>
  <div class="map-card" data-map data-src="<?= e($src) ?>" id="<?= e($mapId) ?>">
    <?= pic('hotel-den', 'Poloha hotela Hrádok v Bystričke na mape', ['sizes' => '(min-width:900px) 45vw, 92vw']) ?>
  </div>
  <form class="route" action="https://www.google.com/maps/dir/" method="get" target="_blank" data-route>
    <input type="hidden" name="api" value="1"><input type="hidden" name="destination" value="<?= e($lat . ',' . $lng) ?>"><input type="hidden" name="travelmode" value="driving">
    <label class="sr-only" for="<?= e($mapId) ?>-from">Odkiaľ vyrážate?</label>
    <input id="<?= e($mapId) ?>-from" name="origin" type="text" placeholder="Odkiaľ vyrážate? (mesto alebo adresa)" autocomplete="street-address">
    <button class="btn btn--dark" type="submit">Naplánovať trasu <?= icon('arrow-up-right') ?></button>
  </form>
  <ul class="map__links">
    <li><a href="https://www.google.com/maps/dir/?api=1&destination=<?= $dest ?>&travelmode=driving" target="_blank" rel="noopener noreferrer">Google Maps</a></li>
    <li><a href="https://maps.apple.com/?daddr=<?= $dest ?>&dirflg=d" target="_blank" rel="noopener noreferrer">Apple Maps</a></li>
    <li><a href="https://waze.com/ul?ll=<?= $dest ?>&navigate=yes" target="_blank" rel="noopener noreferrer">Waze</a></li>
  </ul>
</div>
