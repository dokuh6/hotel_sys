<?php
// public/admin/bookings.php - Booking Management
require_once __DIR__ . '/../../src/Bootstrap.php';

if (!is_admin_logged_in()) {
    redirect('index.php');
}

$conn = get_db_connection();
$action = $_GET['action'] ?? 'list';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update_status') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        $id = $_POST['id'];
        $status = $_POST['status'];

        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        if ($stmt->execute()) {
            $success = 'Booking status updated.';
        } else {
            $error = 'Failed to update status.';
        }
    }
}

// Fetch Bookings
$sql = "SELECT b.*, u.name as user_name, u.email as user_email
        FROM bookings b
        LEFT JOIN users u ON b.user_id = u.id
        ORDER BY b.created_at DESC";
$result = $conn->query($sql);
$bookings = [];
while ($row = $result->fetch_assoc()) {
    // Fill in guest info if user is null
    if (!$row['user_name']) {
        $row['user_name'] = $row['guest_name'] . ' (Guest)';
        $row['user_email'] = $row['guest_email'];
    }
    $bookings[] = $row;
}

echo $twig->render('admin/bookings.html.twig', [
    'bookings' => $bookings,
    'error' => $error,
    'success' => $success
]);
