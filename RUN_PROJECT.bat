@echo off
title Aura Healthcare - Hospital Management System Launcher
echo ========================================================
echo   AURA HEALTHCARE - HOSPITAL MANAGEMENT SYSTEM (v4.2)
echo ========================================================
echo Starting local PHP server on http://localhost:8000 ...
echo Press Ctrl+C in this window to stop the server anytime.
echo.

start "" "http://localhost:8000"

"D:\xampp\php\php.exe" -n -S localhost:8000 -t "%~dp0"
pause
