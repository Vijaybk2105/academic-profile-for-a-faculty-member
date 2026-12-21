@echo off
setlocal
REM Launches the Academic Faculty Profile Website with PDO SQLite and router.php enabled.
set "PHP_EXT=C:\Program Files\php-8.5.12\ext"

if exist "%PHP_EXT%\php_pdo_sqlite.dll" (
    echo Initializing SQLite database...
    php -d extension_dir="%PHP_EXT%" -d extension=pdo_sqlite database/init.php
    echo Starting local server at http://localhost:8000 ...
    php -d extension_dir="%PHP_EXT%" -d extension=pdo_sqlite -S localhost:8000 router.php
) else (
    echo Initializing SQLite database...
    php database/init.php
    echo Starting local server at http://localhost:8000 ...
    php -S localhost:8000 router.php
)
