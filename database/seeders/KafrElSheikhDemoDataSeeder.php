<?php

namespace Database\Seeders;

use App\Enums\TraineeType;
use App\Models\Employer;
use App\Models\Trainee;
use Illuminate\Database\Seeder;

/**
 * Demo employers/employee-trainees for the dashboard density map.
 * All coordinates are inside Kafr El-Sheikh governorate, Egypt.
 * Idempotent: safe to run repeatedly.
 */
class KafrElSheikhDemoDataSeeder extends Seeder
{
    /**
     * @var list<array{name: string, address: string, latitude: float, longitude: float, employees: int}>
     */
    private const EMPLOYERS = [
        ['name' => 'شركة كفر الشيخ لمضارب الأرز', 'address' => 'شارع الجيش، كفر الشيخ', 'latitude' => 31.111667, 'longitude' => 30.945833, 'employees' => 9],
        ['name' => 'مصنع دسوق للسكر', 'address' => 'المنطقة الصناعية، دسوق', 'latitude' => 31.133300, 'longitude' => 30.650000, 'employees' => 7],
        ['name' => 'شركة فوه للتصدير', 'address' => 'شارع بورسعيد، فوه', 'latitude' => 31.203258, 'longitude' => 30.550354, 'employees' => 6],
        ['name' => 'مصايد البرلس', 'address' => 'كورنيش بلطيم، البرلس', 'latitude' => 31.599167, 'longitude' => 31.091667, 'employees' => 5],
        ['name' => 'مدارس الرياض الخاصة', 'address' => 'مدينة الرياض', 'latitude' => 31.236546, 'longitude' => 30.945347, 'employees' => 4],
        ['name' => 'شركة سيدي سالم للصناعات الغذائية', 'address' => 'طريق سيدي سالم الزراعي', 'latitude' => 31.272352, 'longitude' => 30.780809, 'employees' => 4],
        ['name' => 'معهد قلين التكنولوجي', 'address' => 'وسط مدينة قلين', 'latitude' => 31.046390, 'longitude' => 30.854581, 'employees' => 3],
        ['name' => 'مصنع مطوبس للأسماك', 'address' => 'المنطقة الصناعية، مطوبس', 'latitude' => 31.291667, 'longitude' => 30.522222, 'employees' => 2],
        ['name' => 'مصنع بيلا للبلاستيك', 'address' => 'مدينة بيلا', 'latitude' => 31.174659, 'longitude' => 31.220434, 'employees' => 2],
        ['name' => 'جمعية الحامول الزراعية', 'address' => 'طريق الحامول', 'latitude' => 31.310000, 'longitude' => 31.142222, 'employees' => 1],
    ];

    private const NAMES = [
        'محمد أحمد السيد', 'فاطمة علي حسن', 'عمرو خالد إبراهيم', 'مريم مصطفى كامل',
        'حسام الدين فؤاد', 'نور الهدى صابر', 'كريم محمد عبد الله', 'سارة إبراهيم عوض',
    ];

    private const JOB_TITLES = ['موظف إداري', 'فني', 'محاسب', 'مهندس', 'مشرف'];

    public function run(): void
    {
        foreach (self::EMPLOYERS as $employerIndex => $data) {
            $employer = Employer::updateOrCreate(
                ['name' => $data['name']],
                [
                    'address' => $data['address'],
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'is_active' => true,
                ]
            );

            for ($employee = 1; $employee <= $data['employees']; $employee++) {
                // Deterministic 14-digit national IDs keep the seeder idempotent.
                $nationalId = '2990'
                    .str_pad((string) ($employerIndex + 1), 2, '0', STR_PAD_LEFT)
                    .'12'
                    .str_pad((string) $employee, 5, '0', STR_PAD_LEFT)
                    .'1';

                Trainee::updateOrCreate(
                    ['national_id' => $nationalId],
                    [
                        'full_name' => self::NAMES[($employerIndex + $employee) % count(self::NAMES)],
                        'trainee_type' => TraineeType::Employee->value,
                        'phone' => '010'.str_pad((string) (($employerIndex + 1) * 100000 + $employee), 8, '0', STR_PAD_LEFT),
                        'employer_id' => $employer->id,
                        'job_title' => self::JOB_TITLES[$employee % count(self::JOB_TITLES)],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
