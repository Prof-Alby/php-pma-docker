@echo off
setlocal

REM Carica le variabili dal file .env
for /f "usebackq tokens=1,* delims==" %%A in (".env") do (
    if not "%%A"=="" (
        if not "%%A:~0,1%%"=="#" (
            set "%%A=%%B"
        )
    )
)

echo.
echo Connessione al database MySQL...
echo Inserire password di default: %MYSQL_ROOT_PASSWORD%
echo.

docker compose exec db mysql -u root -p

endlocal
