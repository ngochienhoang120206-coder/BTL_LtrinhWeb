@echo off
chcp 65001 >nul
pushd "%~dp0"
echo Dang dung cac container Verde Sana...
docker compose stop
echo Da dung thanh cong ^(du lieu MySQL van duoc giu nguyen^).
pause
popd