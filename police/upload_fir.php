<?php
session_start();
include("../config.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'police') {
    header("Location: ../login.php");
    exit();
}

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complaint_code']) && isset($_FILES['fir_pdf'])) {
    $complaint_code = trim($_POST['complaint_code']);
    $pdf = $_FILES['fir_pdf'];

    if ($pdf['type'] === 'application/pdf') {
        $upload_dir = "../uploads/fir/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $filename = "FIR_" . time() . ".pdf";
        $path = $upload_dir . $filename;

        if (move_uploaded_file($pdf['tmp_name'], $path)) {
            // Update complaint based on complaint_code
            $stmt = $conn->prepare("UPDATE complaints SET pdf_path = ?, status = 'In Progress' WHERE complaint_code = ?");
            $stmt->bind_param("ss", $path, $complaint_code);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $message = "FIR uploaded successfully. Complaint status updated.";
            } else {
                $message = "Invalid Complaint Code or FIR already uploaded.";
            }

            $stmt->close();
        } else {
            $message = "Failed to upload file.";
        }
    } else {
        $message = "Only PDF files are allowed.";
    }
}

// Get all complaint codes for dropdown
$result = $conn->query("SELECT complaint_code, title, pdf_path FROM complaints ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Upload FIR | Police Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body { background-color: #f4f6f9; }
    .container { margin-top: 70px; max-width: 700px; }
    .card { padding: 2rem; border-radius: 0.75rem; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    .form-text a { font-size: 0.9rem; }
    .back-btn { margin-top: 20px; }
  </style>
</head>
<body>
<div class="container">
  <div class="card">
    <h3 class="mb-4">Upload FIR Document (PDF)</h3>

    <?php if ($message): ?>
      <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="complaint_code" class="form-label">Select Complaint Code</label>
        <select name="complaint_code" id="complaint_code" class="form-select" required>
          <option value="">-- Choose Complaint Code --</option>
          <?php while ($row = $result->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($row['complaint_code']) ?>">
              <?= htmlspecialchars($row['complaint_code']) ?> - <?= htmlspecialchars($row['title']) ?>
              <?= $row['pdf_path'] ? '(FIR Uploaded)' : '' ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="fir_pdf" class="form-label">Upload FIR (PDF only)</label>
        <input type="file" name="fir_pdf" id="fir_pdf" class="form-control" accept="application/pdf" required />
        <div class="form-text">Only PDF files are accepted. Once uploaded, status becomes "In Progress".</div>
      </div>

      <button type="submit" class="btn btn-primary">Upload FIR</button>
    </form>

    <div class="back-btn">
      <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>
  </div>
</div>
</body>
</html>
