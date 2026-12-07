@echo off
chcp 65001 >nul
setlocal EnableDelayedExpansion
title Verde Sana - Khoi dong Moi truong Demo

REM Chuyen ve dung thu muc chua file .bat nay (source_BTL_LtrinhWeb)
pushd "%~dp0"

echo ============================================================
echo        VERDE SANA - TU DONG KHOI DONG MOI TRUONG DEMO
echo ============================================================
echo.

REM 1. Kiem tra file docker-compose.yml
if not exist "docker-compose.yml" (
    echo [LOI] Khong tim thay file docker-compose.yml trong thu muc:
    echo       "%~dp0"
    echo       Hay dat file start_demo.bat ngay trong thu muc goc source_BTL_LtrinhWeb.
    echo.
    pause
    exit /b 1
)

REM 2. Kiem tra Docker CLI
where docker >nul 2>&1
if errorlevel 1 (
    echo [LOI] Khong tim thay lenh "docker". Vui long cai dat Docker Desktop truoc.
    echo.
    pause
    exit /b 1
)

REM 3. Kiem tra Docker Engine, neu chua chay thi tu dong mo Docker Desktop
echo [1/4] Kiem tra trang thai Docker Desktop...
docker info >nul 2>&1
if errorlevel 1 (
    echo       Docker Engine chua chay. Dang khoi dong Docker Desktop...
    if exist "C:\Program Files\Docker\Docker\Docker Desktop.exe" (
        start "" "C:\Program Files\Docker\Docker\Docker Desktop.exe"
    ) else (
        echo [CANH BAO] Khong tim thay Docker Desktop tai duong dan mac dinh.
        echo            Vui long mo Docker Desktop thu cong, script se tu cho...
    )

    set /a DOCKER_RETRY=0
    :WAIT_DOCKER
    set /a DOCKER_RETRY+=1
    if !DOCKER_RETRY! GTR 60 (
        echo [LOI] Qua thoi gian cho Docker Desktop khoi dong ^(120 giay^).
        echo       Vui long kiem tra lai Docker Desktop roi chay lai file nay.
        echo.
        pause
        exit /b 1
    )
    timeout /t 2 /nobreak >nul
    docker info >nul 2>&1
    if errorlevel 1 (
        echo       Dang cho Docker Engine san sang... ^(!DOCKER_RETRY!/60^)
        goto WAIT_DOCKER
    )
)
echo       [OK] Docker Engine da san sang.
echo.

REM 4. Khoi dong toan bo container (app, db, phpmyadmin)
echo [2/4] Dang khoi dong cac container Verde Sana ^(app, db, phpmyadmin^)...
docker compose up -d
if errorlevel 1 (
    echo [LOI] Lenh "docker compose up -d" that bai. Vui long kiem tra thong bao loi phia tren.
    echo.
    pause
    exit /b 1
)
echo.

REM 5. Cho PHP/Apache va MySQL ket noi thong suot qua /health (HTTP 200)
echo [3/4] Dang cho Web Server ^& MySQL san sang tai http://localhost:8080/health ...
set /a WEB_RETRY=0
:WAIT_HEALTH
set /a WEB_RETRY+=1
if !WEB_RETRY! GTR 45 (
    echo [LOI] Web/MySQL chua phan hoi HTTP 200 sau 90 giay.
    echo       Trang thai container hien tai:
    docker compose ps
    echo.
    pause
    exit /b 1
)

set "HTTP_CODE=000"
for /f "delims=" %%C in ('curl.exe -s -o nul -w "%%{http_code}" http://localhost:8080/health 2^>nul') do set "HTTP_CODE=%%C"

if not "!HTTP_CODE!"=="200" (
    echo       Dang khoi tao dich vu ^(HTTP !HTTP_CODE!^)... ^(!WEB_RETRY!/45^)
    timeout /t 2 /nobreak >nul
    goto WAIT_HEALTH
)
echo       [OK] He thong da san sang ^(HTTP 200^)!
echo.

REM 6. Mo cac trang web can thiet cho buoi demo
echo [4/4] Dang mo trinh duyet phuc vu demo...
start "" "http://localhost:8080/"
timeout /t 1 /nobreak >nul
start "" "http://localhost:8080/dang-nhap"
timeout /t 1 /nobreak >nul
start "" "http://localhost:8081/"

echo.
echo ============================================================
echo              HE THONG VERDE SANA DA SAN SANG DEMO
echo ============================================================
echo.
echo  [URL DEMO]
echo   - Trang chu Khach  : http://localhost:8080/
echo   - Thuc don         : http://localhost:8080/san-pham
echo   - Tu tron Salad    : http://localhost:8080/tu-tron-salad
echo   - Quan tri Admin   : http://localhost:8080/admin
echo   - Kiem tra Health  : http://localhost:8080/health
echo   - Sitemap SEO      : http://localhost:8080/sitemap.xml
echo   - phpMyAdmin       : http://localhost:8081/
echo.
echo  [TAI KHOAN DEMO]
echo   - Admin            : admin@verdesana.vn  /  password
echo   - Thanh vien       : minhanh@example.com /  password
echo   - TK bi khoa       : dat.vo@example.com  /  password
echo   - phpMyAdmin       : verdesana_user      /  VerdeSana@2026 ^(Server: db^)
echo.
echo ============================================================
echo  Trang thai container hien tai:
docker compose ps
echo ============================================================
echo.
echo  [MEO] Giu cua so nay de tra cuu tai khoan khi demo.
echo        An phim bat ky de dong cua so nay ^(Docker van chay ngam^).
pause >nul

popd
endlocal