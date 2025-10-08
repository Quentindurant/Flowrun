<?php
declare(strict_types=1);

require __DIR__.'/vendor/autoload.php';

use Dotenv\Dotenv;

// 1) Charger .env
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// 2) Constantes pratiques
define('CLIENT_ID', $_ENV['CLIENT_ID'] ?? '');
define('CLIENT_SECRET', $_ENV['CLIENT_SECRET'] ?? '');
define('API_KEY', $_ENV['API_KEY'] ?? '');
define('REDIRECT_URI', $_ENV['REDIRECT_URI'] ?? '');
define('TOKEN_FILE', __DIR__.'/storage/tokens.json');

// 3) Fonctions HTTP simples
function http_post_form(string $url, array $data): array {
    $ctx = stream_context_create([
        'http' => [
            'method'  => 'POST',
            'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($data),
            'timeout' => 20
        ]
    ]);
    $res = file_get_contents($url, false, $ctx);
    return $res ? (json_decode($res, true) ?? []) : [];
}

function http_get_bearer(string $url, string $accessToken): array {
    $ctx = stream_context_create([
        'http' => [
            'method'  => 'GET',
            'header'  => "Authorization: Bearer {$accessToken}\r\n",
            'timeout' => 20
        ]
    ]);
    $res = file_get_contents($url, false, $ctx);
    return $res ? (json_decode($res, true) ?? []) : [];
}

// 4) Petit message de contrôle (temporaire)
echo "Config OK ✅";
