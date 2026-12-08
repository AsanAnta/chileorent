@echo off
cd /d "%~dp0"
echo Menjalankan Backend API (http://localhost:8000) dan Frontend (http://localhost:3000)...
start "Chileorent Backend API :8000" cmd /k "php -S localhost:8000 router.php"
start "Chileorent Frontend :3000" cmd /k "php -S localhost:3000 router.php"
timeout /t 2 >nul
start "" "http://localhost:3000/programs.html"
