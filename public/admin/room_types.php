<?php
// public/admin/room_types.php - Room Type Management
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
            $name_ja = $_POST['name_ja'];
            $name_en = $_POST['name_en'];
            $description_ja = $_POST['description_ja'];
            $description_en = $_POST['description_en'];
            $capacity = $_POST['capacity'];
            $base_price = $_POST['base_price'];

            $stmt = $conn->prepare("INSERT INTO room_types (name_ja, name_en, description_ja, description_en, capacity, base_price) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssid", $name_ja, $name_en, $description_ja, $description_en, $capacity, $base_price);
            if ($stmt->execute()) {
                $success = 'Room type added successfully.';
            } else {
                $error = 'Failed to add room type: ' . $stmt->error;
            }
        } elseif ($action === 'edit') {
            $id = $_POST['id'];
            $name_ja = $_POST['name_ja'];
            $name_en = $_POST['name_en'];
            $description_ja = $_POST['description_ja'];
            $description_en = $_POST['description_en'];
            $capacity = $_POST['capacity'];
            $base_price = $_POST['base_price'];

            $stmt = $conn->prepare("UPDATE room_types SET name_ja=?, name_en=?, description_ja=?, description_en=?, capacity=?, base_price=? WHERE id=?");
            $stmt->bind_param("ssssidi", $name_ja, $name_en, $description_ja, $description_en, $capacity, $base_price, $id);
            if ($stmt->execute()) {
                $success = 'Room type updated successfully.';
            } else {
                $error = 'Failed to update room type: ' . $stmt->error;
            }
        } elseif ($action === 'delete') {
            $id = $_POST['id'];
            // Check if rooms exist
            $check = $conn->query("SELECT COUNT(*) as cnt FROM rooms WHERE room_type_id = $id");
            if ($check->fetch_assoc()['cnt'] > 0) {
                $error = 'Cannot delete type with assigned rooms.';
            } else {
                $stmt = $conn->prepare("DELETE FROM room_types WHERE id = ?");
                $stmt->bind_param("i", $id);
                if ($stmt->execute()) {
                    $success = 'Room type deleted successfully.';
                } else {
                    $error = 'Failed to delete room type: ' . $stmt->error;
                }
            }
        }
    }
}

// Fetch Data
$room_types = [];
$result = $conn->query("SELECT * FROM room_types");
while ($row = $result->fetch_assoc()) {
    $room_types[] = $row;
}

echo $twig->render('admin/room_types.html.twig', [
    'room_types' => $room_types,
    'error' => $error,
    'success' => $success
]);
