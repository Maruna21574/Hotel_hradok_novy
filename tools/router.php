<?php
// Lokálny vývojový server bez Apache:  php -S localhost:8080 -t . tools/router.php
$root = dirname(__DIR__);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = $root . $path;
if (preg_match('#^/(inc|storage|data|tools|scss|_src|pics)(/|$)#', $path) || preg_match('#\.(json|log|md|cjs|scss|sh)$#', $path)) { http_response_code(403); exit('Forbidden'); }
if ($path !== '/' && is_file($file) && !str_ends_with($file, '.php')) return false;
if (preg_match('#^/sluzby/([a-z0-9-]+)$#', $path, $m)) { $_GET['slug'] = $m[1]; require $root . '/sluzba.php'; return true; }
if (preg_match('#^/vybavenie/([a-z0-9-]+)$#', $path, $m)) { $_GET['slug'] = $m[1]; require $root . '/vybavenie-detail.php'; return true; }
if ($path === '/sitemap.xml') { require $root . '/sitemap.php'; return true; }
if ($path === '/') { require $root . '/index.php'; return true; }
$name = trim($path, '/');
if (preg_match('/^[a-z0-9-]+$/', $name) && is_file("$root/$name.php") && !in_array($name, ['index'])) { require "$root/$name.php"; return true; }
require $root . '/404.php';
return true;
