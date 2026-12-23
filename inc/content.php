<?php
/** Upraviteľný obsah (data/*.json): nastavenia, texty, recenzie, galéria, FAQ, prepisy služieb a vybavenia. */

/* ---------- Nastavenia ---------- */
function settings_defaults(): array {
    return ['phone' => '', 'email' => '', 'street' => '', 'zip' => '', 'facebook' => '', 'instagram' => '',
        'price_from' => '', 'notify_email' => '', 'google_rating' => '', 'google_count' => '', 'google_url' => ''];
}
function apply_settings(array &$SITE): void {
    $s = store_read('settings', []);
    foreach (['phone', 'email', 'street', 'zip', 'facebook', 'instagram'] as $k) {
        if (isset($s[$k]) && trim($s[$k]) !== '') $SITE[$k] = trim($s[$k]);
    }
    if (!empty($s['phone'])) $SITE['phone_raw'] = preg_replace('/[^\d+]/', '', $s['phone']);
    foreach (['price_from', 'notify_email', 'google_rating', 'google_count', 'google_url'] as $k) $SITE[$k] = trim((string)($s[$k] ?? ''));
    $SITE['ico'] = ''; // IČO sa nezobrazuje
}

/* ---------- Texty ---------- */
/** Registr upraviteľných textov: kľúč => [skupina, popis, predvolená hodnota, viacriadkový]. *slovo* = zvýraznené (kurzíva). */
function text_registry(): array {
    return [
        'home.hero.title' => ['Úvodná stránka', 'Hlavný nadpis', 'Celý hotel *len pre vás.*', false],
        'home.hero.lead'  => ['Úvodná stránka', 'Úvodný odsek pod nadpisom', 'Exkluzívny prenájom horského hotela pre svadby, firemné akcie, oslavy a detské tábory. Žiadni cudzí hostia, celý personál a zázemie patria vašej skupine.', true],
        'home.intro.title'=> ['Úvodná stránka', 'Sekcia „O našom hoteli“ – nadpis', 'Váš súkromný *horský rezort*', false],
        'home.intro.lead' => ['Úvodná stránka', 'Sekcia „O našom hoteli“ – úvodný odsek', 'Hotel Hrádok prináša unikátnu filozofiu exkluzívneho prenájmu celého objektu. U nás nenájdete náhodných hostí – celý priestor, personál a zázemie patria počas vášho pobytu výhradne vám.', true],
        'home.intro.text' => ['Úvodná stránka', 'Sekcia „O našom hoteli“ – druhý odsek', 'Sme ideálnym útočiskom pre nezabudnuteľné svadby, rodinné jubileá, firemné stratégie a teambuildingy, ktoré vyžadujú absolútne súkromie. Hotel stojí v tichej Bystričke, len 10 minút od hlavnej cesty a mesta Martin – ľahko dostupný, no dokonale izolovaný.', true],
        'home.gallery.title' => ['Úvodná stránka', 'Galéria – nadpis', 'Pozrite sa, kde budete *hosťami*', false],
        'home.reviews.title' => ['Úvodná stránka', 'Recenzie – nadpis', 'Hostia nás *odporúčajú*', false],
        'home.location.lead' => ['Úvodná stránka', 'Lokalita – úvodný odsek', 'Hotel Hrádok sa nachádza v malebnej dedinke Bystrička, na úpätí Malej Fatry – medzi Veľkou dolinou a dolinou Lázky. Dokonalá rovnováha medzi dostupnosťou a úplným tichom.', true],
        'home.quote.text' => ['Úvodná stránka', 'Veľký citát na celú šírku s fotkou (ak je prázdny, pás sa nezobrazí; recenzie sú už v sekcii nad ním)', '', true],
        'footer.about'    => ['Pätička', 'Text v pätičke', 'Súkromný horský rezort v Bystričke pod Malou Fatrou. Prenajmite si celý hotel pre svadbu, firemnú akciu, oslavu alebo detský tábor.', true],
        'cta.title'       => ['Výzva k akcii (pás nad pätičkou)', 'Nadpis', 'Plánujete akciu v Malej Fatre?', false],
        'cta.text'        => ['Výzva k akcii (pás nad pätičkou)', 'Text', 'Napíšte nám termín a typ podujatia. Pripravíme vám nezáväznú ponuku na mieru.', true],
        'kontakt.lead'    => ['Kontakt', 'Úvodný text', 'Napíšte nám alebo zavolajte. Radi vám poradíme s termínom, programom aj cateringom.', true],
        'kontakt.reply'   => ['Kontakt', 'Odpovedáme (riadok pod kontaktmi)', 'Na dopyty reagujeme čo najskôr', false],
        'rezervacia.lead' => ['Rezervácia', 'Úvodný text', 'Napíšte termín a typ podujatia. Ozveme sa vám s nezáväznou ponukou na mieru.', true],
        'o-nas.lead'      => ['O nás', 'Podnadpis', 'Miesto, kde sa čas spomaľuje.', false],
        'sluzby.lead'     => ['Služby', 'Úvodný text', 'Špecializujeme sa na exkluzívny prenájom celého objektu pre uzavreté skupiny. Priestory sú navrhnuté tak, aby poskytovali maximálnu flexibilitu pre rôzne typy podujatí.', true],
        'cennik.note'     => ['Cena', 'Poznámka k cene (zobrazí sa pri „cena od“)', 'Konečná cena závisí od termínu, počtu hostí a vybraných služieb. Pripravíme vám nezáväznú ponuku na mieru.', true],
    ];
}
function t_raw(string $key): string {
    static $c = null;
    if ($c === null) $c = store_read('content', []);
    $reg = text_registry();
    $v = $c[$key] ?? null;
    if ($v === null || trim((string)$v) === '') return $reg[$key][2] ?? '';
    return (string)$v;
}
/** Text s *zvýraznením*, bezpečne escapovaný (výstup je HTML). */
function t(string $key): string {
    return preg_replace('/\*([^*]+)\*/u', '<em>$1</em>', e(t_raw($key)));
}
/** Čistý text bez značiek (do atribútov / meta). */
function t_plain(string $key): string { return str_replace('*', '', t_raw($key)); }

