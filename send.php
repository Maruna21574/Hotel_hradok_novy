<?php
/** Spracovanie dopytového formulára (AJAX aj klasické odoslanie). */
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/mailer.php';
global $SITE;

$json = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
function respond(bool $ok, string $msg, bool $json, int $code = 200): never {
    if ($json) {
        http_response_code($ok ? 200 : $code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $msg, 'redirect' => $ok ? '/dakujeme' : null], JSON_UNESCAPED_UNICODE);
    } else {
        if ($ok) { header('Location: /dakujeme', true, 303); }
        else { http_response_code($code); header('Content-Type: text/html; charset=utf-8'); echo '<!doctype html><meta charset="utf-8"><title>Chyba</title><p style="font:16px sans-serif;padding:2rem">' . e($msg) . ' <a href="/rezervacia">Späť na formulár</a></p>'; }
    }
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Location: /rezervacia', true, 302); exit; }

// Honeypot – robot vyplní skryté pole; predstierame úspech.
if (trim((string)($_POST['website'] ?? '')) !== '') respond(true, 'Ďakujeme.', $json);

if (!form_token_valid((string)($_POST['token'] ?? ''))) {
    respond(false, 'Platnosť formulára vypršala alebo bol odoslaný príliš rýchlo. Načítajte stránku znova a skúste to ešte raz.', $json, 400);
}

$clean = fn(string $k, int $max) => trim(mb_substr(str_replace(["\r", "\n", "\0"], ' ', (string)($_POST[$k] ?? '')), 0, $max));
$name   = $clean('name', 120);
$email  = $clean('email', 160);
$phone  = $clean('phone', 40);
$type   = $clean('eventType', 80);
$from   = $clean('dateFrom', 10);
$to     = $clean('dateTo', 10);
$guests = $clean('guests', 6);
$source = $clean('source', 80);
$msg    = trim(mb_substr(str_replace("\0", '', (string)($_POST['message'] ?? '')), 0, 3000));

$errors = [];
if (mb_strlen($name) < 2) $errors[] = 'Vyplňte meno.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Zadajte platný e-mail.';
if (empty($_POST['consent'])) $errors[] = 'Potvrďte súhlas so spracovaním údajov.';
foreach ([$from, $to] as $d) if ($d !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) $errors[] = 'Neplatný dátum.';
if ($errors) respond(false, implode(' ', array_unique($errors)), $json, 422);

// Ochrana proti spamu (pozri inc/antispam.php).
if ($why = spam_reason('send', ['name' => $name, 'email' => $email, 'phone' => $phone, 'text' => $msg])) {
    spam_log('send', $why, ['name' => $name, 'email' => $email, 'text' => $msg]);
    respond(false, 'Formulár sa nepodarilo odoslať, vyzerá ako automatické odoslanie. Skúste to prosím znova, alebo nám zavolajte na ' . $SITE['phone'] . '.', $json, 422);
}
spam_commit();

// Jednoduchý limit: max. 5 odoslaní za hodinu z jednej IP.
$dir = ROOT . '/storage';
@mkdir($dir . '/rl', 0775, true);
$rlFile = $dir . '/rl/' . hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . $SITE['secret']);
$hits = array_filter(array_map('intval', @file($rlFile, FILE_IGNORE_NEW_LINES) ?: []), fn($t) => $t > time() - 3600);
if (count($hits) >= 5) respond(false, 'Príliš veľa odoslaní. Skúste to neskôr alebo nám zavolajte na ' . $SITE['phone'] . '.', $json, 429);
$hits[] = time();
@file_put_contents($rlFile, implode("\n", $hits));

$mailData = ['name' => $name, 'email' => $email, 'phone' => $phone, 'type' => $type, 'from' => $from, 'to' => $to, 'guests' => $guests, 'source' => $source, 'msg' => $msg];

// Záloha do logu (užitočné, ak by e-mail zlyhal).
@file_put_contents($dir . '/inquiries.log', json_encode(['t' => date('c'), 'name' => $name, 'email' => $email, 'phone' => $phone, 'type' => $type, 'from' => $from, 'to' => $to, 'guests' => $guests, 'msg' => $msg, 'src' => $source], JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX);

$host = $_SERVER['HTTP_HOST'] ?? '';
$isDev = (bool)preg_match('/(localhost|127\.0\.0\.1|\.test|\.local)(:\d+)?$/', $host);

[$mailHtml, $mailText] = mail_tpl_inquiry($mailData);
$sent = $isDev ? true : mail_send($SITE['email'], 'Nový dopyt: ' . ($type ?: 'web') . ' – ' . $name, $mailHtml, $mailText, 'Hotel Hrádok web', $SITE['mail_from'], mail_enc($name) . ' <' . $email . '>', '-f' . $SITE['mail_from']);

if (!$sent) respond(false, 'Dopyt sa nepodarilo odoslať. Prosím, napíšte nám na ' . $SITE['email'] . ' alebo zavolajte na ' . $SITE['phone'] . '.', $json, 500);

// Automatické potvrdenie odosielateľovi.
if (!$isDev) {
    [$cHtml, $cText] = mail_tpl_confirm($mailData);
    mail_send($email, 'Hotel Hrádok – potvrdenie dopytu', $cHtml, $cText, 'Hotel Hrádok', $SITE['mail_from'], $SITE['email'], '-f' . $SITE['mail_from']);
}

respond(true, 'Ďakujeme! Dopyt sme prijali a čoskoro sa vám ozveme.', $json);
