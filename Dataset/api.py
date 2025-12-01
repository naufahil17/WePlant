"""
FastAPI Backend untuk YOLO Model Detection
Serve model YOLO untuk deteksi bercak pada daun kelapa sawit
"""

from fastapi import FastAPI, File, UploadFile, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse, StreamingResponse, Response
from ultralytics import YOLO
import cv2
import numpy as np
from pathlib import Path
import uvicorn
from typing import List, Optional
import logging
import io
import base64
import traceback

# Setup logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# Initialize FastAPI app
app = FastAPI(
    title="WePlant ML Detection API",
    description="API untuk deteksi bercak pada daun kelapa sawit menggunakan YOLO",
    version="1.0.0"
)

# CORS middleware untuk allow request dari Laravel
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # Untuk development, bisa diubah ke domain specific di production
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Load YOLO models
BEST_MODEL_PATH = Path(__file__).parent / "best.pt"
LAST_MODEL_PATH = Path(__file__).parent / "last.pt"
model = None
current_model_type = None

def load_model(model_type='best'):
    """
    Load YOLO model (best or last)
    
    Args:
        model_type: 'best' or 'last'
    """
    global model, current_model_type
    
    if model_type == 'last':
        model_path = LAST_MODEL_PATH
    else:
        model_path = BEST_MODEL_PATH
    
    if not model_path.exists():
        logger.error(f"Model file not found: {model_path}")
        return False
    
    try:
        logger.info(f"Loading YOLO model ({model_type}) from {model_path}")
        logger.info(f"Model file size: {model_path.stat().st_size / (1024*1024):.2f} MB")
        logger.info(f"Full path: {model_path.absolute()}")
        
        # Fix for PyTorch 2.6+ weights_only compatibility
        try:
            import torch
            import torch.serialization
            
            # Check PyTorch version
            torch_version = torch.__version__
            logger.info(f"PyTorch version: {torch_version}")
            
            # For PyTorch 2.6+, add safe globals for ultralytics classes
            if torch_version >= "2.6":
                try:
                    from ultralytics.nn.tasks import DetectionModel
                    torch.serialization.add_safe_globals([DetectionModel])
                    logger.info("Added ultralytics classes to PyTorch safe globals for PyTorch 2.6+")
                except Exception as safe_error:
                    logger.warning(f"Could not add safe globals: {safe_error}")
        except Exception as torch_check_error:
            logger.warning(f"Could not check PyTorch version: {torch_check_error}")
        
        # Try to load model
        model = YOLO(str(model_path))
        current_model_type = model_type
        
        # Verify model is loaded
        if model is None:
            logger.error(f"Model object is None after loading")
            return False
            
        logger.info(f"Model ({model_type}) loaded successfully!")
        logger.info(f"Model info: {type(model)}")
        return True
    except ImportError as e:
        logger.error(f"Import error - Missing dependency: {e}")
        logger.error("Please install: pip install ultralytics")
        model = None
        current_model_type = None
        return False
    except Exception as e:
        logger.error(f"Failed to load model ({model_type}): {e}")
        logger.error(f"Exception type: {type(e).__name__}")
        import traceback
        logger.error(traceback.format_exc())
        model = None
        current_model_type = None
        return False

# Load default model (best.pt)
try:
    if BEST_MODEL_PATH.exists():
        logger.info(f"Found best.pt at {BEST_MODEL_PATH}")
        success = load_model('best')
        if not success:
            logger.warning("Failed to load best.pt, trying last.pt...")
            if LAST_MODEL_PATH.exists():
                load_model('last')
    elif LAST_MODEL_PATH.exists():
        logger.warning("best.pt not found, loading last.pt instead")
        load_model('last')
    else:
        logger.error("No model files found (best.pt or last.pt)")
        logger.error(f"Looking for models in: {Path(__file__).parent}")
except Exception as e:
    logger.error(f"Error during initial model loading: {e}")
    logger.error(f"Exception type: {type(e).__name__}")
    import traceback
    logger.error(traceback.format_exc())


@app.get("/")
async def root():
    """Health check endpoint"""
    return {
        "status": "ok",
        "message": "WePlant ML Detection API is running",
        "model_loaded": model is not None
    }


