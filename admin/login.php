<?php
session_start();
include("../config.php");

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Hardcoded Police Login
    if ($email === 'police' && $password === 'police123') {
        $_SESSION['user_id'] = 0;  // Use 0 or any unique ID for police
        $_SESSION['username'] = 'Police Officer';
        $_SESSION['role'] = 'police';
        header("Location: ../police/dashboard.php");
        exit();
    }

    // Hardcoded Admin Login
    if ($email === 'admin' && $password === 'admin123') {
        $_SESSION['user_id'] = -1;  // Use -1 or any unique ID for admin
        $_SESSION['username'] = 'Admin';
        $_SESSION['role'] = 'admin';
        header("Location: ../admin/dashboard.php");
        exit();
    }

    // Database Login (Public Users or Real Admins/Police)
    $stmt = $conn->prepare("SELECT id, name, role FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password); // Note: Use password_hash in production for security
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: ../admin/dashboard.php");
        } elseif ($user['role'] === 'police') {
            header("Location: ../police/dashboard.php");
        } else {
            header("Location: dashboard.php");  // public user dashboard
        }
        exit();
    } else {
        $error = "Invalid email or password.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | Crime Reporting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 100%;
            padding: 2rem;
            background-color: #fff;
        }
        .btn-primary {
            background: #764ba2;
            border: none;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background: #5a357a;
        }
        a {
            color: #764ba2;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .form-label {
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2 class="text-center mb-4 fw-bold">User Login</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label" for="email">Email or Username</label>
                <input id="email" name="email" type="text" class="form-control" required placeholder="Enter email or username" />
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input id="password" name="password" type="password" class="form-control" required placeholder="Enter password" />
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <p class="mt-3 text-center">Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>
