<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_schedules(): void
    {
        $this->seed(RoleSeeder::class);
        $adminRole = Role::query()->where('name', 'Admin')->firstOrFail();
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $this->actingAs($admin)
            ->get('/admin/schedules')
            ->assertOk();
    }

    public function test_planner_can_access_schedules(): void
    {
        $this->seed(RoleSeeder::class);
        $plannerRole = Role::query()->where('name', 'Planner')->firstOrFail();
        $planner = User::factory()->create(['role_id' => $plannerRole->id]);

        $this->actingAs($planner)
            ->get('/admin/schedules')
            ->assertOk();
    }

    public function test_other_roles_cannot_access_schedules(): void
    {
        $this->seed(RoleSeeder::class);
        $financeRole = Role::query()->where('name', 'Finance')->firstOrFail();
        $financeUser = User::factory()->create(['role_id' => $financeRole->id]);

        $this->actingAs($financeUser)
            ->get('/admin/schedules')
            ->assertForbidden();
    }
}
