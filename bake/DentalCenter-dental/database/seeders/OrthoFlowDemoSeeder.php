<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Category;
use App\Models\CategoryTranslation;
use App\Models\Doctor;
use App\Models\DoctorTranslation;
use App\Models\Patient;
use App\Models\Schedule;
use App\Models\Services;
use App\Models\ServicesTranslation;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data for OrthoFlow: branches API, bookable orthodontic services, doctor linkage,
 * and appointments with related_service_id (clinical / imaging queue).
 *
 * Safe to run multiple times. Run: php artisan db:seed --class=OrthoFlowDemoSeeder
 */
class OrthoFlowDemoSeeder extends Seeder
{
    public const DEMO_SOURCE = 'orthoflow_demo';

    public function run(): void
    {
        $this->command->info('Seeding OrthoFlow demo (branches, services, doctor, appointments)...');

        DB::beginTransaction();
        try {
            $category = $this->ensureCategory();
            $this->seedBranches();
            $services = $this->seedOrthodonticServices($category);
            $doctor   = $this->ensureDemoDoctor();
            $this->linkAllBookableDoctorsToAllBookableServices();
            $this->ensureWeeklySchedulesForAllBookableDoctors();
            $patient = $this->ensureDemoPatient();
            $this->seedClinicalAppointments($doctor, $patient, $services);

            DB::commit();
            $this->command->info('✓ OrthoFlow demo seeded.');
            $this->command->table(
                ['Entity', 'Count / note'],
                [
                    ['Branches',       (string) Branch::query()->where('status', true)->count()],
                    ['Ortho services', (string) count($services)],
                    ['Demo doctor',    $doctor->slug],
                    ['Demo appointments (today+upcoming)', (string) Appointment::query()->where('source', self::DEMO_SOURCE)->count()],
                ]
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('OrthoFlowDemoSeeder failed: ' . $e->getMessage());
            throw $e;
        }
    }

    private function ensureCategory(): Category
    {
        $existing = Category::query()
            ->whereHas('translations', function ($q) {
                $q->where('locale', 'en')->where('name', 'Orthodontics (OrthoFlow)');
            })
            ->first();

        if ($existing) {
            return $existing;
        }

        $category = Category::create([
            'is_translatable' => true,
            'status'          => true,
            'isFeatured'      => false,
            'order'           => '90',
        ]);

        CategoryTranslation::create([
            'category_id'      => $category->id,
            'locale'           => 'en',
            'name'             => 'Orthodontics (OrthoFlow)',
            'meta_keywords'    => null,
            'meta_description' => null,
        ]);
        CategoryTranslation::create([
            'category_id'      => $category->id,
            'locale'           => 'ar',
            'name'             => 'تقويم الأسنان (أورثوفلو)',
            'meta_keywords'    => null,
            'meta_description' => null,
        ]);

        return $category;
    }

    private function seedBranches(): void
    {
        $rows = [
            [
                'phone'   => '+970599000001',
                'title'   => 'DentalCenter — Ramallah',
                'address' => 'Main St., Ramallah',
                'manager' => 'Demo Manager',
                'order'   => '1',
            ],
            [
                'phone'   => '+970599000002',
                'title'   => 'DentalCenter — Nablus',
                'address' => 'City Center, Nablus',
                'manager' => 'Demo Manager',
                'order'   => '2',
            ],
        ];

        foreach ($rows as $row) {
            Branch::firstOrCreate(
                ['phone' => $row['phone']],
                [
                    'title'   => $row['title'],
                    'address' => $row['address'],
                    'manager' => $row['manager'],
                    'order'   => $row['order'],
                    'status'  => true,
                ]
            );
        }

        $this->command->line('  ✓ branches');
    }

    /**
     * @return list<Services>
     */
    private function seedOrthodonticServices(Category $category): array
    {
        $defs = [
            [
                'slug'             => 'orthoflow-consultation',
                'price'            => 80,
                'duration_minutes' => 45,
                'order'            => '10',
                'en'               => [
                    'title'              => 'Orthodontic consultation',
                    'short_description'  => 'Clinical assessment and treatment planning.',
                    'description'        => 'Full orthodontic consultation including bite review.',
                ],
                'ar' => [
                    'title'              => 'استشارة تقويم أسنان',
                    'short_description'  => 'تقييم سريري وخطة علاج.',
                    'description'        => 'استشارة تقويم شاملة مع مراجعة الإطباق.',
                ],
            ],
            [
                'slug'             => 'orthoflow-aligners',
                'price'            => 3500,
                'duration_minutes' => 30,
                'order'            => '11',
                'en'               => [
                    'title'              => 'Clear aligners — records',
                    'short_description'  => 'Scans and records for aligner therapy.',
                    'description'        => 'Intraoral scan and clinical records session.',
                ],
                'ar' => [
                    'title'              => 'تقويم شفاف — قياسات',
                    'short_description'  => 'مسح وفحوصات للعلاج بالمحاذاة الشفافة.',
                    'description'        => 'جلسة مسح داخل الفم وسجلات سريرية.',
                ],
            ],
            [
                'slug'             => 'orthoflow-braces-adjustment',
                'price'            => 120,
                'duration_minutes' => 30,
                'order'            => '12',
                'en'               => [
                    'title'              => 'Braces adjustment',
                    'short_description'  => 'Routine fixed appliance visit.',
                    'description'        => 'Wire change and progress check.',
                ],
                'ar' => [
                    'title'              => 'تعديل تقويم ثابت',
                    'short_description'  => 'زيارة روتينية للجهاز الثابت.',
                    'description'        => 'تغيير سلك ومتابعة التقدم.',
                ],
            ],
        ];

        $out = [];
        foreach ($defs as $def) {
            $service = Services::firstOrCreate(
                ['slug' => $def['slug']],
                [
                    'category_id'       => $category->id,
                    'status'            => true,
                    'is_bookable'       => true,
                    'isFeatured'        => true,
                    'is_translatable'   => true,
                    'price'             => $def['price'],
                    'duration_minutes'  => $def['duration_minutes'],
                    'order'             => $def['order'],
                ]
            );

            foreach (['en', 'ar'] as $locale) {
                ServicesTranslation::updateOrCreate(
                    [
                        'services_id' => $service->id,
                        'locale'      => $locale,
                    ],
                    $def[$locale]
                );
            }

            $out[] = $service->fresh(['translations']);
        }

        $this->command->line('  ✓ orthodontic services');

        return $out;
    }

    private function ensureDemoDoctor(): Doctor
    {
        $doctor = Doctor::query()
            ->where('slug', 'orthoflow-clinical-dr')
            ->first();

        if ($doctor) {
            return $doctor;
        }

        $doctor = Doctor::create([
            'slug'                  => 'orthoflow-clinical-dr',
            'experience_years'      => 10,
            'consultation_duration' => 45,
            'status'                => true,
            'is_bookable'           => true,
        ]);

        foreach (['en', 'ar'] as $locale) {
            $payload = $locale === 'en'
                ? [
                    'name'      => 'Dr. OrthoFlow Demo',
                    'title'     => 'Dr.',
                    'specialty' => 'Orthodontics',
                    'bio'       => 'Dedicated demo profile for OrthoFlow clinical and booking UIs.',
                ]
                : [
                    'name'      => 'د. أورثوفلو (تجريبي)',
                    'title'     => 'د.',
                    'specialty' => 'تقويم الأسنان',
                    'bio'       => 'ملف تجريبي لعرض لوحة الطبيب وحجز أورثوفلو.',
                ];

            DoctorTranslation::firstOrCreate(
                ['doctor_id' => $doctor->id, 'locale' => $locale],
                $payload
            );
        }

        foreach ([0, 1, 2, 3, 4] as $day) {
            Schedule::firstOrCreate(
                [
                    'scheduleable_type' => Doctor::class,
                    'scheduleable_id'   => $doctor->id,
                    'day_of_week'       => $day,
                ],
                [
                    'start_time'  => '08:00',
                    'end_time'    => '18:00',
                    'duration'    => 45,
                    'buffer_time' => 5,
                ]
            );
        }

        $this->command->line('  ✓ demo doctor + schedule');

        return $doctor;
    }

    /**
     * Demo UX: every active bookable doctor appears for every active bookable service
     * (avoids an empty doctor step when the patient picks a treatment with no prior pivot rows).
     */
    private function linkAllBookableDoctorsToAllBookableServices(): void
    {
        $serviceIds = Services::query()->status()->bookable()->pluck('id')->all();
        if ($serviceIds === []) {
            $this->command->warn('  ! no bookable services — skipped doctor_service links');

            return;
        }

        $count = 0;
        foreach (Doctor::query()->active()->bookable()->cursor() as $doctor) {
            $doctor->services()->syncWithoutDetaching($serviceIds);
            $count++;
        }

        $this->command->line("  ✓ doctor_service links ({$count} doctors ↔ " . count($serviceIds) . ' services)');
    }

    /**
     * Every bookable doctor gets Sun–Sat hours so any date in the OrthoFlow picker can return slots.
     */
    private function ensureWeeklySchedulesForAllBookableDoctors(): void
    {
        foreach (Doctor::query()->active()->bookable()->cursor() as $doctor) {
            $duration = max(15, (int) ($doctor->consultation_duration ?? 45));
            foreach (range(0, 6) as $dayOfWeek) {
                Schedule::firstOrCreate(
                    [
                        'scheduleable_type' => Doctor::class,
                        'scheduleable_id'   => $doctor->id,
                        'day_of_week'       => $dayOfWeek,
                    ],
                    [
                        'start_time'  => '09:00',
                        'end_time'    => '17:00',
                        'duration'    => $duration,
                        'buffer_time' => 10,
                    ]
                );
            }
        }

        $this->command->line('  ✓ weekly schedules (Sun–Sat) for all bookable doctors');
    }

    private function ensureDemoPatient(): Patient
    {
        return Patient::firstOrCreate(
            ['phone' => '+970599009999'],
            [
                'name'               => 'OrthoFlow Demo Patient',
                'email'              => 'orthoflow.demo@example.com',
                'gender'             => 'female',
                'birth_date'         => '1995-01-01',
                'status'             => 'active',
                'password'           => Hash::make('patient123'),
                'preferred_language' => 'ar',
            ]
        );
    }

    /**
     * @param  list<Services>  $services
     */
    private function seedClinicalAppointments(Doctor $doctor, Patient $patient, array $services): void
    {
        Appointment::withTrashed()
            ->where('source', self::DEMO_SOURCE)
            ->forceDelete();

        $today     = Carbon::today();
        $duration  = (int) ($doctor->consultation_duration ?? 45);
        $serviceIds = array_values(array_map(fn (Services $s) => $s->id, $services));

        $slots = [
            [$today->toDateString(), '09:00', Appointment::STATUS_CONFIRMED],
            [$today->toDateString(), '11:00', Appointment::STATUS_CONFIRMED],
            [$today->toDateString(), '14:30', Appointment::STATUS_PENDING],
            [$today->copy()->addDay()->toDateString(), '10:00', Appointment::STATUS_CONFIRMED],
            [$today->copy()->addDays(2)->toDateString(), '15:00', Appointment::STATUS_PENDING],
            [$today->copy()->addDays(3)->toDateString(), '09:30', Appointment::STATUS_CONFIRMED],
        ];

        $n = 0;
        foreach ($slots as [$date, $start, $status]) {
            $relatedId = $serviceIds[$n % count($serviceIds)];
            $end       = Carbon::parse($start)->addMinutes($duration)->format('H:i');

            Appointment::create([
                'doctor_id'          => $doctor->id,
                'patient_id'         => $patient->id,
                'consultant_id'      => null,
                'related_service_id' => $relatedId,
                'date'               => $date,
                'start_time'         => $start,
                'end_time'           => $end,
                'appointment_time'   => $date . ' ' . $start,
                'status'             => $status,
                'source'             => self::DEMO_SOURCE,
                'follow_up_due'      => false,
                'notes'              => 'Seeded for OrthoFlow clinical overview.',
                'status_history'     => [
                    [
                        'status'    => $status,
                        'timestamp' => now()->toIso8601String(),
                        'note'      => 'OrthoFlowDemoSeeder',
                    ],
                ],
            ]);
            $n++;
        }

        $this->command->line("  ✓ {$n} clinical appointments");
    }
}
