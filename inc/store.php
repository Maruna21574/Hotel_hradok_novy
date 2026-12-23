<?php
/** Jednoduché JSON úložisko (bez databázy): atomický zápis + zámok súboru. */
const DATA_DIR = ROOT . '/data';

function store_file(string $name): string {
    return DATA_DIR . '/' . preg_replace('/[^a-z0-9_-]/i', '', $name) . '.json';
}
function store_read(string $name, $default = []) {
    static $cache = [];
    if (array_key_exists($name, $cache)) return $cache[$name];
    $f = store_file($name);
    $r = $default;
    if (is_file($f)) {
        $j = json_decode((string)@file_get_contents($f), true);
        if ($j !== null) $r = $j;
    }
    return $cache[$name] = $r;
}
function store_write(string $name, $data): bool {
    if (!is_dir(DATA_DIR)) @mkdir(DATA_DIR, 0775, true);
    $f = store_file($name);
    $tmp = $f . '.' . bin2hex(random_bytes(4)) . '.tmp';
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    if (@file_put_contents($tmp, $json, LOCK_EX) === false) return false;
    return @rename($tmp, $f) || (@copy($tmp, $f) && @unlink($tmp));
}
/** Načítaj → uprav → ulož pod zámkom (bezpečné pri súbežných zápisoch). */
function store_update(string $name, callable $fn, $default = []) {
    if (!is_dir(DATA_DIR)) @mkdir(DATA_DIR, 0775, true);
    $lock = fopen(DATA_DIR . '/.lock', 'c');
    if ($lock) flock($lock, LOCK_EX);
    $f = store_file($name);
    $cur = $default;
    if (is_file($f)) { $j = json_decode((string)@file_get_contents($f), true); if ($j !== null) $cur = $j; }
    $new = $fn($cur);
    $ok = store_write($name, $new);
    if ($lock) { flock($lock, LOCK_UN); fclose($lock); }
    return $ok ? $new : false;
}
function new_id(): string { return date('ymd') . bin2hex(random_bytes(4)); }
