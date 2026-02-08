@echo off
chcp 65001 >nul
title Git Push - NP Analytics Backend
color 0A

echo ═══════════════════════════════════════════════════════════
echo           MANUAL GIT PUSH - NP Analytics Backend
echo ═══════════════════════════════════════════════════════════
echo.

cd /d "e:\laragon\www\np-analytics-backend"

:: Cek apakah ada perubahan
git status --porcelain > temp_status.txt
set /p STATUS=<temp_status.txt
del temp_status.txt

if "%STATUS%"=="" (
    echo [INFO] Tidak ada perubahan untuk di-commit.
    echo.
    pause
    exit /b 0
)

:: Tampilkan status
echo [1/4] Mengecek status perubahan...
echo.
git status --short
echo.
echo ───────────────────────────────────────────────────────────

:: Minta pesan commit dari user
echo.
set /p COMMIT_MSG="Masukkan pesan commit: "

if "%COMMIT_MSG%"=="" (
    set COMMIT_MSG=Update: %date% %time%
)

echo.
echo [2/4] Menambahkan semua perubahan...
git add .

echo.
echo [3/4] Membuat commit...
git commit -m "%COMMIT_MSG%"

echo.
echo [4/4] Push ke GitHub...
git push origin main

echo.
echo ═══════════════════════════════════════════════════════════
echo                    SELESAI!
echo ═══════════════════════════════════════════════════════════
echo.
pause