@app.get("/health")
async def health_check():
    """Detailed health check"""
    return {
        "status": "healthy" if model is not None else "unhealthy",
        "model_loaded": model is not None,
        "model_type": current_model_type,
        "best_model_exists": BEST_MODEL_PATH.exists(),
        "last_model_exists": LAST_MODEL_PATH.exists()
    }


@app.post("/detect")
async def detect_image(
    file: UploadFile = File(...),
    latitude: Optional[float] = None,
    longitude: Optional[float] = None,
    confidence_threshold: float = 0.5  # Default 50% (minimum)
):
    """
    Detect objects in uploaded image
    
    Args:
        file: Image file (jpg, png, jpeg)
        latitude: Optional latitude coordinate
        longitude: Optional longitude coordinate
        confidence_threshold: Detection threshold (default: 0.5 = 50%, minimum 50%)
    
    Returns:
        Detection results with bounding boxes, classes, and confidence scores
    """
    if model is None:
        raise HTTPException(status_code=503, detail="Model is not loaded. Please check server logs.")
    
    try:
        # Read image bytes first
        image_bytes = await file.read()
        
        if not image_bytes or len(image_bytes) == 0:
            raise HTTPException(status_code=400, detail="File is empty")
        
        logger.info(f"Received file: {file.filename}, size: {len(image_bytes)} bytes, content_type: {file.content_type}")
        
        # Validate file type (check content-type or file extension)
        is_valid_image = False
        if file.content_type and file.content_type.startswith('image/'):
            is_valid_image = True
        elif file.filename:
            ext = file.filename.lower().split('.')[-1]
            if ext in ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']:
                is_valid_image = True
        
        if not is_valid_image:
            logger.warning(f"Invalid file type: {file.content_type or 'unknown'}, filename: {file.filename}")
            raise HTTPException(status_code=400, detail=f"File must be an image (jpg, jpeg, png). Received: {file.content_type or file.filename}")
        
        # Convert bytes to numpy array
        nparr = np.frombuffer(image_bytes, np.uint8)
        img = cv2.imdecode(nparr, cv2.IMREAD_COLOR)
        
        if img is None:
            logger.error(f"Failed to decode image: {file.filename}")
            raise HTTPException(status_code=400, detail="Failed to decode image. Please ensure the file is a valid image format.")
        
        # Convert BGR to RGB (YOLO expects RGB)
        img_rgb = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)
        
        # Run detection with lower threshold for better detection
        logger.info(f"Running detection on image: {file.filename}")
        logger.info(f"Image size: {img_rgb.shape[1]}x{img_rgb.shape[0]}")
        logger.info(f"Confidence threshold: {confidence_threshold}")
        
        # Use confidence threshold (minimum 50%)
        detection_conf = max(confidence_threshold, 0.5) if confidence_threshold > 0 else 0.5  # Minimum 50%
        logger.info(f"Using detection confidence: {detection_conf} ({detection_conf*100:.0f}% - minimum 50%)")
        results = model(img_rgb, conf=detection_conf)
        
        # Log model classes
        model_names = model.names if hasattr(model, 'names') else {}
        logger.info(f"Model classes available: {model_names}")
        
        # Process results
        detections = []
        detection_count = 0
        classes_detected = set()
        total_boxes_found = 0
        filtered_count = 0
        
        for result in results:
            boxes = result.boxes
            total_boxes_found = len(boxes)
            logger.info(f"Total boxes found by model: {total_boxes_found}")
            
            for box in boxes:
                # Get class name
                class_id = int(box.cls[0])
                class_name = model.names[class_id] if hasattr(model, 'names') else f"class_{class_id}"
                confidence = float(box.conf[0])
                
                # Log ALL raw detections (before filtering)
                logger.info(f"  → Raw detection: {class_name} (confidence: {confidence:.3f}, class_id: {class_id})")
                
                # Filter out unwanted classes (e.g., defisiensi_kalium)
                # Only filter out specific unwanted classes, accept everything else
                UNWANTED_CLASSES = ['defisiensi_kalium', 'defisiensi_nitrogen', 'defisiensi_fosfor']
                class_name_lower = class_name.lower()
                is_unwanted = any(unwanted in class_name_lower for unwanted in UNWANTED_CLASSES)
                
                # Skip only if it's an unwanted class
                if is_unwanted:
                    logger.info(f"    ✗ Filtered out unwanted: {class_name} (confidence: {confidence:.3f})")
                    filtered_count += 1
                    continue
                
                # Log accepted detection
                logger.info(f"    ✓ Accepted: {class_name} (confidence: {confidence:.3f})")
                
                # Get bounding box coordinates
                bbox = box.xyxy[0].tolist()  # [x1, y1, x2, y2]
                
                detections.append({
                    "class_id": class_id,
                    "class_name": class_name,
                    "confidence": round(confidence, 4),
                    "bbox": [round(coord, 2) for coord in bbox]
                })
                
                detection_count += 1
                classes_detected.add(class_name)
        
        # Log detection summary
        logger.info(f"═══════════════════════════════════════")
        logger.info(f"Detection Summary for {file.filename}:")
        logger.info(f"  Total boxes from model: {total_boxes_found}")
        logger.info(f"  Filtered (unwanted classes): {filtered_count}")
        logger.info(f"  Accepted (valid): {detection_count}")
        logger.info(f"  Classes detected: {list(classes_detected)}")
        logger.info(f"═══════════════════════════════════════")
        
        # Determine detection type
        detection_type = "mixed" if len(classes_detected) > 1 else list(classes_detected)[0] if classes_detected else None
        
        # Calculate average confidence (only from high confidence detections)
        avg_confidence = sum(d["confidence"] for d in detections) / len(detections) if detections else 0
        
        # Log warning if no detections found
        if detection_count == 0:
            logger.warning(f"⚠️ WARNING: No valid detections found in image: {file.filename}")
            logger.warning(f"   Model found {total_boxes_found} boxes total")
            logger.warning(f"   {filtered_count} were filtered out as unwanted classes")
            logger.warning(f"   Suggestion:")
            logger.warning(f"   1. Try lower confidence threshold (< {detection_conf})")
            logger.warning(f"   2. Check if model classes match your image types")
            logger.warning(f"   3. Verify model is trained for these types of leaf spots")
        
        # Draw detections on image
        img_base64 = None
        try:
            model_names = model.names if hasattr(model, 'names') else {}
            img_with_overlay = draw_detections(img, detections, model_names)
            
            if img_with_overlay is not None:
                # Encode image to base64
                success, encoded_img = cv2.imencode('.jpg', img_with_overlay, [cv2.IMWRITE_JPEG_QUALITY, 95])
                if success:
                    img_base64 = base64.b64encode(encoded_img.tobytes()).decode('utf-8')
                else:
                    logger.warning("Failed to encode image to JPEG")
            else:
                logger.warning("draw_detections returned None")
        except Exception as draw_error:
            logger.error(f"Error drawing detections: {str(draw_error)}")
            logger.error(f"Traceback: {traceback.format_exc()}")
            # Continue without overlay image
        
        return {
            "success": True,
            "detections": detections,
            "image_with_detections": img_base64,
            "summary": {
                "count": detection_count,
                "type": detection_type,
                "classes": list(classes_detected),
                "average_confidence": round(avg_confidence, 4),
                "latitude": latitude,
                "longitude": longitude
            }
        }
        
    except HTTPException:
        # Re-raise HTTP exceptions (they have proper status codes)
        raise
    except Exception as e:
        logger.error(f"Error during detection: {str(e)}")
        logger.error(f"Exception type: {type(e).__name__}")
        import traceback
        logger.error(f"Traceback: {traceback.format_exc()}")
        raise HTTPException(status_code=500, detail=f"Detection failed: {str(e)}")


