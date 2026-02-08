@echo off
chcp 65001 >nul
title Auto Git Push - NP Analytics Backend
color 0B

echo ═══════════════════════════════════════════════════════════
echo         AUTO GIT PUSH - NP Analytics Backend
echo ═══════════════════════════════════════════════════════════
echo.
echo Script ini akan memantau perubahan file setiap 30 detik
echo dan otomatis push ke GitHub jika ada perubahan.
echo.
echo Tekan Ctrl+C untuk berhenti.
echo.
echo ───────────────────────────────────────────────────────────
echo.

cd /d "e:\laragon\www\np-analytics-backend"

:LOOP
:: Dapatkan waktu saat ini
set CURRENT_TIME=%time:~0,5%

:: Cek apakah ada perubahan
for /f %%i in ('git status --porcelain') do (
    goto HAS_CHANGES
)

echo [%CURRENT_TIME%] Tidak ada perubahan...
goto WAIT

:HAS_CHANGES
echo.
echo [%CURRENT_TIME%] Perubahan terdeteksi! Memulai sync...
echo.

:: Tampilkan file yang berubah
echo File yang berubah:
git status --short
echo.

:: Auto commit dan push
git add .
git commit -m "Auto-sync: %date% %time:~0,8%"
git push origin main

if %ERRORLEVEL% EQU 0 (
    echo.
    echo [SUCCESS] Berhasil push ke GitHub!
    echo.
) else (
    echo.
    echo [ERROR] Gagal push. Cek koneksi atau konflik.
    echo.
)
echo ───────────────────────────────────────────────────────────

:WAIT
:: Tunggu 30 detik sebelum cek lagi
timeout /t 30 /nobreak >nul
goto LOOP
