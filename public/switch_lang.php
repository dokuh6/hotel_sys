<?php
// public/switch_lang.php
require_once __DIR__ . '/../src/Bootstrap.php';

$lang = $_GET['lang'] ?? 'ja';
if (in_array($lang, ['ja', 'en'])) {
    $_SESSION['lang'] = $lang;
}

$redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: " . $redirect);
exit;
