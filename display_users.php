<?php
session_start();
if (!isset($_SESSION['user_matric'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

// Fetch all users
$sql = "SELECT matric, name, role FROM users ORDER BY matric";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .logout { float: right; }
        .actions a { margin-right: 10px; text-decoration: none; padding: 5px 10px; }
        .update { background-color: #4CAF50; color: white; }
        .delete { background-color: #f44336; color: white; }
    </style>
</head>
<body>
    <h2>User Management System</h2>
    <a href="logout.php" class="logout">Logout</a>
    <br><br>
    
    <table>
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th>Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['matric']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['role']; ?></td>
            <td class="actions">
                <a href="update_user.php?matric=<?php echo $row['matric']; ?>" class="update">Update</a>
                <a href="delete_user.php?matric=<?php echo $row['matric']; ?>" class="delete" 
                   onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>