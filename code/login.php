<?php
require_once 'db_connect.php';
session_start();

// REMOVE the previous echo statement for "Registration successful!..."
// This message will now be handled entirely by JavaScript in login.html

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Input validation (Checks for empty fields)
    if (empty($email) || empty($password)) {
        header("Location: login.html?error=missing_credentials");
        exit;
    }

    // Retrieve user hash from database
    $sql = "SELECT user_id, name, role, password FROM Users WHERE email = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        // 1. Check if user exists (num_rows == 1)
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($user_id, $name, $role, $hashed_password);
            $stmt->fetch();

            // 2. Verify Password Hash
            if (password_verify($password, $hashed_password)) {
                // SUCCESS: Set session variables and redirect to index/dashboard
                $_SESSION['loggedin'] = TRUE;
                $_SESSION['user_id'] = $user_id;
                $_SESSION['name'] = $name;
                $_SESSION['role'] = $role;

                // User's success redirect after login (to index.html)
                header("Location: profile.php");
                exit;
            } else {
                // FAILURE 1: Correct email, WRONG password
                header("Location: login.html?error=invalid_credentials");
                exit;
            }
        } else {
            // FAILURE 2: Email NOT FOUND (num_rows == 0)
            header("Location: login.html?error=invalid_credentials");
            exit;
        }

        $stmt->close();
    }
    $conn->close();
}
?>