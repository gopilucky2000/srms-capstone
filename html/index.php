<?php
session_start();
require 'db_connect.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT id FROM admin WHERE username = ? AND password_text = ?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['is_admin'] = true; 
        header("Location: dashboard.php"); 
        exit;
    } else {
        $error = "Invalid Credentials";
    }
}
?>
<html>
    <head>
        <title>Admin Login</title>
    </head>
<body>

    <form method="POST">
        <h2>SRMS Admin Login</h2>
        <p style="color:red;"><?php echo $error; ?></p>
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>