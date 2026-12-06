<?php
session_start();

require_once __DIR__ . '/../config/app.php';

$GLOBALS['app_url'] = APP_URL;
$GLOBALS['asset_base_url'] = APP_PUBLIC_URL;

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$staticFile = __DIR__ . rawurldecode($requestPath);

if ($requestPath !== '/' && is_file($staticFile)) {
    return false;
}

ob_start(function (string $html): string {
    $html = str_replace('/quanlyphongyte/public', APP_PUBLIC_URL, $html);
    $html = str_replace('href="/assets/', 'href="' . APP_PUBLIC_URL . '/assets/', $html);
    $html = str_replace('src="/assets/', 'src="' . APP_PUBLIC_URL . '/assets/', $html);
    return $html;
});

chdir(__DIR__);
require_once __DIR__ . '/../routes/web.php';