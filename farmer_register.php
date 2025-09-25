    <?php
    session_start();
    include "../config.php";

    $error = "";
    $success = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $confirm = trim($_POST['confirm']);

        if ($password !== $confirm) {
            $error = "Passwords do not match!";
        } else {
            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Check if username exists
            $stmt = $conn->prepare("SELECT id FROM farmers WHERE username=? LIMIT 1");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows > 0) {
                $error = "Username already taken!";
            } else {
                $stmt = $conn->prepare("INSERT INTO farmers (username, password) VALUES (?, ?)");
                $stmt->bind_param("ss", $username, $hashed);

                if ($stmt->execute()) {
                    $success = "Account created successfully! <a href='farmer_login.php'>Login here</a>";
                } else {
                    $error = "Error creating account!";
                }
            }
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
        <h2>Create Farmer Account</h2>
        <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" required placeholder="Choose a username">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required placeholder="Enter password">
        </div>
        <div class="form-group">
            <label for="confirm">Confirm Password</label>
            <input id="confirm" name="confirm" type="password" required placeholder="Re-enter password">
        </div>
        <button type="submit" class="btn-login">Register</button>
        <p class="error-msg"><?= htmlspecialchars($error) ?></p>
        <p style="color:lightgreen;"><?= $success ?></p>
        </form>
    </div>
    </body>

    </html>