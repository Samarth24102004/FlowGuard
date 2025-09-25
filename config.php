<?php
// 🔹 MySQL Database Credentials
$host = "localhost";
$user = "root";
$pass = "";
$db   = "flowguard";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

// 🔹 MQTT Broker Credentials (HiveMQ Cloud)
$MQTT_SERVER   = "f5bc2a85c9c747488d7ab174eaa1faaf.s1.eu.hivemq.cloud"; // your HiveMQ cluster hostname
$MQTT_PORT     = 8883;                               // TLS port
$MQTT_USERNAME = "hivemq.webclient.1758715810298";   // your HiveMQ username
$MQTT_PASSWORD = "Y*9.%m2vj!rKJyLB1X0q";             // your HiveMQ password

// 🔹 Path to CA certificate (download from HiveMQ Cloud setup page or AWS)
// Example: place AmazonRootCA1.pem in same folder
$MQTT_CAFILE   = __DIR__ . "/AmazonRootCA1.pem";
?>
