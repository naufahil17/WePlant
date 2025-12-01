@echo off
echo ========================================
echo   STARTING FASTAPI (ML DETECTION API)
echo ========================================
echo.

cd /d "%~dp0Dataset"

echo Checking Python installation...
python --version
if errorlevel 1 (
    echo ERROR: Python tidak ditemukan!
    echo Silakan install Python terlebih dahulu.
    pause
    exit /b 1
)

echo.
echo Installing/Checking dependencies...
pip install -r requirements.txt

echo.
echo Starting FastAPI server...
echo URL: http://127.0.0.1:8000
echo.
echo Press CTRL+C to stop the server
echo ========================================
echo.

python api.py

pause


