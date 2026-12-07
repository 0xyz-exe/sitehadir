<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'date' => ['sometimes', 'date_format:Y-m-d'],
            'site' => ['sometimes', 'nullable', 'integer', 'exists:sites,id'],
        ]);
        $today = now()->toDateString();
        $date = $filters['date'] ?? $today;
        $siteId = $filters['site'] ?? null;

        $attendances = Attendance::with(['employee', 'site'])
            ->whereDate('attendance_date', $date)
            ->when($siteId, fn ($query) => $query->where('site_id', $siteId))
            ->latest('check_in_at')
            ->get();

        return view('attendance.index', [
            'employees' => Employee::with('site')->orderBy('employee_code')->get(),
            'sites' => Site::orderBy('name')->get(),
            'date' => $date,
            'siteId' => $siteId,
            'attendances' => $attendances,
            'todayCount' => Attendance::whereDate('attendance_date', $today)->count(),
            'checkedOutCount' => Attendance::whereDate('attendance_date', $today)
                ->whereNotNull('check_out_at')
                ->count(),
        ]);
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $data = $request->validate(['employee_id' => ['required', 'integer', 'exists:employees,id']]);
        $employee = Employee::findOrFail($data['employee_id']);
        $now = now();

        try {
            Attendance::create([
                'employee_id' => $employee->id,
                'site_id' => $employee->site_id,
                'attendance_date' => $now->toDateString(),
                'check_in_at' => $now,
            ]);
        } catch (UniqueConstraintViolationException) {
            return back()->with('error', 'Karyawan ini sudah absen masuk hari ini.');
        }

        return back()->with('success', "Absen masuk berhasil: {$employee->full_name} ({$employee->employee_code}).");
    }

    public function checkOut(Request $request): RedirectResponse
    {
        $data = $request->validate(['employee_id' => ['required', 'integer', 'exists:employees,id']]);
        $now = now();
        $updated = Attendance::where('employee_id', $data['employee_id'])
            ->whereDate('attendance_date', $now->toDateString())
            ->whereNull('check_out_at')
            ->where('check_in_at', '<=', $now)
            ->update(['check_out_at' => $now, 'updated_at' => $now]);

        if (! $updated) {
            return back()->with('error', 'Absen pulang gagal. Pastikan sudah absen masuk hari ini dan belum absen pulang.');
        }

        $employee = Employee::findOrFail($data['employee_id']);

        return back()->with('success', "Absen pulang berhasil: {$employee->full_name} ({$employee->employee_code}).");
    }
}
