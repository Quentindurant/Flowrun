<?php
require __DIR__.'/../config.php';

// Construire l'URL de login Google
$params = [
  'client_id' => CLIENT_ID,
  'redirect_uri' => REDIRECT_URI,
  'response_type' => 'code',
  'scope' => 'https://www.googleapis.com/auth/youtube.readonly openid email',
  'access_type' => 'offline', // pour avoir un refresh_token
  'prompt' => 'consent'       // force la demande la 1ère fois
];

$authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
header("Location: $authUrl");
exit;
