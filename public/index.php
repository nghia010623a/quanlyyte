<?php
session_start();

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$assetBaseUrl = preg_replace('#/index\.php$#', '', $scriptName);
$assetBaseUrl = rtrim($assetBaseUrl, '/') ?: '';
$GLOBALS['asset_base_url'] = $assetBaseUrl;

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$staticFile = __DIR__ . rawurldecode($requestPath);

if ($requestPath !== '/' && is_file($staticFile)) {
    return false;
}

chdir(__DIR__);
require_once __DIR__ . '/../routes/web.php';