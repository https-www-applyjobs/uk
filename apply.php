<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Sanitize input
    $full_name    = $conn->real_escape_string($_POST['full_name']);
    $email        = $conn->real_escape_string($_POST['email']);
    $phone        = $conn->real_escape_string($_POST['phone']);
    $position     = $conn->real_escape_string($_POST['position']);
    $cover_letter = $conn->real_escape_string($_POST['cover_letter']);

    // Handle file upload
    $resume_name = $_FILES['resume']['name'];
    $resume_tmp  = $_FILES['resume']['tmp_name'];
    $resume_size = $_FILES['resume']['size'];
    $resume_ext  = strtolower(pathinfo($resume_name, PATHINFO_EXTENSION));
    $allowed_ext = ['pdf','doc','docx'];
    $upload_dir  = "uploads/";

    if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    if(in_array($resume_ext, $allowed_ext)) {
        if($resume_size <= 2*1024*1024) {
            $resume_new_name = time() . "_" . $resume_name;
            if(move_uploaded_file($resume_tmp, $upload_dir . $resume_new_name)) {

                $stmt = $conn->prepare("INSERT INTO applicants (full_name,email,phone,position,resume,cover_letter) VALUES (?,?,?,?,?,?)");
                $stmt->bind_param("ssssss", $full_name, $email, $phone, $position, $resume_new_name, $cover_letter);

                if($stmt->execute()){
                    echo "<h3>Application submitted successfully!</h3><a href='index.html'>Go back</a>";
                } else {
                    echo "Database error: " . $stmt->error;
                }

                $stmt->close();
            } else {
                echo "Failed to upload resume.";
            }
        } else {
            echo "Resume exceeds 2MB limit.";
        }
    } else {
        echo "Invalid file type. Only PDF, DOC, DOCX allowed.";
    }
}
?>