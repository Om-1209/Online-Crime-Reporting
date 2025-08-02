<?php
session_start();
include("../config.php");

// Access control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #eef2f3, #8e9eab);
      font-family: 'Segoe UI', sans-serif;
    }
    .dashboard-container {
      margin-top: 80px;
      max-width: 1000px;
    }
    .card {
      border: none;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }
    .card:hover {
      transform: scale(1.02);
    }
    .card-icon {
      font-size: 40px;
      color: #0d6efd;
    }
    .logout-btn {
      position: absolute;
      top: 20px;
      right: 30px;
    }
  </style>
</head>
<body>
  <div class="container dashboard-container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">👮 Admin Dashboard</h2>
      <p class="text-muted">Welcome, <?= htmlspecialchars($_SESSION['username']) ?> (Admin)</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6">
        <div class="card p-4">
          <div class="d-flex align-items-center">
            <i class="bi bi-people-fill card-icon me-3"></i>
            <div>
              <h5 class="mb-1">Manage Users</h5>
              <p class="text-muted mb-2">View and manage all registered users.</p>
              <a href="manage_users.php" class="btn btn-primary btn-sm">View Users</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card p-4">
          <div class="d-flex align-items-center">
            <i class="bi bi-journal-text card-icon me-3"></i>
            <div>
              <h5 class="mb-1">View Complaints</h5>
              <p class="text-muted mb-2">Access all filed complaints from users.</p>
              <a href="view_complaints.php" class="btn btn-primary btn-sm">View Complaints</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <a href="logout.php" class="btn btn-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
    </div>
  </div>
</body>
</html>
