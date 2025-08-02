<?php
session_start();
include("../config.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$result = $conn->query("
    SELECT c.*, u.name AS user_name 
    FROM complaints c 
    LEFT JOIN users u ON c.user_id = u.id 
    ORDER BY c.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Complaints | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding: 30px; }
        .table-container { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .back-btn { margin-top: 20px; }
    </style>
</head>
<body>

<div class="container table-container">
    <h2 class="mb-4">All Complaints</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Complaint Code</th>
                <th>Title</th>
                <th>Description</th>
                <th>User</th>
                <th>Status</th>
                <th>Complaint PDF</th>
                <th>FIR</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['complaint_code']) ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td><?= htmlspecialchars($row['user_name'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td>
                        <?php if (!empty($row['pdf_path']) && strpos($row['pdf_path'], 'FIR_') === false): ?>
                            <a href="../uploads/<?= basename($row['pdf_path']) ?>" target="_blank">View PDF</a>
                        <?php else: ?>
                            No file
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!empty($row['pdf_path']) && strpos($row['pdf_path'], 'FIR_') !== false): ?>
                            <a href="../uploads/fir/<?= basename($row['pdf_path']) ?>" target="_blank">View FIR</a>
                        <?php else: ?>
                            Not uploaded
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8" class="text-center">No complaints found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="back-btn">
        <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>
