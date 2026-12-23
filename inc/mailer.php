<?php
/** HTML e-maily (s plain-text alternatívou): šablóna s logom, tabuľky, tlačidlá + odosielanie. */
declare(strict_types=1);

const MAIL_GREEN_D = '#09382b';
const MAIL_GREEN   = '#0f6048';
const MAIL_SUN     = '#ffc83d';
const MAIL_MINT    = '#dcefe5';
const MAIL_BG      = '#eef4f0';
const MAIL_INK     = '#10261f';
const MAIL_MUTED   = '#5d6f68';

function mail_enc(string $s): string { return '=?UTF-8?B?' . base64_encode($s) . '?='; }

/** Tlačidlo (bulletproof – funguje aj v Outlooku). */
function mail_button(string $label, string $url, bool $primary = true): string {
    $bg = $primary ? MAIL_SUN : '#ffffff'; $fg = MAIL_GREEN_D; $bd = $primary ? MAIL_SUN : MAIL_GREEN;
    return '<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="display:inline-table;margin:0 8px 8px 0"><tr><td bgcolor="' . $bg . '" style="border-radius:999px;border:2px solid ' . $bd . '">'
        . '<a href="' . e($url) . '" style="display:inline-block;padding:13px 26px;font:700 15px Arial,Helvetica,sans-serif;color:' . $fg . ';text-decoration:none;border-radius:999px">' . e($label) . '</a></td></tr></table>';
}

/** Tabuľka „popis – hodnota“. $rows = [[label, value(html-safe už escapnuté alebo plain)], ...]; hodnoty sa escapujú. */
function mail_rows(array $rows): string {
    $h = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;margin:6px 0 4px">';
    foreach ($rows as $i => [$k, $v]) {
        $bg = $i % 2 ? '#ffffff' : '#f6faf8';
        $h .= '<tr bgcolor="' . $bg . '"><td valign="top" width="38%" style="padding:11px 14px;font:700 12px Arial,Helvetica,sans-serif;letter-spacing:.06em;text-transform:uppercase;color:' . MAIL_GREEN . ';border-bottom:1px solid #e1ece6">' . e($k) . '</td>'
            . '<td valign="top" style="padding:11px 14px;font:15px/1.5 Arial,Helvetica,sans-serif;color:' . MAIL_INK . ';border-bottom:1px solid #e1ece6">' . ($v === '' ? '—' : e((string)$v)) . '</td></tr>';
    }
    return $h . '</table>';
}

function mail_quote(string $text): string {
    return '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:6px 0 14px"><tr><td bgcolor="#f6faf8" style="border-left:4px solid ' . MAIL_SUN . ';border-radius:6px;padding:14px 18px;font:15px/1.65 Arial,Helvetica,sans-serif;color:' . MAIL_INK . '">'
        . nl2br(e($text === '' ? '—' : $text), false) . '</td></tr></table>';
}

function mail_p(string $html, string $extra = ''): string {
    return '<p style="margin:0 0 16px;font:16px/1.65 Arial,Helvetica,sans-serif;color:' . MAIL_INK . ';' . $extra . '">' . $html . '</p>';
}

