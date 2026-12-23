<?php
/** SEO pomocníci: kľúčové slová, OG obrázky, ikony. */
declare(strict_types=1);

/** Kľúčové slová podľa stránky (základ + špecifické). */
function seo_keywords(string $path, string $title = ''): string {
    $base = ['Hotel Hrádok', 'prenájom hotela', 'prenájom celého hotela', 'exkluzívny prenájom', 'horský hotel', 'Malá Fatra', 'Bystrička', 'Martin', 'Turiec'];
    $by = [
        '/' => ['svadba v prírode', 'firemná akcia', 'oslava', 'detský tábor', 'ubytovanie Malá Fatra', 'hotel pre skupiny', 'wellness hotel Martin', 'súkromný hotel na prenájom'],
        '/sluzby' => ['svadby', 'firemné akcie', 'teambuilding', 'oslavy', 'detské tábory', 'športové sústredenia', 'akcie na kľúč'],
        '/sluzby/svadby' => ['svadba Malá Fatra', 'svadba v prírode', 'svadobné miesto Martin', 'svadba Turiec', 'svadobné ubytovanie', 'svadba pre 80 hostí', 'svadobná hostina'],
        '/sluzby/firmy' => ['firemná akcia', 'teambuilding Malá Fatra', 'firemné školenie', 'firemný víkend', 'konferencia v prírode', 'firemný event Žilina'],
        '/sluzby/oslavy' => ['oslava narodenín', 'rodinná oslava', 'výročie', 'súkromná párty', 'oslava Martin', 'rodinný zraz'],
        '/sluzby/tabory' => ['detský tábor', 'detský tábor Malá Fatra', 'športové sústredenie', 'školský výlet', 'pobyt pre deti', 'tábor Turiec'],
        '/vybavenie' => ['wellness', 'sauna', 'vírivka', 'vináreň', 'herňa', 'detský kútik', 'ohnisko', 'záhrada s grilom'],
        '/rezervacia' => ['rezervácia hotela', 'nezáväzný dopyt', 'cenová ponuka', 'prenájom hotela cena', 'voľné termíny'],
        '/konfigurator' => ['plánovač akcie', 'plánovač svadby', 'kalkulácia akcie', 'ponuka na mieru'],
        '/o-nas' => ['o hoteli', 'rodinný hotel', 'história hotela', 'Hotel Hrádok Bystrička'],
        '/lokalita' => ['výlety Malá Fatra', 'Martinské hole', 'Gaderská dolina', 'Zelená voda', 'turistika Turiec', 'čo robiť v okolí Martina', 'Skanzen Martin'],
        '/kontakt' => ['kontakt', 'adresa', 'ako sa k nám dostanete', 'mapa', 'telefón', 'e-mail'],
        '/caste-otazky' => ['časté otázky', 'FAQ', 'ako funguje prenájom hotela', 'ceny prenájmu', 'kapacita hotela'],
        '/galeria' => ['fotogaléria', 'fotky hotela', 'interiér hotela', 'svadobné fotky'],
        '/recenzie' => ['recenzie', 'hodnotenia hostí', 'skúsenosti', 'referencie'],
        '/3d-model' => ['3D model hotela', 'virtuálna prehliadka', 'areál hotela', 'pohľad na hotel'],
        '/gdpr' => ['ochrana osobných údajov', 'GDPR', 'spracovanie údajov'],
        '/cookies' => ['cookies', 'súbory cookies'],
    ];
    $extra = $by[$path] ?? [];
    if (!$extra && preg_match('~^/(vybavenie|sluzby)/~', $path)) {
        $n = trim((string)preg_replace('~\s*[|–-]\s*Hotel Hrádok\s*$~u', '', $title));
        $extra = array_filter([mb_strtolower(explode(' – ', $n)[0]), $n, 'hotel s ' . mb_strtolower(explode(' – ', $n)[0])]);
    }
    return implode(', ', array_values(array_unique(array_merge($extra, $base))));
}

/** OG obrázok 1200×630: vlastný pre stránku (assets/img/og/<slug>.jpg) alebo záložný. */
function seo_og_image(array $m): array {
    $path = (string)($m['path'] ?? '/');
    $slug = $path === '/' ? 'home' : str_replace('/', '-', trim($path, '/'));
    $file = ROOT . '/assets/img/og/' . $slug . '.jpg';
    $alt = trim((string)preg_replace('~\s*\|\s*Hotel Hrádok\s*$~u', '', (string)($m['title'] ?? 'Hotel Hrádok'))) . ' – Hotel Hrádok';
    if (is_file($file)) return ['url' => SITE_URL . '/assets/img/og/' . $slug . '.jpg?v=' . filemtime($file), 'w' => 1200, 'h' => 630, 'alt' => $alt];
    $fb = ROOT . '/assets/img/og-image.jpg';
    return ['url' => SITE_URL . '/assets/img/og-image.jpg?v=' . (int)@filemtime($fb), 'w' => 1200, 'h' => 630, 'alt' => 'Hotel Hrádok – horský hotel v Malej Fatre'];
}

/** Favicony, apple-touch-icon a manifest. */
function seo_icons(): string {
    $v = (int)@filemtime(ROOT . '/favicon.ico');
    return '<link rel="icon" href="/favicon.ico?v=' . $v . '" sizes="any">' . "\n"
        . '<link rel="icon" href="/favicon.svg?v=' . $v . '" type="image/svg+xml">' . "\n"
        . '<link rel="icon" href="/assets/img/icons/favicon-32.png?v=' . $v . '" type="image/png" sizes="32x32">' . "\n"
        . '<link rel="icon" href="/assets/img/icons/favicon-16.png?v=' . $v . '" type="image/png" sizes="16x16">' . "\n"
        . '<link rel="apple-touch-icon" href="/assets/img/icons/apple-touch-icon.png?v=' . $v . '" sizes="180x180">' . "\n"
        . '<link rel="manifest" href="/site.webmanifest?v=' . $v . '">' . "\n"
        . '<meta name="application-name" content="Hotel Hrádok"><meta name="apple-mobile-web-app-title" content="Hotel Hrádok"><meta name="msapplication-TileColor" content="#09382b">';
}
