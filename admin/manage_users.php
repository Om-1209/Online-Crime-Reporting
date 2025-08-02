<?php
session_start();
include("../config.php");

// Access control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Delete user logic
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    // Prevent deleting admin users
    $check = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $check->bind_param("i", $delete_id);
    $check->execute();
    $res = $check->get_result();
    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if ($user['role'] !== 'admin') {
            $del = $conn->prepare("DELETE FROM users WHERE id = ?");
            $del->bind_param("i", $delete_id);
            $del->execute();
        }
    }
    header("Location: manage_users.php");
    exit();
}

// Fetch all users
$result = $conn->query("SELECT id, name, email, role FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .container { margin-top: 60px; }
        .card { padding: 20px; border-radius: 10px; }
        .btn-danger { font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h3 class="mb-4">Manage Users</h3>
        <a href="dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($user = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= ucfirst($user['role']) ?></td>
                            <td>
                                <?php if ($user['role'] !== 'admin'): ?>
                                    <a href="?delete=<?= $user['id'] ?>"
                                       onclick="return confirm('Are you sure you want to delete this user?')"
                                       class="btn btn-danger btn-sm">Delete</a>
                                <?php else: ?>
                                    <span class="text-muted">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">No users found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
