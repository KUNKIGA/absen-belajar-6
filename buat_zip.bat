@echo off
REM ===============================
REM Script ZIP otomatis untuk absensi_web_final
REM ===============================

REM Nama folder project
set ProjectFolder=absensi_web_final

REM Nama file ZIP output
set ZipFile=absensi_web_final.zip

REM Hapus ZIP lama jika ada
if exist %ZipFile% del /f /q %ZipFile%

REM Buat ZIP baru dari folder project
powershell Compress-Archive -Path "%ProjectFolder%\*" -DestinationPath "%ZipFile%" -Force

echo.
echo ZIP selesai dibuat: %ZipFile%
pause
