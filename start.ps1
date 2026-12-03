# Plan B sans Docker : lance l'API et le front dans deux fenêtres, puis ouvre le navigateur
# Utilisation :  powershell -ExecutionPolicy Bypass -File .\start.ps1
$root = $PSScriptRoot
Start-Process powershell -ArgumentList '-NoExit', '-Command', "cd '$root'; php artisan serve"
Start-Process powershell -ArgumentList '-NoExit', '-Command', "cd '$root\frontend'; npm run dev"
Start-Sleep -Seconds 4
Start-Process 'http://localhost:5173'
