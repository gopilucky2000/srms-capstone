<?php
session_start();

if (!isset($_SESSION['is_admin'])) { 
    header("Location: index.php"); 
    exit; 
}
require 'db_connect.php'; 

$id = $_GET['id'] ?? null; 

if ($id) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: dashboard.php"); 
exit;
?>