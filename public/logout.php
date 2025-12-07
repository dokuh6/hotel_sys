<?php
// public/logout.php
require_once __DIR__ . '/../src/Bootstrap.php';

unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
redirect('index.php');
