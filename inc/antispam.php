<?php
/**
 * Ochrana formulárov proti spamu (bez cookies a bez externých služieb).
 * Vrstvy: honeypot, podpísaný token (min. čas + platnosť + jednorazový), signál ľudskej interakcie z JS,
 * kontrola pôvodu (Origin/Referer), obsahové heuristiky, duplicity a limity (IP, e-mail, globálne).
 * Zamietnuté odoslania sa zapíšu do storage/spam.log; človek dostane zrozumiteľnú chybu s telefónnym kontaktom.
 */
declare(strict_types=1);

function spam_dir(): string { $d = ROOT . '/storage/rl'; @mkdir($d, 0775, true); return $d; }

/** Zapíše zahodené odoslanie (bez celého textu – len dôvod a stopa). */
function spam_log(string $kind, string $reason, array $f): void {
    $line = json_encode(['t' => date('c'), 'form' => $kind, 'why' => $reason, 'ip' => substr(hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . 'x'), 0, 10),
        'email' => mb_substr((string)($f['email'] ?? ''), 0, 80), 'name' => mb_substr((string)($f['name'] ?? ''), 0, 60), 'text' => mb_substr((string)($f['text'] ?? ''), 0, 160)], JSON_UNESCAPED_UNICODE);
    $file = ROOT . '/storage/spam.log';
    if (is_file($file) && filesize($file) > 512 * 1024) @rename($file, $file . '.1');
    @file_put_contents($file, $line . "\n", FILE_APPEND | LOCK_EX);
}

/** Počet záznamov v časovom okne (zároveň zapíše nový). */
function spam_hit(string $key, int $window, bool $record = true): int {
    global $SITE;
    $file = spam_dir() . '/' . hash('sha256', $key . $SITE['secret']);
    $hits = array_filter(array_map('intval', @file($file, FILE_IGNORE_NEW_LINES) ?: []), fn($t) => $t > time() - $window);
    $n = count($hits);
    if ($record) { $hits[] = time(); @file_put_contents($file, implode("\n", $hits), LOCK_EX); }
    return $n;
}

/**
 * Vráti dôvod zamietnutia (string) alebo null, ak je odoslanie v poriadku.
 * $f: name, email, text (všetok voľný text), phone.
 */
function spam_reason(string $kind, array $f): ?string {
    global $SITE;
    $text = (string)($f['text'] ?? ''); $name = (string)($f['name'] ?? ''); $email = strtolower((string)($f['email'] ?? ''));
    $all = $name . ' ' . $text;

    // 1) Pôvod požiadavky – musí prísť z nášho webu.
    $host = strtolower(preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? '')));
    foreach (['HTTP_ORIGIN', 'HTTP_REFERER'] as $h) {
        if (!empty($_SERVER[$h])) {
            $ph = strtolower((string)parse_url((string)$_SERVER[$h], PHP_URL_HOST));
            if ($ph !== '' && $ph !== $host && $ph !== 'www.' . $host && 'www.' . $ph !== $host) return 'origin';
        }
    }

    // 2) Signál ľudskej interakcie z JavaScriptu: ix = "<ms od načítania>.<počet udalostí>.<kľúč>".
    $ix = explode('.', (string)($_POST['ix'] ?? ''));
    if (count($ix) !== 3 || !ctype_digit($ix[0]) || !ctype_digit($ix[1])) return 'no-js';
    if ((int)$ix[1] < 3) return 'no-interaction';          // aspoň zopár stlačení/ťuknutí
    if ((int)$ix[0] < 2500) return 'too-fast';             // vyplnenie za <2,5 s nie je ľudské
    if (!hash_equals(spam_ix_key((string)($_POST['token'] ?? '')), $ix[2])) return 'bad-key';

    // 3) Token je jednorazový (zaznamenáva sa až po úspešnom odoslaní – pozri spam_commit()).
    if (spam_hit('tok:' . (string)($_POST['token'] ?? ''), 21600, false) > 0) return 'token-reuse';

    // 4) Obsah: odkazy, kľúčové slová, cudzie písma, opakovanie znakov.
    $links = preg_match_all('~(?:https?://|www\.|\b[a-z0-9-]+\.(?:ru|cn|top|xyz|click|online|site|shop|link|bid|loan)\b)~i', $all);
    if ($links > ($kind === 'review' ? 0 : 1)) return 'links';
    if (preg_match('~\[/?(?:url|link|b|i)\]|<\s*a\s|<\s*/?\s*(?:script|iframe|img)~i', $all)) return 'markup';
    if (preg_match('~\b(?:viagra|cialis|casino|poker|bitcoin|crypto|forex|backlinks?|seo (?:services|expert|optimi[sz]ation)|loan offer|payday|porn|escort|dating|investment opportunity|web ?design(?:er)? (?:service|offer)|guest post|telegram|whatsapp me|click here|earn \$|make money|SEO ponuk|zarob(?:te|iť) peniaze|pôžička ihneď)\b~iu', $all)) return 'keywords';
    $letters = preg_match_all('/\p{L}/u', $all);
    if ($letters > 8) {
        $foreign = preg_match_all('/[\p{Cyrillic}\p{Han}\p{Hiragana}\p{Katakana}\p{Arabic}\p{Hangul}\p{Thai}\p{Hebrew}]/u', $all);
        if ($foreign / $letters > 0.3) return 'script';
    }
    if (preg_match('/(.)\1{9,}/u', $all)) return 'repeat';
    if (mb_strlen($name) >= 2 && !preg_match('/\p{L}{2,}/u', $name)) return 'name';
    if (preg_match('/[a-z]{4,}[A-Z]{2,}[a-z]+[A-Z]/', $name) || preg_match('/^[A-Za-z]{12,}$/', $name) && !preg_match('/[aeiouy]/i', $name)) return 'gibberish-name';
    if ($name !== '' && strcasecmp($name, $text) === 0) return 'name=text';

    // 5) E-mail: jednorazové domény.
    $dom = substr(strrchr($email, '@') ?: '@', 1);
    if ($dom !== '' && preg_match('~^(?:mailinator|guerrillamail|10minutemail|tempmail|temp-mail|yopmail|trashmail|sharklasers|getnada|dispostable|maildrop|throwaway|fakeinbox|mohmal|emailondeck|moakt)\.~i', $dom)) return 'disposable';

    // 6) Duplicity (rovnaký text do 24 h) a limity.
    if ($text !== '' && spam_hit('dup:' . md5(mb_strtolower(preg_replace('/\s+/', ' ', $text))), 86400) > 0) return 'duplicate';
    if ($email !== '' && spam_hit('em:' . $kind . ':' . $email, 3600) >= 3) return 'email-limit';
    if (spam_hit('all:' . $kind, 3600) >= 40) return 'global-limit';
    return null;
}

/** Zavolať po úspešnom prijatí – spotrebuje token. */
function spam_commit(): void { spam_hit('tok:' . (string)($_POST['token'] ?? ''), 21600); }

/** Kľúč viazaný na token; vykreslí sa do formulára (data-ix) a JS ho vloží do poľa ix. */
function spam_ix_key(string $token): string {
    $t = explode('.', $token)[0] ?? '';
    return substr(hash_hmac('sha256', 'ix' . $t, 'hradok'), 0, 8);
}

/** Skryté pole s tokenom + kľúčom pre JS. */
function form_token_input(): string {
    $t = form_token();
    return '<input type="hidden" name="token" value="' . e($t) . '" data-ix="' . e(spam_ix_key($t)) . '">';
}
