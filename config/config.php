<?php

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'hotel_reservation');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_NAME', 'Hotel Reservation System');
define('BASE_URL', 'http://localhost:8000'); // Adjust as needed
define('DEBUG_MODE', true);

// Mail Settings (Example with SMTP)
define('MAIL_HOST', 'smtp.example.com');
define('MAIL_PORT', 587);
define('MAIL_USER', 'user@example.com');
define('MAIL_PASS', 'secret');
define('MAIL_FROM', 'noreply@example.com');
define('MAIL_FROM_NAME', APP_NAME);

// Session Settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.gc_maxlifetime', 3600); // 1 hour

// Directories
define('ROOT_DIR', dirname(__DIR__));
define('TEMPLATE_DIR', ROOT_DIR . '/templates');
define('CACHE_DIR', ROOT_DIR . '/cache'); // Ensure this is writable if used
