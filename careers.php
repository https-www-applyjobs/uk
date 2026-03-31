<?php
include 'db.php'; // Connect to database

// Fetch all jobs from the database
$jobs = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers | BLUE GEM TECHNOLOGIES</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
  </head>
  <body>
    <div class="container mt-5">
      <h2 class="mb-4">Available Careers</h2>
      <a href="index.php" class="btn btn-secondary mb-3">Home</a>

      <div class="row">
        <?php while($job = $jobs->fetch_assoc()): ?>
        <div class="col-md-4 mb-3">
          <div class="card shadow-sm h-100">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($job['title']); ?></h5>
              <p class="card-text flex-grow-1"><?= htmlspecialchars($job['description']); ?></p>
              <p><strong>Salary:</strong> <?= htmlspecialchars($job['salary']); ?></p>
              <a
                href="job_application.php?position=<?= urlencode($job['title']); ?>"
                class="btn btn-primary w-100 mt-auto"
              >Apply Now</a>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>