<?php
/**
 * Administrácia webu (bez databázy – všetko v data/*.json).
 * Prihlasovacie údaje: data/admin.json (heslo je uložené len ako hash).
 */
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
global $SITE, $SERVICES, $AMENITIES, $SERVICE_ORDER, $AMENITY_ORDER;

/* ====================== Relácia a hlavičky ====================== */
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
$sdir = ROOT . '/storage/sessions';
if (!is_dir($sdir)) @mkdir($sdir, 0775, true);
if (is_dir($sdir) && is_writable($sdir)) session_save_path($sdir);
ini_set('session.use_strict_mode', '1');
ini_set('session.gc_maxlifetime', '7200');
session_name('hradok_admin');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Strict', 'secure' => $https]);
session_start();
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

function h($s): string { return e((string)$s); }
function flash(string $msg, string $type = 'ok'): void { $_SESSION['flash'][] = [$type, $msg]; }
function go(string $to): never { header('Location: ' . $to, true, 303); exit; }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(24)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf() . '">'; }
function client_key(): string { global $SITE; return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . $SITE['secret']); }

/* ====================== Obrázky (GD) ====================== */
function img_save_webp($im, string $file, int $w): bool {
    $sw = imagesx($im); $sh = imagesy($im);
    if ($sw > $w) { $nh = (int)round($sh * $w / $sw); $d = imagescale($im, $w, $nh, IMG_BICUBIC); } else { $d = $im; }
    $ok = imagewebp($d, $file, 80);
    if ($d !== $im) imagedestroy($d);
    return $ok;
}
function load_upload(array $f) {
    if (($f['error'] ?? 1) !== UPLOAD_ERR_OK) return [null, 'Nahratie zlyhalo (kód ' . ($f['error'] ?? '?') . ').'];
    if ($f['size'] > 15 * 1024 * 1024) return [null, 'Súbor je väčší ako 15 MB.'];
    $info = @getimagesize($f['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) return [null, 'Povolené sú len JPG, PNG a WebP.'];
    if (!function_exists('imagewebp')) return [null, 'Server nemá podporu WebP v GD.'];
    if ($info[0] * $info[1] > 40_000_000) return [null, 'Obrázok má príliš veľké rozlíšenie.'];
    $im = match ($info[2]) { IMAGETYPE_JPEG => @imagecreatefromjpeg($f['tmp_name']), IMAGETYPE_PNG => @imagecreatefrompng($f['tmp_name']), default => @imagecreatefromwebp($f['tmp_name']) };
    if (!$im) return [null, 'Obrázok sa nepodarilo prečítať.'];
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $ex = @exif_read_data($f['tmp_name']);
        $o = (int)($ex['Orientation'] ?? 1);
        $rot = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($rot) { $r = imagerotate($im, $rot, 0); if ($r) { imagedestroy($im); $im = $r; } }
    }
    imagepalettetotruecolor($im);
    return [$im, ''];
}
function gallery_upload_one(array $f): array {
    [$im, $err] = load_upload($f);
    if (!$im) return [null, $err];
    $name = 'g-' . date('ymd') . '-' . bin2hex(random_bytes(3));
    $dir = ROOT . '/assets/img';
    $ok = img_save_webp($im, "$dir/{$name}-1600.webp", 1600) && img_save_webp($im, "$dir/{$name}-800.webp", 800);
    imagedestroy($im);
    return $ok ? [$name, ''] : [null, 'Obrázok sa nepodarilo uložiť (skontrolujte práva zápisu do assets/img).'];
}
function avatar_upload(array $f, string $id): array {
    [$im, $err] = load_upload($f);
    if (!$im) return [null, $err];
    $w = imagesx($im); $hh = imagesy($im); $s = min($w, $hh);
    $sq = imagecrop($im, ['x' => (int)(($w - $s) / 2), 'y' => (int)(($hh - $s) / 2), 'width' => $s, 'height' => $s]);
    imagedestroy($im);
    if (!$sq) return [null, 'Orezanie zlyhalo.'];
    $dir = ROOT . '/assets/img/avatars';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $ok = img_save_webp($sq, "$dir/$id.webp", 160);
    imagedestroy($sq);
    return $ok ? ['/assets/img/avatars/' . $id . '.webp', ''] : [null, 'Uloženie fotky zlyhalo.'];
}

/* ====================== Prihlásenie ====================== */
$admin = store_read('admin', []);
$rlFile = ROOT . '/storage/rl/login-' . client_key();
@mkdir(ROOT . '/storage/rl', 0775, true);
$fails = array_filter(array_map('intval', @file($rlFile, FILE_IGNORE_NEW_LINES) ?: []), fn($t) => $t > time() - 900);
$locked = count($fails) >= 5;

if (isset($_GET['logout'])) { $_SESSION = []; session_destroy(); go('/admin'); }

if (empty($_SESSION['auth']) && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['do'] ?? '') === 'login') {
    $u = (string)($_POST['user'] ?? ''); $p = (string)($_POST['pass'] ?? '');
    if ($locked) {
        flash('Príliš veľa neúspešných pokusov. Skúste to znova o 15 minút.', 'err');
    } elseif (!hash_equals((string)($_SESSION['csrf'] ?? ''), (string)($_POST['_csrf'] ?? ''))) {
        flash('Relácia vypršala, skúste to znova.', 'err');
    } elseif ($admin && hash_equals((string)$admin['user'], $u) && password_verify($p, (string)$admin['hash'])) {
        session_regenerate_id(true);
        $_SESSION['auth'] = true; $_SESSION['last'] = time(); $_SESSION['csrf'] = bin2hex(random_bytes(24));
        @unlink($rlFile);
        go('/admin');
    } else {
        $fails[] = time(); @file_put_contents($rlFile, implode("\n", $fails));
        usleep(600000);
        flash('Nesprávne meno alebo heslo.', 'err');
    }
    go('/admin');
}
if (!empty($_SESSION['auth']) && time() - (int)($_SESSION['last'] ?? 0) > 7200) { $_SESSION = []; session_destroy(); session_start(); flash('Boli ste odhlásený pre neaktivitu.', 'err'); }
if (!empty($_SESSION['auth'])) $_SESSION['last'] = time();

function admin_head(string $title): void {
    echo '<!DOCTYPE html><html lang="sk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">'
        . '<title>' . h($title) . ' – Administrácia Hotel Hrádok</title><link rel="icon" href="/favicon.svg"><link rel="stylesheet" href="/assets/css/admin.css?v=' . (@filemtime(ROOT . '/assets/css/admin.css') ?: 1) . '"></head><body>';
}
function flashes(): void {
    foreach ($_SESSION['flash'] ?? [] as [$t, $m]) echo '<div class="flash flash--' . h($t) . '" role="status">' . h($m) . '</div>';
    unset($_SESSION['flash']);
}

if (empty($_SESSION['auth'])) {
    admin_head('Prihlásenie'); ?>
<main class="login">
  <form method="post" class="login__card" autocomplete="on">
    <p class="login__brand"><span>★ ★ ★</span><b>Hrádok</b><small>Administrácia webu</small></p>
    <?php flashes(); ?>
    <?= csrf_field() ?><input type="hidden" name="do" value="login">
    <label>Používateľ<input name="user" autocomplete="username" required autofocus></label>
    <label>Heslo<input name="pass" type="password" autocomplete="current-password" required></label>
    <button class="btn btn--primary" type="submit"<?= $locked ? ' disabled' : '' ?>>Prihlásiť sa</button>
    <?php if ($locked): ?><p class="muted">Prihlásenie je dočasne zablokované (príliš veľa pokusov).</p><?php endif; ?>
    <a class="muted" href="/">← Späť na web</a>
  </form>
</main></body></html>
<?php exit; }

