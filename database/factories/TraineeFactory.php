<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Enums\TraineeType;
use App\Models\Employer;
use App\Models\Trainee;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Trainee> */
class TraineeFactory extends Factory
{
    protected $model = Trainee::class;

    public function definition(): array
    {
        $names = [
            'محمد أحمد السيد',
            'فاطمة علي حسن',
            'عمرو خالد إبراهيم',
            'مريم مصطفى كامل',
            'حسام الدين فؤاد',
            'نور الهدى صابر',
        ];

        $nationalId = fake()->unique()->numerify('3#############');
        $gender = Gender::fromNationalId($nationalId) ?? Gender::Male;

        return [
            'national_id' => $nationalId,
            'full_name' => fake()->randomElement($names),
            'trainee_type' => TraineeType::Employee,
            'gender' => $gender,
            'birth_date' => fake()->dateTimeBetween('-55 years', '-18 years')->format('Y-m-d'),
            'phone' => fake()->numerify('01#########'),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->city().' - '.fake()->streetName(),
            'education_level_id' => null,
            'qualification' => fake()->randomElement(['بكالوريوس', 'ماجستير', 'دبلوم', 'ثانوية عامة']),
            'years_experience' => fake()->numberBetween(0, 30),
            'employer_id' => Employer::factory(),
            'job_title' => fake()->randomElement(['محاسب', 'مهندس', 'إداري', 'فني', 'معلم']),
            'job_grade_id' => null,
            'hire_date' => fake()->dateTimeBetween('-15 years', '-1 year')->format('Y-m-d'),
            'is_active' => true,
        ];
    }

    public function citizen(): static
    {
        return $this->state(fn () => [
            'trainee_type' => TraineeType::Citizen,
            'employer_id' => null,
            'job_title' => null,
            'job_grade_id' => null,
            'hire_date' => null,
            'years_experience' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
