#!/usr/bin/env python3
"""
Brain Tumor Classification Script
For Laravel Integration
"""

import sys
import json
import os
import warnings

# Suppress TensorFlow warnings
os.environ['TF_CPP_MIN_LOG_LEVEL'] = '3'
os.environ['TF_ENABLE_ONEDNN_OPTS'] = '0'
warnings.filterwarnings('ignore')

import numpy as np
from PIL import Image

try:
    from tensorflow import keras
except ImportError:
    print(json.dumps({
        'success': False,
        'error': 'TensorFlow is not installed. Please install: pip install tensorflow'
    }))
    sys.exit(1)

def predict_tumor(image_path, model_path):
    """
    Predict brain tumor type from MRI image
    
    Args:
        image_path: Path to the MRI image
        model_path: Path to the trained model
    
    Returns:
        JSON string with prediction results
    """
    try:
        # التحقق من وجود الملفات
        if not os.path.exists(image_path):
            raise FileNotFoundError(f'Image file not found: {image_path}')
        
        if not os.path.exists(model_path):
            raise FileNotFoundError(f'Model file not found: {model_path}')
        
        # تحميل الموديل
        model = keras.models.load_model(model_path, compile=False)
        
        # أسماء الكلاسات
        class_names = ['glioma', 'meningioma', 'notumor', 'pituitary']
        
        # تحميل ومعالجة الصورة
        img = Image.open(image_path).convert('RGB')
        original_size = img.size
        
        # تغيير الحجم إلى 150x150
        img = img.resize((150, 150))
        img_array = np.array(img, dtype=np.float32) / 255.0
        img_array = np.expand_dims(img_array, axis=0)
        
        # التنبؤ
        predictions = model.predict(img_array, verbose=0)
        predicted_class_idx = int(np.argmax(predictions[0]))
        predicted_class = class_names[predicted_class_idx]
        confidence = float(predictions[0][predicted_class_idx])
        
        # إعداد النتيجة التفصيلية
        result = {
            'success': True,
            'predicted_class': predicted_class,
            'confidence': round(confidence * 100, 2),
            'probabilities': {
                class_names[i]: round(float(predictions[0][i]) * 100, 2)
                for i in range(len(class_names))
            },
            'image_info': {
                'original_size': f"{original_size[0]}x{original_size[1]}",
                'processed_size': "150x150"
            },
            'model_info': {
                'accuracy': 93.44,
                'total_parameters': 495972
            }
        }
        
        return json.dumps(result, ensure_ascii=False)
        
    except Exception as e:
        error_result = {
            'success': False,
            'error': str(e),
            'error_type': type(e).__name__
        }
        return json.dumps(error_result, ensure_ascii=False)

if __name__ == '__main__':
    if len(sys.argv) != 3:
        error = {
            'success': False,
            'error': 'Usage: python predict.py <image_path> <model_path>'
        }
        print(json.dumps(error))
        sys.exit(1)
    
    image_path = sys.argv[1]
    model_path = sys.argv[2]
    
    result = predict_tumor(image_path, model_path)
    print(result)