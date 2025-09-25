<?php
require("phpMQTT.php");   // 👈 Make sure phpMQTT.php is in the same folder

$server   = "broker.hivemq.com";   // HiveMQ public broker OR your HiveMQ Cloud hostname
$port     = 1883;                  // 8883 for TLS (HiveMQ Cloud), 1883 for public broker
$username = "";                    // set if using HiveMQ Cloud
$password = "";                    // set if using HiveMQ Cloud
$client_id = "phpSubscriber_" . rand(); // unique client ID

$mqtt = new Bluerhinos\phpMQTT($server, $port, $client_id);

// Try connecting to MQTT broker
if (!$mqtt->connect(true, NULL, $username, $password)) {
    exit("❌ Failed to connect to MQTT broker.\n");
}

// Subscribe to your topic (ESP32 must publish here)
$topics['flowguard/#'] = array("qos" => 0, "function" => "procMsg");
$mqtt->subscribe($topics, 0);

// Keep listening for messages
while ($mqtt->proc()) {}

$mqtt->close();

/**
 * Callback when a message arrives
 */
function procMsg($topic, $msg) {
    echo "📩 Topic: $topic | Message: $msg\n";

    // Connect to MySQL
    $conn = new mysqli("localhost", "root", "", "flowguard");
    if ($conn->connect_error) {
        die("DB Connection failed: " . $conn->connect_error);
    }

    // Decode message (expecting JSON from ESP32)
    $data = json_decode($msg, true);
    if (!$data) return;  // skip invalid JSON

    // Example topic: flowguard/esp32/1
    $parts = explode("/", $topic); 
    $device_id = isset($parts[2]) ? "ESP32_" . $parts[2] : "ESP32_UNKNOWN";

    // Extract fields from ESP32 payload
    $used = isset($data['used']) ? (float)$data['used'] : 0;
    $remaining = isset($data['remaining']) ? (float)$data['remaining'] : 0;

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO groundwater (device_id, used, remaining, timestamp) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sdd", $device_id, $used, $remaining);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}
?>
