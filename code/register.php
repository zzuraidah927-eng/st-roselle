<?php
require_once 'db_connect.php'; // Include the database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 1. Map HTML field names to PHP variables ---
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $organization = trim($_POST['organization']); // Assuming you added this required field to your HTML
    $role = $_POST['category'] ?? null; // Maps to HTML name="category"
    $password = $_POST['password'];
    $recommended_events = $_POST['event'] ?? []; // Maps to HTML name="event[]" (Checkbox array)

    // --- 2. Server-Side Validation and Sanitization (Critical for the 0.5 mark) ---
    if (empty($name) || empty($email) || empty($password) || empty($role) || empty($organization) || empty($recommended_events)) {
        header("Location: register.html?error=missing_fields");
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.html?error=invalid_email");
        exit;
    }

    // Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Convert recommended_events array to a comma-separated string for storage (TEXT column)
    $events_string = implode(', ', array_map('htmlspecialchars', $recommended_events));

    // --- 3. Check for Unique Email ---
    $check_sql = "SELECT user_id FROM Users WHERE email = ?";
    if ($stmt = $conn->prepare($check_sql)) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            header("Location: register.html?error=email_exists");
            exit;
        }
        $stmt->close();
    }

    // --- 4. Prepare and Execute INSERT Statement ---
    $insert_sql = "INSERT INTO Users (name, email, password, role, phone, organization, recommended_events) VALUES (?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($insert_sql)) {
        // 'sssssss' indicates 7 string parameters
        $stmt->bind_param("sssssss", $name, $email, $hashed_password, $role, $phone, $organization, $events_string);

        if ($stmt->execute()) {
            // Registration successful! Redirect to login page
            header("Location: login.html?success=registered");
            exit;
        } else {
            header("Location: register.html?error=db_error");
            exit;
        }
        $stmt->close();
    }
    $conn->close();
}
// If not a POST request, redirect to the registration page
header("Location: register.html");
exit;
?>