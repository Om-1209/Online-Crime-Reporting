<?php
session_start();
include("../config.php");

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if ($password !== $cpassword) {
        $error = "Passwords do not match.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'citizen')");
            $stmt->bind_param("sss", $name, $email, $password);
            if ($stmt->execute()) {
                $success = "Registration successful! You can <a href='login.php'>login now</a>.";
            } else {
                $error = "Database error: " . $conn->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register | Crime Reporting System</title>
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
            max-width: 450px;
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
        <h2 class="text-center mb-4 fw-bold">Create Account</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label" for="name">Full Name</label>
                <input id="name" name="name" type="text" class="form-control" required placeholder="Your full name" />
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email address</label>
                <input id="email" name="email" type="email" class="form-control" required placeholder="example@example.com" />
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input id="password" name="password" type="password" class="form-control" required placeholder="Enter password" />
            </div>

            <div class="mb-3">
                <label class="form-label" for="cpassword">Confirm Password</label>
                <input id="cpassword" name="cpassword" type="password" class="form-control" required placeholder="Re-enter password" />
            </div>

            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>

        <p class="mt-3 text-center">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