/* ====================== Spracovanie akcií (POST) ====================== */
$page = (string)($_GET['p'] ?? 'dash');
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!hash_equals((string)($_SESSION['csrf'] ?? ''), (string)($_POST['_csrf'] ?? ''))) { flash('Platnosť formulára vypršala – skúste to znova.', 'err'); go('/admin?p=' . urlencode($page)); }
    $do = (string)($_POST['do'] ?? '');
    $post = fn(string $k, int $max = 5000) => trim(mb_substr(str_replace("\0", '', (string)($_POST[$k] ?? '')), 0, $max));
    $back = '/admin?p=' . urlencode($page);

    switch ($do) {
        /* ---- recenzie ---- */
        case 'review_status':
            $id = $post('id', 40); $st = $post('status', 12);
            if (in_array($st, ['approved', 'rejected', 'pending'], true)) {
                store_update('reviews', function ($l) use ($id, $st) { $l ??= reviews_all(); foreach ($l as &$r) if ($r['id'] === $id) $r['status'] = $st; return $l; }, null);
                flash($st === 'approved' ? 'Recenzia bola schválená a je zverejnená.' : ($st === 'rejected' ? 'Recenzia bola zamietnutá.' : 'Recenzia je opäť v čakaní.'));
            }
            go('/admin?p=reviews&f=' . urlencode((string)($_POST['f'] ?? '')));
        case 'review_delete':
            $id = $post('id', 40);
            store_update('reviews', function ($l) use ($id) { $l ??= reviews_all(); return array_values(array_filter($l, fn($r) => $r['id'] !== $id)); }, null);
            @unlink(ROOT . '/assets/img/avatars/' . preg_replace('/[^a-z0-9]/i', '', $id) . '.webp');
            flash('Recenzia bola odstránená.');
            go('/admin?p=reviews&f=' . urlencode((string)($_POST['f'] ?? '')));
        case 'review_save':
            $id = $post('id', 40) ?: new_id();
            $rec = ['id' => $id, 'name' => $post('name', 80), 'rating' => max(1, min(5, (int)($_POST['rating'] ?? 5))), 'text' => $post('text', 1500),
                'event' => $post('event', 60), 'date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $post('date', 10)) ? $post('date', 10) : date('Y-m-d'),
                'status' => in_array($post('status', 12), ['approved', 'pending', 'rejected'], true) ? $post('status', 12) : 'approved',
                'source' => in_array($post('source', 12), ['google', 'web', 'facebook', 'booking'], true) ? $post('source', 12) : 'web',
                'url' => preg_match('~^https?://~i', $post('url', 500)) ? $post('url', 500) : '', 'photo' => $post('photo_keep', 200)];
            if ($rec['name'] === '' || $rec['text'] === '') { flash('Meno a text recenzie sú povinné.', 'err'); go('/admin?p=reviews&edit=' . urlencode($id)); }
            if (!empty($_FILES['photo']['name']) && ($_FILES['photo']['error'] ?? 4) !== UPLOAD_ERR_NO_FILE) {
                [$pth, $err] = avatar_upload($_FILES['photo'], preg_replace('/[^a-z0-9]/i', '', $id));
                if ($pth) $rec['photo'] = $pth; else flash('Fotka: ' . $err, 'err');
            }
            if (!empty($_POST['photo_remove'])) $rec['photo'] = '';
            store_update('reviews', function ($l) use ($rec) {
                $l ??= reviews_all(); $f = false;
                foreach ($l as &$r) if ($r['id'] === $rec['id']) { $r = $rec; $f = true; }
                if (!$f) array_unshift($l, $rec);
                return $l;
            }, null);
            flash('Recenzia bola uložená.');
            go('/admin?p=reviews');

        /* ---- galéria ---- */
        case 'gal_upload':   /* záloha pre prehliadače bez JS */
            $cat = $post('cat', 40); $alt = $post('alt', 200); $n = 0;
            $files = $_FILES['imgs'] ?? null;
            if ($files && is_array($files['name'])) {
                $new = [];
                foreach ($files['name'] as $i => $nm) {
                    if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                    [$name, $err] = gallery_upload_one(['name' => $nm, 'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i], 'size' => $files['size'][$i]]);
                    if ($name) { $new[] = ['img' => $name, 'alt' => $alt !== '' ? $alt : pathinfo($nm, PATHINFO_FILENAME), 'cat' => $cat, 'home' => false, 'uploaded' => true]; $n++; }
                    else flash($nm . ': ' . $err, 'err');
                }
                if ($new) { $g = gallery_data(); $g['items'] = array_merge($new, $g['items']); store_write('gallery', $g); }
            }
            if ($n) flash("Nahraných fotiek: $n.");
            go('/admin?p=gallery');

        case 'gal_upload_ajax':   /* jedna fotka na požiadavku (hromadné nahrávanie s priebehom) */
            header('Content-Type: application/json; charset=utf-8');
            $out = function (array $a): never { echo json_encode($a, JSON_UNESCAPED_UNICODE); exit; };
            $f = $_FILES['img'] ?? null;
            if (!$f || !is_array($f) || ($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                $out(['ok' => false, 'error' => 'Súbor sa neprijal (je pravdepodobne príliš veľký).']);
            }
            [$name, $err] = gallery_upload_one($f);
            if (!$name) $out(['ok' => false, 'error' => $err]);
            $cat = $post('cat', 40);
            $orig = $post('orig', 200) ?: (string)$f['name'];
            $base = trim(preg_replace('/[-_.]+/', ' ', pathinfo($orig, PATHINFO_FILENAME)));
            $alt = $post('alt', 200);
            $res = store_update('gallery', function ($g) use ($name, $cat, $base, $alt, &$catUsed, &$altUsed) {
                if ($g === null) $g = gallery_data();
                $ids = array_column($g['cats'], 'id');
                $catUsed = in_array($cat, $ids, true) ? $cat : $ids[0];
                $catName = ''; foreach ($g['cats'] as $c) if ($c['id'] === $catUsed) $catName = $c['name'];
                // názvy typu IMG_2034 / DSC0012 nie sú popis – použijeme názov kategórie
                $altUsed = $alt !== '' ? $alt : ((preg_match('/^(img|dsc|dscn|pxl|photo|image|obrazok|screenshot)?[\s\d]*$/i', $base) || $base === '') ? $catName : ucfirst($base));
                array_unshift($g['items'], ['img' => $name, 'alt' => $altUsed, 'cat' => $catUsed, 'home' => false, 'uploaded' => true]);
                return $g;
            }, null);
            if ($res === false) $out(['ok' => false, 'error' => 'Galériu sa nepodarilo uložiť.']);
            $out(['ok' => true, 'img' => $name, 'cat' => $catUsed, 'alt' => $altUsed]);

        case 'gal_save':
            $g = gallery_data();
            $byImg = [];
            foreach ($g['items'] as $it) $byImg[$it['img']] = $it;
            $catIds = array_column($g['cats'], 'id');
            $sel = (array)($_POST['sel'] ?? []);
            $bulk = (string)($_POST['bulk'] ?? '');
            $bcat = (string)($_POST['bulk_cat'] ?? '');
            $rm = function (array $it) { if (!empty($it['uploaded'])) { @unlink(ROOT . "/assets/img/{$it['img']}-800.webp"); @unlink(ROOT . "/assets/img/{$it['img']}-1600.webp"); } };
            $out = []; $nDel = 0; $nBulk = 0;
            foreach ((array)($_POST['order'] ?? []) as $img) {
                $img = (string)$img;
                if (!isset($byImg[$img])) continue;
                $it = $byImg[$img];
                if (!empty($_POST['del'][$img])) { $rm($it); $nDel++; continue; }
                $it['alt'] = mb_substr(trim((string)($_POST['alt'][$img] ?? $it['alt'])), 0, 200);
                $c = (string)($_POST['cat'][$img] ?? $it['cat']);
                $it['cat'] = in_array($c, $catIds, true) ? $c : $it['cat'];
                $it['home'] = !empty($_POST['home'][$img]);
                if (!empty($sel[$img]) && $bulk !== '') {
                    if ($bulk === 'move' && in_array($bcat, $catIds, true)) { $it['cat'] = $bcat; $nBulk++; }
                    elseif ($bulk === 'home_on') { $it['home'] = true; $nBulk++; }
                    elseif ($bulk === 'home_off') { $it['home'] = false; $nBulk++; }
                    elseif ($bulk === 'delete') { $rm($it); $nDel++; continue; }
                }
                $out[] = $it;
            }
            $g['items'] = $out;
            store_write('gallery', $g);
            flash($nDel && $bulk === 'delete' ? "Odstránených fotiek: $nDel." : ($nBulk ? "Hotovo – upravených fotiek: $nBulk." : 'Galéria bola uložená.') . ($nDel && $bulk !== 'delete' ? " Odstránených: $nDel." : ''));
            go('/admin?p=gallery' . (($cf = $post('c', 40)) !== '' ? '&c=' . urlencode($cf) : ''));

        case 'gal_cats':
            $g = gallery_data(); $old = [];
            foreach ($g['cats'] as $c) $old[$c['id']] = $c;
            $cats = []; $deleted = 0;
            foreach ((array)($_POST['cat_order'] ?? []) as $cid) {
                $cid = (string)$cid;
                if (!isset($old[$cid])) continue;
                if (!empty($_POST['cat_del'][$cid])) { $deleted++; continue; }
                $nm = trim(mb_substr((string)($_POST['cat_name'][$cid] ?? ''), 0, 40));
                $cats[] = ['id' => $cid, 'name' => $nm !== '' ? $nm : $old[$cid]['name']];
            }
            $newc = $post('cat_new', 40);
            if ($newc !== '') $cats[] = ['id' => 'c' . substr(md5($newc . microtime()), 0, 6), 'name' => $newc];
            if (!$cats) { flash('Musí zostať aspoň jedna kategória.', 'err'); go('/admin?p=gallery&cats=1'); }
            $ids = array_column($cats, 'id');
            foreach ($g['items'] as &$gi) if (!in_array($gi['cat'], $ids, true)) $gi['cat'] = $ids[0];
            unset($gi);
            $g['cats'] = $cats;
            store_write('gallery', $g);
            flash('Kategórie boli uložené.' . ($deleted ? " Fotky zo zmazaných kategórií sa presunuli do kategórie „{$cats[0]['name']}“." : ''));
            go('/admin?p=gallery&cats=1');

        case 'gal_add':
            $g = gallery_data(); $n = 0;
            $catIds = array_column($g['cats'], 'id');
            $cat = $post('cat', 40); if (!in_array($cat, $catIds, true)) $cat = $catIds[0];
            $have = array_column($g['items'], 'img');
            foreach ((array)($_POST['img'] ?? []) as $img) {
                $img = (string)$img;
                if (!preg_match('/^[a-z0-9-]+$/', $img) || !is_file(ROOT . "/assets/img/{$img}-800.webp") || in_array($img, $have, true)) continue;
                array_unshift($g['items'], ['img' => $img, 'alt' => $img, 'cat' => $cat, 'home' => false, 'uploaded' => false]);
                $n++;
            }
            if ($n) { store_write('gallery', $g); flash("Do galérie pridaných fotiek: $n."); }
            go('/admin?p=gallery');

        /* ---- texty a hlavné fotky ---- */
        case 'texts_save':
            $c = [];
            foreach (text_registry() as $k => $def) {
                $v = trim(mb_substr(str_replace("\0", '', (string)($_POST['t'][$k] ?? '')), 0, 3000));
                if ($v !== '' && $v !== $def[2]) $c[$k] = $v;
            }
            store_write('content', $c);
            flash('Texty boli uložené.');
            go('/admin?p=texts');
        case 'heroes_save':
            $hs = [];
            foreach ((array)($_POST['hero'] ?? []) as $path => $img) {
                $path = (string)$path; $img = (string)$img;
                if ($img !== '' && preg_match('/^[a-z0-9-]+$/', $img) && is_file(ROOT . "/assets/img/{$img}-1600.webp")) $hs[$path] = $img;
            }
            store_write('heroes', $hs);
            flash('Hlavné fotky stránok boli uložené.');
            go('/admin?p=heroes');

        /* ---- služby a vybavenie ---- */
        case 'offers_save':
            $o = ['services' => [], 'amenities' => []];
            foreach (['services', 'amenities'] as $grp) {
                foreach ((array)($_POST['o'][$grp] ?? []) as $slug => $f) {
                    foreach (['name' => 80, 'short' => 400, 'lead' => 500] as $k => $max) {
                        $v = trim(mb_substr((string)($f[$k] ?? ''), 0, $max));
                        if ($v !== '') $o[$grp][(string)$slug][$k] = $v;
                    }
                }
            }
            store_write('offers', $o);
            flash('Služby a vybavenie boli uložené.');
            go('/admin?p=offers');

        /* ---- okolie ---- */
        case 'places_save':
            $old = []; foreach (places_all() as $pl) $old[$pl['id']] = $pl;
            $out = [];
            foreach ((array)($_POST['p'] ?? []) as $i => $r) {
                if (!empty($r['del'])) continue;
                $name = trim(mb_substr((string)($r['name'] ?? ''), 0, 80));
                if ($name === '') continue;
                $id = (string)($r['id'] ?? '') ?: 'p' . new_id();
                $img = (string)($old[$id]['img'] ?? '');
                $f = $_FILES['pimg'] ?? null;
                if ($f && is_array($f['name']) && ($f['error'][$i] ?? 4) === UPLOAD_ERR_OK) {
                    [$nn, $err] = gallery_upload_one(['name' => $f['name'][$i], 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]]);
                    if ($nn) $img = $nn; else flash($name . ': ' . $err, 'err');
                }
                if (!empty($r['img_remove'])) $img = '';
                $link = trim((string)($r['link'] ?? ''));
                $cat = (string)($r['cat'] ?? ''); if (!in_array($cat, places_cats(), true)) $cat = 'Turistika';
                $out[] = ['id' => $id, 'name' => $name, 'cat' => $cat, 'tag' => trim(mb_substr((string)($r['tag'] ?? ''), 0, 60)), 'text' => trim(mb_substr((string)($r['text'] ?? ''), 0, 400)),
                    'icon' => (string)($old[$id]['icon'] ?? 'mountain'), 'img' => $img, 'credit' => trim(mb_substr((string)($r['credit'] ?? ''), 0, 160)), 'credit_url' => (string)($old[$id]['credit_url'] ?? ''), 'link' => preg_match('~^https?://~i', $link) ? mb_substr($link, 0, 400) : ''];
            }
            store_write('places', $out);
            flash('Okolie bolo uložené.');
            go('/admin?p=places');

        /* ---- FAQ ---- */
        case 'faq_save':
            $rows = [];
            $q = (array)($_POST['q'] ?? []); $a = (array)($_POST['a'] ?? []); $cats = (array)($_POST['fcat'] ?? []);
            foreach ($q as $i => $qq) {
                $qq = trim(mb_substr((string)$qq, 0, 300)); $aa = trim(mb_substr((string)($a[$i] ?? ''), 0, 2500));
                if ($qq === '' || $aa === '') continue;
                $rows[] = ['cat' => trim(mb_substr((string)($cats[$i] ?? ''), 0, 60)) ?: 'Všeobecné', 'q' => $qq, 'a' => $aa];
            }
            store_write('faq', $rows);
            flash('Časté otázky boli uložené.');
            go('/admin?p=faq');

        /* ---- nastavenia ---- */
        case 'settings_save':
            $s = [];
            foreach (['phone' => 40, 'email' => 120, 'street' => 120, 'zip' => 12, 'price_from' => 120, 'notify_email' => 120, 'google_rating' => 5, 'google_count' => 6] as $k => $max) $s[$k] = $post($k, $max);
            foreach (['facebook', 'instagram', 'google_url'] as $k) { $v = $post($k, 400); $s[$k] = preg_match('~^https?://~i', $v) ? $v : ''; }
            foreach (['email', 'notify_email'] as $k) if ($s[$k] !== '' && !filter_var($s[$k], FILTER_VALIDATE_EMAIL)) { flash('Neplatný e-mail (' . $k . ').', 'err'); $s[$k] = ''; }
            store_write('settings', $s);
            flash('Nastavenia boli uložené.');
            go('/admin?p=settings');

        /* ---- účet ---- */
        case 'password':
            $cur = (string)($_POST['cur'] ?? ''); $n1 = (string)($_POST['n1'] ?? ''); $n2 = (string)($_POST['n2'] ?? '');
            $nu = $post('user', 40);
            if (!password_verify($cur, (string)$admin['hash'])) flash('Aktuálne heslo nie je správne.', 'err');
            elseif ($n1 !== '' && strlen($n1) < 10) flash('Nové heslo musí mať aspoň 10 znakov.', 'err');
            elseif ($n1 !== $n2) flash('Nové heslá sa nezhodujú.', 'err');
            else {
                $admin['hash'] = $n1 !== '' ? password_hash($n1, PASSWORD_DEFAULT) : $admin['hash'];
                if ($nu !== '') $admin['user'] = $nu;
                store_write('admin', $admin);
                flash('Prihlasovacie údaje boli zmenené.');
            }
            go('/admin?p=account');
    }
    go($back);
}

/* ====================== Zobrazenie ====================== */
$tabs = ['dash' => 'Prehľad', 'reviews' => 'Recenzie', 'gallery' => 'Galéria', 'texts' => 'Texty', 'heroes' => 'Hlavné fotky', 'offers' => 'Služby a vybavenie', 'places' => 'Okolie', 'faq' => 'Časté otázky', 'settings' => 'Nastavenia', 'account' => 'Účet'];
$groups = ['Obsah webu' => ['dash', 'reviews', 'gallery', 'texts', 'heroes', 'offers', 'places', 'faq'], 'Správa' => ['settings', 'account']];
$leads = [
    'dash' => 'Rýchly prehľad toho, čo sa na webe deje.',
    'reviews' => 'Schvaľujte recenzie od hostí a pridávajte vlastné.',
    'gallery' => 'Nahrajte fotky naraz, rozdeľte ich do kategórií a zoraďte ich presúvaním.',
    'texts' => 'Upravte nadpisy a texty na jednotlivých stránkach.',
    'heroes' => 'Vyberte veľkú fotku v hornej časti každej stránky.',
    'offers' => 'Texty a fotky vybavenia a služieb.',
    'places' => 'Zaujímavosti v okolí hotela.',
    'faq' => 'Najčastejšie otázky hostí.',
    'settings' => 'Kontakty a základné údaje hotela.',
    'account' => 'Prihlasovacie meno a heslo do administrácie.',
];
function adm_icon(string $n): string {
    $p = [
        'dash' => '<rect x="3" y="3" width="7" height="9" rx="1.6"/><rect x="14" y="3" width="7" height="5" rx="1.6"/><rect x="14" y="12" width="7" height="9" rx="1.6"/><rect x="3" y="16" width="7" height="5" rx="1.6"/>',
        'reviews' => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/>',
        'gallery' => '<rect x="3" y="4" width="18" height="16" rx="2.6"/><circle cx="9" cy="10" r="1.8"/><path d="M21 16l-5-5-8 8"/>',
        'texts' => '<path d="M5 7V4.5h14V7M12 4.5v15M9 19.5h6"/>',
        'heroes' => '<rect x="3" y="4" width="18" height="12" rx="2.2"/><path d="M8 20h8M12 16v4"/>',
        'offers' => '<path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/>',
        'places' => '<path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'faq' => '<circle cx="12" cy="12" r="9"/><path d="M9.6 9.6a2.5 2.5 0 114 2c-.9.6-1.6 1.1-1.6 2.2M12 17h.01"/>',
        'settings' => '<path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/>',
        'account' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
    ][$n] ?? '';
    return '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}
if (!isset($tabs[$page])) $page = 'dash';
$reviewsAll = reviews_all();
$pending = count(array_filter($reviewsAll, fn($r) => $r['status'] === 'pending'));

admin_head($tabs[$page]);
?>
<div class="app">
<aside class="side" id="side">
  <div class="side__head">
    <a class="side__brand" href="/admin"><span>★ ★ ★</span><b>Hrádok</b><small>administrácia</small></a>
    <button class="side__toggle" type="button" id="sidetoggle" aria-label="Menu" aria-expanded="false"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
  </div>
  <nav class="side__nav" aria-label="Sekcie">
    <?php foreach ($groups as $gl => $keys): ?>
      <p class="side__group"><?= h($gl) ?></p>
      <?php foreach ($keys as $k): ?>
        <a href="/admin?p=<?= $k ?>"<?= $k === $page ? ' class="is-on" aria-current="page"' : '' ?>><?= adm_icon($k) ?><span><?= h($tabs[$k]) ?></span><?php if ($k === 'reviews' && $pending): ?><b class="badge"><?= $pending ?></b><?php endif; ?></a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <div class="side__foot"><a href="/" target="_blank" rel="noopener">Zobraziť web ↗</a><a href="/admin?logout=1">Odhlásiť sa</a></div>
</aside>
<main class="wrap">
<?php flashes(); ?>
<header class="pagehead"><h1><?= h($tabs[$page]) ?></h1><p class="muted"><?= h($leads[$page] ?? '') ?></p></header>

<?php if ($page === 'dash'): ?>
  <?php $apr = count(array_filter($reviewsAll, fn($r) => $r['status'] === 'approved')); $gd = gallery_data(); ?>
  <div class="cards">
    <a class="stat" href="/admin?p=reviews&f=pending"><b><?= $pending ?></b><span>recenzií čaká na schválenie</span></a>
    <a class="stat" href="/admin?p=reviews&f=approved"><b><?= $apr ?></b><span>zverejnených recenzií</span></a>
    <a class="stat" href="/admin?p=gallery"><b><?= count($gd['items']) ?></b><span>fotiek v galérii</span></a>
  </div>
  <div class="quick"><a class="btn btn--primary" href="/admin?p=gallery">+ Nahrať fotky</a><a class="btn" href="/admin?p=reviews&f=pending">Schváliť recenzie</a><a class="btn" href="/admin?p=texts">Upraviť texty</a><a class="btn" href="/admin?p=faq">Časté otázky</a></div>
  <section class="panel"><h2>Posledné dopyty z webu</h2>
    <?php
    $lines = is_file(ROOT . '/storage/inquiries.log') ? array_reverse(array_slice(file(ROOT . '/storage/inquiries.log', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES), -15)) : [];
    if (!$lines) echo '<p class="muted">Zatiaľ žiadne dopyty.</p>';
    foreach ($lines as $ln): $q = json_decode($ln, true); if (!$q) continue; ?>
      <details class="inq"><summary><b><?= h($q['name'] ?? '') ?></b> · <?= h($q['type'] ?? '') ?> <small><?= h(substr((string)($q['t'] ?? ''), 0, 16)) ?></small></summary>
        <p><a href="mailto:<?= h($q['email'] ?? '') ?>"><?= h($q['email'] ?? '') ?></a><?= !empty($q['phone']) ? ' · <a href="tel:' . h($q['phone']) . '">' . h($q['phone']) . '</a>' : '' ?><br>
        Termín: <?= h(($q['from'] ?? '') ?: '—') ?> – <?= h(($q['to'] ?? '') ?: '—') ?> · Hostí: <?= h(($q['guests'] ?? '') ?: '—') ?></p>
        <pre><?= h($q['msg'] ?? '') ?></pre></details>
    <?php endforeach; ?>
  </section>
  <section class="panel"><h2>Ako to funguje</h2>
    <ul class="help"><li><b>Recenzie</b> – hostia ich píšu na webe, vy ich tu schválite. Zobrazia sa až po schválení.</li>
    <li><b>Galéria</b> – nahrajte fotky, priraďte kategóriu, zvoľte tie, ktoré sa majú zobraziť aj na úvodnej stránke.</li>
    <li><b>Texty</b> a <b>Hlavné fotky</b> – upravte nadpisy, texty a hlavný obrázok každej stránky.</li>
    <li>Všetko sa ukladá do súborov v priečinku <code>data/</code> – netreba databázu.</li></ul>
  </section>

<?php elseif ($page === 'reviews'): ?>
  <?php
  $f = (string)($_GET['f'] ?? '');
  $edit = $_GET['edit'] ?? null;
  $labels = ['pending' => 'Čaká', 'approved' => 'Zverejnená', 'rejected' => 'Zamietnutá'];
  if ($edit !== null):
      $cur = null; foreach ($reviewsAll as $r) if ($r['id'] === $edit) $cur = $r;
      $cur ??= ['id' => '', 'name' => '', 'rating' => 5, 'text' => '', 'event' => '', 'date' => date('Y-m-d'), 'status' => 'approved', 'source' => 'google', 'photo' => '', 'url' => ''];
  ?>
    <form class="panel form" method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="do" value="review_save"><input type="hidden" name="id" value="<?= h($cur['id']) ?>"><input type="hidden" name="photo_keep" value="<?= h($cur['photo']) ?>">
      <h2><?= $cur['id'] ? 'Upraviť recenziu' : 'Pridať recenziu' ?></h2>
      <div class="grid2">
        <label>Meno<input name="name" value="<?= h($cur['name']) ?>" required maxlength="80"></label>
        <label>Hodnotenie<select name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"<?= (int)$cur['rating'] === $i ? ' selected' : '' ?>><?= str_repeat('★', $i) ?> (<?= $i ?>)</option><?php endfor; ?></select></label>
        <label>Zdroj<select name="source"><?php foreach (['google' => 'Google', 'web' => 'Hosť webu', 'facebook' => 'Facebook', 'booking' => 'Booking.com'] as $k => $v): ?><option value="<?= $k ?>"<?= $cur['source'] === $k ? ' selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></label>
        <label>Stav<select name="status"><?php foreach ($labels as $k => $v): ?><option value="<?= $k ?>"<?= $cur['status'] === $k ? ' selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></label>
        <label>Dátum<input type="date" name="date" value="<?= h($cur['date']) ?>"></label>
        <label>Typ akcie (nepovinné)<input name="event" value="<?= h($cur['event'] ?? '') ?>" maxlength="60"></label>
        <label class="full">Odkaz na pôvodnú recenziu (nepovinné, napr. Google)<input name="url" type="url" value="<?= h($cur['url']) ?>" placeholder="https://…"></label>
        <label class="full">Text recenzie<textarea name="text" rows="5" required maxlength="1500"><?= h($cur['text']) ?></textarea></label>
        <label class="full">Fotka hodnotiteľa (nepovinné, ak ju má povolenú publikovať)
          <?php if ($cur['photo']): ?><span class="inline"><img class="thumb-sm" src="<?= h($cur['photo']) ?>" alt=""> <label class="check"><input type="checkbox" name="photo_remove" value="1"> odstrániť fotku</label></span><?php endif; ?>
          <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
      </div>
      <p class="actions"><button class="btn btn--primary" type="submit">Uložiť</button> <a class="btn" href="/admin?p=reviews">Zrušiť</a></p>
    </form>
  <?php else: ?>
    <p class="toolbar">
      <?php foreach (['' => 'Všetky', 'pending' => 'Čakajúce', 'approved' => 'Zverejnené', 'rejected' => 'Zamietnuté'] as $k => $v): ?><a class="chip<?= $f === $k ? ' is-on' : '' ?>" href="/admin?p=reviews<?= $k ? '&f=' . $k : '' ?>"><?= $v ?></a><?php endforeach; ?>
      <a class="btn btn--primary right" href="/admin?p=reviews&edit=">+ Pridať recenziu ručne</a>
    </p>
    <p class="muted">Tip: skutočné Google recenzie môžete pridať ručne (meno, text, odkaz na pôvodnú recenziu). Skontrolujte, že úvodné recenzie zo starého webu sú pravé – inak ich zmažte.</p>
    <?php $shown = 0; foreach ($reviewsAll as $r): if ($f && $r['status'] !== $f) continue; $shown++; ?>
      <article class="rv rv--<?= h($r['status']) ?>">
        <div class="rv__head"><?= avatar_html($r) ?><div><b><?= h($r['name']) ?></b> <small><?= h(source_label($r)) ?> · <?= h($r['date']) ?><?= !empty($r['event']) ? ' · ' . h($r['event']) : '' ?></small><br><span class="star-row"><?= str_repeat('★', (int)$r['rating']) ?><i><?= str_repeat('★', 5 - (int)$r['rating']) ?></i></span></div><span class="tag tag--<?= h($r['status']) ?>"><?= h($labels[$r['status']] ?? $r['status']) ?></span></div>
        <p><?= nl2br(h($r['text'])) ?></p>
        <form method="post" class="rv__actions"><?= csrf_field() ?><input type="hidden" name="id" value="<?= h($r['id']) ?>"><input type="hidden" name="f" value="<?= h($f) ?>">
          <?php if ($r['status'] !== 'approved'): ?><button class="btn btn--primary" name="do" value="review_status" onclick="this.form.status.value='approved'">Schváliť</button><?php endif; ?>
          <?php if ($r['status'] !== 'rejected'): ?><button class="btn" name="do" value="review_status" onclick="this.form.status.value='rejected'">Zamietnuť</button><?php endif; ?>
          <input type="hidden" name="status" value="">
          <a class="btn" href="/admin?p=reviews&edit=<?= h(urlencode($r['id'])) ?>">Upraviť</a>
          <button class="btn btn--danger" name="do" value="review_delete" onclick="return confirm('Naozaj zmazať túto recenziu?')">Zmazať</button>
        </form>
      </article>
    <?php endforeach; if (!$shown) echo '<p class="muted">Žiadne recenzie v tomto zozname.</p>'; ?>
  <?php endif; ?>

<?php elseif ($page === 'gallery'): ?>
  <?php
  $g = gallery_data(); $inG = array_column($g['items'], 'img'); $lib = array_values(array_diff(image_library(), $inG));
  $cnt = []; foreach ($g['items'] as $it) $cnt[$it['cat']] = ($cnt[$it['cat']] ?? 0) + 1;
  $catIds = array_column($g['cats'], 'id');
  $cf = (string)($_GET['c'] ?? ''); if (!in_array($cf, $catIds, true)) $cf = '';
  $defCat = $cf ?: $catIds[0];
  ?>
  <section class="panel upl" id="upl">
    <div class="upl__top">
      <h2>Pridať fotky</h2>
      <label class="upl__cat">Zaradiť do kategórie
        <select id="uplcat"><?php foreach ($g['cats'] as $c): ?><option value="<?= h($c['id']) ?>"<?= $c['id'] === $defCat ? ' selected' : '' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select>
      </label>
    </div>
    <div class="drop" id="drop" tabindex="0" role="button" aria-label="Vybrať fotky na nahranie">
      <svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1.5 1.5 0 001.5 1.5h13A1.5 1.5 0 0020 19v-3"/></svg>
      <p><b>Pretiahnite sem fotky</b> alebo <span class="drop__link">vyberte z počítača</span></p>
      <small>Môžete označiť aj desiatky fotiek naraz. JPG, PNG alebo WebP · veľké fotky sa pred nahraním automaticky zmenšia.</small>
      <input type="file" id="files" accept="image/jpeg,image/png,image/webp" multiple hidden>
    </div>
    <ul class="uplist" id="uplist" aria-live="polite"></ul>
    <noscript>
      <form method="post" enctype="multipart/form-data" class="form inline-form"><?= csrf_field() ?><input type="hidden" name="do" value="gal_upload">
        <label>Fotky<input type="file" name="imgs[]" accept="image/jpeg,image/png,image/webp" multiple required></label>
        <label>Kategória<select name="cat"><?php foreach ($g['cats'] as $c): ?><option value="<?= h($c['id']) ?>"><?= h($c['name']) ?></option><?php endforeach; ?></select></label>
        <label>Popis<input name="alt" maxlength="200"></label><button class="btn btn--primary" type="submit">Nahrať</button>
      </form>
    </noscript>
  </section>

  <div class="gal-head">
    <div class="chips" role="tablist" aria-label="Kategórie fotiek">
      <button type="button" class="chip<?= $cf === '' ? ' is-on' : '' ?>" data-filter="">Všetky <b data-count="all"><?= count($g['items']) ?></b></button>
      <?php foreach ($g['cats'] as $c): ?><button type="button" class="chip<?= $cf === $c['id'] ? ' is-on' : '' ?>" data-filter="<?= h($c['id']) ?>"><?= h($c['name']) ?> <b data-count="<?= h($c['id']) ?>"><?= (int)($cnt[$c['id']] ?? 0) ?></b></button><?php endforeach; ?>
    </div>
    <div class="gal-head__tools">
      <button type="button" class="btn btn--sm" id="selall">Označiť zobrazené</button>
      <button type="button" class="btn btn--sm" data-open="catpanel">Spravovať kategórie</button>
    </div>
  </div>

  <section class="panel catpanel" id="catpanel"<?= !empty($_GET['cats']) ? '' : ' hidden' ?>>
    <h2>Kategórie</h2>
    <form method="post" class="form"><?= csrf_field() ?><input type="hidden" name="do" value="gal_cats">
      <div class="catlist" id="catlist">
        <?php foreach ($g['cats'] as $c): ?>
          <div class="catrow" data-catrow>
            <input type="hidden" name="cat_order[]" value="<?= h($c['id']) ?>">
            <input name="cat_name[<?= h($c['id']) ?>]" value="<?= h($c['name']) ?>" maxlength="40" aria-label="Názov kategórie">
            <span class="muted catrow__n"><?= (int)($cnt[$c['id']] ?? 0) ?> fotiek</span>
            <span class="mv"><button type="button" data-cmv="-1" aria-label="Vyššie">↑</button><button type="button" data-cmv="1" aria-label="Nižšie">↓</button></span>
            <label class="check check--del"><input type="checkbox" name="cat_del[<?= h($c['id']) ?>]" value="1"> Zmazať</label>
          </div>
        <?php endforeach; ?>
        <div class="catrow catrow--new"><input name="cat_new" placeholder="+ Nová kategória (napr. Zima)" maxlength="40" aria-label="Nová kategória"></div>
      </div>
      <p class="muted">Poradie kategórií určuje poradie filtra na webe. Fotky zo zmazanej kategórie sa presunú do prvej zostávajúcej.</p>
      <p class="actions"><button class="btn btn--primary" type="submit">Uložiť kategórie</button> <button class="btn" type="button" data-close="catpanel">Zavrieť</button></p>
    </form>
  </section>

  <form method="post" id="galform"><?= csrf_field() ?><input type="hidden" name="do" value="gal_save"><input type="hidden" name="c" id="cf" value="<?= h($cf) ?>">
    <div class="gal" id="galgrid">
      <?php foreach ($g['items'] as $it): $k = $it['img']; ?>
        <div class="gal__item" data-item data-cat="<?= h($it['cat']) ?>"<?= $cf !== '' && $it['cat'] !== $cf ? ' hidden' : '' ?>>
          <input type="hidden" name="order[]" value="<?= h($k) ?>">
          <div class="gal__img">
            <img src="<?= h(img_url($k, 800)) ?>" alt="" loading="lazy" draggable="false">
            <label class="gal__sel" title="Označiť"><input type="checkbox" name="sel[<?= h($k) ?>]" value="1" data-sel><span></span></label>
            <label class="gal__home" title="Zobraziť aj na úvodnej stránke"><input type="checkbox" name="home[<?= h($k) ?>]" value="1"<?= !empty($it['home']) ? ' checked' : '' ?>><span>★ Úvodná</span></label>
            <span class="gal__grip" data-grip title="Chyťte a presuňte" aria-label="Presunúť">⠿</span>
            <?php if (empty($it['uploaded'])): ?><span class="gal__tag">z knižnice</span><?php endif; ?>
          </div>
          <input name="alt[<?= h($k) ?>]" value="<?= h($it['alt']) ?>" placeholder="Popis fotky" maxlength="200" aria-label="Popis fotky">
          <div class="gal__row">
            <select name="cat[<?= h($k) ?>]" data-catsel aria-label="Kategória"><?php foreach ($g['cats'] as $c): ?><option value="<?= h($c['id']) ?>"<?= $c['id'] === $it['cat'] ? ' selected' : '' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select>
            <span class="mv"><button type="button" data-mv="-1" aria-label="Posunúť dopredu">←</button><button type="button" data-mv="1" aria-label="Posunúť dozadu">→</button></span>
            <label class="gal__del" title="<?= !empty($it['uploaded']) ? 'Zmazať fotku' : 'Skryť z galérie' ?>"><input type="checkbox" name="del[<?= h($k) ?>]" value="1" data-del><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a1.5 1.5 0 001.5 1.4h7A1.5 1.5 0 0017 19l1-12M9 7V4.5h6V7"/></svg></label>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="gal-empty muted" id="galempty" hidden>V tejto kategórii zatiaľ nie sú žiadne fotky. Nahrajte ich vyššie alebo ich sem presuňte z inej kategórie.</p>

    <div class="bar" id="bar">
      <div class="bar__sel" id="barsel" hidden>
        <b id="selcount">0</b><span>označených</span>
        <select name="bulk_cat" aria-label="Presunúť do kategórie"><?php foreach ($g['cats'] as $c): ?><option value="<?= h($c['id']) ?>"><?= h($c['name']) ?></option><?php endforeach; ?></select>
        <button class="btn btn--sm" type="submit" name="bulk" value="move">Presunúť</button>
        <button class="btn btn--sm" type="submit" name="bulk" value="home_on">★ Na úvodnú</button>
        <button class="btn btn--sm" type="submit" name="bulk" value="home_off">Z úvodnej preč</button>
        <button class="btn btn--sm btn--danger" type="submit" name="bulk" value="delete" data-confirm="Naozaj odstrániť označené fotky z galérie? Nahrané fotky sa zmažú natrvalo.">Odstrániť</button>
        <button class="btn btn--sm btn--ghost" type="button" id="selnone">Zrušiť výber</button>
      </div>
      <div class="bar__save"><span class="dirty" id="dirty" hidden>● Neuložené zmeny</span><span class="muted" id="barinfo"><?= count($g['items']) ?> fotiek</span><button class="btn btn--primary" type="submit" name="bulk" value="">Uložiť zmeny</button></div>
    </div>
  </form>

  <?php if ($lib): ?>
  <section class="panel"><h2>Fotky z knižnice webu (<?= count($lib) ?>)</h2>
    <p class="muted">Tieto fotky sú na serveri, ale nie sú v galérii. Označte tie, ktoré chcete pridať.</p>
    <form method="post" class="form"><?= csrf_field() ?><input type="hidden" name="do" value="gal_add">
      <div class="libgrid"><?php foreach ($lib as $n): ?><label class="lib"><input type="checkbox" name="img[]" value="<?= h($n) ?>"><img src="<?= h(img_url($n, 800)) ?>" alt="<?= h($n) ?>" title="<?= h($n) ?>" loading="lazy"><span></span></label><?php endforeach; ?></div>
      <p class="actions"><label class="inline-lab">Do kategórie <select name="cat"><?php foreach ($g['cats'] as $c): ?><option value="<?= h($c['id']) ?>"><?= h($c['name']) ?></option><?php endforeach; ?></select></label> <button class="btn btn--primary" type="submit">Pridať označené do galérie</button></p>
    </form>
  </section>
  <?php endif; ?>

<?php elseif ($page === 'texts'): ?>
  <form method="post" class="form"><?= csrf_field() ?><input type="hidden" name="do" value="texts_save">
    <p class="muted">Prázdne pole = použije sa pôvodný text. Slovo v hviezdičkách <code>*takto*</code> sa zvýrazní farebnou kurzívou.</p>
    <?php $grp = ''; foreach (text_registry() as $k => [$g0, $lab, $def, $multi]): if ($g0 !== $grp): if ($grp) echo '</section>'; $grp = $g0; echo '<section class="panel"><h2>' . h($g0) . '</h2>'; endif;
        $cur = t_raw($k); ?>
      <label><?= h($lab) ?>
        <?php if ($multi): ?><textarea name="t[<?= h($k) ?>]" rows="3" maxlength="3000" placeholder="<?= h($def) ?>"><?= h($cur === $def ? '' : $cur) ?></textarea>
        <?php else: ?><input name="t[<?= h($k) ?>]" maxlength="300" placeholder="<?= h($def) ?>" value="<?= h($cur === $def ? '' : $cur) ?>"><?php endif; ?></label>
    <?php endforeach; echo '</section>'; ?>
    <p class="actions sticky"><button class="btn btn--primary" type="submit">Uložiť texty</button></p>
  </form>

<?php elseif ($page === 'heroes'): ?>
  <?php
  $lib = image_library(); $hs = store_read('heroes', []);
  $paths = ['/' => 'Úvodná stránka', '/o-nas' => 'O nás', '/vybavenie' => 'Vybavenie', '/sluzby' => 'Služby', '/konfigurator' => 'Plánovač', '/lokalita' => 'Lokalita', '/kontakt' => 'Kontakt', '/rezervacia' => 'Rezervácia', '/galeria' => 'Galéria', '/recenzie' => 'Recenzie', '/caste-otazky' => 'Časté otázky'];
  foreach ($SERVICE_ORDER as $s) $paths['/sluzby/' . $s] = 'Služba: ' . $SERVICES[$s]['name'];
  foreach ($AMENITY_ORDER as $s) $paths['/vybavenie/' . $s] = 'Vybavenie: ' . $AMENITIES[$s]['name'];
  ?>
  <form method="post" class="form"><?= csrf_field() ?><input type="hidden" name="do" value="heroes_save">
    <p class="muted">Vyberte hlavnú fotku (veľký obrázok v hornej časti) pre každú stránku. „Predvolená“ ponechá pôvodnú fotku. Nové fotky najprv nahrajte v sekcii Galéria.</p>
    <div class="heroes">
      <?php foreach ($paths as $p => $label): $v = $hs[$p] ?? ''; ?>
        <label class="hero-pick"><span><?= h($label) ?></span><small><?= h($p) ?></small>
          <select name="hero[<?= h($p) ?>]" onchange="var i=this.parentNode.querySelector('img');if(i){i.src=this.value?'/assets/img/'+this.value+'-800.webp':'';i.hidden=!this.value}">
            <option value="">Predvolená</option><?php foreach ($lib as $n): ?><option<?= $n === $v ? ' selected' : '' ?>><?= h($n) ?></option><?php endforeach; ?>
          </select>
          <img class="thumb" src="<?= $v ? h(img_url($v, 800)) : '' ?>" alt=""<?= $v ? '' : ' hidden' ?>>
        </label>
      <?php endforeach; ?>
    </div>
    <p class="actions sticky"><button class="btn btn--primary" type="submit">Uložiť</button></p>
  </form>

<?php elseif ($page === 'offers'): ?>
  <?php
  $orig = (function () { require ROOT . '/inc/data.php'; return [$SERVICES, $AMENITIES]; })();
  $ov = store_read('offers', []);
  ?>
  <form method="post" class="form"><?= csrf_field() ?><input type="hidden" name="do" value="offers_save">
    <p class="muted">Upravte názov a krátke popisy. Prázdne pole = pôvodný text. Dlhé texty podstránok ostávajú pôvodné.</p>
    <?php foreach (['services' => ['Služby', $SERVICE_ORDER, $orig[0]], 'amenities' => ['Vybavenie', $AMENITY_ORDER, $orig[1]]] as $grp => [$gl, $order, $o0]): ?>
      <h2><?= h($gl) ?></h2>
      <?php foreach ($order as $slug): $d = $o0[$slug]; $cv = $ov[$grp][$slug] ?? []; ?>
        <details class="panel acc"><summary><b><?= h($d['name']) ?></b> <small>/<?= $grp === 'services' ? 'sluzby' : 'vybavenie' ?>/<?= h($slug) ?></small></summary>
          <label>Názov<input name="o[<?= $grp ?>][<?= h($slug) ?>][name]" maxlength="80" placeholder="<?= h($d['name']) ?>" value="<?= h($cv['name'] ?? '') ?>"></label>
          <label>Krátky popis (karty)<textarea name="o[<?= $grp ?>][<?= h($slug) ?>][short]" rows="2" maxlength="400" placeholder="<?= h($d['short']) ?>"><?= h($cv['short'] ?? '') ?></textarea></label>
          <label>Úvodný text stránky<textarea name="o[<?= $grp ?>][<?= h($slug) ?>][lead]" rows="2" maxlength="500" placeholder="<?= h($d['lead']) ?>"><?= h($cv['lead'] ?? '') ?></textarea></label>
        </details>
      <?php endforeach; endforeach; ?>
    <p class="actions sticky"><button class="btn btn--primary" type="submit">Uložiť</button></p>
  </form>

<?php elseif ($page === 'places'): ?>
  <?php $pls = places_all(); $pls[] = ['id' => '', 'name' => '', 'cat' => 'Turistika', 'tag' => '', 'text' => '', 'icon' => 'mountain', 'img' => '', 'link' => '']; ?>
  <form method="post" enctype="multipart/form-data" class="form"><?= csrf_field() ?><input type="hidden" name="do" value="places_save">
    <p class="muted">Miesta v okolí na stránke Lokalita. Pridajte vlastnú fotku (ktorú máte právo použiť) a odkaz na oficiálny web. Bez odkazu sa tlačidlo „V mape“ otvorí v Google Maps. Zmazanie: zaškrtnite „Zmazať“. Posledný prázdny riadok je na pridanie nového miesta.</p>
    <?php foreach ($pls as $i => $pl): ?>
      <section class="panel place-row">
        <input type="hidden" name="p[<?= $i ?>][id]" value="<?= h($pl['id']) ?>">
        <div class="grid2">
          <label>Názov<input name="p[<?= $i ?>][name]" value="<?= h($pl['name']) ?>" maxlength="80" placeholder="<?= $pl['id'] ? '' : '+ Nové miesto' ?>"></label>
          <label>Kategória<select name="p[<?= $i ?>][cat]"><?php foreach (places_cats() as $c): ?><option<?= $c === $pl['cat'] ? ' selected' : '' ?>><?= h($c) ?></option><?php endforeach; ?></select></label>
          <label>Štítok na fotke (napr. Turistika a lyžovanie)<input name="p[<?= $i ?>][tag]" value="<?= h($pl['tag']) ?>" maxlength="60"></label>
          <label>Odkaz na oficiálny web (nepovinné)<input name="p[<?= $i ?>][link]" type="url" value="<?= h($pl['link']) ?>" placeholder="https://…"></label>
          <label class="full">Popis<textarea name="p[<?= $i ?>][text]" rows="2" maxlength="400"><?= h($pl['text']) ?></textarea></label>
          <label class="full">Autor fotky (zobrazí sa pod fotkou, napr. „Foto: Meno, CC BY-SA 4.0“)<input name="p[<?= $i ?>][credit]" value="<?= h($pl['credit'] ?? '') ?>" maxlength="160"></label>
          <label class="full">Fotka
            <?php if ($pl['img']): ?><span class="inline"><img class="thumb-sm" style="border-radius:8px;width:90px" src="<?= h(img_url($pl['img'], 800)) ?>" alt=""> <label class="check"><input type="checkbox" name="p[<?= $i ?>][img_remove]" value="1"> odstrániť fotku</label></span><?php endif; ?>
            <input type="file" name="pimg[<?= $i ?>]" accept="image/jpeg,image/png,image/webp"></label>
        </div>
        <?php if ($pl['id']): ?><label class="check check--del"><input type="checkbox" name="p[<?= $i ?>][del]" value="1"> Zmazať toto miesto</label><?php endif; ?>
      </section>
    <?php endforeach; ?>
    <p class="actions sticky"><button class="btn btn--primary" type="submit">Uložiť okolie</button></p>
  </form>

<?php elseif ($page === 'faq'): ?>
  <?php $rows = []; foreach (faq_grouped() as $cat => $items) foreach ($items as $it) $rows[] = [$cat, $it[0], $it[1]]; ?>
  <form method="post" class="form" id="faqform"><?= csrf_field() ?><input type="hidden" name="do" value="faq_save">
    <p class="muted">Otázky sa na stránke „Časté otázky“ zoskupia podľa kategórie. Riadok s prázdnou otázkou alebo odpoveďou sa pri uložení zahodí (takto otázku zmažete). Dôležité: otázky špecifické pre svadby, firmy atď. sú priamo pri službách.</p>
    <div id="faqrows">
      <?php foreach ($rows as $r): ?>
        <div class="faqrow" data-item><div class="faqrow__top"><input name="fcat[]" value="<?= h($r[0]) ?>" placeholder="Kategória" list="faqcats" maxlength="60"><span class="mv"><button type="button" data-mv="-1">↑</button><button type="button" data-mv="1">↓</button></span></div>
          <input name="q[]" value="<?= h($r[1]) ?>" placeholder="Otázka" maxlength="300"><textarea name="a[]" rows="3" placeholder="Odpoveď" maxlength="2500"><?= h($r[2]) ?></textarea></div>
      <?php endforeach; ?>
    </div>
    <datalist id="faqcats"><?php foreach (array_keys(faq_grouped()) as $c): ?><option value="<?= h($c) ?>"><?php endforeach; ?></datalist>
    <template id="faqtpl"><div class="faqrow" data-item><div class="faqrow__top"><input name="fcat[]" placeholder="Kategória" list="faqcats" maxlength="60"><span class="mv"><button type="button" data-mv="-1">↑</button><button type="button" data-mv="1">↓</button></span></div><input name="q[]" placeholder="Otázka" maxlength="300"><textarea name="a[]" rows="3" placeholder="Odpoveď" maxlength="2500"></textarea></div></template>
    <p class="actions sticky"><button class="btn" type="button" id="faqadd">+ Pridať otázku</button> <button class="btn btn--primary" type="submit">Uložiť otázky</button></p>
  </form>

<?php elseif ($page === 'settings'): ?>
  <?php $s = store_read('settings', []) + settings_defaults(); ?>
  <form method="post" class="form panel"><?= csrf_field() ?><input type="hidden" name="do" value="settings_save">
    <p class="muted">Prázdne pole = použije sa pôvodná hodnota z webu (alebo sa údaj nezobrazí).</p>
    <div class="grid2">
      <label>Telefón<input name="phone" value="<?= h($s['phone']) ?>" placeholder="<?= h($SITE['phone']) ?>"></label>
      <label>E-mail (zobrazený na webe)<input name="email" type="email" value="<?= h($s['email']) ?>" placeholder="<?= h($SITE['email']) ?>"></label>
      <label>Ulica a číslo<input name="street" value="<?= h($s['street']) ?>" placeholder="napr. Bystrička 123"></label>
      <label>PSČ<input name="zip" value="<?= h($s['zip']) ?>" placeholder="038 02"></label>
      <label>Facebook (odkaz)<input name="facebook" type="url" value="<?= h($s['facebook']) ?>" placeholder="https://…"></label>
      <label>Instagram (odkaz)<input name="instagram" type="url" value="<?= h($s['instagram']) ?>" placeholder="https://…"></label>
      <label class="full">Cena „od…“ (zobrazí sa na webe, ak je vyplnená)<input name="price_from" value="<?= h($s['price_from']) ?>" placeholder="napr. Prenájom celého hotela od 1 500 € / noc"></label>
      <label>E-mail pre upozornenia na recenzie<input name="notify_email" type="email" value="<?= h($s['notify_email']) ?>" placeholder="<?= h($SITE['email']) ?>"></label>
      <label>Odkaz na Google recenzie<input name="google_url" type="url" value="<?= h($s['google_url']) ?>" placeholder="https://g.page/r/…/review"></label>
      <label>Google hodnotenie (napr. 4,8)<input name="google_rating" value="<?= h($s['google_rating']) ?>" maxlength="5"></label>
      <label>Počet Google hodnotení<input name="google_count" value="<?= h($s['google_count']) ?>" maxlength="6" inputmode="numeric"></label>
    </div>
    <p class="muted">Ak vyplníte Google hodnotenie aj počet, zobrazí sa pri recenziách „na Google“. Inak sa priemer počíta zo schválených recenzií.</p>
    <p class="actions"><button class="btn btn--primary" type="submit">Uložiť nastavenia</button></p>
  </form>

<?php elseif ($page === 'account'): ?>
  <form method="post" class="form panel narrow"><?= csrf_field() ?><input type="hidden" name="do" value="password">
    <h2>Zmena prihlasovacích údajov</h2>
    <label>Používateľské meno<input name="user" value="<?= h($admin['user']) ?>" autocomplete="username"></label>
    <label>Aktuálne heslo<input name="cur" type="password" required autocomplete="current-password"></label>
    <label>Nové heslo (min. 10 znakov, nechajte prázdne ak nemeníte)<input name="n1" type="password" autocomplete="new-password"></label>
    <label>Nové heslo znova<input name="n2" type="password" autocomplete="new-password"></label>
    <p class="actions"><button class="btn btn--primary" type="submit">Uložiť</button></p>
    <p class="muted">Odporúčame po prvom prihlásení heslo zmeniť na vlastné.</p>
  </form>
<?php endif; ?>
</main>
</div>
<?php if ($page === 'gallery'): ?><script src="/assets/js/admin-gallery.js?v=<?= @filemtime(ROOT . '/assets/js/admin-gallery.js') ?: 1 ?>"></script><?php endif; ?>
<script>
(function () {
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-mv]'); if (!b) return;
    var it = b.closest('[data-item]'), d = +b.dataset.mv, n = d < 0 ? it.previousElementSibling : it.nextElementSibling;
    while (n && n.hidden) n = d < 0 ? n.previousElementSibling : n.nextElementSibling;
    if (n) { if (d < 0) it.parentNode.insertBefore(it, n); else it.parentNode.insertBefore(n, it); document.dispatchEvent(new CustomEvent('gal:changed')); }
    it.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
  });
  var st = document.getElementById('sidetoggle'), sd = document.getElementById('side');
  if (st) st.addEventListener('click', function () { var o = sd.classList.toggle('is-open'); st.setAttribute('aria-expanded', o); });
  document.addEventListener('click', function (e) {
    var o = e.target.closest('[data-open]'), c = e.target.closest('[data-close]');
    if (o) { var p = document.getElementById(o.dataset.open); p.hidden = false; p.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    if (c) document.getElementById(c.dataset.close).hidden = true;
    var cm = e.target.closest('[data-confirm]'); if (cm && !confirm(cm.dataset.confirm)) e.preventDefault();
  });
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-cmv]'); if (!b) return;
    var r = b.closest('[data-catrow]'), d = +b.dataset.cmv;
    if (d < 0 && r.previousElementSibling && r.previousElementSibling.hasAttribute('data-catrow')) r.parentNode.insertBefore(r, r.previousElementSibling);
    if (d > 0 && r.nextElementSibling && r.nextElementSibling.hasAttribute('data-catrow')) r.parentNode.insertBefore(r.nextElementSibling, r);
  });
  var add = document.getElementById('faqadd');
  if (add) add.addEventListener('click', function () {
    var n = document.getElementById('faqtpl').content.cloneNode(true), box = document.getElementById('faqrows');
    var last = box.lastElementChild; if (last) n.querySelector('input').value = last.querySelector('input').value;
    box.appendChild(n); box.lastElementChild.querySelector('input[name="q[]"]').focus();
  });
})();
</script>
</body></html>
