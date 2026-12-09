<?php

namespace Tests\Feature;

use App\Enums\TraineeType;
use App\Models\Course;
use App\Models\CourseSession;
use App\Models\Employer;
use App\Models\Enrollment;
use App\Models\Nomination;
use App\Models\Trainee;
use App\Models\User;
use Database\Seeders\KafrElSheikhDemoDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_dashboard_shows_density_map_for_employer_viewers(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));

        $user = User::factory()->create();
        $user->givePermissionTo('TRAINEES_MANAGE');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('trainee-density-map', false)
            ->assertSee(route('employers.map-data'), false);
    }

    public function test_dashboard_hides_density_map_without_map_permissions(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo('COURSES_VIEW');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('trainee-density-map', false)
            ->assertDontSee(route('employers.map-data'), false);
    }

    public function test_dashboard_breaks_down_beneficiaries_by_type_and_programs(): void
    {
        $employee = Trainee::factory()->create();
        $citizen = Trainee::factory()->citizen()->create();

        $sharedCourse = Course::factory()->create();
        $citizenOnlyCourse = Course::factory()->create();

        $sharedSession = CourseSession::factory()->create(['course_id' => $sharedCourse->id]);
        $citizenSession = CourseSession::factory()->create(['course_id' => $citizenOnlyCourse->id]);

        $this->enroll($employee, $sharedSession);
        $this->enroll($citizen, $sharedSession);
        $this->enroll($citizen, $citizenSession);

        $user = User::factory()->create();
        $user->givePermissionTo(['TRAINEES_MANAGE', 'COURSES_VIEW']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder(['إجمالي المستفيدين', 'عدد المستفيدين', 'إجمالي البرامج التدريبية'])
            ->assertSee('المواطنون')
            ->assertSee('عدد البرامج')
            ->assertViewHas('beneficiaries', fn (array $beneficiaries): bool => $beneficiaries['total'] === 2
                && $beneficiaries['employees'] === 1
                && $beneficiaries['employeePrograms'] === 1
                && $beneficiaries['citizens'] === 1
                && $beneficiaries['citizenPrograms'] === 2);
    }

    private function enroll(Trainee $trainee, CourseSession $session): void
    {
        $nomination = Nomination::factory()->approved()->create([
            'trainee_id' => $trainee->id,
            'session_id' => $session->id,
        ]);

        Enrollment::factory()->create(['nomination_id' => $nomination->id]);
    }

    public function test_kafr_el_sheikh_demo_map_data_is_in_range_and_idempotent(): void
    {
        $this->seed(KafrElSheikhDemoDataSeeder::class);

        $this->assertDatabaseCount('employers', 10);
        $this->assertSame(43, Trainee::where('trainee_type', TraineeType::Employee->value)->count());

        // Every demo employer is inside Kafr El-Sheikh governorate.
        $this->assertSame(0, Employer::whereNotBetween('latitude', [30.9, 31.7])->count());
        $this->assertSame(0, Employer::whereNotBetween('longitude', [30.4, 31.3])->count());

        $user = User::factory()->create();
        $user->givePermissionTo('EMPLOYERS_MANAGE');

        $response = $this->actingAs($user)
            ->get(route('employers.map-data'))
            ->assertOk()
            ->assertJsonCount(10, 'data');

        $this->assertSame(43, collect($response->json('data'))->sum('employees_count'));

        // Running the seeder again must not duplicate rows.
        $this->seed(KafrElSheikhDemoDataSeeder::class);

        $this->assertDatabaseCount('employers', 10);
        $this->assertSame(43, Trainee::count());
    }
}
