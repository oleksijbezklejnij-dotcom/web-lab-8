@echo off
setlocal
cd /d "%~dp0"
set "PHP_BIN=php"
where php >nul 2>&1
if errorlevel 1 set "PHP_BIN=%SystemDrive%\xampp\php\php.exe"
"%PHP_BIN%" -v >nul 2>&1
if errorlevel 1 (
 echo Install PHP 8.1+ or XAMPP, then run this file again.
 pause
 exit /b 1
)
"%PHP_BIN%" -r "exit(in_array('sqlite', PDO::getAvailableDrivers(), true) ? 0 : 1);" 2>nul
if errorlevel 1 (
 echo Enable extension=pdo_sqlite in php.ini, then restart.
 pause
 exit /b 1
)
if not defined SURVEY_DATA set "SURVEY_DATA=%~dp0storage"
if not exist "%SURVEY_DATA%\admin.hash" "%PHP_BIN%" tools\setup.php
if not exist "%SURVEY_DATA%\admin.hash" (
 pause
 exit /b 1
)
echo Open http://127.0.0.1:8007/ in your browser.
"%PHP_BIN%" -S 127.0.0.1:8007 -t public
pause
