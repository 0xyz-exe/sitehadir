<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->query('date', now()->toDateString());
        $siteId = $request->query('site');
        $query = Attendance::with(['employee', 'site'])->whereDate('attendance_date', $date);
        if ($siteId) {
            $query->where('site_id', $siteId);
        }

        return view('attendance.index', [
            'employees' => Employee::with('site')->orderBy('employee_code')->get(),
            'sites' => Site::orderBy('name')->get(),
            'date' => $date,
            'siteId' => $siteId,
            'attendances' => $query->latest('check_in_at')->get(),
            'todayCount' => Attendance::whereDate('attendance_date', now()->toDateString())->count(),
            'checkedOutCount' => Attendance::whereDate('attendance_date', now()->toDateString())->whereNotNull('check_out_at')->count(),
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
        } catch (QueryException $exception) {
            if (! str_contains(strtolower($exception->getMessage()), 'unique')) {
                throw $exception;
            }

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
