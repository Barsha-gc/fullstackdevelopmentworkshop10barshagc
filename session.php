<?php
ini_set('session.use_strict_mode', 1);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => false, // set to true in HTTPS production
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();
