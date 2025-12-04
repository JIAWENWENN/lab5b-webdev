<?php
session_start();
if (!isset($_SESSION['user_matric'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$matric = $_GET['matric'] ?? '';

if ($matric) {
    $sql = "DELETE FROM users WHERE matric = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matric);
    
    if ($stmt->execute()) {
        header("Location: display_users.php?message=User deleted successfully");
    } else {
        header("Location: display_users.php?error=Error deleting user");
    }
    $stmt->close();
} else {
    header("Location: display_users.php");
}

$conn->close();
?>