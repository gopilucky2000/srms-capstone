<?php
session_start();

if (!isset($_SESSION['is_admin'])) { 
    header("Location: index.php"); 
    exit; 
}
require 'db_connect.php'; 

$result = $conn->query("SELECT * FROM students ORDER BY roll_number");
?>
<html>
    <head>
        <title>Dashboard</title>
    </head>
<body>
    <h2>Student Records</h2>
    <p><a href="create.php"> Add New Student</a> | <a href="logout.php"> Logout</a></p>
    
    <table border="1" cellpadding="10">
        <tr><th>Roll No</th><th>Name</th><th>Course</th><th>Actions</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['roll_number']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['course']); ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
                <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

