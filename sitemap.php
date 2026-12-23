<?php
/** XML sitemap: lastmod z reálnych zmien, obrázky (image sitemap) a hreflang. */
require __DIR__ . '/inc/bootstrap.php';
global $AMENITY_ORDER, $SERVICE_ORDER;
header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');
$dataMod = (int)@filemtime(__DIR__ . '/inc/data.php');
foreach (['reviews', 'gallery', 'overrides'] as $_n) $dataMod = max($dataMod, (int)@filemtime(__DIR__ . '/data/' . $_n . '.json'));
$f = fn(string $file) => max((int)@filemtime(__DIR__ . '/' . $file), $dataMod);
/* [url, priorita, changefreq, zdrojový súbor] */
$urls = [
    ['/', 1.0, 'weekly', 'index.php'], ['/sluzby', 0.9, 'monthly', 'sluzby.php'], ['/vybavenie', 0.9, 'monthly', 'vybavenie.php'],
    ['/rezervacia', 0.9, 'monthly', 'rezervacia.php'], ['/konfigurator', 0.8, 'monthly', 'konfigurator.php'], ['/galeria', 0.7, 'monthly', 'galeria.php'],
    ['/o-nas', 0.7, 'yearly', 'o-nas.php'], ['/lokalita', 0.7, 'monthly', 'lokalita.php'], ['/kontakt', 0.7, 'yearly', 'kontakt.php'],
    ['/caste-otazky', 0.6, 'monthly', 'caste-otazky.php'], ['/recenzie', 0.6, 'weekly', 'recenzie.php'], ['/3d-model', 0.6, 'yearly', '3d-model.php'],
];
foreach ($SERVICE_ORDER as $k) $urls[] = ['/sluzby/' . $k, 0.8, 'monthly', 'sluzba.php'];
foreach ($AMENITY_ORDER as $k) $urls[] = ['/vybavenie/' . $k, 0.7, 'monthly', 'vybavenie-detail.php'];
$urls[] = ['/gdpr', 0.2, 'yearly', 'gdpr.php']; $urls[] = ['/cookies', 0.2, 'yearly', 'cookies.php'];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
   . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach ($urls as [$p, $prio, $freq, $src]) {
    $loc = SITE_URL . ($p === '/' ? '/' : $p);
    $slug = $p === '/' ? 'home' : str_replace('/', '-', trim($p, '/'));
    $og = is_file(__DIR__ . '/assets/img/og/' . $slug . '.jpg') ? SITE_URL . '/assets/img/og/' . $slug . '.jpg' : '';
    echo "  <url>\n    <loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc>\n    <lastmod>" . date('Y-m-d', $f($src)) . "</lastmod>\n    <changefreq>$freq</changefreq>\n    <priority>" . number_format($prio, 1) . "</priority>\n"
       . '    <xhtml:link rel="alternate" hreflang="sk" href="' . htmlspecialchars($loc, ENT_XML1) . '"/>' . "\n";
    if ($og) echo '    <image:image><image:loc>' . htmlspecialchars($og, ENT_XML1) . '</image:loc></image:image>' . "\n";
    echo "  </url>\n";
}
echo '</urlset>';
