<?php
/**
 * Hotel Hrádok – konfigurácia a pomocné funkcie.
 * Všetky údaje o hoteli upravujete tu (telefón, e-mail, sociálne siete...).
 */
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
const SITE_URL  = 'https://www.hotelhradok.eu';
const SITE_NAME = 'Hotel Hrádok';

$SITE = [
    'name'     => 'Hotel Hrádok',
    'legal'    => 'Horský hotel Hrádok',
    'phone'    => '+421 905 500 950',
    'phone_raw'=> '+421905500950',
    'email'    => 'info@hotelhradok.eu',
    'locality' => 'Bystrička',
    'region'   => 'Žilinský kraj',
    'country'  => 'SK',
    // Doplňte, ak chcete mať presnú adresu aj IČO v pätičke, schéme a GDPR (nechajte prázdne = nezobrazí sa):
    'street'   => '',
    'zip'      => '',
    'ico'      => '',
    'facebook' => 'https://www.facebook.com/profile.php?id=61577572285250&locale=sk_SK',
    'instagram'=> 'https://www.instagram.com/horskyhotelhradok/',
    'maps_q'   => 'Hotel Hrádok Bystrička',
    // Tajný kľúč pre ochranu formulárov (zmeňte na vlastný náhodný reťazec):
    'secret'   => 'b7f1c0d2a94e4e2f8a6d3c15e0f97b21hradok',
    'mail_from'=> 'info@hotelhradok.eu',
];

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = '/'): string { return $path; }
function abs_url(string $path = '/'): string { return SITE_URL . $path; }

require __DIR__ . '/store.php';
require __DIR__ . '/content.php';
apply_settings($SITE);

function icon(string $name, string $class = ''): string {
    return '<svg class="icon' . ($class ? ' ' . $class : '') . '" aria-hidden="true" focusable="false"><use href="#i-' . $name . '"/></svg>';
}

/** Responzívny obrázok (WebP, srcset 800/1600). */
function pic(string $name, string $alt, array $o = []): string {
    $o += ['sizes' => '100vw', 'class' => '', 'eager' => false];
    static $cache = [];
    $small = "/assets/img/{$name}-800.webp";
    $big   = "/assets/img/{$name}-1600.webp";
    if (!isset($cache[$name])) {
        $a = @getimagesize(ROOT . $small) ?: [800, 533];
        $b = @getimagesize(ROOT . $big) ?: $a;
        $cache[$name] = [$a, $b];
    }
    [$a, $b] = $cache[$name];
    $srcset = $small . ' ' . $a[0] . 'w';
    if ($b[0] > $a[0]) $srcset .= ', ' . $big . ' ' . $b[0] . 'w';
    $src = $b[0] > $a[0] && $o['eager'] ? $big : $small;
    return '<img src="' . $src . '" srcset="' . $srcset . '" sizes="' . e($o['sizes']) . '" alt="' . e($alt) . '" width="' . $b[0] . '" height="' . $b[1] . '"'
        . ($o['class'] ? ' class="' . e($o['class']) . '"' : '')
        . ($o['eager'] ? ' fetchpriority="high" decoding="async"' : ' loading="lazy" decoding="async"') . '>';
}
function img_url(string $name, int $w = 1600): string { return "/assets/img/{$name}-{$w}.webp"; }

/** Token formulára bez cookies (HMAC času). */
function form_token(): string {
    global $SITE;
    $t = (string)time();
    return $t . '.' . hash_hmac('sha256', $t, $SITE['secret']);
}
function form_token_valid(string $tok): bool {
    global $SITE;
    $p = explode('.', $tok, 2);
    if (count($p) !== 2 || !ctype_digit($p[0])) return false;
    if (!hash_equals(hash_hmac('sha256', $p[0], $SITE['secret']), $p[1])) return false;
    $age = time() - (int)$p[0];
    return $age >= 3 && $age <= 60 * 60 * 6;
}

require __DIR__ . '/seo.php';
require __DIR__ . '/antispam.php';
require __DIR__ . '/data.php';
apply_overrides($SERVICES, $AMENITIES);
$FAQ = faq_flat() ?: $FAQ;

/** Vykreslí hero podstránky. */
function page_hero(string $title, string $lead, string $img, array $crumbs = [], string $kicker = '', string $alt = ''): void {
    $img = hero_override($img);
    echo '<section class="page-hero"><div class="page-hero__media" data-pfx>' . pic($img, $alt ?: $title, ['eager' => true, 'sizes' => '100vw']) . '</div>';
    echo '<div class="page-hero__shade"></div><div class="container page-hero__inner">';
    if ($crumbs) {
        echo '<nav class="crumbs" aria-label="Omrvinková navigácia"><ol>';
        echo '<li><a href="/">Domov</a></li>';
        foreach ($crumbs as $c) {
            echo '<li>' . (isset($c[1]) ? '<a href="' . e($c[1]) . '">' . e($c[0]) . '</a>' : '<span aria-current="page">' . e($c[0]) . '</span>') . '</li>';
        }
        echo '</ol></nav>';
    }
    if ($kicker) echo '<p class="eyebrow eyebrow--light">' . e($kicker) . '</p>';
    echo '<h1 class="page-hero__title">' . $title . '</h1>';
    if ($lead) echo '<p class="page-hero__lead">' . e($lead) . '</p>';
    echo '</div></section>';
}

/** Spoločné CTA pásmo. */
function cta_band(string $title = '', string $text = ''): void {
    global $SITE;
    if ($title === '') $title = t_plain('cta.title');
    if ($text === '') $text = t_plain('cta.text');
    echo '<section class="cta-band"><div class="cta-band__bg" data-pfx>' . pic('hotel-noc', 'Hotel Hrádok večer v Malej Fatre', ['sizes' => '100vw']) . '</div><div class="container cta-band__inner" data-reveal>';
    echo '<div><p class="eyebrow eyebrow--light">Nezáväzný dopyt</p><h2>' . e($title) . '</h2><p>' . e($text) . '</p></div>';
    echo '<div class="cta-band__actions"><a class="btn btn--gold btn--lg" href="/rezervacia">Nezáväzne dopytovať ' . icon('arrow-right') . '</a>';
    echo '<a class="btn btn--ghost btn--lg" href="tel:' . e($SITE['phone_raw']) . '">' . icon('phone') . ' ' . e($SITE['phone']) . '</a></div></div></section>';
}

/** FAQ blok (details/summary) + dáta pre schému. */
function faq_block(array $items, string $id = 'faq'): void {
    echo '<div class="faq" id="' . e($id) . '">';
    foreach ($items as $i => $f) {
        echo '<details class="faq__item" data-reveal' . ($i === 0 ? ' open' : '') . '><summary>' . e($f[0]) . '<span class="faq__plus" aria-hidden="true"></span></summary><div class="faq__body"><p>' . e($f[1]) . '</p></div></details>';
    }
    echo '</div>';
}
function faq_schema(array $items): array {
    return ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => [
        '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
    ], $items)];
}

/** Galéria s lightboxom. $imgs = [[name, alt], ...] */
function gallery(array $imgs, string $class = ''): void {
    echo '<div class="gallery ' . e($class) . '" data-gallery>';
    foreach ($imgs as $i => $im) {
        echo '<a class="gallery__item" href="' . e(img_url($im[0])) . '" data-lightbox data-caption="' . e($im[1]) . '" data-reveal style="--d:' . (($i % 4) * 70) . 'ms">'
            . pic($im[0], $im[1], ['sizes' => '(min-width:900px) 33vw, 50vw']) . '<span class="gallery__zoom">' . icon('plus') . '</span></a>';
    }
    echo '</div>';
}
