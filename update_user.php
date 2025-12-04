<?php
session_start();
if (!isset($_SESSION['user_matric'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$message = "";
$matric = $_GET['matric'] ?? '';

// Fetch user data
if ($matric) {
    $sql = "SELECT * FROM users WHERE matric = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
}

// Handle form submission
if ($_POST) {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $matric = $_POST['matric'];
    
    $sql = "UPDATE users SET name = ?, role = ? WHERE matric = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $role, $matric);
    
    if ($stmt->execute()) {
        $message = "User updated successfully!";
        header("refresh:2;url=display_users.php");
    } else {
        $message = "Error updating user: " . $conn->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; }
        .form-container { border: 2px solid #333; padding: 20px; }
        input, select { width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box; }
        input[type="submit"], input[type="button"] { 
            background-color: #4CAF50; color: white; cursor: pointer; border: none; margin: 5px 2px;
        }
        input[type="button"] { background-color: #f44336; }
        .message { color: green; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Update User</h2>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Matric:</label>
            <input type="text" name="matric" value="<?php echo $user['matric']; ?>" readonly>
            
            <label>Name:</label>
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
            
            <label>Access Level:</label>
            <input type="text" name="role" value="<?php echo $user['role']; ?>" required>
            
            <input type="submit" value="Update">
            <input type="button" value="Cancel" onclick="window.location.href='display_users.php'">
        </form>
    </div>
</body>
</html>