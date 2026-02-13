@echo off
for %%f in ("C:\xampp1\htdocs\laundry2 - Copepe\print\*.bin") do (
    "C:\xampp1\htdocs\laundry2 - Copepe\print\PrFile32.exe" /p "%%f"
    del "%%f"
)
pause