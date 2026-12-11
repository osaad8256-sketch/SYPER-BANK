from flask import Flask, request, jsonify
from flask_cors import CORS
import numpy as np
import pickle
import os

app = Flask(__name__)
CORS(app)

# ===== نموذج Isolation Forest =====
MODEL_PATH = 'models/isolation_forest.pkl'

def load_model():
    if os.path.exists(MODEL_PATH):
        with open(MODEL_PATH, 'rb') as f:
            return pickle.load(f)
    return None

model = load_model()

@app.route('/analyze', methods=['POST'])
def analyze():
    try:
        data = request.json
        features = data.get('features', [])

        if not features or len(features) < 2:
            return jsonify({'error': 'Invalid features'}), 400

        # تحويل إلى numpy array
        X = np.array(features).reshape(1, -1)

        # إذا كان النموذج موجود، استخدمه
        if model:
            prediction = model.predict(X)
            anomaly = int(prediction[0])  # 1 = طبيعي, -1 = شاذ
        else:
            # نموذج بسيط للاختبار (بدون ML)
            anomaly = 1 if features[0] > 20 and features[0] < 80 else -1

        return jsonify({
            'anomaly': anomaly,
            'score': 0.85 if anomaly == 1 else 0.30,
            'message': 'Normal' if anomaly == 1 else 'Anomaly detected'
        })

    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/train', methods=['POST'])
def train():
    try:
        data = request.json
        samples = data.get('samples', [])

        if not samples or len(samples) < 10:
            return jsonify({'error': 'Not enough samples'}), 400

        from sklearn.ensemble import IsolationForest
        X = np.array(samples)
        model = IsolationForest(contamination=0.1, random_state=42)
        model.fit(X)

        # حفظ النموذج
        os.makedirs('models', exist_ok=True)
        with open(MODEL_PATH, 'wb') as f:
            pickle.dump(model, f)

        return jsonify({'status': 'success', 'message': 'Model trained successfully'})

    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/health', methods=['GET'])
def health():
    return jsonify({'status': 'ok', 'model_loaded': model is not None})

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)
