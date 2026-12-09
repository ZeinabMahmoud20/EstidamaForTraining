<?php

namespace Tests\Feature;

use App\Models\Employer;
use App\Models\Trainee;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guests_are_redirected_from_employers(): void
    {
        $this->get(route('employers.index'))->assertRedirect(route('login'));
    }

    public function test_user_without_permission_cannot_access_employers(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('employers.index'))
            ->assertForbidden();
    }

    public function test_trainee_manager_can_view_employers_but_cannot_manage_them(): void
    {
        $employer = Employer::factory()->create();

        $this->actingAs($this->actor(['TRAINEES_MANAGE']))
            ->get(route('employers.index'))
            ->assertOk();

        $this->actingAs($this->actor(['TRAINEES_MANAGE']))
            ->get(route('employers.show', $employer))
            ->assertOk();

        $this->actingAs($this->actor(['TRAINEES_MANAGE']))
            ->get(route('employers.create'))
            ->assertForbidden();
    }

    public function test_employers_can_be_listed_with_employee_counts_and_sorted(): void
    {
        $most = Employer::factory()->create(['name' => 'جهة الأكثر']);
        $middle = Employer::factory()->create(['name' => 'جهة الوسط']);
        $least = Employer::factory()->create(['name' => 'جهة الأقل']);

        Trainee::factory()->count(2)->create(['employer_id' => $most->id]);
        Trainee::factory()->create(['employer_id' => $middle->id]);

        $this->actingAs($this->actor(['EMPLOYERS_MANAGE']))
            ->get(route('employers.index'))
            ->assertOk()
            ->assertSee('2 موظف')
            ->assertSeeInOrder(['جهة الأكثر', 'جهة الوسط', 'جهة الأقل']);

        $this->actingAs($this->actor(['EMPLOYERS_MANAGE']))
            ->get(route('employers.index', ['sort' => 'employees_desc']))
            ->assertOk()
            ->assertSeeInOrder(['جهة الأكثر', 'جهة الوسط', 'جهة الأقل']);

        $this->actingAs($this->actor(['EMPLOYERS_MANAGE']))
            ->get(route('employers.index', ['sort' => 'employees_asc']))
            ->assertOk()
            ->assertSeeInOrder(['جهة الأقل', 'جهة الوسط', 'جهة الأكثر']);

        $this->actingAs($this->actor(['EMPLOYERS_MANAGE']))
            ->get(route('employers.index', ['sort' => 'name']))
            ->assertOk()
            ->assertSeeInOrder(['جهة الأقل', 'جهة الأكثر', 'جهة الوسط']);
    }

    public function test_employer_can_be_created_updated_and_deleted(): void
    {
        $response = $this->actingAs($this->actor(['EMPLOYERS_MANAGE']))
            ->post(route('employers.store'), [
                'name' => 'جهة عمل جديدة',
                'phone' => '01000000000',
                'address' => 'القاهرة',
                'latitude' => 30.0444,
                'longitude' => 31.2357,
                'is_active' => 1,
            ]);

        $employer = Employer::where('name', 'جهة عمل جديدة')->firstOrFail();

        $response->assertRedirect(route('employers.show', $employer));
        $this->assertDatabaseHas('employers', [
            'id' => $employer->id,
            'name' => 'جهة عمل جديدة',
            'is_active' => 1,
        ]);

        $this->actingAs($this->actor(['EMPLOYERS_MANAGE']))
            ->put(route('employers.update', $employer), [
                'name' => 'جهة عمل محدثة',
                'phone' => '01111111111',
                'address' => 'الجيزة',
                'latitude' => 30.0131,
                'longitude' => 31.2089,
                'is_active' => 0,
            ])
            ->assertRedirect(route('employers.show', $employer));

        $this->assertDatabaseHas('employers', [
            'id' => $employer->id,
            'name' => 'جهة عمل محدثة',
            'is_active' => 0,
        ]);

        $this->actingAs($this->actor(['EMPLOYERS_MANAGE']))
            ->delete(route('employers.destroy', $employer))
            ->assertRedirect(route('employers.index'));

        $this->assertDatabaseMissing('employers', ['id' => $employer->id]);
    }

    public function test_employer_with_employees_cannot_be_deleted(): void
    {
        $employer = Employer::factory()->create();
        Trainee::factory()->create(['employer_id' => $employer->id]);

        $this->actingAs($this->actor(['EMPLOYERS_MANAGE']))
            ->delete(route('employers.destroy', $employer))
            ->assertRedirect(route('employers.show', $employer))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('employers', ['id' => $employer->id]);
    }

    public function test_employer_validation_requires_unique_name_and_both_coordinates(): void
    {
        Employer::factory()->create(['name' => 'جهة مكررة']);

        $this->actingAs($this->actor(['EMPLOYERS_MANAGE']))
            ->post(route('employers.store'), [
                'name' => 'جهة مكررة',
                'latitude' => 30.0444,
                'is_active' => 1,
            ])
            ->assertSessionHasErrors(['name', 'latitude']);
    }

    public function test_map_data_returns_only_employers_with_coordinates_and_employee_counts(): void
    {
        $mapped = Employer::factory()->create([
            'name' => 'جهة على الخريطة',
            'latitude' => 30.0444,
            'longitude' => 31.2357,
        ]);
        Employer::factory()->create([
            'name' => 'جهة بدون إحداثيات',
            'latitude' => null,
            'longitude' => null,
        ]);
        Employer::factory()->create([
            'name' => 'جهة بدون متدربين',
            'latitude' => 31.2001,
            'longitude' => 29.9187,
        ]);

        Trainee::factory()->count(3)->create(['employer_id' => $mapped->id]);
        Trainee::factory()->citizen()->create(['employer_id' => null]);

        $this->actingAs($this->actor(['EMPLOYERS_MANAGE']))
            ->get(route('employers.map-data'))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'جهة على الخريطة')
            ->assertJsonPath('data.0.employees_count', 3);
    }

    /**
     * @param  array<int, string>  $permissions
     */
    private function actor(array $permissions = ['EMPLOYERS_MANAGE']): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo($permissions);

        return $user;
    }
}
