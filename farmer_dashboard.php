<?php
session_start();
if (!isset($_SESSION['farmer_id'])) {
    header("Location: farmer_login.php");
    exit();
}

$servername = "localhost";
$username = "root";   // your MySQL username
$password = "";       // your MySQL password
$dbname = "flowguard";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$farmer_id = $_SESSION['farmer_id'];

// Fetch farmer details
$farmerQuery = "SELECT name, location FROM farmers WHERE id = $farmer_id";
$farmerResult = $conn->query($farmerQuery);
$farmer = $farmerResult->fetch_assoc();

// Fetch motor details (for simplicity we show the first motor of this farmer)
$motorQuery = "SELECT * FROM motors WHERE farmer_id = $farmer_id LIMIT 1";
$motorResult = $conn->query($motorQuery);
$motor = $motorResult->fetch_assoc();

// Default motor stats if none found
if (!$motor) {
    $motor = [
        "id" => 0,
        "motor_name" => "No Motor Assigned",
        "status" => "OFF",
        "runtime_seconds" => 0,
        "water_used" => 0,
    ];
}

include "config.php";

$farmerQuery = "SELECT name, location, esp32_id FROM farmers WHERE id = $farmer_id";
$farmerResult = $conn->query($farmerQuery);
$farmer = $farmerResult->fetch_assoc();
$esp32_id = $farmer['esp32_id'];


// Soil Moisture
$soilRes = $conn->query("SELECT message FROM sensor_data WHERE topic='esp32_1/soil' ORDER BY timestamp DESC LIMIT 1");
$soil = $soilRes && $soilRes->num_rows > 0 ? $soilRes->fetch_assoc()['message'] : 'No data';

// DHT22 (Temp + Humidity)
$dhtRes = $conn->query("SELECT message FROM sensor_data WHERE topic='esp32_1/dht22' ORDER BY timestamp DESC LIMIT 1");
$dht = $dhtRes && $dhtRes->num_rows > 0 ? $dhtRes->fetch_assoc()['message'] : 'No data';

// Relay Status
$relayRes = $conn->query("SELECT message FROM sensor_data WHERE topic='esp32_1/relay/status' ORDER BY timestamp DESC LIMIT 1");
$relay = $relayRes && $relayRes->num_rows > 0 ? $relayRes->fetch_assoc()['message'] : 'No data';

// Flow Data
$flowRes = $conn->query("SELECT message FROM sensor_data WHERE topic='esp32_1/flow' ORDER BY timestamp DESC LIMIT 1");
$flow = $flowRes && $flowRes->num_rows > 0 ? $flowRes->fetch_assoc()['message'] : 'No data';