@app.post("/detect-batch")
async def detect_batch(
    files: List[UploadFile] = File(...),
    confidence_threshold: float = 0.5  # 50% seperti Roboflow
):
    """
    Detect objects in multiple images (batch processing)
    
    Args:
        files: List of image files
        confidence_threshold: Confidence threshold for detection
    
    Returns:
        List of detection results for each image
    """
    if model is None:
        raise HTTPException(status_code=503, detail="Model is not loaded")
    
    results = []
    
    for file in files:
        try:
            # Process each image
            result = await detect_image(
                file=file,
                confidence_threshold=confidence_threshold
            )
            result["filename"] = file.filename
            results.append(result)
        except Exception as e:
            results.append({
                "success": False,
                "filename": file.filename,
                "error": str(e)
            })
    
    return {
        "success": True,
        "results": results,
        "total_images": len(files)
    }


def draw_detections(img, detections, model_names):
    """
    Draw bounding boxes and confidence scores on image
    
    Args:
        img: OpenCV image (BGR format)
        detections: List of detection dictionaries
        model_names: Model class names dictionary
    
    Returns:
        Image with drawn detections
    """
    try:
        if img is None:
            logger.error("Input image is None in draw_detections")
            return None
        
        img_with_detections = img.copy()
        
        # Colors for different classes (BGR format for OpenCV)
        colors = {
            'brown': (42, 114, 163),    # Brown
            'white': (200, 200, 200),   # White
            'bercak': (247, 85, 168),   # Purple/Pink for bercak
            'default': (0, 255, 0)      # Green default
        }
        
        if not detections or len(detections) == 0:
            return img_with_detections
        
        for det in detections:
            try:
                if 'bbox' not in det or not det['bbox']:
                    logger.warning(f"Invalid bbox in detection: {det}")
                    continue
                    
                bbox = det['bbox']  # [x1, y1, x2, y2]
                class_name = det.get('class_name', 'object')
                confidence = det.get('confidence', 0)
                
                # Validate bbox
                if not isinstance(bbox, (list, tuple)) or len(bbox) < 4:
                    logger.warning(f"Invalid bbox format: {bbox}")
                    continue
                
                # Get color for this class
                class_name_lower = class_name.lower()
                color = colors.get('default')
                for key, value in colors.items():
                    if key in class_name_lower:
                        color = value
                        break
                
                x1, y1, x2, y2 = [int(coord) for coord in bbox]
                
                # Validate coordinates
                if x1 < 0 or y1 < 0 or x2 <= x1 or y2 <= y1:
                    logger.warning(f"Invalid coordinates: ({x1}, {y1}, {x2}, {y2})")
                    continue
                
                # Ensure coordinates are within image bounds
                img_height, img_width = img_with_detections.shape[:2]
                x1 = max(0, min(x1, img_width - 1))
                y1 = max(0, min(y1, img_height - 1))
                x2 = max(x1 + 1, min(x2, img_width))
                y2 = max(y1 + 1, min(y2, img_height))
                
                # Draw bounding box
                cv2.rectangle(img_with_detections, (x1, y1), (x2, y2), color, 2)
                
                # Prepare label with class name and confidence (Roboflow style)
                confidence_percent = confidence * 100
                label = f"{class_name} {confidence_percent:.1f}%"
                
                # Get text size for background
                font_scale = 0.7
                thickness = 2
                (text_width, text_height), baseline = cv2.getTextSize(
                    label, cv2.FONT_HERSHEY_SIMPLEX, font_scale, thickness
                )
                
                # Draw label background (solid color box)
                label_y = y1 - text_height - 10
                if label_y < 0:
                    label_y = y1 + text_height + 5  # Place inside box if too close to top
                
                cv2.rectangle(
                    img_with_detections,
                    (x1, label_y - text_height - 5),
                    (x1 + text_width + 10, label_y + 5),
                    color,
                    -1
                )
                
                # Draw label text (white text)
                cv2.putText(
                    img_with_detections,
                    label,
                    (x1 + 5, label_y),
                    cv2.FONT_HERSHEY_SIMPLEX,
                    font_scale,
                    (255, 255, 255),
                    thickness
                )
                
                # Also draw confidence badge inside box (bottom-right corner)
                badge_text = f"{confidence_percent:.0f}%"
                badge_font_scale = 0.5
                (badge_width, badge_height), _ = cv2.getTextSize(
                    badge_text, cv2.FONT_HERSHEY_SIMPLEX, badge_font_scale, 1
                )
                
                # Draw badge background
                cv2.rectangle(
                    img_with_detections,
                    (x2 - badge_width - 10, y2 - badge_height - 10),
                    (x2 - 5, y2 - 5),
                    (0, 0, 0),
                    -1
                )
                
                # Draw badge text
                cv2.putText(
                    img_with_detections,
                    badge_text,
                    (x2 - badge_width - 8, y2 - 8),
                    cv2.FONT_HERSHEY_SIMPLEX,
                    badge_font_scale,
                    (255, 255, 255),
                    1
                )
            except Exception as det_error:
                logger.error(f"Error drawing individual detection: {str(det_error)}")
                logger.error(f"Detection data: {det}")
                continue
        
        return img_with_detections
        
    except Exception as e:
        logger.error(f"Error in draw_detections: {str(e)}")
        logger.error(f"Traceback: {traceback.format_exc()}")
        return None


