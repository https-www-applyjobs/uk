<?php
include 'db.php';
$id = $_GET['id'] ?? 0;

$res = $conn->query("SELECT cover_letter FROM applicants WHERE id=$id");
$row = $res->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cover Letter</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h3>Cover Letter</h3>
  <div class="card p-3 shadow-sm">
    <pre><?= htmlspecialchars($row['cover_letter'] ?? 'No cover letter found'); ?></pre>
  </div>
  <a href="admin_dashboard.php" class="btn btn-primary mt-3">Back to Dashboard</a>
</div>
</body>
</html>