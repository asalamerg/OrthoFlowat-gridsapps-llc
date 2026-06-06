<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\DentalInvoice;
use App\Models\DentalInvoiceItem;
use App\Models\DentalPayment;
use App\Models\Doctor;
use App\Models\DoctorTranslation;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\Patient;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DentalDemoSeeder extends Seeder
{
    /**
     * Seeds realistic demo data for the dental system.
     * Safe to run multiple times — uses firstOrCreate where possible.
     *
     * Run with: php artisan db:seed --class=DentalDemoSeeder
     */
    public function run(): void
    {
        $this->command->info('Seeding demo dental data...');

        DB::beginTransaction();
        try {
            $doctors  = $this->seedDoctors();
            $patients = $this->seedPatients();
            $this->seedAppointments($doctors, $patients);
            $this->seedLeads();
            $this->seedInvoices($patients);

            DB::commit();
            $this->command->info('✓ Demo data seeded successfully.');
            $this->command->table(
                ['Entity', 'Count'],
                [
                    ['Doctors',      count($doctors)],
                    ['Patients',     count($patients)],
                    ['Appointments', Appointment::count()],
                    ['Leads',        Lead::count()],
                    ['Invoices',     DentalInvoice::count()],
                ]
            );
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Demo seeder failed: ' . $e->getMessage());
            throw $e;
        }
    }

    // ── Doctors ───────────────────────────────────────────────────────────

    private function seedDoctors(): array
    {
        $doctorData = [
            [
                'en' => ['name' => 'Dr. Hassan Al-Masri',  'title' => 'Dr.', 'specialty' => 'Orthodontics',          'bio' => 'Specialist in orthodontics and dental alignment with over 12 years of experience.'],
                'ar' => ['name' => 'د. حسن المصري',        'title' => 'د.',  'specialty' => 'تقويم الأسنان',          'bio' => 'متخصص في تقويم الأسنان وتصحيح الإطباق بخبرة تزيد على 12 عاماً.'],
                'experience_years' => 12, 'consultation_duration' => 45,
            ],
            [
                'en' => ['name' => 'Dr. Muna Barakat',     'title' => 'Dr.', 'specialty' => 'Implantology',          'bio' => 'Expert in dental implants and oral surgery, certified by the European Board.'],
                'ar' => ['name' => 'د. منى بركات',         'title' => 'د.',  'specialty' => 'زراعة الأسنان',         'bio' => 'خبيرة في زراعة الأسنان وجراحة الفم، معتمدة من المجلس الأوروبي.'],
                'experience_years' => 9,  'consultation_duration' => 60,
            ],
            [
                'en' => ['name' => 'Dr. Laila Nasser',     'title' => 'Dr.', 'specialty' => 'Pediatric Dentistry',   'bio' => 'Pediatric dentist specializing in children\'s dental care and preventive treatments.'],
                'ar' => ['name' => 'د. ليلى ناصر',         'title' => 'د.',  'specialty' => 'طب أسنان الأطفال',      'bio' => 'طبيبة أسنان أطفال متخصصة في رعاية أسنان الصغار والعلاجات الوقائية.'],
                'experience_years' => 7,  'consultation_duration' => 30,
            ],
            [
                'en' => ['name' => 'Dr. Khalid Mansour',   'title' => 'Dr.', 'specialty' => 'Cosmetic Dentistry',   'bio' => 'Cosmetic dentistry expert specializing in veneers, whitening, and smile design.'],
                'ar' => ['name' => 'د. خالد منصور',        'title' => 'د.',  'specialty' => 'طب الأسنان التجميلي', 'bio' => 'خبير في طب الأسنان التجميلي متخصص في القشور والتبييض وتصميم الابتسامة.'],
                'experience_years' => 11, 'consultation_duration' => 45,
            ],
            [
                'en' => ['name' => 'Dr. Rania Saleh',      'title' => 'Dr.', 'specialty' => 'Endodontics',          'bio' => 'Root canal specialist with advanced training in microscopic endodontics.'],
                'ar' => ['name' => 'د. رانيا صالح',        'title' => 'د.',  'specialty' => 'علاج جذور الأسنان',   'bio' => 'متخصصة في علاج قنوات الجذور بتدريب متقدم في طب اللب المجهري.'],
                'experience_years' => 8,  'consultation_duration' => 60,
            ],
        ];

        $doctors = [];
        $days    = [0, 1, 2, 3, 4]; // Sun-Thu

        foreach ($doctorData as $idx => $data) {
            $doctor = Doctor::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($data['en']['name'])],
                [
                    'experience_years'       => $data['experience_years'],
                    'consultation_duration'  => $data['consultation_duration'],
                    'status'                 => true,
                    'is_bookable'            => true,
                ]
            );

            // Translations
            foreach (['en', 'ar'] as $locale) {
                DoctorTranslation::firstOrCreate(
                    ['doctor_id' => $doctor->id, 'locale' => $locale],
                    $data[$locale]
                );
            }

            // Weekly schedule (Sun-Thu, 9 AM - 5 PM)
            foreach ($days as $day) {
                Schedule::firstOrCreate(
                    ['scheduleable_type' => Doctor::class, 'scheduleable_id' => $doctor->id, 'day_of_week' => $day],
                    [
                        'start_time'  => '09:00',
                        'end_time'    => '17:00',
                        'duration'    => $data['consultation_duration'],
                        'buffer_time' => 10,
                    ]
                );
            }

            $doctors[] = $doctor;
        }

        $this->command->line('  ✓ ' . count($doctors) . ' doctors seeded');
        return $doctors;
    }

    // ── Patients ──────────────────────────────────────────────────────────

    private function seedPatients(): array
    {
        $names = [
            ['Sara Al-Khalidi',   '+970591001001', 'sara@example.com',   'female', '1990-05-15'],
            ['Mohammed Barakat',  '+970591001002', 'moh@example.com',    'male',   '1985-03-22'],
            ['Rania Nasser',      '+970591001003', 'rania@example.com',  'female', '1992-11-08'],
            ['Khalid Mansour',    '+970591001004', null,                  'male',   '1978-07-30'],
            ['Huda Abu Raya',     '+970591001005', 'huda@example.com',   'female', '1995-01-14'],
            ['Omar Shami',        '+970591001006', null,                  'male',   '1988-09-03'],
            ['Lina Habash',       '+970591001007', 'lina@example.com',   'female', '2000-04-25'],
            ['Ahmad Qasim',       '+970591001008', null,                  'male',   '1975-12-18'],
            ['Dina Salama',       '+970591001009', 'dina@example.com',   'female', '1998-06-07'],
            ['Nidal Jaber',       '+970591001010', null,                  'male',   '1982-02-11'],
            ['Wafa Hamdan',       '+970591001011', 'wafa@example.com',   'female', '1993-08-29'],
            ['Samir Khalil',      '+970591001012', null,                  'male',   '1970-10-05'],
            ['Mona Awad',         '+970591001013', 'mona@example.com',   'female', '1987-03-16'],
            ['Tarek Suleiman',    '+970591001014', null,                  'male',   '1996-07-21'],
            ['Amal Darwish',      '+970591001015', 'amal@example.com',   'female', '1991-12-02'],
            ['Bassam Issa',       '+970591001016', null,                  'male',   '1984-04-09'],
            ['Rana Haddad',       '+970591001017', 'rana@example.com',   'female', '1999-09-13'],
            ['Faris Musleh',      '+970591001018', null,                  'male',   '1977-11-27'],
            ['Samah Saleh',       '+970591001019', 'samah@example.com',  'female', '1994-05-06'],
            ['Yousef Abu Lail',   '+970591001020', null,                  'male',   '1986-01-31'],
            ['Hana Karaki',       '+970591001021', 'hana@example.com',   'female', '2001-08-18'],
            ['Mazen Nassar',      '+970591001022', null,                  'male',   '1979-03-07'],
            ['Suhad Rimawi',      '+970591001023', 'suhad@example.com',  'female', '1997-10-24'],
            ['Imad Bishara',      '+970591001024', null,                  'male',   '1983-06-15'],
            ['Nour Hamed',        '+970591001025', 'nour@example.com',   'female', '2002-02-28'],
            ['Ramzi Khatib',      '+970591001026', null,                  'male',   '1974-07-04'],
            ['Abeer Shawa',       '+970591001027', 'abeer@example.com',  'female', '1990-11-19'],
            ['Ziad Mortaja',      '+970591001028', null,                  'male',   '1988-04-12'],
            ['Ghada Shaath',      '+970591001029', 'ghada@example.com',  'female', '1995-09-08'],
            ['Kareem Al-Najar',   '+970591001030', null,                  'male',   '1981-01-23'],
        ];

        $patients = [];
        foreach ($names as [$name, $phone, $email, $gender, $dob]) {
            $patient = Patient::firstOrCreate(
                ['phone' => $phone],
                [
                    'name'              => $name,
                    'email'             => $email,
                    'gender'            => $gender,
                    'birth_date'        => $dob,
                    'status'            => 'active',
                    'password'          => Hash::make('patient123'),
                    'preferred_language' => 'ar',
                ]
            );
            $patients[] = $patient;
        }

        $this->command->line('  ✓ ' . count($patients) . ' patients seeded');
        return $patients;
    }

    // ── Appointments ──────────────────────────────────────────────────────

    private function seedAppointments(array $doctors, array $patients): void
    {
        $statuses = ['completed', 'completed', 'completed', 'confirmed', 'pending', 'cancelled', 'no_show'];
        $sources  = ['booking_form', 'phone', 'walk_in', 'booking_form', 'phone'];
        $times    = ['09:00', '09:45', '10:30', '11:15', '12:00', '14:00', '14:45', '15:30', '16:15'];

        $count = 0;
        // Past 60 days + next 14 days
        for ($daysAgo = 60; $daysAgo >= -14; $daysAgo--) {
            $date = Carbon::today()->subDays($daysAgo)->toDateString();
            $dayOfWeek = Carbon::parse($date)->dayOfWeek;

            // Skip weekends (Fri=5, Sat=6)
            if (in_array($dayOfWeek, [5, 6])) continue;

            // 2-4 appointments per working day
            $apptCount = rand(2, 4);
            $usedTimes = [];

            for ($i = 0; $i < $apptCount; $i++) {
                $doctor  = $doctors[array_rand($doctors)];
                $patient = $patients[array_rand($patients)];
                $time    = $times[array_rand($times)];

                if (in_array("{$doctor->id}_{$time}", $usedTimes)) continue;
                $usedTimes[] = "{$doctor->id}_{$time}";

                $duration = $doctor->consultation_duration ?? 30;
                $endTime  = Carbon::parse($time)->addMinutes($duration)->format('H:i');

                // Past appointments mostly completed; future ones pending/confirmed
                if ($daysAgo > 0) {
                    $status = $statuses[array_rand($statuses)];
                } else {
                    $status = $daysAgo === 0 ? 'confirmed' : 'pending';
                }

                Appointment::create([
                    'doctor_id'       => $doctor->id,
                    'patient_id'      => $patient->id,
                    'date'            => $date,
                    'start_time'      => $time,
                    'end_time'        => $endTime,
                    'appointment_time' => $date . ' ' . $time,
                    'status'          => $status,
                    'source'          => $sources[array_rand($sources)],
                    'follow_up_due'   => $status === 'completed',
                    'completed_at'    => $status === 'completed' ? Carbon::parse($date . ' ' . $time) : null,
                    'no_show_at'      => $status === 'no_show'   ? Carbon::parse($date . ' ' . $time) : null,
                ]);

                $count++;
            }
        }

        $this->command->line("  ✓ {$count} appointments seeded");
    }

    // ── Leads ─────────────────────────────────────────────────────────────

    private function seedLeads(): void
    {
        $leadsData = [
            ['Ibrahim Khalil',   '+970591002001', 'ibrahim@example.com', 'contact_form', 'Dental Implants',   'new'],
            ['Fatima Dweik',     '+970591002002', null,                   'booking_form', 'Whitening',         'contacted'],
            ['Naser Qaddoumi',   '+970591002003', 'naser@example.com',   'whatsapp',     'Orthodontics',      'interested'],
            ['Lara Shurrab',     '+970591002004', null,                   'referral',     'Veneers',           'booked'],
            ['Wissam Abu Odeh',  '+970591002005', 'wissam@example.com',  'social_media', 'Implants',          'interested'],
            ['Hana Mansour',     '+970591002006', null,                   'survey',       'Whitening',         'new'],
            ['Rami Arafat',      '+970591002007', 'rami@example.com',    'contact_form', 'Root Canal',        'contacted'],
            ['Sahar Barghouthi', '+970591002008', null,                   'walk_in',      'Children Dentistry','new'],
            ['Tariq Tamimi',     '+970591002009', 'tariq@example.com',   'booking_form', 'Orthodontics',      'interested'],
            ['Basima Jubeh',     '+970591002010', null,                   'referral',     'Implants',          'new'],
            ['Ziad Shahwan',     '+970591002011', 'ziad@example.com',    'contact_form', 'Whitening',         'contacted'],
            ['Maha Sbitany',     '+970591002012', null,                   'whatsapp',     'Veneers',           'interested'],
            ['Kamal Odeh',       '+970591002013', 'kamal@example.com',   'social_media', 'Implants',          'lost'],
            ['Rula Awartani',    '+970591002014', null,                   'survey',       'Orthodontics',      'contacted'],
            ['Akram Nablusi',    '+970591002015', 'akram@example.com',   'referral',     'Whitening',         'new'],
            ['Dua Sammour',      '+970591002016', null,                   'contact_form', 'Implants',          'booked'],
            ['Fady Siryani',     '+970591002017', 'fady@example.com',    'booking_form', 'Root Canal',        'interested'],
            ['Rim Battat',       '+970591002018', null,                   'walk_in',      'Veneers',           'contacted'],
            ['Hisham Lubbad',    '+970591002019', 'hisham@example.com',  'whatsapp',     'Orthodontics',      'new'],
            ['Samar Zanoun',     '+970591002020', null,                   'social_media', 'Whitening',         'lost'],
        ];

        $count = 0;
        foreach ($leadsData as [$name, $phone, $email, $source, $service, $status]) {
            Lead::firstOrCreate(
                ['phone' => $phone],
                [
                    'name'             => $name,
                    'email'            => $email,
                    'source'           => $source,
                    'service_interest' => $service,
                    'status'           => $status,
                ]
            );
            $count++;
        }

        $this->command->line("  ✓ {$count} leads seeded");
    }

    // ── Dental Invoices ───────────────────────────────────────────────────

    private function seedInvoices(array $patients): void
    {
        $services = [
            ['Dental Implant (Upper)',       850.00, 1],
            ['Dental Implant (Lower)',       850.00, 1],
            ['Porcelain Crown',             350.00, 1],
            ['Teeth Whitening Session',      180.00, 1],
            ['Orthodontic Consultation',      80.00, 1],
            ['X-Ray Scan',                   45.00, 2],
            ['Consultation',                 60.00, 1],
            ['Root Canal Treatment',        400.00, 1],
            ['Scaling & Polishing',          90.00, 1],
            ['Composite Filling',           120.00, 2],
        ];

        $statuses = ['paid', 'paid', 'paid', 'issued', 'partially_paid', 'issued'];

        $count = 0;
        for ($i = 0; $i < 15; $i++) {
            $patient = $patients[array_rand($patients)];
            $status  = $statuses[array_rand($statuses)];

            $invoice = DentalInvoice::create([
                'patient_id'      => $patient->id,
                'currency'        => 'ILS',
                'discount_amount' => rand(0, 1) ? rand(20, 80) : 0,
                'tax_amount'      => 0,
                'subtotal'        => 0,
                'total'           => 0,
                'paid_amount'     => 0,
                'status'          => 'draft',
                'created_by'      => null,
            ]);

            // Add 1-3 line items
            $itemCount = rand(1, 3);
            for ($j = 0; $j < $itemCount; $j++) {
                $service = $services[array_rand($services)];
                DentalInvoiceItem::create([
                    'dental_invoice_id' => $invoice->id,
                    'description'       => $service[0],
                    'unit_price'        => $service[1],
                    'quantity'          => $service[2],
                    'discount'          => 0,
                    'total'             => $service[1] * $service[2],
                ]);
            }

            // Recalculate totals
            $invoice->recalculate();
            $invoice->refresh();

            // Record payments based on status
            if ($status === 'paid') {
                DentalPayment::create([
                    'dental_invoice_id' => $invoice->id,
                    'amount'            => $invoice->total,
                    'payment_date'      => Carbon::now()->subDays(rand(1, 30))->toDateString(),
                    'method'            => ['cash', 'card', 'bank_transfer'][rand(0, 2)],
                    'received_by'       => null,
                ]);
            } elseif ($status === 'partially_paid') {
                DentalPayment::create([
                    'dental_invoice_id' => $invoice->id,
                    'amount'            => round($invoice->total * 0.5, 2),
                    'payment_date'      => Carbon::now()->subDays(rand(1, 15))->toDateString(),
                    'method'            => 'cash',
                    'received_by'       => null,
                ]);
            }

            // Issue the invoice (moves from draft)
            if ($status !== 'draft') {
                $invoice->update(['status' => 'issued']);
                $invoice->syncStatus();
            }

            $count++;
        }

        $this->command->line("  ✓ {$count} invoices seeded");
    }
}
