<?php
// ================================================================
// STEP 11 — FINAL TESTING CHECKLIST
// Run these checks before handing the system to the client
// ================================================================

/*
 * ════════════════════════════════════════════════════════════════
 * DEPLOY SEQUENCE (run in this exact order)
 * ════════════════════════════════════════════════════════════════
 *
 * 1. Push all code to develop branch
 * 2. Forge deploys → run on server:
 *
 *    php artisan migrate --step
 *    php artisan db:seed --class=DentalPermissionSeeder
 *    php artisan db:seed --class=DentalRoleSeeder
 *    php artisan db:seed --class=DentalDemoSeeder   ← optional, for demo
 *    php artisan config:clear
 *    php artisan cache:clear
 *    php artisan view:clear
 *    php artisan route:clear
 *
 * ════════════════════════════════════════════════════════════════
 * DEMO LOGIN CREDENTIALS
 * ════════════════════════════════════════════════════════════════
 *
 * Role              | Email                         | Password
 * ──────────────────┼───────────────────────────────┼──────────────────────
 * Super Admin       | admin@admin.com               | admin@admin.com
 * Clinic Admin      | clinic@dentalcenter.com         | clinic@dentalcenter.com
 * Doctor            | doctor@dentalcenter.com         | doctor@dentalcenter.com
 * Receptionist      | reception@dentalcenter.com      | reception@dentalcenter.com
 * Follow-Up Officer | followup@dentalcenter.com       | followup@dentalcenter.com
 * Content Manager   | content@dentalcenter.com        | content@dentalcenter.com
 * Marketing Manager | marketing@dentalcenter.com      | marketing@dentalcenter.com
 *
 * Patient Portal    | phone: +970591001001           | password: patient123
 *                   | API: POST /api/v1/patient/auth/login
 *
 * ════════════════════════════════════════════════════════════════
 * CHECKLIST — BACKEND & API
 * ════════════════════════════════════════════════════════════════
 *
 * □ php artisan migrate:status → all 9 dental migrations show "Ran"
 * □ php artisan route:list | grep dental → dental_invoices routes exist
 * □ php artisan route:list | grep leads → leads routes exist
 * □ php artisan route:list | grep follow → follow_ups routes exist
 * □ php artisan route:list | grep calendar → appointments.calendar exists
 * □ Spatie permissions: SELECT COUNT(*) FROM permissions WHERE guard_name='admin' > 80
 * □ Roles table: SELECT name FROM roles WHERE guard_name='admin' → 7 roles
 *
 * ════════════════════════════════════════════════════════════════
 * CHECKLIST — ADMIN DASHBOARD
 * ════════════════════════════════════════════════════════════════
 *
 * □ Login as Super Admin → dashboard loads with stat cards
 * □ Today's schedule table shows appointments
 * □ Activity chart renders (14-day bar chart)
 * □ Sidebar shows dental navigation only (no schools/charity)
 * □ All 11 nav groups expand and link correctly
 *
 * ════════════════════════════════════════════════════════════════
 * CHECKLIST — ROLE PERMISSIONS
 * ════════════════════════════════════════════════════════════════
 *
 * □ Login as Doctor → can see appointments, cannot see billing
 * □ Login as Receptionist → can create appointments, cannot access settings
 * □ Login as Content Manager → can edit services/blog, cannot see patients
 * □ Login as Follow-Up Officer → can complete follow-ups, cannot see invoices
 * □ Login as Marketing Manager → can manage leads, cannot see patient records
 *
 * ════════════════════════════════════════════════════════════════
 * CHECKLIST — BOOKING ENGINE (end-to-end)
 * ════════════════════════════════════════════════════════════════
 *
 * Test with curl or Postman:
 *
 * □ GET /api/v1/patient/booking/services → returns bookable services
 * □ GET /api/v1/patient/booking/resources?type=doctor → returns doctors
 * □ GET /api/v1/patient/booking/availability?resource_type=doctor&resource_id=1&date=YYYY-MM-DD
 *   → returns available time slots
 * □ POST /api/v1/patient/booking/submit → creates appointment, returns reference
 * □ Check: appointment appears in admin calendar
 * □ Check: WhatsApp confirmation logged in notification_logs table
 *   (or laravel.log if TWILIO_SID not set)
 * □ PUT /api/v1/patient/booking/{id}/reschedule → old marked rescheduled, new created
 *
 * Doctor vacation test:
 * □ Add a doctor vacation via admin panel
 * □ GET /api/v1/patient/booking/availability for that date → returns []
 *
 * ════════════════════════════════════════════════════════════════
 * CHECKLIST — LEADS CRM
 * ════════════════════════════════════════════════════════════════
 *
 * □ /admin/leads → table list loads with status filters
 * □ /admin/leads/view/kanban → Kanban board renders all 6 columns
 * □ Drag card from "New" to "Contacted" → status updates via AJAX
 * □ Click "Add Note" on lead detail → note appears in timeline
 * □ Click "Convert to Patient" → redirects to patient edit page
 * □ Patient record has lead_id filled in
 *
 * ════════════════════════════════════════════════════════════════
 * CHECKLIST — FOLLOW-UPS
 * ════════════════════════════════════════════════════════════════
 *
 * □ Mark appointment as "completed" → follow-up task auto-created
 * □ Mark appointment as "no_show" → follow-up task auto-created (type: missed)
 * □ /admin/follow-ups → overdue tasks show in red-highlighted rows
 * □ Click "Complete" button → task marked done
 * □ Scheduler test: php artisan schedule:run → no errors
 *
 * ════════════════════════════════════════════════════════════════
 * CHECKLIST — BILLING
 * ════════════════════════════════════════════════════════════════
 *
 * □ Create invoice with 2 line items → subtotal auto-calculates
 * □ Click "Issue Invoice" → status changes to Issued
 * □ Record partial payment → status changes to Partially Paid
 * □ Record remaining payment → status changes to Paid
 * □ Download PDF → A4 document with clinic header and line items
 * □ PDF shows bilingual footer (AR + EN)
 * □ Cannot edit a Paid invoice (edit button hidden)
 * □ Cannot delete a Paid invoice
 *
 * ════════════════════════════════════════════════════════════════
 * CHECKLIST — APPOINTMENT CALENDAR
 * ════════════════════════════════════════════════════════════════
 *
 * □ /admin/appointments/view/calendar → FullCalendar loads
 * □ Events color-coded by status correctly
 * □ Doctor filter dropdown → refreshes events via AJAX
 * □ Click event → popup shows patient, doctor, time, phone
 * □ Click "Confirm" in popup → status updates, popup closes, event color changes
 * □ Click "Complete" in popup → follow-up auto-created
 * □ Switch to Week view → time slots visible
 * □ Switch to List view → appointment list renders
 *
 * ════════════════════════════════════════════════════════════════
 * CHECKLIST — PATIENT PORTAL API
 * ════════════════════════════════════════════════════════════════
 *
 * □ POST /api/v1/patient/auth/login → returns token
 * □ GET /api/v1/patient/dashboard (with Bearer token) → returns stats
 * □ GET /api/v1/patient/appointments → returns only THIS patient's appointments
 * □ GET /api/v1/patient/invoices → returns only THIS patient's invoices
 * □ GET /api/v1/patient/invoices/1/pdf → downloads PDF
 * □ GET /api/v1/patient/rewards → returns points + history
 * □ Patient cannot access another patient's data (test with different IDs)
 *
 * ════════════════════════════════════════════════════════════════
 * CHECKLIST — WHATSAPP (requires Twilio credentials)
 * ════════════════════════════════════════════════════════════════
 *
 * □ Add TWILIO_SID, TWILIO_AUTH_TOKEN, TWILIO_WHATSAPP_FROM to .env
 * □ php artisan tinker:
 *   >>> $appt = App\Models\Appointment::with(['patient','doctor','relatedService'])->first();
 *   >>> app(App\Services\WhatsAppService::class)->sendConfirmation($appt);
 *   Expected: true (message received on test phone)
 * □ Admin WhatsApp compose → /admin/whatsapp → send manual message
 * □ WhatsApp log viewer → /admin/whatsapp → shows sent message
 * □ Failed messages show retry button
 *
 * ════════════════════════════════════════════════════════════════
 * BROWSER COMPATIBILITY TEST
 * ════════════════════════════════════════════════════════════════
 *
 * □ Chrome (latest) → all pages load
 * □ Safari (iOS) → booking form works on mobile
 * □ Firefox → calendar renders
 * □ RTL (Arabic) → sidebar direction correct, text aligns right
 * □ LTR (English) → sidebar direction correct
 *
 */
