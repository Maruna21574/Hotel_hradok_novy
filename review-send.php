<?php
/** Príjem recenzie od hosťa – uloží sa ako „čaká na schválenie“. */
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/mailer.php';
global $SITE;

function rv_respond(bool $ok, string $msg, int $code = 200): never {
    http_response_code($ok ? 200 : $code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => $ok, 'message' => $msg, 'redirect' => null], JSON_UNESCAPED_UNICODE);
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Location: /recenzie', true, 302); exit; }
if (trim((string)($_POST['website'] ?? '')) !== '') rv_respond(true, 'Ďakujeme.');
if (!form_token_valid((string)($_POST['token'] ?? ''))) rv_respond(false, 'Formulár vypršal alebo bol odoslaný príliš rýchlo. Načítajte stránku znova.', 400);

$clean = fn(string $k, int $max) => trim(mb_substr(str_replace(["\r", "\n", "\0"], ' ', (string)($_POST[$k] ?? '')), 0, $max));
$name = $clean('name', 80);
$type = $clean('eventType', 60);
$rating = (int)($_POST['rating'] ?? 0);
$text = trim(preg_replace("/\n{3,}/", "\n\n", mb_substr(str_replace(["\0", "\r"], '', (string)($_POST['text'] ?? '')), 0, 1200)));

$err = [];
if (mb_strlen($name) < 2) $err[] = 'Vyplňte meno.';
if ($rating < 1 || $rating > 5) $err[] = 'Vyberte hodnotenie.';
if (mb_strlen($text) < 20) $err[] = 'Napíšte aspoň niekoľko viet (min. 20 znakov).';
if (empty($_POST['consent'])) $err[] = 'Potvrďte súhlas so zverejnením.';
if (preg_match('~https?://|www\.~i', $text . ' ' . $name)) $err[] = 'Odkazy v recenzii nie sú povolené.';
if ($err) rv_respond(false, implode(' ', $err), 422);

if ($why = spam_reason('review', ['name' => $name, 'text' => $text])) {
    spam_log('review', $why, ['name' => $name, 'text' => $text]);
    rv_respond(false, 'Recenziu sa nepodarilo odoslať, vyzerá ako automatické odoslanie. Skúste to prosím znova.', 422);
}
spam_commit();

$dir = ROOT . '/storage';
@mkdir($dir . '/rl', 0775, true);
$rl = $dir . '/rl/rv-' . hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . $SITE['secret']);
$hits = array_filter(array_map('intval', @file($rl, FILE_IGNORE_NEW_LINES) ?: []), fn($t) => $t > time() - 86400);
if (count($hits) >= 2) rv_respond(false, 'Dnes ste už recenziu odoslali. Ďakujeme!', 429);
$hits[] = time();
@file_put_contents($rl, implode("\n", $hits));

$review = ['id' => new_id(), 'name' => $name, 'rating' => $rating, 'text' => $text, 'event' => $type, 'date' => date('Y-m-d'), 'status' => 'pending', 'source' => 'web', 'photo' => '', 'url' => ''];
$saved = store_update('reviews', function ($list) use ($review) {
    if ($list === null) $list = reviews_all();
    array_unshift($list, $review);
    return $list;
}, null);
if ($saved === false) rv_respond(false, 'Recenziu sa nepodarilo uložiť. Skúste to prosím neskôr.', 500);

$host = $_SERVER['HTTP_HOST'] ?? '';
if (!preg_match('/(localhost|127\.0\.0\.1|\.test|\.local)(:\d+)?$/', $host)) {
    $to = $SITE['notify_email'] ?: $SITE['email'];
    [$rHtml, $rText] = mail_tpl_review(['name' => $name, 'rating' => $rating, 'text' => $text, 'event' => $type]);
    mail_send($to, 'Nová recenzia čaká na schválenie', $rHtml, $rText, 'Hotel Hrádok web', $SITE['mail_from']);
}
rv_respond(true, 'Ďakujeme za recenziu! Zobrazí sa na webe po schválení.');
