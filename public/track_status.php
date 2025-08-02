<?php
session_start();
include("../config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $complaint_code = trim($_POST['complaint_code']);
} else {
    $complaint_code = '';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Track Complaint Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 40px;
        }
        .container {
            background: white;
            padding: 30px;
            max-width: 600px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        input[type="text"], button {
            padding: 10px;
            margin-top: 10px;
            width: 100%;
            box-sizing: border-box;
            font-size: 1rem;
        }
        button {
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .back-btn {
            margin-top: 15px;
            background-color: #6c757d;
        }
        .back-btn:hover {
            background-color: #5a6268;
        }
        .result {
            margin-top: 20px;
        }
        .error {
            color: red;
        }
        .success {
            background: #e9ffe9;
            padding: 15px;
            border: 1px solid #4CAF50;
            border-radius: 5px;
        }
        a {
            color: #007BFF;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Track Complaint Status</h2>
    <form method="POST" action="">
        <label for="complaint_code">Enter Complaint Code:</label>
        <input type="text" name="complaint_code" id="complaint_code" required value="<?= htmlspecialchars($complaint_code) ?>" />
        <button type="submit" name="track">Track</button>
    </form>

    <!-- Back to Dashboard button -->
    <form action="dashboard.php" method="get">
        <button type="submit" class="back-btn">← Back to Dashboard</button>
    </form>

    <div class="result">
        <?php
        if (isset($_POST['track'])) {
            if (empty($complaint_code)) {
                echo "<p class='error'>Please enter a valid complaint code.</p>";
            } else {
                $query = "SELECT * FROM complaints WHERE complaint_code = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("s", $complaint_code);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();

                    echo "<div class='success'>";
                    echo "<p><strong>Complaint Code:</strong> " . htmlspecialchars($row['complaint_code']) . "</p>";
                    echo "<p><strong>Title:</strong> " . htmlspecialchars($row['title']) . "</p>";
                    echo "<p><strong>Description:</strong> " . htmlspecialchars($row['description']) . "</p>";
                    echo "<p><strong>Status:</strong> " . htmlspecialchars($row['status']) . "</p>";
                    echo "<p><strong>Filed On:</strong> " . htmlspecialchars($row['created_at']) . "</p>";

                    if (!empty($row['pdf_path']) && strpos($row['pdf_path'], 'FIR_') === false) {
                        $pdf_file = htmlspecialchars(basename($row['pdf_path']));
                        echo "<p><strong>Complaint PDF:</strong> <a href='../uploads/$pdf_file' target='_blank'>Download PDF</a></p>";
                    }

                    if (!empty($row['pdf_path']) && strpos($row['pdf_path'], 'FIR_') !== false) {
                        $fir_file = htmlspecialchars(basename($row['pdf_path']));
                        echo "<p><strong>FIR:</strong> <a href='../uploads/fir/$fir_file' target='_blank'>Download FIR</a></p>";
                    } else {
                        echo "<p><strong>FIR:</strong> Not uploaded yet.</p>";
                    }

                    echo "</div>";
                } else {
                    echo "<p class='error'>No complaint found with this code.</p>";
                }

                $stmt->close();
                $conn->close();
            }
        }
        ?>
    </div>
</div>

</body>
</html>
