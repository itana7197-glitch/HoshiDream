@echo off
chcp 65001 >nul
cd /d "%~dp0"
set PHPEXE=C:\xampp\php\php.exe
if not exist "%PHPEXE%" set PHPEXE=php
echo Abre http://localhost:8000/  (deja esta ventana abierta; Ctrl+C para cerrar)
echo Recuerda: MySQL encendido en XAMPP.
start "" http://localhost:8000/
"%PHPEXE%" -S localhost:8000 -t "%~dp0"
pause
