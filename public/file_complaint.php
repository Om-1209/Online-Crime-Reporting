<?php
include('../config.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$message = "";
$submitted = false;
$complaint_code = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $user_id = $_SESSION['user_id'];

    // Generate complaint code
    $complaint_code = strtoupper(uniqid("CMP_"));

    // File upload
    $pdf = $_FILES['pdf'];
    $filename = uniqid() . "_" . basename($pdf['name']);
    $filepath = "../uploads/" . $filename;

    if ($pdf['type'] !== 'application/pdf') {
        $message = "Only PDF files are allowed.";
    } elseif (move_uploaded_file($pdf['tmp_name'], $filepath)) {
        $stmt = $conn->prepare("INSERT INTO complaints (user_id, title, description, pdf_path, complaint_code, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
        $stmt->bind_param("issss", $user_id, $title, $description, $filename, $complaint_code);

        if ($stmt->execute()) {
            $message = "Complaint submitted successfully. Your complaint code is <strong>$complaint_code</strong>. Use this to track your complaint.";
            $submitted = true;
        } else {
            $message = "Database error while submitting complaint.";
        }
        $stmt->close();
    } else {
        $message = "File upload failed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>File Complaint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .container { margin-top: 60px; max-width: 700px; }
        .alert strong { color: green; }
        .back-btn { margin-top: 20px; }
    </style>
</head>
<body class="container">
    <h2 class="mb-4">File New Complaint</h2>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <?php if ($submitted): ?>
        <div class="mb-3">
            <a href="dashboard.php" class="btn btn-success">Go to Dashboard</a>
            <a href="file_complaint.php" class="btn btn-primary">File Another Complaint</a>
        </div>
    <?php else: ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Title:</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description:</label>
                <textarea name="description" id="description" class="form-control" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label for="pdf" class="form-label">Upload PDF:</label>
                <input type="file" name="pdf" id="pdf" accept=".pdf" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit Complaint</button>
        </form>
    <?php endif; ?>

    <!-- Back to Dashboard button at the end -->
    <div class="back-btn">
        <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>
</body>
</html>
