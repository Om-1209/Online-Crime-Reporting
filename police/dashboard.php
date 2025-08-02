
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Police Dashboard | Crime Reporting System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      background: #f4f6f9;
      font-family: 'Segoe UI', sans-serif;
    }
    .sidebar {
      height: 100vh;
      background: #343a40;
      padding-top: 30px;
      position: fixed;
      width: 250px;
      color: #fff;
    }
    .sidebar a {
      color: #adb5bd;
      padding: 15px;
      display: block;
      text-decoration: none;
      transition: all 0.3s;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #495057;
      color: #fff;
    }
    .main {
      margin-left: 250px;
      padding: 30px;
    }
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }
    .card i {
      font-size: 2rem;
      color: #fff;
    }
    .dashboard-header {
      margin-bottom: 40px;
    }
    .logout {
      position: absolute;
      bottom: 20px;
      width: 100%;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <h4 class="text-center">👮 Police Panel</h4>
    <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="view_complaints.php"><i class="fas fa-list"></i> View &amp; Update Complaints</a>
    <a href="upload_fir.php"><i class="fas fa-upload"></i> Upload FIR</a>

    <!-- ✅ Red Logout Button -->
    <div class="logout">
      <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </div>

  <div class="main">
    <div class="dashboard-header">
      <h2 class="fw-bold">Welcome to the Police Dashboard</h2>
      <p class="text-muted">Monitor, manage and process complaints efficiently.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6">
        <div class="card bg-primary text-white p-4">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h5>View &amp; Update Complaints</h5>
              <p>View, investigate, and update public complaints.</p>
              <a href="view_complaints.php" class="btn btn-light btn-sm">Open</a>
            </div>
            <i class="fas fa-list"></i>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card bg-success text-white p-4">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h5>Upload FIR</h5>
              <p>Attach FIR reports to complaints.</p>
              <a href="upload_fir.php" class="btn btn-light btn-sm">Upload</a>
            </div>
            <i class="fas fa-file-upload"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