/** Celá šablóna: logo, nadpis, obsah, pätička s kontaktmi. */
function mail_layout(string $title, string $pre, string $content): string {
    global $SITE;
    $logo = SITE_URL . '/assets/img/mail-logo.png';
    $tel  = preg_replace('/[^\d+]/', '', (string)$SITE['phone']);
    return '<!doctype html><html lang="sk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><title>' . e($title) . '</title></head>'
    . '<body style="margin:0;padding:0;background:' . MAIL_BG . '">'
    . '<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent">' . e($pre) . str_repeat('&nbsp;&zwnj;', 30) . '</div>'
    . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="' . MAIL_BG . '"><tr><td align="center" style="padding:28px 12px">'
    . '<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px">'
    // hlavička s logom
    . '<tr><td align="center" bgcolor="' . MAIL_GREEN_D . '" style="background:' . MAIL_GREEN_D . ';border-radius:22px 22px 0 0;padding:18px 20px 6px"><a href="' . SITE_URL . '"><img src="' . $logo . '" width="260" height="87" alt="Hotel Hrádok – Horský hotel" style="display:block;border:0;width:260px;max-width:100%;height:auto"></a></td></tr>'
    . '<tr><td bgcolor="' . MAIL_GREEN_D . '" style="background:' . MAIL_GREEN_D . ';height:6px;line-height:6px;font-size:0">&nbsp;</td></tr>'
    . '<tr><td bgcolor="' . MAIL_SUN . '" style="background:' . MAIL_SUN . ';height:4px;line-height:4px;font-size:0">&nbsp;</td></tr>'
    // telo
    . '<tr><td bgcolor="#ffffff" style="background:#ffffff;padding:34px 34px 26px">'
    . '<h1 style="margin:0 0 18px;font:700 26px/1.25 Georgia,\'Times New Roman\',serif;color:' . MAIL_GREEN_D . '">' . e($title) . '</h1>'
    . $content . '</td></tr>'
    // pätička
    . '<tr><td bgcolor="' . MAIL_GREEN_D . '" style="background:' . MAIL_GREEN_D . ';border-radius:0 0 22px 22px;padding:24px 34px;font:14px/1.7 Arial,Helvetica,sans-serif;color:#c9ddd3">'
    . '<strong style="color:#ffffff;font-size:15px">Hotel Hrádok</strong> · Bystrička, Malá Fatra<br>'
    . '<a href="tel:' . e($tel) . '" style="color:' . MAIL_SUN . ';text-decoration:none">' . e($SITE['phone']) . '</a> · <a href="mailto:' . e($SITE['email']) . '" style="color:' . MAIL_SUN . ';text-decoration:none">' . e($SITE['email']) . '</a><br>'
    . '<a href="' . SITE_URL . '" style="color:#c9ddd3">www.hotelhradok.eu</a></td></tr>'
    . '</table></td></tr></table></body></html>';
}

/** Odošle multipart/alternative (text + HTML). */
function mail_send(string $to, string $subject, string $html, string $text, string $fromName, string $fromAddr, ?string $replyTo = null, string $envelope = ''): bool {
    $b = '=_hradok_' . bin2hex(random_bytes(8));
    $body = "--$b\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($text))
          . "--$b\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($html))
          . "--$b--\r\n";
    $h = ['From: ' . mail_enc($fromName) . ' <' . $fromAddr . '>', 'MIME-Version: 1.0', 'Content-Type: multipart/alternative; boundary="' . $b . '"', 'X-Mailer: hotelhradok-web'];
    if ($replyTo) array_splice($h, 1, 0, 'Reply-To: ' . $replyTo);
    return @mail($to, mail_enc($subject), $body, implode("\r\n", $h), $envelope);
}

/** Rozparsuje správu z plánovača (začína „NÁVRH AKCIE Z PLÁNOVAČA“). Vráti null, ak to nie je ona. */
function mail_cfg_parse(string $msg): ?array {
    if (!(str_starts_with(ltrim($msg), 'NÁVRH AKCIE Z PLÁNOVAČA') || str_starts_with(ltrim($msg), 'NÁVRH AKCIE Z KONFIGURÁTORA'))) return null;
    $rows = []; $plan = []; $note = ''; $inPlan = false;
    foreach (preg_split('/\R/u', trim($msg)) as $i => $line) {
        if ($i === 0 || trim($line) === '') continue;
        if (str_starts_with($line, 'Rozdelenie do izieb')) { $inPlan = true; continue; }
        if ($inPlan && preg_match('/^\s+\S/u', $line)) { $plan[] = trim($line); continue; }
        $inPlan = false;
        if (str_starts_with($line, 'Poznámka:')) { $note = trim(mb_substr($line, 9)); continue; }
        if (preg_match('/^([^:]{2,40}):\s*(.*)$/u', $line, $m)) $rows[] = [trim($m[1]), trim($m[2])];
    }
    // Podujatie / Termín / Hostia na akcii už sú v hlavnej tabuľke
    $rows = array_values(array_filter($rows, fn($r) => !in_array($r[0], ['Podujatie', 'Termín', 'Hostia na akcii'], true)));
    return ['rows' => $rows, 'plan' => $plan, 'note' => $note];
}
function mail_cfg_html(array $c): string {
    $h = '<p style="margin:22px 0 4px;font:700 12px Arial,Helvetica,sans-serif;letter-spacing:.06em;text-transform:uppercase;color:' . MAIL_GREEN . '">Návrh z plánovača</p>' . mail_rows($c['rows']);
    if ($c['plan']) {
        $h .= '<p style="margin:20px 0 4px;font:700 12px Arial,Helvetica,sans-serif;letter-spacing:.06em;text-transform:uppercase;color:' . MAIL_GREEN . '">Rozdelenie do izieb</p>'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse">';
        foreach ($c['plan'] as $i => $p) $h .= '<tr bgcolor="' . ($i % 2 ? '#ffffff' : '#f6faf8') . '"><td style="padding:9px 14px;font:14px/1.5 Arial,Helvetica,sans-serif;color:' . MAIL_INK . ';border-bottom:1px solid #e1ece6">' . e($p) . '</td></tr>';
        $h .= '</table>';
    }
    if ($c['note'] !== '') $h .= '<p style="margin:20px 0 4px;font:700 12px Arial,Helvetica,sans-serif;letter-spacing:.06em;text-transform:uppercase;color:' . MAIL_GREEN . '">Poznámka</p>' . mail_quote($c['note']);
    return $h;
}

