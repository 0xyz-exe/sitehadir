<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_demo_seed_contains_six_employees_across_two_sites(): void
    {
        $this->assertSame(6, Employee::count());
        $this->assertSame(2, Site::count());
    }

    public function test_history_rejects_invalid_filters(): void
    {
        $this->from('/')->get('/?date=not-a-date')->assertRedirect('/')->assertSessionHasErrors('date');
        $this->from('/')->get('/?site=999999')->assertRedirect('/')->assertSessionHasErrors('site');
    }

    public function test_employee_can_check_in_and_site_and_time_are_server_generated(): void
    {
        $employee = Employee::first();
        $this->travelTo(now()->setDate(2026, 12, 7)->setTime(8, 30));

        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id, 'attendance_date' => '2000-01-01', 'site_id' => 999])
            ->assertSessionHas('success');

        $attendance = Attendance::sole();
        $this->assertSame($employee->site_id, $attendance->site_id);
        $this->assertSame('2026-12-07', $attendance->attendance_date->toDateString());
        $this->assertSame('08:30', $attendance->check_in_at->format('H:i'));
    }

    public function test_duplicate_check_in_is_rejected_by_database_constraint(): void
    {
        $employee = Employee::first();
        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id])->assertSessionHas('success');
        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id])->assertSessionHas('error');
        $this->assertSame(1, Attendance::count());
    }

    public function test_check_out_requires_check_in_and_can_only_happen_once(): void
    {
        $employee = Employee::first();
        $this->post(route('attendance.check-out'), ['employee_id' => $employee->id])->assertSessionHas('error');
        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id])->assertSessionHas('success');
        $this->post(route('attendance.check-out'), ['employee_id' => $employee->id])->assertSessionHas('success');
        $this->post(route('attendance.check-out'), ['employee_id' => $employee->id])->assertSessionHas('error');
        $this->assertNotNull(Attendance::sole()->check_out_at);
    }

    public function test_invalid_employee_identifier_is_rejected(): void
    {
        $this->from('/')->post(route('attendance.check-in'), ['employee_id' => 999999])->assertRedirect('/')->assertSessionHasErrors('employee_id');
    }

    public function test_check_in_on_a_new_jakarta_day_is_allowed(): void
    {
        $employee = Employee::first();
        $this->travelTo(now()->setDate(2026, 12, 7)->setTime(23, 59));
        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);
        $this->travelTo(now()->addMinute());
        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id])->assertSessionHas('success');
        $this->assertSame(2, Attendance::count());
    }

    public function test_history_filters_by_date_and_site_and_empty_state(): void
    {
        $employee = Employee::first();
        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);
        $this->get('/?date='.now()->toDateString().'&site='.$employee->site_id)
            ->assertOk()->assertSee($employee->full_name)->assertSee('Riwayat presensi');
        $this->get('/?date=2000-01-01&site='.$employee->site_id)
            ->assertOk()->assertSee('Belum ada catatan presensi');
    }

    public function test_landing_page_and_csrf_protected_operations_load(): void
    {
        $this->get('/')->assertOk()->assertSee('SiteHadir')->assertSee('Absen masuk');
    }
}
