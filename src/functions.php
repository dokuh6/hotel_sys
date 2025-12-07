<?php

/**
 * Escapes HTML special characters.
 */
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF Token and store in session.
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF Token.
 */
function validate_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Translation helper.
 * Simple implementation: Looks up a key in a language array.
 */
function __($key, $lang = 'ja') {
    // Load translations (caching could be added here)
    static $translations = [];
    if (empty($translations[$lang])) {
        $file = __DIR__ . "/../src/Lang/{$lang}.php";
        if (file_exists($file)) {
            $translations[$lang] = require $file;
        } else {
            $translations[$lang] = [];
        }
    }

    return isset($translations[$lang][$key]) ? $translations[$lang][$key] : $key;
}

/**
 * Redirect helper.
 */
function redirect($url) {
    header("Location: " . $url);
    exit;
}

/**
 * Check if user is logged in.
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if admin is logged in.
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

/**
 * Get current language (default: ja).
 */
function get_current_lang() {
    return isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ja';
}
