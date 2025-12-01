# WePlant ML Detection API

FastAPI backend untuk deteksi bercak pada daun kelapa sawit menggunakan model YOLO.

## 📋 Requirements

- Python 3.8 atau lebih tinggi
- PyTorch (akan diinstall otomatis via requirements.txt)

## 🚀 Setup

### 1. Install Dependencies

```bash
cd Dataset
pip install -r requirements.txt
```

### 2. Pastikan Model Tersedia

Pastikan file `best.pt` ada di folder `Dataset/`. Model ini adalah YOLO model yang sudah di-train untuk deteksi bercak pada daun kelapa sawit.

### 3. Jalankan Server

```bash
python api.py
```

Atau menggunakan uvicorn langsung:

```bash
uvicorn api:app --reload --host 127.0.0.1 --port 8000
```

Server akan berjalan di: `http://127.0.0.1:8000`

## 📡 API Endpoints

### GET `/`
Health check endpoint

**Response:**
```json
{
  "status": "ok",
  "message": "WePlant ML Detection API is running",
  "model_loaded": true
}
```

### GET `/health`
Detailed health check

**Response:**
```json
{
  "status": "healthy",
  "model_loaded": true,
  "model_path": "Dataset/best.pt"
}
```

### POST `/detect`
Deteksi objek dalam gambar

**Request:**
- `file`: Image file (multipart/form-data)
- `latitude`: Optional float (koordinat latitude)
- `longitude`: Optional float (koordinat longitude)
- `confidence_threshold`: Optional float (default: 0.5)

**Response:**
```json
{
  "success": true,
  "detections": [
    {
      "class_id": 0,
      "class_name": "brown",
      "confidence": 0.85,
      "bbox": [100, 150, 200, 250]
    }
  ],
  "summary": {
    "count": 1,
    "type": "brown",
    "classes": ["brown"],
    "average_confidence": 0.85,
    "latitude": -6.2088,
    "longitude": 106.8456
  }
}
```

### POST `/detect-batch`
Deteksi objek dalam multiple gambar (batch processing)

**Request:**
- `files`: List of image files (multipart/form-data)

**Response:**
```json
{
  "success": true,
  "results": [...],
  "total_images": 2
}
```

## 🧪 Testing

### Test dengan cURL

```bash
# Health check
curl http://127.0.0.1:8000/health

# Detect image
curl -X POST "http://127.0.0.1:8000/detect" \
  -F "file=@test_image.jpg" \
  -F "latitude=-6.2088" \
  -F "longitude=106.8456"
```

### Test dengan Python

```python
import requests

# Upload image untuk detection
with open("test_image.jpg", "rb") as f:
    response = requests.post(
        "http://127.0.0.1:8000/detect",
        files={"file": f},
        data={
            "latitude": -6.2088,
            "longitude": 106.8456,
            "confidence_threshold": 0.5
        }
    )

print(response.json())
```

## 📊 Model Information

- **Model Type**: YOLO (YOLOv8 atau YOLOv5)
- **Model File**: `best.pt`
- **Model Size**: ~22.5 MB
- **Input Size**: 640x640 (default YOLO)
- **Output**: Bounding boxes, class predictions, confidence scores

## ⚙️ Configuration

Server default configuration:
- **Host**: 127.0.0.1
- **Port**: 8000
- **Reload**: True (auto-reload saat development)

Untuk mengubah konfigurasi, edit bagian `if __name__ == "__main__"` di `api.py`.

## 🔧 Troubleshooting

### Model tidak terload

Pastikan:
1. File `best.pt` ada di folder `Dataset/`
2. Model file tidak corrupt
3. Semua dependencies sudah terinstall

### Import Error

Pastikan semua dependencies sudah terinstall:
```bash
pip install -r requirements.txt
```

### CUDA Error (jika menggunakan GPU)

Jika menggunakan GPU dan terjadi error, bisa disable GPU:
- Edit `api.py` dan tambahkan: `model = YOLO(str(MODEL_PATH), device='cpu')`

## 📝 Notes

- Untuk production, ubah `allow_origins` di CORS middleware ke domain specific
- Consider menggunakan reverse proxy (nginx) untuk production
- Untuk production, disable auto-reload

## 🔗 Integration dengan Laravel

Laravel dapat berkomunikasi dengan API ini menggunakan HTTP client. Lihat dokumentasi integrasi Laravel untuk detail lebih lanjut.


