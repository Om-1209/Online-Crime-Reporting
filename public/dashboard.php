<?php
session_start();
include("../config.php");

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);

    // Optional: Verify the complaint belongs to the logged-in user before deleting
    $checkStmt = $conn->prepare("SELECT id FROM complaints WHERE id = ? AND user_id = ?");
    $checkStmt->bind_param("ii", $delete_id, $_SESSION['user_id']);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        // Delete complaint
        $delStmt = $conn->prepare("DELETE FROM complaints WHERE id = ?");
        $delStmt->bind_param("i", $delete_id);
        $delStmt->execute();
        $delStmt->close();
    }
    $checkStmt->close();

    // Redirect to avoid resubmission on refresh
    header("Location: dashboard.php");
    exit;
}

// Fetch complaints of the logged-in user ordered by latest first
$sql = "SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

// Current page name for nav active state
$current = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Dashboard | Crime Reporting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .navbar-brand {
            font-weight: bold;
        }
        .nav-link.active {
            font-weight: bold;
            color: #fff !important;
        }
        .nav-link {
            font-weight: bold;
            color: #fff !important;
        }
        form.delete-form {
            margin: 0;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand" href="#">Crime Reporting</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navContent">
            <ul class="navbar-nav me-3">
                <li class="nav-item">
                    <a class="nav-link <?= ($current == 'dashboard.php') ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current == 'file_complaint.php') ? 'active' : '' ?>" href="file_complaint.php">File Complaint</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current == 'track_status.php') ? 'active' : '' ?>" href="track_status.php">Track Status</a>
                </li>
            </ul>
            <span class="navbar-text text-white me-3">
                Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
            </span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h3 class="mb-4">Your Complaints</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if ($result->num_rows > 0): ?>
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Complaint Code</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Filed On</th>
                            <th>Uploaded Complaint PDF</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['complaint_code']) ?></td>
                                <td><?= htmlspecialchars($row['title']) ?></td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td>
                                    <span class="badge <?= ($row['status'] === 'Resolved') ? 'bg-success' : 'bg-warning' ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['created_at']) ?></td>
                                <td>
                                    <?php
                                    if (!empty($row['pdf_path']) && strpos($row['pdf_path'], 'FIR_') !== 0) {
                                        echo '<a href="../uploads/' . htmlspecialchars($row['pdf_path']) . '" target="_blank" class="btn btn-sm btn-primary">📄 View PDF</a>';
                                    } else {
                                        echo '<span class="text-muted">No file</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <form method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this complaint?');">
                                        <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted">No complaints filed yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
