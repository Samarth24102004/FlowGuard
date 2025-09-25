# ESp32_1

import paho.mqtt.client as mqtt
import ssl


# Try to use certifi if available
try:
    import certifi
    CA_CERTS = certifi.where()
    print("🔒 Using certifi CA bundle")
except ImportError:
    CA_CERTS = None
    print("🔒 Using system CA bundle")

# ====== HiveMQ Cloud Credentials ======
MQTT_BROKER   = "f5bc2a85c9c747488d7ab174eaa1faaf.s1.eu.hivemq.cloud"
MQTT_PORT     = 8883
MQTT_USERNAME = "hivemq.webclient.1758715810298"
MQTT_PASSWORD = "Y*9.%m2vj!rKJyLB1X0q"

# ====== MQTT Callbacks ======
def on_connect(client, userdata, flags, rc, properties=None):
    if rc == 0:
        print("✅ Connected to HiveMQ Cloud")
        client.subscribe("esp32_1/#")  # listen to all ESP32 topics
    else:
        print("❌ Connection failed, return code:", rc)

def on_message(client, userdata, msg):
    print(f"📩 {msg.topic}: {msg.payload.decode()}")

# ====== MQTT Client Setup ======
client = mqtt.Client(mqtt.CallbackAPIVersion.VERSION2)
client.username_pw_set(MQTT_USERNAME, MQTT_PASSWORD)
client.on_connect = on_connect
client.on_message = on_message

# Enable TLS
if CA_CERTS:
    client.tls_set(ca_certs=CA_CERTS, tls_version=ssl.PROTOCOL_TLS_CLIENT)
else:
    client.tls_set(tls_version=ssl.PROTOCOL_TLS_CLIENT)

client.tls_insecure_set(False)  # keep certificate verification ON

# ====== Start Connection ======
print("🚀 Connecting to HiveMQ Cloud...")
client.connect(MQTT_BROKER, MQTT_PORT, keepalive=60)
client.loop_forever()
