<?php
session_start();
include "config.php";

// 🔒 Require farmer login
if (!isset($_SESSION['farmer_id'])) {
    header("Location: farmer_login.php");
    exit();
}

$error = "";
$success = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $motor_name = trim($_POST['motor_name']);
    $username   = trim($_POST['username']);
    $farmer_id  = $_SESSION['farmer_id'];

    if (!empty($motor_name) && !empty($username)) {
        $stmt = $conn->prepare("INSERT INTO motors (motor_name, username, status, farmer_id) VALUES (?, ?, 'OFF', ?)");
        $stmt->bind_param("ssi", $motor_name, $username, $farmer_id);

        if ($stmt->execute()) {
            $success = "✅ Motor added successfully!";
        } else {
            $error = "❌ Error: " . $conn->error;
        }

        $stmt->close();
    } else {
        $error = "Motor name and username are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Motor</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f9f9f9; }
        h2 { text-align: center; color: #2a6f47; }
        form { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        label { font-weight: bold; margin-top: 10px; display: block; }
        input, button { padding: 10px; margin: 8px 0; width: 100%; border: 1px solid #ccc; border-radius: 6px; }
        button { background: #2a6f47; color: #fff; cursor: pointer; font-weight: bold; }
        button:hover { background: #1e5034; }
        .msg { margin: 10px 0; padding: 10px; border-radius: 6px; text-align: center; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .back-link { text-align: center; margin-top: 20px; }
        .back-link a { color: #4a7c9b; text-decoration: none; font-weight: bold; }
        .back-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h2>Add New Motor</h2>

    <?php if ($success): ?>
        <div class="msg success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="msg error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="motor_name">Motor Name</label>
        <input type="text" id="motor_name" name="motor_name" placeholder="Enter motor name" required>

        <label for="username">User Name</label>
        <input type="text" id="username" name="username" placeholder="Enter user name" required>

        <button type="submit">➕ Add Motor</button>
    </form>

    <div class="back-link">
        <a href="farmer_dashboard.php">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
