KotobaNest Local Verification Fix

Copy the contents of this folder into your main project:
C:\Users\akash\kotobanest_final

Choose "Replace the files in the destination" when Windows asks.

Then run:
php artisan optimize:clear
npm run build
php artisan serve

LOCAL behavior:
- APP_ENV=local or APP_DEBUG=true => the 6-digit verification code is shown on the verification page.
- This is for local testing only.

PRODUCTION behavior:
- Set APP_ENV=production and APP_DEBUG=false.
- The code is NOT shown on screen.
- Configure MAIL_* SMTP settings so the code is sent by email.
