<?php
// ================================================================
// INSTRUCTIONS: Open app/Helpers/General.php
// Find the function getAllMolesWithPermissions()
// Find the closing bracket of the $models array (before the return)
// ADD the following lines just before the return statement:
//
//   // ── Dental modules ──────────────────────────────────────
//   'doctors'           => 'c,r,u,d,e,s',
//   'patients'          => 'c,r,u,d,e,s',
//   'appointments'      => 'c,r,u,d,e,s',
//   'consultants'       => 'c,r,u,d,e,s',
//   'leads'             => 'c,r,u,d,e,s',
//   'follow_ups'        => 'c,r,u,d,e,s',
//   'dental_invoices'   => 'c,r,u,d,e,s',
//   'dental_payments'   => 'c,r,u,d,e,s',
//   'reward_points'     => 'c,r,u,d,e,s',
//   'reward_transactions' => 'c,r,u,d,e,s',
//   'videos'            => 'c,r,u,d,e,s',
//   'fcm_notify'        => 'c,r',
//   'surveys'           => 'c,r,u,d,e,s',
//   'doctor_vacations'  => 'c,r,u,d',
//   // ── end Dental modules ────────────────────────────────────
//
// This makes the PermissionSeeder pick up these new modules
// automatically when you run: php artisan db:seed --class=DentalPermissionSeeder
// ================================================================

// The block to add inside $models array in getAllMolesWithPermissions():
$dental_modules = [
    'doctors'             => 'c,r,u,d,e,s',
    'patients'            => 'c,r,u,d,e,s',
    'appointments'        => 'c,r,u,d,e,s',
    'consultants'         => 'c,r,u,d,e,s',
    'leads'               => 'c,r,u,d,e,s',
    'follow_ups'          => 'c,r,u,d,e,s',
    'dental_invoices'     => 'c,r,u,d,e,s',
    'dental_payments'     => 'c,r,u,d,e,s',
    'reward_points'       => 'c,r,u,d,e,s',
    'reward_transactions' => 'c,r,u,d,e,s',
    'videos'              => 'c,r,u,d,e,s',
    'fcm_notify'          => 'c,r',
    'surveys'             => 'c,r,u,d,e,s',
    'doctor_vacations'    => 'c,r,u,d',
];