/* ---------- 1) Dopyt pre hotel ---------- */
function mail_tpl_inquiry(array $d): array {
    $fmt = fn(string $x) => $x ? date('j. n. Y', strtotime($x)) : '—';
    $rows = [['Meno', $d['name']], ['E-mail', $d['email']], ['Telefón', $d['phone']], ['Typ podujatia', $d['type']],
             ['Termín', $fmt($d['from']) . ' – ' . $fmt($d['to'])], ['Počet hostí', $d['guests']], ['Stránka', $d['source']]];
    $tel = preg_replace('/[^\d+]/', '', (string)$d['phone']);
    $cfg = mail_cfg_parse($d['msg']);
    $html = mail_layout($cfg ? 'Nový návrh akcie z plánovača' : 'Nový dopyt z webu', $d['name'] . ' – ' . ($d['type'] ?: 'dopyt'),
        mail_p($cfg ? 'Hosť si v plánovači zostavil návrh akcie. Jeho údaje a výber:' : 'Cez web prišiel nový nezáväzný dopyt. Údaje od hosťa:')
        . mail_rows($rows)
        . ($cfg ? mail_cfg_html($cfg) : '<p style="margin:20px 0 8px;font:700 12px Arial,Helvetica,sans-serif;letter-spacing:.06em;text-transform:uppercase;color:' . MAIL_GREEN . '">Správa</p>' . mail_quote($d['msg']))
        . '<div style="margin-top:8px">' . mail_button('Odpovedať e-mailom', 'mailto:' . $d['email'] . '?subject=' . rawurlencode('Re: Dopyt – Hotel Hrádok'))
        . ($tel ? mail_button('Zavolať', 'tel:' . $tel, false) : '') . '</div>');
    $text = "Nový dopyt z webu hotelhradok.eu\n==================================\n\n"
        . "Meno:           {$d['name']}\nE-mail:         {$d['email']}\nTelefón:        " . ($d['phone'] ?: '—') . "\nTyp podujatia:  " . ($d['type'] ?: '—')
        . "\nTermín:         " . $fmt($d['from']) . ' – ' . $fmt($d['to']) . "\nPočet hostí:    " . ($d['guests'] ?: '—') . "\nStránka:        {$d['source']}\n\nSpráva:\n" . ($d['msg'] ?: '—') . "\n";
    return [$html, $text];
}