@app.post("/detect-with-overlay")
async def detect_with_overlay(
    file: UploadFile = File(...),
    confidence_threshold: float = 0.5  # 50% seperti Roboflow
):
    """
    Detect objects in image and return image with bounding boxes and confidence overlay
    
    Args:
        file: Image file
        confidence_threshold: Confidence threshold for detection
    
    Returns:
        Image with detection overlay (JPEG format)
    """
    if model is None:
        raise HTTPException(status_code=503, detail="Model is not loaded")
    
    # Validate file type
    if not file.content_type or not file.content_type.startswith('image/'):
        raise HTTPException(status_code=400, detail="File must be an image")
    
    try:
        # Read image bytes
        image_bytes = await file.read()
        
        # Convert bytes to numpy array
        nparr = np.frombuffer(image_bytes, np.uint8)
        img = cv2.imdecode(nparr, cv2.IMREAD_COLOR)
        
        if img is None:
            raise HTTPException(status_code=400, detail="Failed to decode image")
        
        # Convert BGR to RGB (YOLO expects RGB)
        img_rgb = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)
        
        # Run detection
        logger.info(f"Running detection with overlay on image: {file.filename}")
        results = model(img_rgb, conf=confidence_threshold)
        
        # Process results
        detections = []
        model_names = model.names if hasattr(model, 'names') else {}
        
        for result in results:
            boxes = result.boxes
            
            for box in boxes:
                class_id = int(box.cls[0])
                class_name = model_names.get(class_id, f"class_{class_id}")
                confidence = float(box.conf[0])
                bbox = box.xyxy[0].tolist()
                
                detections.append({
                    "class_id": class_id,
                    "class_name": class_name,
                    "confidence": confidence,
                    "bbox": bbox
                })
        
        # Draw detections on original image (BGR format)
        img_with_overlay = draw_detections(img, detections, model_names)
        
        # Convert image to JPEG bytes
        _, encoded_img = cv2.imencode('.jpg', img_with_overlay, [cv2.IMWRITE_JPEG_QUALITY, 95])
        img_bytes = encoded_img.tobytes()
        
        # Return image with overlay
        return Response(
            content=img_bytes,
            media_type="image/jpeg",
            headers={
                "X-Detection-Count": str(len(detections)),
                "X-Average-Confidence": str(round(sum(d['confidence'] for d in detections) / len(detections), 4)) if detections else "0"
            }
        )
        
    except Exception as e:
        logger.error(f"Error during detection with overlay: {str(e)}")
        raise HTTPException(status_code=500, detail=f"Detection failed: {str(e)}")


