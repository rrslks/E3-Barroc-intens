<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\MaintenanceRequest;
use App\Models\Role;
use App\Models\Schedule;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ScheduleConflictTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_it_rejects_overlapping_schedules_for_the_same_technician(): void
    {
        $maintenanceRole = Role::create(['name' => 'Maintenance']);
        $technician = User::factory()->create(['role_id' => $maintenanceRole->id]);
        $requester = User::factory()->create(['role_id' => $maintenanceRole->id]);
        $company = Company::create(['company_name' => 'Example Company']);

        $request = MaintenanceRequest::create([
            'company_id' => $company->id,
            'user_id' => $requester->id,
            'description' => 'A machine needs repair.',
            'status' => 'open',
        ]);

        $firstWorkOrder = WorkOrder::create([
            'maintenance_request_id' => $request->id,
            'technician_id' => $technician->id,
            'activities' => 'Inspect machine',
            'status' => 'planned',
        ]);

        $secondWorkOrder = WorkOrder::create([
            'maintenance_request_id' => $request->id,
            'technician_id' => $technician->id,
            'activities' => 'Repair machine',
            'status' => 'planned',
        ]);

        $schedule = Schedule::create([
            'work_order_id' => $firstWorkOrder->id,
            'technician_id' => $technician->id,
            'start_time' => '2026-12-15 09:00:00',
            'end_time' => '2026-12-15 10:00:00',
        ]);

        $this->assertFalse(
            Schedule::hasTechnicianConflict(
                (int) $technician->id,
                '2026-12-15 10:00:00',
                '2026-12-15 11:00:00',
            ),
        );

        try {
            Schedule::create([
                'work_order_id' => $secondWorkOrder->id,
                'technician_id' => $technician->id,
                'start_time' => '2026-12-15 09:30:00',
                'end_time' => '2026-12-15 10:30:00',
            ]);

            $this->fail('The overlapping schedule should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertSame(
                'Deze monteur is al ingepland tijdens dit tijdvak.',
                $exception->errors()['technician_id'][0],
            );
        }

        $this->assertDatabaseCount('schedules', 1);

        $schedule->update([
            'start_time' => '2026-12-16 11:00:00',
            'end_time' => '2026-12-16 12:00:00',
        ]);

        $firstWorkOrder->refresh();

        $this->assertSame(
            $schedule->technician_id,
            $firstWorkOrder->technician_id,
        );

        $this->assertSame(
            '2026-12-16',
            $firstWorkOrder->date->toDateString(),
        );
    }
}
