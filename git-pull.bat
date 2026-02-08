@echo off
chcp 65001 >nul
title Git Pull - NP Analytics Backend
color 0E

echo ═══════════════════════════════════════════════════════════
echo            GIT PULL - NP Analytics Backend
echo ═══════════════════════════════════════════════════════════
echo.

cd /d "e:\laragon\www\np-analytics-backend"

echo [INFO] Mengambil update terbaru dari GitHub...
echo.

git pull origin main

echo.
echo ═══════════════════════════════════════════════════════════
echo                    SELESAI!
echo ═══════════════════════════════════════════════════════════
echo.
pause
