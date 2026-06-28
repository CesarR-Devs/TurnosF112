@echo off
chcp 65001 >nul
echo ============================================
echo   INSTALADOR TURNOSF112
echo ============================================
echo.

:: Detectar PHP de Laragon
set PHP=
for /d %%i in (C:\laragon\bin\php\php-*) do set PHP=%%i\php.exe
if not exist "%PHP%" (
    echo ERROR: No se encontro PHP de Laragon.
    echo Asegurate de tener Laragon instalado.
    pause & exit /b 1
)
echo [OK] PHP encontrado: %PHP%

:: Detectar Composer
set COMPOSER=C:\laragon\bin\composer\composer.phar
if not exist "%COMPOSER%" (
    echo ERROR: No se encontro Composer en Laragon.
    pause & exit /b 1
)
echo [OK] Composer encontrado

:: Detectar MySQL
set MYSQL=
for /d %%i in (C:\laragon\bin\mysql\mysql-*) do set MYSQL=%%i\bin\mysql.exe
set MYSQLD=
for /d %%i in (C:\laragon\bin\mysql\mysql-*) do set MYSQLD=%%i\bin\mysqld.exe

:: Detectar data dir
set DATADIR=
for /d %%i in (C:\laragon\data\mysql-*) do set DATADIR=%%i
if "%DATADIR%"=="" set DATADIR=C:\laragon\data\mysql

echo [OK] MySQL encontrado

echo.
echo Iniciando MySQL...
start /b "" "%MYSQLD%" --datadir="%DATADIR%" --port=3306
timeout /t 6 /nobreak >nul

echo Creando base de datos...
"%MYSQL%" -u root -h 127.0.0.1 -P 3306 -e "CREATE DATABASE IF NOT EXISTS turnosf112 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
if errorlevel 1 (
    echo ADVERTENCIA: No se pudo crear la BD automaticamente.
    echo Por favor crea manualmente una BD llamada 'turnosf112' en HeidiSQL o phpMyAdmin.
    echo Luego presiona cualquier tecla para continuar...
    pause >nul
)

echo.
echo Instalando dependencias PHP...
"%PHP%" "%COMPOSER%" install --no-interaction --no-security-blocking
if errorlevel 1 (
    echo ERROR instalando dependencias PHP
    pause & exit /b 1
)

echo.
echo Instalando dependencias JavaScript...
call npm install
if errorlevel 1 (
    echo ERROR instalando dependencias JS
    pause & exit /b 1
)

echo.
echo Generando clave de aplicacion...
"%PHP%" artisan key:generate

echo.
echo Ejecutando migraciones y datos de prueba...
"%PHP%" artisan migrate --seed --force
if errorlevel 1 (
    echo ERROR en migraciones. Verifica que MySQL este corriendo y la BD 'turnosf112' exista.
    pause & exit /b 1
)

echo.
echo Compilando frontend...
call npm run build
if errorlevel 1 (
    echo ERROR compilando frontend
    pause & exit /b 1
)

echo.
echo ============================================
echo   INSTALACION COMPLETADA
echo ============================================
echo.
echo Usuarios de prueba:
echo   admin    / password  (Administrador)
echo   oper1    / password  (Operador)
echo   roberto  / password  (Medico)
echo   diana    / password  (DUE)
echo   carlos   / password  (TES)
echo.
echo Para acceder:
echo   1. Abre Laragon y haz clic en "Reload Apache"
echo   2. Visita: http://turnosf112.test
echo.
echo Si no funciona turnosf112.test, usa:
echo   "%PHP%" artisan serve
echo   Luego visita: http://localhost:8000
echo.
pause
