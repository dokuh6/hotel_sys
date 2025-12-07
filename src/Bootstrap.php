<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/functions.php';
require_once __DIR__ . '/../src/db_connect.php';

session_start();

use Twig\Loader\FilesystemLoader;
use Twig\Environment;

// Set up Twig
$loader = new FilesystemLoader(__DIR__ . '/../templates');
$twig = new Environment($loader, [
    'cache' => DEBUG_MODE ? false : __DIR__ . '/../cache',
    'debug' => DEBUG_MODE,
]);

// Add global variables to Twig
$twig->addGlobal('session', $_SESSION);
$twig->addGlobal('lang', get_current_lang());
$twig->addGlobal('base_url', BASE_URL);

// Add custom functions to Twig
$twig->addFunction(new \Twig\TwigFunction('__', '__'));
$twig->addFunction(new \Twig\TwigFunction('h', 'h'));
$twig->addFunction(new \Twig\TwigFunction('csrf_token', 'generate_csrf_token'));

return $twig;
