@echo off
REM Rebuild assets/css/app.css from assets/css/src/app.src.css (run from the project root).
tools\bin\tailwindcss.exe -c tailwind.config.js -i assets/css/src/app.src.css -o assets/css/app.css --minify
