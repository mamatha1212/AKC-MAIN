@echo off
title Deploy AKC to Vercel (Project: akc-beta)
cd /d "%~dp0"

echo ========================================================
echo          Deploying AKC to Vercel (akc-beta)
echo ========================================================
echo.

echo [1/2] Linking to Vercel project: akc-beta...
call npx --yes vercel link --project akc-beta --yes
if %ERRORLEVEL% neq 0 (
    echo.
    echo [WARN] Could not auto-link to 'akc-beta' under current scope.
    echo Running interactive link... select the team/scope that owns 'akc-beta'.
    call npx --yes vercel link
)

echo.
echo [2/2] Deploying to Vercel Production...
call npx --yes vercel --prod --yes

echo.
echo ========================================================
echo  DEPLOYMENT COMPLETE!
echo ========================================================
echo.
pause

