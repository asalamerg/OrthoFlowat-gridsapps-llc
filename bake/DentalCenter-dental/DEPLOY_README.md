# Dental Center — System Refactor Package

## What's inside this ZIP

All new/modified files from the Phase 1 refactor.
Drop each file into its matching path in your Laravel project.

---

## Directory map

```
database/
  migrations/        ← 9 new additive migrations
  seeders/           ← 4 dental seeders + testing checklist

app/
  Models/            ← 10 updated/new models
  Services/          ← AvailabilityService, BookingService, WhatsAppService
  Jobs/              ← WhatsAppJobs.php (split into 4 files before deploying)
  Console/           ← Kernel.php (3 scheduled tasks)
  Http/
    Controllers/
      Admin/
        Appointments/   ← AppointmentController
        Leads/          ← LeadController
        FollowUps/      ← FollowUpController
        DentalInvoices/ ← DentalInvoiceController
        DoctorVacations/← DoctorVacationController
        WhatsApp/       ← WhatsAppController
        AuthControllers.php (updated dashboard)
      API/
        FrontendBookingController.php (updated)
        Patients/
          PatientPortalController.php (new)

routes/
  dental_routes_to_append.php  ← add to routes/admin.php
  booking_api_routes.php       ← add to routes/api.php
  portal_api_routes.php        ← add to routes/api.php (patient group)

config/
  whatsapp_templates.php       ← new config file
  WHATSAPP_SETUP.php           ← Twilio setup guide

resources/views/admin/
  layoutes/admin/sidebar.blade.php  (updated)
  dashbord.blade.php                (updated)
  appointments/
    index.blade.php (updated)
    calendar.blade.php (new)
  leads/
    index.blade.php
    kanban.blade.php
    show.blade.php
    create.blade.php
    edit.blade.php
    fields.blade.php
  follow_ups/
    index.blade.php
  dental_invoices/
    index.blade.php
    show.blade.php
    create.blade.php
    edit.blade.php
    _payment_form.blade.php
    pdf.blade.php
```

---

## Deploy sequence (run in this exact order)

```bash
# 1. Copy all files to their paths in your project

# 2. Manual edits required:
#    a) routes/admin.php  → replace Route::resource('appointments'...) with dental_routes_to_append.php content
#    b) routes/api.php    → add booking_api_routes.php + portal_api_routes.php content
#    c) app/Helpers/General.php → add dental modules from dental_permissions_patch.php
#    d) config/services.php → add Twilio block from WHATSAPP_SETUP.php
#    e) app/Jobs/ → split WhatsAppJobs.php into 4 separate files

# 3. Install dependencies
composer require twilio/sdk
composer require barryvdh/laravel-dompdf

# 4. Run migrations
php artisan migrate --step

# 5. Run seeders
php artisan db:seed --class=DentalPermissionSeeder
php artisan db:seed --class=DentalRoleSeeder
php artisan db:seed --class=DentalDemoSeeder   # optional demo data

# 6. Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# 7. Set up queue worker (in Forge)
#    Connection: database  Queue: notifications  Tries: 3

# 8. Set up cron (in Forge)
#    Command: php /path/to/artisan schedule:run  Frequency: Every minute
```

---

## Demo login credentials

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@admin.com | admin@admin.com |
| Clinic Admin | clinic@dentalcenter.com | clinic@dentalcenter.com |
| Doctor | doctor@dentalcenter.com | doctor@dentalcenter.com |
| Receptionist | reception@dentalcenter.com | reception@dentalcenter.com |
| Follow-Up Officer | followup@dentalcenter.com | followup@dentalcenter.com |
| Content Manager | content@dentalcenter.com | content@dentalcenter.com |
| Marketing Manager | marketing@dentalcenter.com | marketing@dentalcenter.com |

Patient portal: phone `+970591001001` / password `patient123`

---

## .env keys to add

```env
TWILIO_SID=ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
TWILIO_AUTH_TOKEN=your_auth_token
TWILIO_WHATSAPP_FROM=+14155238886
QUEUE_CONNECTION=database
```

---

## Testing checklist
Open `database/seeders/TESTING_CHECKLIST.php` — 60+ test cases.
