<?php
// public/mypage.php
require_once __DIR__ . '/../src/Bootstrap.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$conn = get_db_connection();
$user_id = $_SESSION['user_id'];

// Get Bookings
$sql = "SELECT b.*, rt.name_ja, rt.name_en
        FROM bookings b
        JOIN booking_rooms br ON b.id = br.booking_id
        JOIN rooms r ON br.room_id = r.id
        JOIN room_types rt ON r.room_type_id = rt.id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

echo $twig->render('customer/mypage.html.twig', [
    'bookings' => $bookings
]);
