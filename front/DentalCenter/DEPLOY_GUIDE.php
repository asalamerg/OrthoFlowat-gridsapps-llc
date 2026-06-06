<?php
// ================================================================
// FINAL DEPLOYMENT GUIDE — Dental Center
// Follow every step in order before going live
// ================================================================

/*
 ════════════════════════════════════════════════════════════════
 STEP 1 — Laravel: Split WhatsApp Jobs
 ════════════════════════════════════════════════════════════════

 Replace app/Jobs/WhatsAppJobs.php with the 4 separate files:
   app/Jobs/SendAppointmentConfirmationJob.php
   app/Jobs/SendAppointmentReminderJob.php
   app/Jobs/SendRescheduleNotificationJob.php
   app/Jobs/SendFollowUpNotificationJob.php

 ════════════════════════════════════════════════════════════════
 STEP 2 — Laravel: Merge routes
 ════════════════════════════════════════════════════════════════

 In routes/admin.php — add contents of:
   routes/dental_routes_to_append.php

 In routes/api.php — add contents of:
   routes/booking_api_routes.php
   routes/portal_api_routes.php

 ════════════════════════════════════════════════════════════════
 STEP 3 — Laravel: Patch General.php
 ════════════════════════════════════════════════════════════════

 Open app/Helpers/General.php
 Find getAllMolesWithPermissions() → add before the return:

   'doctors'             => 'c,r,u,d,e,s',
   'patients'            => 'c,r,u,d,e,s',
   'appointments'        => 'c,r,u,d,e,s',
   'leads'               => 'c,r,u,d,e,s',
   'follow_ups'          => 'c,r,u,d,e,s',
   'dental_invoices'     => 'c,r,u,d,e,s',
   'dental_payments'     => 'c,r,u,d,e,s',
   'reward_points'       => 'c,r,u,d,e,s',
   'reward_transactions' => 'c,r',
   'doctor_vacations'    => 'c,r,u,d',
   'before_afters'       => 'c,r,u,d',
   'testimonials'        => 'c,r,u,d',
   'marketing_campaigns' => 'c,r,u,d',

 ════════════════════════════════════════════════════════════════
 STEP 4 — Laravel: CORS Configuration
 ════════════════════════════════════════════════════════════════

 In config/cors.php:

   return [
       'paths'                => ['api/*', 'sanctum/csrf-cookie'],
       'allowed_methods'      => ['*'],
       'allowed_origins'      => [
           'https://dentalcenter.com',
           'https://www.dentalcenter.com',
           'http://localhost:3000',         // dev
       ],
       'allowed_origins_patterns' => [],
       'allowed_headers'     => ['*'],
       'exposed_headers'     => [],
       'max_age'             => 0,
       'supports_credentials' => true,
   ];

 ════════════════════════════════════════════════════════════════
 STEP 5 — Laravel: .env additions
 ════════════════════════════════════════════════════════════════

   TWILIO_SID=ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
   TWILIO_AUTH_TOKEN=your_auth_token_here
   TWILIO_WHATSAPP_FROM=+14155238886

   QUEUE_CONNECTION=database
   QUEUE_FAILED_DRIVER=database

   SESSION_DOMAIN=.dentalcenter.com
   SANCTUM_STATEFUL_DOMAINS=dentalcenter.com,www.dentalcenter.com

 ════════════════════════════════════════════════════════════════
 STEP 6 — Laravel: Run migrations + seeders
 ════════════════════════════════════════════════════════════════

   php artisan migrate --step
   php artisan db:seed --class=DentalPermissionSeeder
   php artisan db:seed --class=DentalRoleSeeder
   php artisan db:seed --class=DentalDemoSeeder   # optional demo data
   php artisan config:clear && php artisan cache:clear
   php artisan view:clear  && php artisan route:clear

 ════════════════════════════════════════════════════════════════
 STEP 7 — Laravel: Composer + dependencies
 ════════════════════════════════════════════════════════════════

   composer require twilio/sdk
   composer require barryvdh/laravel-dompdf

 Add to config/app.php providers:
   Barryvdh\DomPDF\ServiceProvider::class,

 Add to config/app.php aliases:
   'PDF' => Barryvdh\DomPDF\Facade\Pdf::class,

 ════════════════════════════════════════════════════════════════
 STEP 8 — Laravel: Forge setup (queues + scheduler)
 ════════════════════════════════════════════════════════════════

 Queue Worker:
   Connection: database
   Queue:      notifications
   Tries:      3
   Timeout:    90

 Scheduler (Cron):
   Command:    php /home/forge/dental.gridsapps.com/artisan schedule:run
   Frequency:  Every minute (* * * * *)

 ════════════════════════════════════════════════════════════════
 STEP 9 — Next.js: Deploy to Vercel
 ════════════════════════════════════════════════════════════════

 Option A — Vercel CLI:
   npm i -g vercel
   cd dental-center-web
   vercel --prod

 Option B — Vercel Dashboard:
   1. Push dental-center-web/ to GitHub
   2. Import repo at vercel.com/new
   3. Set Environment Variables:
      NEXT_PUBLIC_API_URL      = https://dental.gridsapps.com/api/v1
      NEXT_PUBLIC_STORAGE_URL  = https://dental.gridsapps.com/storage
      NEXT_PUBLIC_SITE_URL     = https://dentalcenter.com
   4. Deploy

 Option C — Self-hosted (PM2 on same server):
   cd dental-center-web
   npm install && npm run build
   pm2 start npm --name "dental-web" -- start
   # Nginx: proxy localhost:3000 → dentalcenter.com

 ════════════════════════════════════════════════════════════════
 STEP 10 — Nginx config (if self-hosting Next.js)
 ════════════════════════════════════════════════════════════════

 server {
     listen 80;
     server_name dentalcenter.com www.dentalcenter.com;
     return 301 https://$host$request_uri;
 }

 server {
     listen 443 ssl http2;
     server_name dentalcenter.com www.dentalcenter.com;

     ssl_certificate     /etc/letsencrypt/live/dentalcenter.com/fullchain.pem;
     ssl_certificate_key /etc/letsencrypt/live/dentalcenter.com/privkey.pem;

     location / {
         proxy_pass         http://127.0.0.1:3000;
         proxy_http_version 1.1;
         proxy_set_header   Upgrade $http_upgrade;
         proxy_set_header   Connection 'upgrade';
         proxy_set_header   Host $host;
         proxy_cache_bypass $http_upgrade;
     }
 }

 ════════════════════════════════════════════════════════════════
 VERIFICATION CHECKLIST (after deploy)
 ════════════════════════════════════════════════════════════════

 □ https://dentalcenter.com loads home page
 □ https://dentalcenter.com/ar loads Arabic version (RTL)
 □ /booking — complete a test booking end-to-end
 □ WhatsApp confirmation received on test phone
 □ /patient-portal — login with +970591001001 / patient123
 □ Portal dashboard shows appointments and balance
 □ /patient-portal/invoices — PDF download works
 □ Admin panel: https://dental.gridsapps.com/en/admin
 □ Admin calendar loads appointments
 □ Leads kanban — drag a card, status updates via AJAX
 □ php artisan schedule:run — no errors in Laravel log
 □ Queue worker running — jobs processed from DB

*/
