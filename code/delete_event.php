<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$event_id = $_GET['id'] ?? 0;

if (!$event_id) {
    header("Location: profile.php?error=invalid_event_id");
    exit;
}

// Verify that the event belongs to this user
$sql = $conn->prepare("SELECT posters FROM events WHERE event_id=? AND user_id=?");
$sql->bind_param("ii", $event_id, $user_id);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows === 0) {
    header("Location: profile.php?error=not_owner");
    exit;
}

$event = $result->fetch_assoc();
$posters = json_decode($event['posters'], true) ?: [];

// Delete poster files
foreach ($posters as $poster) {
    if (file_exists($poster)) {
        unlink($poster);
    }
}

// Delete event from DB
$delete = $conn->prepare("DELETE FROM events WHERE event_id=? AND user_id=?");
$delete->bind_param("ii", $event_id, $user_id);

if ($delete->execute()) {
    header("Location: profile.php?success=event_deleted");
} else {
    header("Location: profile.php?error=delete_failed");
}
?>
