<?php
// public/login.php
require_once __DIR__ . '/../src/Bootstrap.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        $conn = get_db_connection();
        $stmt = $conn->prepare("SELECT id, password_hash, name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password_hash'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                redirect('index.php');
            } else {
                $error = __('login_failed');
            }
        } else {
            $error = __('login_failed');
        }
    }
}

echo $twig->render('customer/login.html.twig', [
    'error' => $error
]);
