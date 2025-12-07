<?php

require_once __DIR__ . '/../config/config.php';

function get_db_connection() {
    static $conn;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $conn->set_charset(DB_CHARSET);
    }
    return $conn;
}
