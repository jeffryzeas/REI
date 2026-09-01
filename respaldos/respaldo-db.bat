@echo off
REM ============================================================
REM  Respaldo automatico de la base de datos REI (XAMPP/MySQL)
REM  Ajusta las 3 variables de abajo segun tu instalacion.
REM ============================================================

REM --- Configuracion ---
set DB_NOMBRE=rei
set DB_USUARIO=root
set DB_PASS=
set MYSQLDUMP="C:\xampp\mysql\bin\mysqldump.exe"
set CARPETA=%~dp0

REM --- Fecha y hora para el nombre del archivo ---
for /f "tokens=1-4 delims=/-. " %%a in ("%date%") do set FECHA=%%d%%c%%b
set HORA=%time:~0,2%%time:~3,2%
set HORA=%HORA: =0%
set ARCHIVO=%CARPETA%rei_%FECHA%_%HORA%.sql

echo Creando respaldo en: %ARCHIVO%

if "%DB_PASS%"=="" (
    %MYSQLDUMP% -u %DB_USUARIO% %DB_NOMBRE% > "%ARCHIVO%"
) else (
    %MYSQLDUMP% -u %DB_USUARIO% -p%DB_PASS% %DB_NOMBRE% > "%ARCHIVO%"
)

echo Listo. Respaldo guardado.
