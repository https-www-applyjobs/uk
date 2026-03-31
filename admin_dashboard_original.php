<?php
session_start();
include 'db.php'; // Your database connection

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

// Fetch all applicants
$result = $conn->query("SELECT * FROM applicants ORDER BY created_at DESC");
?>

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_job'])){
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $salary = $conn->real_escape_string($_POST['salary']);

    $sql = "INSERT INTO jobs (title, description, salary) VALUES ('$title', '$description', '$salary')";
    if($conn->query($sql)){
        // Optional: show success message
        echo "<script>alert('Job added successfully'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "Database error: " . $conn->error;
    }
}

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | BLUE GEM TECHNOLOGIES</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Dashboard</h2>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <table class="table table-striped table-bordered shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Position</th>
                <th>Resume</th>
                <th>Cover Letter</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['full_name']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['phone']); ?></td>
                <td><?= htmlspecialchars($row['position']); ?></td>
                <td>
                    <a href="uploads/<?= $row['resume']; ?>" target="_blank" class="btn btn-sm btn-success">Download</a>
                </td>
                <td>
                    <!-- View Cover Letter Modal Button -->
                    <button type="button" class="btn btn-sm btn-info" 
                            data-bs-toggle="modal" 
                            data-bs-target="#coverLetterModal<?= $row['id'] ?>">
                        View
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="coverLetterModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Cover Letter: <?= htmlspecialchars($row['full_name']) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <p><?= nl2br(htmlspecialchars($row['cover_letter'])); ?></p>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          </div>
                        </div>
                      </div>
                    </div>
                </td>
                <td>
                    <a href="delete_applicant.php?id=<?= $row['id']; ?>" 
                       class="btn btn-sm btn-danger" 
                       onclick="return confirm('Delete this applicant?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>