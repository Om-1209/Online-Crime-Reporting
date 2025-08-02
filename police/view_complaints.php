<?php
session_start();
include("../config.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'police') {
    header("Location: ../login.php");
    exit();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['complaint_code'], $_POST['status'])) {
    $code = $_POST['complaint_code'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE complaint_code = ?");
    $stmt->bind_param("ss", $status, $code);
    $stmt->execute();
    $stmt->close();
}

$sql = "SELECT c.complaint_code, u.name, c.title, c.description, c.location, c.status, c.created_at
        FROM complaints c
        JOIN users u ON c.user_id = u.id
        ORDER BY c.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage & View Complaints | Police Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body { background: #f4f6f9; }
    .container { margin-top: 60px; }
    .table thead th { background-color: #343a40; color: white; }
    .form-select { min-width: 140px; }
    .badge { font-size: 0.9rem; }
    .back-btn { margin-top: 20px; }
  </style>
</head>
<body>
<div class="container">
  <h2 class="mb-4">Manage & View Complaints</h2>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Complaint Code</th>
        <th>User</th>
        <th>Title</th>
        <th>Description</th>
        <th>Location</th>
        <th>Status</th>
        <th>Submitted On</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['complaint_code']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td><?= htmlspecialchars($row['location']) ?></td>
            <td>
              <?php if ($row['status'] == 'Resolved'): ?>
                <span class="badge bg-success">Resolved</span>
              <?php elseif ($row['status'] == 'In Progress'): ?>
                <span class="badge bg-warning text-dark">In Progress</span>
              <?php else: ?>
                <span class="badge bg-danger">Pending</span>
              <?php endif; ?>
            </td>
            <td><?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></td>
            <td>
              <form method="POST" class="d-flex align-items-center gap-2">
                <input type="hidden" name="complaint_code" value="<?= $row['complaint_code'] ?>">
                <select name="status" class="form-select form-select-sm">
                  <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                  <option value="In Progress" <?= $row['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                  <option value="Resolved" <?= $row['status'] == 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Update</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="8" class="text-center">No complaints found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- Back to Police Dashboard button -->
  <div class="back-btn">
    <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
  </div>
</div>
</body>
</html>