@app.post("/detect-camera-feed")
async def detect_camera_feed(
    file: UploadFile = File(...),
    confidence_threshold: float = 0.5  # 50% seperti Roboflow
):
    """
    Detect objects in camera feed frame and return both detection data and overlay image
    
    Args:
        file: Image file from camera feed
        confidence_threshold: Confidence threshold for detection
    
    Returns:
        JSON with detection results and base64 encoded image with overlay
    """
    if model is None:
        raise HTTPException(status_code=503, detail="Model is not loaded")
    
    try:
        # Read image bytes
        image_bytes = await file.read()
        nparr = np.frombuffer(image_bytes, np.uint8)
        img = cv2.imdecode(nparr, cv2.IMREAD_COLOR)
        
        if img is None:
            raise HTTPException(status_code=400, detail="Failed to decode image")
        
        # Convert BGR to RGB (YOLO expects RGB)
        img_rgb = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)
        
        # Run detection
        results = model(img_rgb, conf=confidence_threshold)
        
        # Filter out unwanted classes (only exclude specific classes, accept everything else)
        UNWANTED_CLASSES = ['defisiensi_kalium', 'defisiensi_nitrogen', 'defisiensi_fosfor']
        
        # Process results
        detections = []
        detection_count = 0
        classes_detected = set()
        model_names = model.names if hasattr(model, 'names') else {}
        
        # Log model classes for debugging
        if model_names:
            logger.info(f"Model classes available: {model_names}")
        
        for result in results:
            boxes = result.boxes
            
            for box in boxes:
                class_id = int(box.cls[0])
                class_name = model_names.get(class_id, f"class_{class_id}")
                confidence = float(box.conf[0])
                bbox = box.xyxy[0].tolist()
                
                # Filter out unwanted classes (e.g., defisiensi_kalium)
                # Only exclude specific unwanted classes, accept everything else
                class_name_lower = class_name.lower()
                is_unwanted = any(unwanted in class_name_lower for unwanted in UNWANTED_CLASSES)
                
                # Skip only if it's an unwanted class
                if is_unwanted:
                    logger.info(f"Filtered out unwanted detection: {class_name} (confidence: {confidence:.2f})")
                    continue
                
                # Log accepted detection for debugging
                logger.debug(f"Accepted detection: {class_name} (confidence: {confidence:.2f})")
                
                detections.append({
                    "class_id": class_id,
                    "class_name": class_name,
                    "confidence": round(confidence, 4),
                    "bbox": [round(coord, 2) for coord in bbox]
                })
                
                detection_count += 1
                classes_detected.add(class_name)
        
        # Draw detections on image
        img_with_overlay = draw_detections(img, detections, model_names)
        
        # Encode image to base64
        _, encoded_img = cv2.imencode('.jpg', img_with_overlay, [cv2.IMWRITE_JPEG_QUALITY, 85])
        img_base64 = base64.b64encode(encoded_img.tobytes()).decode('utf-8')
        
        # Determine detection type
        detection_type = "mixed" if len(classes_detected) > 1 else list(classes_detected)[0] if classes_detected else None
        
        # Calculate average confidence
        avg_confidence = sum(d["confidence"] for d in detections) / len(detections) if detections else 0
        
        return {
            "success": True,
            "detections": detections,
            "overlay_image": img_base64,
            "summary": {
                "count": detection_count,
                "type": detection_type,
                "classes": list(classes_detected),
                "average_confidence": round(avg_confidence, 4)
            }
        }
        
    except Exception as e:
        logger.error(f"Error during camera feed detection: {str(e)}")
        raise HTTPException(status_code=500, detail=f"Detection failed: {str(e)}")


@app.post("/switch-model")
async def switch_model(model_type: str = 'best'):
    """
    Switch between best.pt and last.pt models
    
    Args:
        model_type: 'best' or 'last'
    """
    if model_type not in ['best', 'last']:
        raise HTTPException(status_code=400, detail="model_type must be 'best' or 'last'")
    
    success = load_model(model_type)
    
    if success:
        return {
            "success": True,
            "message": f"Switched to {model_type} model",
            "model_type": model_type
        }
    else:
        raise HTTPException(status_code=500, detail=f"Failed to load {model_type} model")


@app.get("/model-info")
async def model_info():
    """Get information about loaded model"""
    model_names = {}
    if model is not None and hasattr(model, 'names'):
        model_names = model.names
    
    return {
        "current_model": current_model_type,
        "model_loaded": model is not None,
        "best_model_available": BEST_MODEL_PATH.exists(),
        "last_model_available": LAST_MODEL_PATH.exists(),
        "model_classes": model_names,
        "class_count": len(model_names) if model_names else 0
    }


if __name__ == "__main__":
    uvicorn.run(
        "api:app",
        host="127.0.0.1",
        port=8000,
        reload=True,
        log_level="info"
    )

