@echo off
title BrandList Check
echo ============================================
echo   BrandList - Check kar raha hoon...
echo ============================================
echo.

set OK=1

rem --- 1. XAMPP hai ya nahi ---
if exist "C:\xampp\apache\bin\httpd.exe" (
    echo [OK] XAMPP mil gaya.
) else (
    echo [NAHI] XAMPP nahi mila.
    echo        Yahan se download karo: https://www.apachefriends.org/download.html
    echo        Phir GUIDE ka Step 1 karo.
    set OK=0
)

rem --- 2. Ye folder sahi jagah par hai ya nahi ---
if exist "C:\xampp\htdocs\BrandList\index.php" (
    echo [OK] BrandList folder sahi jagah par hai: C:\xampp\htdocs\BrandList
) else (
    echo [NAHI] BrandList folder C:\xampp\htdocs\ mein nahi hai.
    echo        Poora BrandList folder copy karke C:\xampp\htdocs\ mein rakho.
    set OK=0
)

rem --- 3. PHP ki MongoDB extension lagi hai ya nahi ---
if exist "C:\xampp\php\php.exe" (
    "C:\xampp\php\php.exe" -m | findstr /I /X "mongodb" >nul
    if errorlevel 1 (
        echo [NAHI] PHP ki MongoDB extension nahi lagi.
        echo        GUIDE ka Step 3 karo. Apna PHP version dekhne ke liye
        echo        ye command chalao:  C:\xampp\php\php.exe -v
        set OK=0
    ) else (
        echo [OK] PHP MongoDB extension lagi hui hai.
    )
)

rem --- 4. MongoDB chal raha hai ya nahi (port 27017) ---
powershell -NoProfile -Command "if (Test-NetConnection -ComputerName 127.0.0.1 -Port 27017 -InformationLevel Quiet -WarningAction SilentlyContinue) { exit 0 } else { exit 1 }"
if errorlevel 1 (
    echo [NAHI] MongoDB nahi chal raha.
    echo        Agar install nahi kiya to yahan se karo:
    echo        https://www.mongodb.com/try/download/community
    echo        GUIDE ka Step 2 dekho.
    set OK=0
) else (
    echo [OK] MongoDB chal raha hai.
)

echo.
if "%OK%"=="1" (
    echo Sab tayyar hai! Ab ye karo:
    echo   1. XAMPP Control Panel kholo, Apache ke samne Start dabao.
    echo   2. Browser mein ye kholo: http://localhost/BrandList/install.php
    echo   3. "Database Banao" wala button dabao.
    echo   4. Phir website kholo: http://localhost/BrandList
) else (
    echo Upar jahan [NAHI] likha hai, pehle wo theek karo.
    echo Har step GUIDE wali file mein asaan alfaaz mein likha hai.
)
echo.
pause
