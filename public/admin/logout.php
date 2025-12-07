<?php
// public/admin/logout.php
require_once __DIR__ . '/../../src/Bootstrap.php';

unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
redirect('index.php');
