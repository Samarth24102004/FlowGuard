<?php
session_start();
include "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = isset($_POST['username']) ? trim($_POST['username']) : '';
  $password = isset($_POST['password']) ? trim($_POST['password']) : '';

  if (!empty($username) && !empty($password)) {
    $stmt = $conn->prepare("SELECT * FROM farmers WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
      $row = $res->fetch_assoc();

      // plain text password check
      if (password_verify($password, $row['PASSWORD'])) {
        $_SESSION['role'] = "farmer";
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['farmer_id'] = $row['id']; 

        header("Location: farmer_dashboard.php");
        exit();
      } else {
        $error = "Invalid password!";
      }

    } else {
      $error = "Farmer not found!";
    }
  } else {
    $error = "Please fill in all fields!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FlowGuard Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-green: #2a6f47;
      --primary-blue: #4a7c9b;
      --text-light: #f0f0f0;
      --text-dark: #333333;
      --card-bg: rgba(255, 255, 255, 0.15);
      --border-color: rgba(255, 255, 255, 0.4);
      --error-red: #ff8a80;
    }

    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background: url('https://images.unsplash.com/photo-1523741543316-beb7fc7023d8?q=80&w=1974&auto=format&fit=crop') no-repeat center center;
      background-size: cover;
      color: var(--text-light);
    }

    .login-container {
      width: 100%;
      max-width: 380px;
      padding: 2.5rem;
      background: var(--card-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-radius: 16px;
      border: 1px solid var(--border-color);
      box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
      text-align: center;
    }

    .logo {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      margin-bottom: 1rem;
    }

    .logo-svg {
      width: 40px;
      height: 40px;
    }

    .brand-text {
      font-size: 2rem;
      font-weight: 600;
      color: var(--text-light);
      text-shadow: 1px 1px 4px rgba(36, 26, 26, 0.5);
    }

    .login-container h2 {
      margin: 0 0 1.5rem 0;
      font-weight: 500;
      color: var(--text-light);
      opacity: 0.9;
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4);
    }

    .form-group {
      margin-bottom: 1.25rem;
      text-align: left;
    }

    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
      font-weight: 500;
      opacity: 0.9;
    }

    .form-group input {
      width: 100%;
      padding: 0.75rem 1rem;
      background: rgba(0, 0, 0, 0.2);
      border: 1px solid var(--border-color);
      border-radius: 8px;
      color: var(--text-light);
      font-size: 1rem;
      box-sizing: border-box;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-group input::placeholder {
      color: rgba(255, 255, 255, 0.5);
    }

    .form-group input:focus {
      outline: none;
      border-color: var(--primary-blue);
      box-shadow: 0 0 0 3px rgba(74, 124, 155, 0.5);
    }

    .btn-login {
      width: 100%;
      padding: 0.8rem;
      border: none;
      border-radius: 8px;
      background-color: var(--primary-green);
      color: white;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      margin-top: 1rem;
      transition: background-color 0.3s, transform 0.2s;
    }

    .btn-login:hover {
      background-color: #358a55;
    }

    .btn-login:active {
      transform: scale(0.98);
    }

    .error-msg {
      color: var(--error-red);
      margin-top: 1rem;
      min-height: 1.2em;
      font-weight: 500;
    }

    .footer {
      position: absolute;
      bottom: 1rem;
      font-size: 0.9rem;
      color: var(--text-light);
      opacity: 0.8;
    }
  </style>
</head>

<body>
  <div class="login-container">
    <!-- Logo and Brand -->
    <div class="logo">
      <svg class="logo-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2Z"
          fill="#FFFFFF" fill-opacity="0.2" />
        <path
          d="M12 5.5C14.37 5.5 16.59 7.11 17.5 9.25C17.81 9.94 17.5 10.75 16.88 11.12C16.25 11.5 15.42 11.25 15 10.62C14.33 9.17 12.81 8 11 8C8.79 8 7 9.79 7 12C7 14.21 8.79 16 11 16H12V14.5L15 16.5L12 18.5V17H11C7.69 17 5 14.31 5 11C5 7.69 7.69 5 11 5L12 5.5Z"
          fill="#2a6f47" />
        <path
          d="M12 22C17.5228 22 22 17.5228 22 12C22 10.8359 21.802 9.72063 21.434 8.68808C19.9571 11.0543 17.1523 12.5 14 12.5C10.8477 12.5 8.04289 11.0543 6.56601 8.68808C6.19796 9.72063 6 10.8359 6 12C6 17.5228 10.4772 22 12 22Z"
          fill="#4a7c9b" />
      </svg>
      <span class="brand-text">FlowGuard</span>
    </div>

    <!-- Login Title -->
    <h2>Farmer Login</h2>

    <!-- Login Form -->
    <form method="POST" action="farmer_login.php">
      <div class="form-group">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" required placeholder="Enter username">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required placeholder="Enter password">
      </div>
      <button type="submit" class="btn-login">Login</button>
      <p class="error-msg"><?= htmlspecialchars($error) ?></p>
    </form>

    <!-- Register Link -->
    <p style="margin-top:1rem;">
      👉 Don’t have an account? <a href="farmer_register.php">Create one</a>
    </p>
  </div>

  <footer class="footer">
    <span>&copy; 2025 FlowGuard Solutions</span>
  </footer>
</body>

</html>