/* ---------- 2) Potvrdenie pre hosťa ---------- */
function mail_tpl_confirm(array $d): array {
    global $SITE;
    $fmt = fn(string $x) => $x ? date('j. n. Y', strtotime($x)) : '';
    $rows = array_values(array_filter([
        ['Typ podujatia', $d['type']], [($d['from'] || $d['to']) ? 'Termín' : '', trim($fmt($d['from']) . ' – ' . $fmt($d['to']), ' –')], ['Počet hostí', $d['guests']],
    ], fn($r) => $r[0] !== '' && $r[1] !== ''));
    $first = trim(explode(' ', $d['name'])[0] ?? '');
    $cfg = mail_cfg_parse($d['msg']);
    $html = mail_layout('Ďakujeme za váš dopyt', 'Dopyt sme prijali, ozveme sa vám s nezáväznou ponukou.',
        mail_p('Dobrý deň' . ($first ? ', <strong>' . e($first) . '</strong>' : '') . ',')
        . mail_p('ďakujeme za váš dopyt – dostali sme ho a čoskoro sa vám ozveme s <strong>nezáväznou ponukou na mieru</strong>.')
        . ($rows ? '<p style="margin:22px 0 4px;font:700 12px Arial,Helvetica,sans-serif;letter-spacing:.06em;text-transform:uppercase;color:' . MAIL_GREEN . '">Váš dopyt</p>' . mail_rows($rows) : '')
        . ($cfg ? mail_cfg_html($cfg) : ($d['msg'] !== '' ? '<p style="margin:18px 0 4px;font:700 12px Arial,Helvetica,sans-serif;letter-spacing:.06em;text-transform:uppercase;color:' . MAIL_GREEN . '">Vaša správa</p>' . mail_quote($d['msg']) : ''))
        . mail_p('Ak potrebujete niečo doplniť, jednoducho odpovedzte na tento e-mail alebo nám zavolajte na <a href="tel:' . e(preg_replace('/[^\d+]/', '', (string)$SITE['phone'])) . '" style="color:' . MAIL_GREEN . ';font-weight:700;text-decoration:none">' . e($SITE['phone']) . '</a>.', 'margin-top:20px')
        . '<div style="margin:6px 0 20px">' . mail_button('Zostaviť akciu v plánovači', SITE_URL . '/konfigurator') . '</div>'
        . mail_p('S pozdravom<br><strong>Tím Hotela Hrádok</strong>', 'margin:0;color:' . MAIL_MUTED));
    $text = "Dobrý deň,\n\nďakujeme za váš dopyt. Dostali sme ho a ozveme sa vám s nezáväznou ponukou.\n\n"
        . "Ak potrebujete niečo doplniť, odpovedzte na tento e-mail alebo nám zavolajte na {$SITE['phone']}.\n\n"
        . "S pozdravom\nHotel Hrádok\nBystrička, Malá Fatra\nwww.hotelhradok.eu\n\n---\nVáš dopyt:\n" . ($d['msg'] ?: '—') . "\n";
    return [$html, $text];
}

/* ---------- 3) Nová recenzia na schválenie ---------- */
function mail_tpl_review(array $d): array {
    $stars = '<span style="font-size:22px;letter-spacing:3px;color:' . MAIL_SUN . '">' . str_repeat('★', (int)$d['rating']) . '<span style="color:#d9e3de">' . str_repeat('★', 5 - (int)$d['rating']) . '</span></span>';
    $admin = SITE_URL . '/admin?p=reviews';
    $html = mail_layout('Nová recenzia čaká na schválenie', $d['name'] . ' – ' . $d['rating'] . '/5',
        mail_p('Hosť pridal recenziu cez web. Na stránke sa zobrazí až po vašom schválení.')
        . '<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:4px 0 8px"><tr><td style="font:700 17px Arial,Helvetica,sans-serif;color:' . MAIL_GREEN_D . ';padding-right:14px">' . e($d['name']) . '</td><td>' . $stars . '</td></tr></table>'
        . ($d['event'] ? mail_p('Typ podujatia: <strong>' . e($d['event']) . '</strong>', 'margin:0 0 6px;color:' . MAIL_MUTED) : '')
        . mail_quote($d['text'])
        . '<div style="margin-top:12px">' . mail_button('Otvoriť administráciu', $admin) . '</div>');
    $text = "Hosť: {$d['name']}\nHodnotenie: {$d['rating']}/5\n\n{$d['text']}\n\nSchváliť môžete v administrácii: $admin\n";
    return [$html, $text];
}