/* ---------- Obrázky hero ---------- */
function hero_override(string $default): string {
    static $h = null;
    if ($h === null) $h = store_read('heroes', []);
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $n = $h[$path] ?? '';
    return ($n && is_file(ROOT . "/assets/img/{$n}-1600.webp")) ? $n : $default;
}
function hero_for(string $path, string $default): string {
    $h = store_read('heroes', []);
    $n = $h[$path] ?? '';
    return ($n && is_file(ROOT . "/assets/img/{$n}-1600.webp")) ? $n : $default;
}
function image_library(): array {
    $r = [];
    foreach (glob(ROOT . '/assets/img/*-1600.webp') ?: [] as $f) $r[] = basename($f, '-1600.webp');
    sort($r, SORT_NATURAL);
    return $r;
}

/* ---------- Prepisy služieb / vybavenia ---------- */
function apply_overrides(array &$SERVICES, array &$AMENITIES): void {
    $o = store_read('offers', []);
    foreach (['services' => &$SERVICES, 'amenities' => &$AMENITIES] as $grp => &$arr) {
        foreach ($o[$grp] ?? [] as $slug => $f) {
            if (!isset($arr[$slug])) continue;
            foreach (['name', 'short', 'lead'] as $k) if (isset($f[$k]) && trim($f[$k]) !== '') $arr[$slug][$k] = trim($f[$k]);
        }
    }
}

