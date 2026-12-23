<?php
/** Hlavička: <head>, schéma, navigácia. Vyžaduje $meta. */
global $SITE, $NAV, $SERVICES, $SERVICE_ORDER, $AMENITIES, $AMENITY_ORDER;
$m = ($meta ?? []) + ['title' => 'Hotel Hrádok', 'desc' => '', 'path' => '/', 'og' => null, 'noindex' => false, 'crumbs' => [], 'schema' => [], 'class' => '', 'type' => 'website'];
$canon = SITE_URL . $m['path'];
$ogImg = seo_og_image($m);
$ogSize = $ogImg['w'] . 'x' . $ogImg['h'];
$kw = $m['kw'] ?? seo_keywords($m['path'], $m['title']);
$modTs = max((int)@filemtime($_SERVER['SCRIPT_FILENAME'] ?? __FILE__), (int)@filemtime(ROOT . '/inc/data.php'));
$_pageTypes = ['/o-nas' => 'AboutPage', '/kontakt' => 'ContactPage', '/galeria' => 'CollectionPage', '/sluzby' => 'CollectionPage', '/vybavenie' => 'CollectionPage', '/recenzie' => 'CollectionPage', '/caste-otazky' => 'FAQPage'];

$_amen = [];
foreach (['Súkromné wellness (fínska, infra a parná sauna, vírivka)', 'Wi-Fi v celom objekte', 'Vináreň a bar', 'Jedáleň a plne vybavená kuchyňa', 'Spoločenská miestnosť', 'Herňa (biliard, šípky, stolný tenis)', 'Detský kútik', 'Záhrada s grilom a ohniskom'] as $_f)
    $_amen[] = ['@type' => 'LocationFeatureSpecification', 'name' => $_f, 'value' => true];

$address = ['@type' => 'PostalAddress', 'addressLocality' => $SITE['locality'], 'addressRegion' => $SITE['region'], 'addressCountry' => $SITE['country']];
if ($SITE['street']) $address['streetAddress'] = $SITE['street'];
if ($SITE['zip']) $address['postalCode'] = $SITE['zip'];

$graph = [
    ['@type' => 'WebSite', '@id' => SITE_URL . '/#website', 'url' => SITE_URL . '/', 'name' => SITE_NAME, 'inLanguage' => 'sk-SK', 'publisher' => ['@id' => SITE_URL . '/#hotel']],
    [
        '@type' => ['Hotel', 'LodgingBusiness'], '@id' => SITE_URL . '/#hotel', 'name' => SITE_NAME, 'alternateName' => $SITE['legal'],
        'url' => SITE_URL . '/', 'telephone' => $SITE['phone_raw'], 'email' => $SITE['email'],
        'image' => [SITE_URL . '/assets/img/og-image.jpg', SITE_URL . img_url('hotel-den', 1600)], 'logo' => ['@type' => 'ImageObject', '@id' => SITE_URL . '/#logo', 'url' => SITE_URL . '/assets/img/logo-512.png', 'width' => 512, 'height' => 512],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 49.0541498, 'longitude' => 18.8669067], 'hasMap' => 'https://www.google.com/maps?q=49.0541498,18.8669067',
        'contactPoint' => [['@type' => 'ContactPoint', 'contactType' => 'reservations', 'telephone' => $SITE['phone_raw'], 'email' => $SITE['email'], 'availableLanguage' => ['sk', 'cs', 'en']]],
        'description' => 'Súkromný horský hotel v Malej Fatre určený na exkluzívny prenájom celého objektu – svadby, firemné akcie, oslavy, detské tábory a športové sústredenia.',
        'address' => $address, 'numberOfRooms' => 12, 'occupancy' => ['@type' => 'QuantitativeValue', 'maxValue' => 43],
        'amenityFeature' => $_amen, 'availableLanguage' => ['sk'], 'sameAs' => array_values(array_filter([$SITE['facebook'], $SITE['instagram']])),
        'areaServed' => ['Martin', 'Turiec', 'Žilina', 'Malá Fatra'],
    ],
];
$graph[] = ['@type' => $_pageTypes[$m['path']] ?? 'WebPage', '@id' => $canon . '#webpage', 'url' => $canon, 'name' => $m['title'], 'description' => $m['desc'], 'inLanguage' => 'sk-SK',
    'isPartOf' => ['@id' => SITE_URL . '/#website'], 'about' => ['@id' => SITE_URL . '/#hotel'], 'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $ogImg['url'], 'width' => $ogImg['w'], 'height' => $ogImg['h']],
    'dateModified' => date('c', $modTs)] + ($m['crumbs'] ? ['breadcrumb' => ['@id' => $canon . '#breadcrumb']] : []);
