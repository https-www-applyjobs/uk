<?php
include 'db.php';
$id = $_GET['id'] ?? 0;

// Delete resume file first
$res = $conn->query("SELECT resume FROM applicants WHERE id=$id");
$row = $res->fetch_assoc();
if($row){
    $file = "uploads/" . $row['resume'];
    if(file_exists($file)) unlink($file);
}

// Delete record from DB
$conn->query("DELETE FROM applicants WHERE id=$id");

// Redirect back to dashboard
header("Location: admin_dashboard.php");
exit();
?>