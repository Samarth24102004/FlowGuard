<?php
session_start();
include "config.php";

// 🔒 Require login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch groundwater level (latest record)
$groundwaterValue = 0; // default
$result = $conn->query("SELECT level_per_day FROM groundwater ORDER BY timestamp DESC LIMIT 1");
if ($result && $row = $result->fetch_assoc()) {
    $groundwaterValue = $row['level_per_day']; // use correct column
}

// Fetch motor data
$motors = [];
$result = $conn->query("SELECT id, status, runtime_seconds, water_used FROM motors");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $motors[] = $row;
    }
}

// Fetch groundwater table for history
$sql = "SELECT id, timestamp, level_per_day, volume FROM groundwater ORDER BY timestamp DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krishi Sevak Dashboard - FlowGuard</title>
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
            --alert-bg: #fff3cd;
            --alert-border: #ffeeba;
            --alert-text: #856404;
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

        .brand-text {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-green);
        }

        .user-info {
            font-weight: 500;
            color: var(--text-light);
        }

        main {
            padding: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            grid-column: span 1;
        }

        .card.full-width {
            grid-column: 1 / -1;
        }

        .card h2 {
            margin: 0 0 1rem 0;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-green);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .gauge-container {
            text-align: center;
        }

        .gauge-value {
            font-size: 3rem;
            font-weight: 600;
            color: var(--primary-blue);
        }

        .gauge-label {
            font-size: 1rem;
            color: var(--text-light);
            margin-top: 0.5rem;
        }

        .live-value {
            font-size: 2.5rem;
            font-weight: 600;
            color: var(--primary-green);
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        th,
        td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            font-weight: 600;
            color: var(--text-light);
        }

        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 0.5rem;
        }

        .status-on {
            background-color: var(--status-on);
        }

        .status-off {
            background-color: var(--status-off);
        }

        .alerts-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .alert {
            background-color: var(--alert-bg);
            border: 1px solid var(--alert-border);
            color: var(--alert-text);
            padding: 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .alert strong {
            color: var(--status-off);
        }

        .btn-logout {
            padding: 0.5rem 1rem;
            background-color: var(--primary-green);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .btn-logout:hover {
            background-color: #1e5034;
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="logo">
            <span class="brand-text">FlowGuard</span>
        </div>
        <div class="user-info">
            Welcome! <?= htmlspecialchars($_SESSION['username']) ?>
        </div>
        <div>
            <a href="logout.php" class="btn-logout">Logout</a>

    </header>

    <main>
        <div class="card">
            <h2>Groundwater Level</h2>
            <div class="gauge-container">
                <div id="groundwaterValue" class="gauge-value"><?= $groundwaterValue ?>%</div>
                <div class="gauge-label">Latest Estimate</div>
            </div>
        </div>

        <div class="card">
            <h2>Today's Total Water Usage</h2>
            <div id="totalWaterUsage" class="live-value">0 L</div>
            <p style="text-align: center; color: var(--text-light); margin-top: 0.5rem;">Live updates from all active
                motors</p>
        </div>

        <div class="card">
            <h2>Alerts</h2>
            <div id="alertsContainer" class="alerts-container">
                <p id="noAlertsMsg" style="color: var(--text-light);">No active alerts.</p>
            </div>
        </div>

        <div class="card full-width">
            <h2>Motor Monitoring</h2>
            <table id="motorMonitoringTable">
                <thead>
                    <tr>
                        <th>Motor ID</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Runtime Today</th>
                        <th>Water Used Today</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Motor data will be dynamically inserted -->
                </tbody>
            </table>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const motors = <?= json_encode($motors) ?>;

            const tableBody = document.querySelector('#motorMonitoringTable tbody');
            const totalWaterUsageEl = document.getElementById('totalWaterUsage');
            const alertsContainer = document.getElementById('alertsContainer');
            const noAlertsMsg = document.getElementById('noAlertsMsg');

            const OVERRUN_THRESHOLD_SECONDS = 8 * 60 * 60; // 8 hours

            function formatRuntime(seconds) {
                const h = Math.floor(seconds / 3600).toString().padStart(2, '0');
                const m = Math.floor((seconds % 3600) / 60).toString().padStart(2, '0');
                const s = (seconds % 60).toString().padStart(2, '0');
                return `${h}h ${m}m ${s}s`;
            }

            function renderTable() {
                tableBody.innerHTML = '';
                let totalWater = 0;

                motors.forEach(motor => {
                    const row = document.createElement('tr');
                    const statusClass = motor.status === 'ON' ? 'status-on' : 'status-off';
                    row.innerHTML = `
                    <td><strong>${motor.id}</strong></td>
                    <td>${motor.location}</td>
                    <td><span class="status-indicator ${statusClass}"></span>${motor.status}</td>
                    <td>${formatRuntime(motor.runtime_seconds)}</td>
                    <td>${Number(motor.water_used).toLocaleString()} L</td>
                `;
                    tableBody.appendChild(row);
                    totalWater += Number(motor.water_used);
                });

                totalWaterUsageEl.textContent = `${totalWater.toLocaleString()} L`;
            }

            function checkAlerts() {
                let hasAlerts = false;
                alertsContainer.innerHTML = '';

                motors.forEach(motor => {
                    if (motor.runtime_seconds > OVERRUN_THRESHOLD_SECONDS) {
                        hasAlerts = true;
                        const alertEl = document.createElement('div');
                        alertEl.className = 'alert';
                        alertEl.innerHTML = `
                        <strong>Motor Over-run Alert:</strong> 
                        Motor <strong>${motor.id}</strong> at ${motor.location} has been running for ${formatRuntime(motor.runtime_seconds)}.
                    `;
                        alertsContainer.appendChild(alertEl);
                    }
                });

                if (!hasAlerts) {
                    alertsContainer.appendChild(noAlertsMsg);
                }
            }

            renderTable();
            checkAlerts();
        });
    </script>

</body>

</html>