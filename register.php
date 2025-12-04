<?php
include 'db_connect.php';

$message = "";

if ($_POST) {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    
    // Check if matric already exists
    $check_sql = "SELECT * FROM users WHERE matric = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $matric);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        $message = "Matric number already exists!";
    } else {
        // Insert new user
        $sql = "INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $matric, $name, $password, $role);
        
        if ($stmt->execute()) {
            $message = "Registration successful!";
        } else {
            $message = "Error: " . $conn->error;
        }
        $stmt->close();
    }
    $check_stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; }
        .form-container { border: 2px solid #333; padding: 20px; }
        input, select { width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box; }
        input[type="submit"] { background-color: #4CAF50; color: white; cursor: pointer; }
        .message { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>User Registration</h2>
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Matric:</label>
            <input type="text" name="matric" required>
            
            <label>Name:</label>
            <input type="text" name="name" required>
            
            <label>Password:</label>
            <input type="password" name="password" required>
            
            <label>Role:</label>
            <select name="role" required>
                <option value="">Please select</option>
                <option value="student">Student</option>
                <option value="lecturer">Lecturer</option>
            </select>
            
            <input type="submit" value="Submit">
        </form>
        
        <p><a href="login.php">Already have an account? Login here</a></p>
    </div>
</body>
</html>