<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// Collect POST data
$event_name = $_POST['event_name'] ?? '';
$description = $_POST['description'] ?? '';
$organizer = $_POST['organizer'] ?? '';
$type = $_POST['type'] ?? '';
$venue = $_POST['venue'] ?? '';
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';
$mode = $_POST['mode'] ?? '';
$reg_close_date = $_POST['reg_close_date'] ?? '';
$max_participants = $_POST['max_participants'] ?: NULL;
$fee = ($_POST['fee_type'] ?? 'Free') === 'Free' ? 'Free' : ($_POST['fee_amount'] ?? 0);
$contact_person = $_POST['contact_person'] ?? '';
$contact_no = $_POST['contact_no'] ?? '';
$remarks = $_POST['remarks'] ?? '';

// Handle poster upload (max 4 files)
$poster_paths = [];
if (!empty($_FILES['event_poster']['name'][0])) {
    $target_dir = "uploads/event_posters/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

    foreach ($_FILES['event_poster']['name'] as $index => $filename) {
        if ($index >= 4) break; // only allow up to 4 posters
        $tmp_name = $_FILES['event_poster']['tmp_name'][$index];
        $new_name = time() . "_" . basename($filename);
        $target_file = $target_dir . $new_name;
        if (move_uploaded_file($tmp_name, $target_file)) {
            $poster_paths[] = $target_file;
        }
    }
}

$posters_json = json_encode($poster_paths);
$status = 'Approved'; // auto-approved since no admin approval
$created_at = date('Y-m-d H:i:s');

// Insert into events table
$sql = "INSERT INTO events 
(user_id, event_name, description, organizer, type, venue, date, time, mode, registration_close_date, max_participants, fee, contact_person, contact_no, posters, remarks, status, created_at)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "isssssssssssssssss",
    $user_id, $event_name, $description, $organizer, $type, $venue,
    $date, $time, $mode, $reg_close_date, $max_participants, $fee,
    $contact_person, $contact_no, $posters_json, $remarks, $status, $created_at
);

if ($stmt->execute()) {
    header("Location: profile.php?success=event_created&event_name=" . urlencode($event_name));
} else {
    header("Location: profile.php?error=event_db_failed");
}
$stmt->close();
?>
