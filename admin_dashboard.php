<?php
session_start();
include 'db.php'; // Database connection file

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

// Handle adding new job
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_job'])){
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $salary = $conn->real_escape_string($_POST['salary']);
    $conn->query("INSERT INTO jobs (title, description, salary) VALUES ('$title','$description','$salary')");
}

// Fetch applicants
$applicants = $conn->query("SELECT * FROM applicants ORDER BY created_at DESC");

// Fetch jobs
$jobs = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");
?>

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

    <!-- Nav Tabs -->
    <ul class="nav nav-tabs mb-3" id="adminTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="applicants-tab" data-bs-toggle="tab" data-bs-target="#applicants" type="button" role="tab">Applicants</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="jobs-tab" data-bs-toggle="tab" data-bs-target="#jobs" type="button" role="tab">Jobs/Careers</button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Applicants Tab -->
        <div class="tab-pane fade show active" id="applicants" role="tabpanel">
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
                <?php while($row = $applicants->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['full_name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['position']) ?></td>
                        <td><a href="uploads/<?= $row['resume'] ?>" target="_blank" class="btn btn-sm btn-success">Download</a></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#coverLetterModal<?= $row['id'] ?>">View</button>
                            <!-- Cover Letter Modal -->
                            <div class="modal fade" id="coverLetterModal<?= $row['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Cover Letter: <?= htmlspecialchars($row['full_name']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><?= nl2br(htmlspecialchars($row['cover_letter'])) ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="delete_applicant.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this applicant?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Jobs/Careers Tab -->
        <div class="tab-pane fade" id="jobs" role="tabpanel">
            <!-- Add Job Form -->
            <form method="POST" class="mb-4 border p-3 rounded shadow-sm">
                <h5>Add New Job</h5>
                <input type="text" name="title" placeholder="Job Title" class="form-control mb-2" required>
                <textarea name="description" placeholder="Job Description" class="form-control mb-2" required></textarea>
                <input type="text" name="salary" placeholder="Salary" class="form-control mb-2" required>
                <button type="submit" name="add_job" class="btn btn-primary">Add Job</button>
            </form>

            <!-- Jobs Table -->
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Job Title</th>
                        <th>Description</th>
                        <th>Salary</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($job = $jobs->fetch_assoc()): ?>
                    <tr>
                        <td><?= $job['id'] ?></td>
                        <td><?= htmlspecialchars($job['title']) ?></td>
                        <td><?= htmlspecialchars($job['description']) ?></td>
                        <td><?= htmlspecialchars($job['salary']) ?></td>
                        <td>
                            <a href="edit_job.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-info">Edit</a>
                            <a href="delete_job.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this job?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>