if ($m['crumbs']) {
    $_items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Domov', 'item' => SITE_URL . '/']];
    foreach ($m['crumbs'] as $_i => $_c) $_items[] = ['@type' => 'ListItem', 'position' => $_i + 2, 'name' => $_c[0], 'item' => SITE_URL . ($_c[1] ?? $m['path'])];
    $graph[] = ['@type' => 'BreadcrumbList', '@id' => $canon . '#breadcrumb', 'itemListElement' => $_items];
}
foreach ($m['schema'] as $_s) $graph[] = $_s;
$ld = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$cur = $m['path'];
$isActive = fn(string $href) => $href !== '/' && ($cur === $href || str_starts_with($cur, $href . '/'));

/* Podmenu: "vybavenie" / "sluzby" sa generuje z dát, takže nové podstránky pribudnú samy */
$_NAV = [];
foreach ($NAV as $_n) {
    $kids = $_n[2] ?? null;
    if ($kids === 'vybavenie') {
        $kids = [];
        foreach (($AMENITY_ORDER ?? array_keys($AMENITIES)) as $_k) if (isset($AMENITIES[$_k])) $kids[] = [$AMENITIES[$_k]['name'], '/vybavenie/' . $_k];
    } elseif ($kids === 'sluzby') {
        $kids = [];
        foreach (($SERVICE_ORDER ?? array_keys($SERVICES)) as $_k) if (isset($SERVICES[$_k])) $kids[] = [$SERVICES[$_k]['name'], '/sluzby/' . $_k];
    }
    $_NAV[] = ['label' => $_n[0], 'href' => $_n[1], 'kids' => is_array($kids) ? $kids : [], 'badge' => $_n[3] ?? null];
}
$navActive = function (array $n) use ($isActive): bool {
    if ($isActive($n['href'])) return true;
    foreach ($n['kids'] as $k) if ($isActive($k[1])) return true;
    return false;
};
?>
<!DOCTYPE html>
<html lang="sk" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($m['title']) ?></title>
<meta name="description" content="<?= e($m['desc']) ?>">
<meta name="keywords" content="<?= e($kw) ?>">
<meta name="author" content="Hotel Hrádok">
<link rel="canonical" href="<?= e($canon) ?>">
<link rel="alternate" hreflang="sk" href="<?= e($canon) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($canon) ?>">
<link rel="sitemap" type="application/xml" href="/sitemap.xml">
<meta name="robots" content="<?= $m['noindex'] ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1' ?>">
<meta name="theme-color" content="#0f6048">
<meta name="format-detection" content="telephone=no">
<meta property="og:locale" content="sk_SK">
<meta property="og:type" content="<?= e($m['type']) ?>">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($m['title']) ?>">
<meta property="og:description" content="<?= e($m['desc']) ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:image" content="<?= e($ogImg['url']) ?>">
<meta property="og:image:secure_url" content="<?= e($ogImg['url']) ?>">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="<?= $ogImg['w'] ?>">
<meta property="og:image:height" content="<?= $ogImg['h'] ?>">
<meta property="og:image:alt" content="<?= e($ogImg['alt']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($m['title']) ?>">
<meta name="twitter:description" content="<?= e($m['desc']) ?>">
<meta name="twitter:image" content="<?= e($ogImg['url']) ?>">
<meta name="twitter:image:alt" content="<?= e($ogImg['alt']) ?>">
<?= seo_icons() ?>
<link rel="preload" href="/assets/fonts/jakarta-latin.woff2" as="font" type="font/woff2" crossorigin>
<script>document.documentElement.className='js'</script>
<link rel="stylesheet" href="/assets/css/main.css?v=<?= @filemtime(ROOT . '/assets/css/main.css') ?: 1 ?>">
<script type="application/ld+json"><?= $ld ?></script>
</head>
<body class="<?= e($m['class']) ?>">
<a class="skip" href="#main">Preskočiť na obsah</a>

