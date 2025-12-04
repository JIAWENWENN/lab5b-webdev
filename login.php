<?php
session_start();
include 'db_connect.php';

$error_message = "";

if ($_POST) {
    $matric = $_POST['matric'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE matric = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_matric'] = $user['matric'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            header("Location: display_users.php");
            exit();
        } else {
            $error_message = "Invalid username or password, try login again.";
        }
    } else {
        $error_message = "Invalid username or password, try login again.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 100px auto; padding: 20px; }
        .login-container { border: 2px solid #333; padding: 30px; }
        input[type="text"], input[type="password"] { 
            width: 100%; padding: 10px; margin: 5px 0; box-sizing: border-box; 
        }
        input[type="submit"] { 
            background-color: #4CAF50; color: white; padding: 10px; cursor: pointer; border: none; 
        }
        .error { color: red; margin-bottom: 15px; }
        .register-link { color: red; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>User Login</h2>
        
        <?php if ($error_message): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Matric:</label>
            <input type="text" name="matric" required>
            
            <label>Password:</label>
            <input type="password" name="password" required>
            
            <input type="submit" value="Login">
        </form>
        
        <p><a href="register.php" class="register-link">Register</a> here if you have not.</p>
    </div>
</body>
</html>