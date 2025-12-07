<?php
// public/index.php - Home & Search
require_once __DIR__ . '/../src/Bootstrap.php';

$conn = get_db_connection();

// Search Parameters
$check_in = $_GET['check_in'] ?? '';
$check_out = $_GET['check_out'] ?? '';
$guests = $_GET['guests'] ?? 1;

$rooms = [];
if ($check_in && $check_out) {
    // Find available room types
    // Logic: Find room types where count(rooms) > count(bookings overlapping dates)
    // Simplified query for demonstration: Check if at least one room of type is available

    $sql = "
    SELECT rt.*,
    (SELECT COUNT(*) FROM rooms r WHERE r.room_type_id = rt.id AND r.status = 'available') as total_rooms,
    (SELECT COUNT(*) FROM booking_rooms br
        JOIN bookings b ON br.booking_id = b.id
        JOIN rooms r ON br.room_id = r.id
        WHERE r.room_type_id = rt.id
        AND b.status = 'confirmed'
        AND (
            (b.check_in <= ? AND b.check_out > ?) OR
            (b.check_in < ? AND b.check_out >= ?) OR
            (? <= b.check_in AND ? >= b.check_out)
        )
    ) as booked_rooms
    FROM room_types rt
    WHERE rt.capacity >= ?
    HAVING total_rooms > booked_rooms
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $check_in, $check_in, $check_out, $check_out, $check_in, $check_out, $guests);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $rooms[] = $row;
    }
} else {
    // Show all room types if no search
    $result = $conn->query("SELECT * FROM room_types");
    while ($row = $result->fetch_assoc()) {
        $rooms[] = $row;
    }
}

echo $twig->render('customer/index.html.twig', [
    'rooms' => $rooms,
    'search' => [
        'check_in' => $check_in,
        'check_out' => $check_out,
        'guests' => $guests
    ]
]);
