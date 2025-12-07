<?php
// public/admin/rooms.php - Room Management
require_once __DIR__ . '/../../src/Bootstrap.php';

if (!is_admin_logged_in()) {
    redirect('index.php');
}

$conn = get_db_connection();
$action = $_GET['action'] ?? 'list';
$error = '';
$success = '';

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        if ($action === 'add') {
            $room_type_id = $_POST['room_type_id'];
            $room_number = $_POST['room_number'];
            $status = $_POST['status'];

            $stmt = $conn->prepare("INSERT INTO rooms (room_type_id, room_number, status) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $room_type_id, $room_number, $status);
            if ($stmt->execute()) {
                $success = 'Room added successfully.';
            } else {
                $error = 'Failed to add room: ' . $stmt->error;
            }
        } elseif ($action === 'edit') {
            $id = $_POST['id'];
            $room_type_id = $_POST['room_type_id'];
            $room_number = $_POST['room_number'];
            $status = $_POST['status'];

            $stmt = $conn->prepare("UPDATE rooms SET room_type_id = ?, room_number = ?, status = ? WHERE id = ?");
            $stmt->bind_param("issi", $room_type_id, $room_number, $status, $id);
            if ($stmt->execute()) {
                $success = 'Room updated successfully.';
            } else {
                $error = 'Failed to update room: ' . $stmt->error;
            }
        } elseif ($action === 'delete') {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM rooms WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $success = 'Room deleted successfully.';
            } else {
                $error = 'Failed to delete room: ' . $stmt->error;
            }
        }
    }
}

// Fetch Data
$rooms = [];
$room_types = [];

// Get Room Types for dropdown
$rt_result = $conn->query("SELECT * FROM room_types");
while ($row = $rt_result->fetch_assoc()) {
    $room_types[] = $row;
}

// Get Rooms with Type Name
$sql = "SELECT r.*, rt.name_ja as type_name FROM rooms r LEFT JOIN room_types rt ON r.room_type_id = rt.id ORDER BY r.room_number";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $rooms[] = $row;
}

echo $twig->render('admin/rooms.html.twig', [
    'rooms' => $rooms,
    'room_types' => $room_types,
    'error' => $error,
    'success' => $success
]);
