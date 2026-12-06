<?php

/**
 * Public application URL.
 * Paste the ngrok HTTPS forwarding URL here once.
 * Example: https://straticulate-obtusely-ernesto.ngrok-free.dev
 */
define('APP_URL', 'https://straticulate-obtusely-ernesto.ngrok-free.dev');

// Most ngrok setups forward the tunnel directly to public/index.php.
// Set APP_PUBLIC_URL to APP_URL when the root URL opens the public frontend.
define('APP_PUBLIC_URL', rtrim(APP_URL, '/'));

function app_url(string $path = ''): string
{
    $path = '/' . ltrim($path, '/');
    return rtrim(APP_PUBLIC_URL, '/') . $path;
}
