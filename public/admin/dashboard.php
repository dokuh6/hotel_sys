<?php
// public/admin/dashboard.php
require_once __DIR__ . '/../../src/Bootstrap.php';

if (!is_admin_logged_in()) {
    redirect('index.php');
}

echo $twig->render('admin/dashboard.html.twig', [
    'page_title' => 'Dashboard'
]);
