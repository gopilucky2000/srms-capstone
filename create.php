<?php
session_start();
if (!isset($_SESSION['is_admin'])) { 
    header("Location: index.php"); 
    exit; 
}
require 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll = $_POST['roll_number'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $grades = $_POST['grades'];
    
    $stmt = $conn->prepare("INSERT INTO students (roll_number, name, email, course, grades) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $roll, $name, $email, $course, $grades);
    
    if ($stmt->execute()) {
        header("Location: dashboard.php");
        exit;
    } 
}
?>
<!DOCTYPE html><html><head><title>Add Student</title></head>
<body>
    <h2>Add Student Record</h2>
    <p><a href="dashboard.php">Back</a></p>
    <form method="POST">
        Roll Number: <input type="text" name="roll_number" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Course: <input type="text" name="course" required><br><br>
        Grades: <textarea name="grades"></textarea><br><br>
        <button type="submit">Save</button>
    </form>
</body></html>