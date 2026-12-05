<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    echo json_encode(["status" => "error", "message" => "Unauthorized."]);
    exit;
}

$user_id = $_SESSION['user_id'];
$current = $_POST['current_password'] ?? "";
$newPass = $_POST['new_password'] ?? "";
$confirm = $_POST['confirm_password'] ?? "";

// Validation
if (!$current || !$newPass || !$confirm) {
    echo json_encode(["status" => "error", "message" => "Please fill in all password fields."]);
    exit;
}

if ($newPass !== $confirm) {
    echo json_encode(["status" => "error", "message" => "New passwords do not match."]);
    exit;
}

// Verify current password
$sql = "SELECT password FROM Users WHERE user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!password_verify($current, $row['password'])) {
    echo json_encode(["status" => "error", "message" => "Current password is incorrect."]);
    exit;
}

// Update password
$new_hashed = password_hash($newPass, PASSWORD_DEFAULT);
$update = $conn->prepare("UPDATE Users SET password=? WHERE user_id=?");
$update->bind_param("si", $new_hashed, $user_id);
$update->execute();

echo json_encode(["status" => "success"]);