<header class="site-header" data-header>
  <div class="container site-header__inner">
    <a class="brand" href="/" aria-label="Hotel Hrádok – domovská stránka">
      <span class="brand__text"><span class="brand__stars" aria-hidden="true">★ ★ ★</span><b>Hrádok</b><small>Horský hotel</small></span>
    </a>
    <nav class="nav" aria-label="Hlavná navigácia">
      <ul>
        <?php foreach ($_NAV as $_i => $_n): $_act = $navActive($_n); $_sub = count($_n['kids']) > 0; ?>
          <li<?= $_sub ? ' class="has-sub"' : '' ?>>
            <a href="<?= e($_n['href']) ?>"<?= $_act ? ' aria-current="page"' : '' ?><?= $_sub ? ' aria-haspopup="true" aria-expanded="false"' : '' ?>><?= e($_n['label']) ?><?php if ($_n['badge']): ?><span class="nav__badge"><?= e($_n['badge']) ?></span><?php endif; ?><?php if ($_sub): ?><svg class="nav__chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg><?php endif; ?></a>
            <?php if ($_sub): ?>
              <ul class="nav__sub<?= count($_n['kids']) > 5 ? ' nav__sub--cols' : '' ?>">
                <li class="nav__all"><a href="<?= e($_n['href']) ?>">Všetko: <?= e($_n['label']) ?> →</a></li>
                <?php foreach ($_n['kids'] as $_k): ?><li><a href="<?= e($_k[1]) ?>"<?= $isActive($_k[1]) ? ' aria-current="page"' : '' ?>><?= e($_k[0]) ?></a></li><?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="site-header__actions">
      <a class="header-phone" href="tel:<?= e($SITE['phone_raw']) ?>"><?= icon('phone') ?><span><?= e($SITE['phone']) ?></span></a>
      <a class="btn btn--gold btn--sm" href="/rezervacia">Rezervovať objekt</a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Otvoriť menu"><span></span><span></span></button>
    </div>
  </div>
</header>

<div class="mobile-menu" id="mobile-menu" hidden>
  <nav aria-label="Mobilná navigácia">
    <ul>
      <li><a href="/">Domov</a></li>
      <?php foreach ($_NAV as $_n): ?>
        <?php if (count($_n['kids'])): ?>
          <li><details class="mm-group"<?= $navActive($_n) ? ' open' : '' ?>>
            <summary><?= e($_n['label']) ?></summary>
            <ul>
              <li><a href="<?= e($_n['href']) ?>">Všetko: <?= e($_n['label']) ?></a></li>
              <?php foreach ($_n['kids'] as $_k): ?><li><a href="<?= e($_k[1]) ?>"><?= e($_k[0]) ?></a></li><?php endforeach; ?>
            </ul>
          </details></li>
        <?php else: ?>
          <li><a href="<?= e($_n['href']) ?>"><?= e($_n['label']) ?><?php if ($_n['badge']): ?> <span class="nav__badge"><?= e($_n['badge']) ?></span><?php endif; ?></a></li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>
  </nav>
  <div class="mobile-menu__foot">
    <a class="btn btn--gold btn--lg" href="/rezervacia">Rezervovať objekt</a>
    <a href="tel:<?= e($SITE['phone_raw']) ?>"><?= icon('phone') ?> <?= e($SITE['phone']) ?></a>
    <a href="mailto:<?= e($SITE['email']) ?>"><?= icon('mail') ?> <?= e($SITE['email']) ?></a>
  </div>
</div>

<main id="main">