$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Motor Dashboard - FlowGuard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --primary-green: #2a6f47;
            --primary-blue: #4a7c9b;
            --text-dark: #333333;
            --text-light: #6c757d;
            --border-color: #dee2e6;
            --status-on: #28a745;
            --status-off: #dc3545;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: var(--bg-color);
            color: var(--text-dark);
        }

        .header {
            background-color: var(--card-bg);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-svg {
            width: 32px;
            height: 32px;
        }

        .brand-text {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-green);
        }

        .btn-logout {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.95rem;
        }

        main {
            padding: 2rem;
            max-width: 1200px;
            margin: auto;
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .card h2 {
            margin: 0 0 1.5rem 0;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-green);
        }

        /* Motor Control Card */
        .motor-control-card {
            text-align: center;
        }

        .motor-control-card .status-text {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            transition: color 0.3s;
        }

        .motor-control-card .status-text.on {
            color: var(--status-on);
        }

        .motor-control-card .status-text.off {
            color: var(--status-off);
        }

        /* Large Toggle Switch */
        .toggle-switch-large {
            position: relative;
            display: inline-block;
            width: 120px;
            height: 60px;
        }

        .toggle-switch-large input {
            display: none;
        }

        .slider-large {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--status-off);
            transition: .4s;
            border-radius: 60px;
        }

        .slider-large:before {
            position: absolute;
            content: "";
            height: 50px;
            width: 50px;
            left: 5px;
            bottom: 5px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider-large {
            background-color: var(--status-on);
        }

        input:checked+.slider-large:before {
            transform: translateX(60px);
        }

        /* Live Stats Card */
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 600;
            color: var(--primary-blue);
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        /* Weekly Chart */
        .chart-container {
            display: flex;
            justify-content: space-around;
            align-items: flex-end;
            height: 150px;
            border-left: 2px solid var(--border-color);
            border-bottom: 2px solid var(--border-color);
            padding-top: 1rem;
        }

        .chart-bar {
            width: 12%;
            background-color: var(--primary-blue);
            text-align: center;
            position: relative;
            border-radius: 4px 4px 0 0;
        }

        .bar-label {
            position: absolute;
            bottom: -25px;
            width: 100%;
            font-size: 0.8rem;
            color: var(--text-light);
        }

        .bar-value {
            font-size: 0.8rem;
            color: white;
            font-weight: 600;
            padding: 0.2rem 0;
        }

        /* Water Quality Table */
        .quality-table {
            width: 100%;
            border-collapse: collapse;
        }

        .quality-table td {
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .quality-table td:first-child {
            font-weight: 500;
        }

        .quality-table td:last-child {
            text-align: right;
            font-weight: 600;
        }

        tyle>body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            /* Full screen height */
            margin: 0;
            background: #f4f4f4;
        }

        .btn-link {
            text-decoration: none;
            background-color: #2a6f47;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn-link:hover {
            background-color: #0cc83bff;
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="logo">
            <svg class="logo-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2Z"
                    fill="#2a6f47" fill-opacity="0.1" />
                <path
                    d="M12 5.5C14.37 5.5 16.59 7.11 17.5 9.25C17.81 9.94 17.5 10.75 16.88 11.12C16.25 11.5 15.42 11.25 15 10.62C14.33 9.17 12.81 8 11 8C8.79 8 7 9.79 7 12C7 14.21 8.79 16 11 16H12V14.5L15 16.5L12 18.5V17H11C7.69 17 5 14.31 5 11C5 7.69 7.69 5 11 5L12 5.5Z"
                    fill="#2a6f47" />
                <path
                    d="M12 22C17.5228 22 22 17.5228 22 12C22 10.8359 21.802 9.72063 21.434 8.68808C19.9571 11.0543 17.1523 12.5 14 12.5C10.8477 12.5 8.04289 11.0543 6.56601 8.68808C6.19796 9.72063 6 10.8359 6 12C6 17.5228 10.4772 22 12 22Z"
                    fill="#4a7c9b" />
            </svg>
            <span class="brand-text">FlowGuard</span>
        </div>
        <button class="btn-logout" onclick="window.location.href='index.php'">Logout</button>
    </header>

    <main>
        <div class="grid-container">
            <div class="card motor-control-card">
                <h2>Motor Control (<?= htmlspecialchars($motor['motor_name']); ?> -
                    <?= htmlspecialchars($motor['username']); ?>)
                </h2>


                <a href="add_motor.php"
                    style="color: white; background-color: green; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                    ➕ Add New Motor
                </a>

                <p id="motorStatusText" class="status-text <?= strtolower($motor['status']); ?>">
                    MOTOR IS <?= strtoupper($motor['status']); ?>
                </p>

                <label class="toggle-switch-large">
                    <input type="checkbox" id="motorToggle" <?= $motor['status'] === 'ON' ? 'checked' : '' ?>>
                    <span class="slider-large"></span>
                </label>
            </div>


            <div class="card">
                <h2>Live Statistics</h2>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div id="runtimeValue" class="stat-value">
                            <?= floor($motor['runtime_seconds'] / 3600) . 'h ' . floor(($motor['runtime_seconds'] % 3600) / 60) . 'm ' . ($motor['runtime_seconds'] % 60) . 's'; ?>
                        </div>
                        <div class="stat-label">Today's Runtime</div>
                    </div>
                    <div class="stat-item">
                        <div id="waterUsageValue" class="stat-value"><?= number_format($motor['water_used']); ?> L</div>
                        <div class="stat-label">Today's Water Usage</div>
                    </div>
                    <div class="stat-item">
                        <div id="flowRateValue" class="stat-value">
                            <?= $motor['status'] === 'ON' ? "0.5 L/s" : "0 L/s"; ?>
                        </div>
                        <div class="stat-label">Current Flow Rate</div>
                    </div>
                    <div class="stat-item">
                        <div id="motorLocation" class="stat-value" style="font-size: 1.5rem;">
                            <?= htmlspecialchars($farmer['location']); ?>
                        </div>
                        <div class="stat-label">Location</div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <center><a href="sens1.php" class="btn-link">Stats</a>
        <a href="esp2.html" style="display:block; width:100px; height:100px;"></a>
    </center>
    <script>
        const motorToggle = document.getElementById('motorToggle    ');
        const motorIdInput = document.getElementById('motorIdInput');


        motorToggle.addEventListener('change', () => {
            const motorId = motorIdInput.value || <?= $motor['id']; ?>; // use entered ID, fallback to default motor
            fetch('motor.php', {   // 👈 use motor.php (your update handler)
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `motor_id=${motorId}&status=${motorToggle.checked ? 'ON' : 'OFF'}`
            })
                .then(res => res.text())
                .then(data => {
                    console.log(data);
                    location.reload();
                });
        });

    </script>
</body>

</html>