/* ---------- Recenzie ---------- */
function reviews_all(): array {
    $r = store_read('reviews', null);
    if ($r === null) {
        $r = [];
        global $REVIEWS;
        foreach ($REVIEWS as $i => $x) $r[] = ['id' => 'seed' . $i, 'name' => $x[1], 'rating' => 5, 'text' => $x[0], 'date' => '2025-01-01', 'status' => 'approved', 'source' => 'google', 'photo' => '', 'url' => ''];
    }
    return $r;
}
function reviews_approved(): array {
    $r = array_values(array_filter(reviews_all(), fn($x) => ($x['status'] ?? '') === 'approved'));
    usort($r, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
    return $r;
}
function reviews_stats(): array {
    global $SITE;
    $a = reviews_approved();
    $n = count($a);
    $avg = $n ? array_sum(array_map(fn($x) => (int)$x['rating'], $a)) / $n : 0;
    $gr = (float)str_replace(',', '.', $SITE['google_rating'] ?? '');
    $gc = (int)($SITE['google_count'] ?? 0);
    if ($gr > 0 && $gc > 0) return ['avg' => $gr, 'count' => $gc, 'google' => true];
    return ['avg' => $avg, 'count' => $n, 'google' => false];
}
function source_label(array $r): string {
    return ['google' => 'Google', 'web' => 'Hosť webu', 'facebook' => 'Facebook', 'booking' => 'Booking.com'][$r['source'] ?? 'web'] ?? 'Hosť webu';
}
function stars_html(int $n, string $cls = ''): string {
    $s = '<span class="stars ' . $cls . '" role="img" aria-label="Hodnotenie ' . $n . ' z 5">';
    for ($i = 1; $i <= 5; $i++) $s .= '<span class="' . ($i <= $n ? '' : 'is-off') . '">' . icon('star') . '</span>';
    return $s . '</span>';
}
function initials(string $name): string {
    $p = preg_split('/\s+/u', trim($name));
    $s = mb_strtoupper(mb_substr($p[0] ?? '?', 0, 1));
    if (count($p) > 1) $s .= mb_strtoupper(mb_substr(end($p), 0, 1));
    return $s;
}
function avatar_html(array $r): string {
    if (!empty($r['photo']) && is_file(ROOT . $r['photo'])) return '<img class="avatar" src="' . e($r['photo']) . '" alt="" width="44" height="44" loading="lazy">';
    return '<span class="avatar avatar--txt" aria-hidden="true">' . e(initials($r['name'] ?? '?')) . '</span>';
}

/* ---------- Galéria ---------- */
function gallery_seed(): array {
    $cats = [
        ['id' => 'hotel', 'name' => 'Hotel a okolie'], ['id' => 'ubytovanie', 'name' => 'Ubytovanie'], ['id' => 'wellness', 'name' => 'Wellness'],
        ['id' => 'akcie', 'name' => 'Svadby a oslavy'], ['id' => 'firmy', 'name' => 'Firmy a tábory'], ['id' => 'gastro', 'name' => 'Gastro a bar'], ['id' => 'zabava', 'name' => 'Zábava a relax'],
    ];
    $map = [
        'hotel-den' => ['hotel', 'Hotel Hrádok počas dňa'], 'hotel-noc' => ['hotel', 'Hotel Hrádok večer'], 'exterier' => ['hotel', 'Exteriér hotela'], 'zahrada' => ['hotel', 'Záhrada a posedenie pri hoteli'],
        'ubytovanie' => ['ubytovanie', 'Ubytovanie – izba'], 'wellness' => ['wellness', 'Wellness'],
        'svadba' => ['akcie', 'Svadba v hoteli Hrádok'], 'oslava' => ['akcie', 'Oslava v hoteli Hrádok'], 'spolocenska' => ['akcie', 'Spoločenská miestnosť'],
        'firma' => ['firmy', 'Firemná akcia'], 'tabor' => ['firmy', 'Detský tábor'],
        'jedalen' => ['gastro', 'Jedáleň'], 'kuchyna' => ['gastro', 'Kuchyňa'], 'bar' => ['gastro', 'Bar'], 'vinaren' => ['gastro', 'Vináreň'],
        'herna' => ['zabava', 'Herňa'], 'detsky-kutik' => ['zabava', 'Detský kútik'],
    ];
    $items = [];
    $home = ['hotel-den', 'svadba-2', 'wellness-14', 'jedalen-02', 'firma-2', 'tabor-3', 'ubytovanie-15', 'oslava-2', 'zahrada-04'];
    foreach (image_library() as $name) {
        if (in_array($name, ['hotel-noc'], true) && false) continue;
        $pre = preg_replace('/-\d+$/', '', $name);
        if (!isset($map[$pre])) continue;
        [$cat, $alt] = $map[$pre];
        $num = preg_match('/-(\d+)$/', $name, $m) ? (int)$m[1] : 0;
        $items[] = ['img' => $name, 'alt' => $alt . ($num > 0 && !in_array($pre, ['hotel-den', 'hotel-noc'], true) ? ' (' . $num . ')' : ''), 'cat' => $cat, 'home' => in_array($name, $home, true), 'uploaded' => false];
    }
    return ['cats' => $cats, 'items' => $items];
}
function gallery_data(): array {
    $g = store_read('gallery', null);
    if (!$g || empty($g['items'])) $g = gallery_seed();
    $g['items'] = array_values(array_filter($g['items'], fn($i) => is_file(ROOT . "/assets/img/{$i['img']}-800.webp")));
    return $g;
}

/* ---------- FAQ ---------- */
/** Vráti [kategória => [[otázka, odpoveď], ...]] */
function faq_grouped(): array {
    global $FAQ;
    $f = store_read('faq', null);
    if (!$f) return ['Prenájom a ubytovanie' => $FAQ];
    $out = [];
    foreach ($f as $r) {
        if (trim($r['q'] ?? '') === '' || trim($r['a'] ?? '') === '') continue;
        $out[trim($r['cat'] ?: 'Všeobecné')][] = [$r['q'], $r['a']];
    }
    return $out;
}
function faq_flat(): array {
    $o = [];
    foreach (faq_grouped() as $items) foreach ($items as $i) $o[] = $i;
    return $o;
}

/* ---------- Okolie (lokalita) ---------- */
function places_cats(): array { return ['Turistika', 'Relax', 'Kultúra a história', 'Zábava']; }
function places_all(): array {
    global $ATTRACTIONS;
    $p = store_read('places', null);
    if ($p) return $p;
    $cat = ['Martinské hole' => 'Turistika', 'Gaderská dolina' => 'Turistika', 'Veľká Fatra' => 'Turistika', 'Kúpele Turčianske Teplice' => 'Relax', 'Jazero Zelená voda' => 'Relax',
        'Múzeum slovenskej dediny' => 'Kultúra a história', 'Hrad Sklabiňa' => 'Kultúra a história', 'Blatnický hrad' => 'Kultúra a história', 'Lanový park Turiec' => 'Zábava'];
    $ph = json_decode('{"Jazero Zelená voda":{"img":"okolie-zelena-voda"},"Lanový park Turiec":{"img":"okolie-lanovy-park"},"Martinské hole":{"img":"okolie-martinske-hole-lanovka","credit":"Foto: PlanetSlovakia.sk","credit_url":"https://www.planetslovakia.sk"},"Gaderská dolina":{"img":"okolie-gaderska-dolina","credit":"Foto: Jerzy Opioła, CC BY-SA 4.0 (Wikimedia Commons)","credit_url":"https://commons.wikimedia.org/wiki/File:Gadersk%C3%A1_dolina_WF8.jpg"},"Múzeum slovenskej dediny":{"img":"okolie-skanzen","credit":"Foto: 10ricardo, CC BY-SA 4.0 (Wikimedia Commons)","credit_url":"https://commons.wikimedia.org/wiki/File:Museum_of_Slovak_village_03.jpg"},"Kúpele Turčianske Teplice":{"img":"okolie-turcianske-teplice","credit":"Foto: Ing.Mgr.Jozef Kotulič, CC BY-SA 4.0 (Wikimedia Commons)","credit_url":"https://commons.wikimedia.org/wiki/File:K%C3%BApe%C4%BEn%C3%A9_mesto_Tur%C4%8Dianske_Teplice_19_Slovakia30.jpg"},"Veľká Fatra":{"img":"okolie-velka-fatra","credit":"Foto: Pe3kZA, CC BY-SA 3.0 (Wikimedia Commons)","credit_url":"https://commons.wikimedia.org/wiki/File:Velka_Fatra,_Krizna.jpg"},"Hrad Sklabiňa":{"img":"okolie-sklabina","credit":"Foto: Miro Elias, CC BY 4.0 (Wikimedia Commons)","credit_url":"https://commons.wikimedia.org/wiki/File:Hrad_Sklabi%C5%88a,_jar_2025.jpg"},"Blatnický hrad":{"img":"okolie-blatnica","credit":"Foto: VargaA, CC BY-SA 4.0 (Wikimedia Commons)","credit_url":"https://commons.wikimedia.org/wiki/File:Blatnica_Castle_aerial_2020_1.jpg"}}', true);
    $out = [];
    foreach ($ATTRACTIONS as $i => $a) $out[] = ['id' => 'p' . $i, 'name' => $a[2], 'cat' => $cat[$a[2]] ?? 'Turistika', 'tag' => $a[1], 'text' => $a[3], 'icon' => $a[0], 'img' => $ph[$a[2]]['img'] ?? '', 'link' => '', 'credit' => $ph[$a[2]]['credit'] ?? '', 'credit_url' => $ph[$a[2]]['credit_url'] ?? ''];
    return $out;
}
function place_map_url(array $p): string {
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($p['name'] . ' Turiec');
}
