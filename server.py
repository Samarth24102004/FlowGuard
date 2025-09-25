from flask import Flask, request, jsonify
import pandas as pd
import joblib
from datetime import datetime

# Load model + scaler
model = joblib.load("server\leak_model.pkl")
scaler = joblib.load("server\scaler.pkl")

app = Flask(__name__)

# ✅ Initial groundwater settings
GROUNDWATER_CAPACITY = 10000  # liters (example starting capacity)
current_groundwater = GROUNDWATER_CAPACITY


def update_groundwater(usage):
    """
    Subtract usage from available groundwater level.
    Prevents groundwater from going below 0.
    """
    global current_groundwater
    current_groundwater = max(current_groundwater - usage, 0)
    return current_groundwater


@app.route("/predict", methods=["POST"])
def predict():
    data = request.get_json()

    # Extract request data
    ts = pd.to_datetime(data["timestamp"])
    usage = float(data["usage_liters"])

    # Create features for ML model
    df = pd.DataFrame([{
        "timestamp": ts,
        "usage_liters": usage,
        "hour": ts.hour,
        "dayofweek": ts.dayofweek,
        "rolling_mean": usage,   # placeholder, can be improved with history
        "daily_cum": usage       # placeholder, can be improved with history
    }])
    
    # Scale features
    X_scaled = scaler.transform(
        df[['usage_liters', 'hour', 'dayofweek', 'rolling_mean', 'daily_cum']]
    )

    # ML anomaly detection
    anomaly_ml = model.predict(X_scaled)[0]
    anomaly_ml = 1 if anomaly_ml == -1 else 0

    # Rule-based anomaly detection
    threshold = 200  # liters threshold per event
    anomaly_rule = 1 if usage > threshold else 0

    # Leak detection (combined logic)
    leak_flag = 1 if (anomaly_ml == 1 and anomaly_rule == 1) else 0

    # ✅ Update groundwater level
    groundwater_level = update_groundwater(usage)

    return jsonify({
        "timestamp": str(ts),
        "usage_liters": usage,
        "anomaly_ml": anomaly_ml,
        "anomaly_rule": anomaly_rule,
        "leak_flag": leak_flag,
        "groundwater_level": groundwater_level
    })


if __name__ == "__main__":
    app.run(debug=True)
