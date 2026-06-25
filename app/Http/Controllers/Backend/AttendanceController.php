<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Attendance;
use App\Models\Admin\Website;
use App\Models\User;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $todayAttendance = Attendance::where('user_id', auth()->id())
        ->whereDate('attendance_date', today())
        ->first();

        $attendances = Attendance::where('user_id', auth()->id())
            ->latest()
            ->get();
        $website = Website::latest()->first();

        return view('backend.pages.humman-resourse.attendance', compact('todayAttendance', 'attendances','website'));
        }
// All attendance list (Admin)
    public function index_all()
    {
        $attendances = Attendance::with('user.branch')
            ->latest()
            ->get();

        return view('backend.attendance.all', compact('attendances'));
    }

public function Checkin(Request $request)
{
    $userId = auth()->id();

    $exists = Attendance::where('user_id', $userId)
        ->whereDate('attendance_date', today())
        ->first();

    if ($exists) {
        return redirect()->back()
            ->with('error', 'You already checked in today.');
    }

    $imageName = null;

    if ($request->hasFile('checkin_image')) {
        $image = $request->file('checkin_image');
        $imageName = time().'_checkin.'.$image->getClientOriginalExtension();
        $image->move(public_path('attendance'), $imageName);
    }

    $now = Carbon::now();
    $officeTime = Carbon::createFromTime(9, 0, 0);

    $status = 'Present';
    $lateStatus = false;
    $lateMinutes = 0;

    if ($now->gt($officeTime)) {
        $status = 'Late';
        $lateStatus = true;
        $lateMinutes = $officeTime->diffInMinutes($now);
    }

    Attendance::create([
        'user_id' => $userId,
        'attendance_date' => date('Y-m-d'),
        'check_in' => date('H:i:s'),
        'status' => $status,
        'late_status' => $lateStatus,
        'late_minutes' => $lateMinutes,

        'checkin_image' => $imageName,
        'checkin_latitude' => $request->latitude,
        'checkin_longitude' => $request->longitude,
    ]);

    return redirect()->back()
        ->with('success', 'Check-in successful.');
}

    // Check Out
    public function Checkout(Request $request)
{
    $userId = auth()->id();

    $attendance = Attendance::where('user_id', $userId)
        ->whereDate('attendance_date', today())
        ->first();

    if (!$attendance) {
        return redirect()->back()
            ->with('error', 'Please check-in first.');
    }

    if ($attendance->check_out) {
        return redirect()->back()
            ->with('error', 'Already checked out.');
    }

    $imageName = null;

    if ($request->hasFile('checkout_image')) {
        $image = $request->file('checkout_image');
        $imageName = time().'_checkout.'.$image->getClientOriginalExtension();
        $image->move(public_path('attendance'), $imageName);
    }

    $checkIn = Carbon::parse($attendance->check_in);
    $checkOut = Carbon::now();

    $workDuration = $checkIn->diff($checkOut)->format('%h Hours %i Minutes');

    $attendance->update([
        'check_out' => date('H:i:s'),
        'work_duration' => $workDuration,

        'checkout_image' => $imageName,
        'checkout_latitude' => $request->latitude,
        'checkout_longitude' => $request->longitude,
    ]);

    return redirect()->back()
        ->with('success', 'Check-out successful.');
}

    // Edit attendance
    public function edit($id)
    {
        $attendance = Attendance::findOrFail($id);

        return view('backend.attendance.edit', compact('attendance'));
    }

    // View attendance details
    public function show($id)
    {
        $attendance = Attendance::with('user')
            ->findOrFail($id);

        return view('backend.attendance.view', compact('attendance'));
    }

    // Update attendance
   public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $officeStart = \Carbon\Carbon::createFromTime(9, 0, 0);
        $graceTime = \Carbon\Carbon::createFromTime(9, 15, 0);

        $checkIn = \Carbon\Carbon::parse($request->check_in);
        $checkOut = $request->check_out ? Carbon::parse($request->check_out) : null;

        $status = 'Present';
        $lateMinutes = 0;
        $workDuration = null;

        // If after 9:15 → Late
        if ($checkIn->gt($graceTime)) {
            $status = 'Late';
            $lateMinutes = $graceTime->diffInMinutes($checkIn);
        }
        /* Work duration calculation */
        if ($checkIn && $checkOut) {

            // if overnight shift handle
            if ($checkOut->lt($checkIn)) {
                $checkOut->addDay();
            }

            $workDuration = $checkIn->diff($checkOut)->format('%h Hours %i Minutes');
        }
        $attendance->update([
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'status' => $status,
            'late_minutes' => $lateMinutes,
            'remarks' => $request->remarks,
            'work_duration' => $workDuration,
        ]);

        return redirect()->back()->with('success', 'Attendance updated successfully.');
    }

    // Delete attendance
    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);

        $attendance->delete();

        return redirect()->back()
            ->with('success', 'Attendance deleted successfully.');
    }

     public function index_total(Request $request)
        {

            $query = Attendance::with('user')->orderBy('id','DESC');

    // Employee filter
    if ($request->user_id) {
        $query->where('user_id', $request->user_id);
    }

    // Date range filter
    if ($request->from_date && $request->to_date) {
        $query->whereBetween('attendance_date', [
            $request->from_date,
            $request->to_date
        ]);
    }

    $todayAttendances = $query->get();

    $users = User::orderBy('name','ASC')->get();
    $website = Website::latest()->first();

    return view('backend.pages.humman-resourse.list-attendance',
        compact('todayAttendances','users','website'));
        }


    public function create()
    {
        $users = User::orderBy('name','ASC')->get();
        return view('backend.pages.humman-resourse.add-attendance', compact('users'));

    }


public function store(Request $request)
{
    $checkIn = Carbon::parse($request->attendance_date . ' ' . $request->check_in);
    $checkOut = $request->check_out
        ? Carbon::parse($request->attendance_date . ' ' . $request->check_out)
        : null;

    $workDuration = null;

    if ($checkIn && $checkOut) {
        $workDuration = $checkIn->diff($checkOut)->format('%h Hours %i Minutes');
    }

    // default status fix
    $status = $request->status ?? 'Present';

    $workDuration = null;

    if ($checkOut) {
        $workDuration = $checkIn->diff($checkOut)->format('%h Hours %i Minutes');
    }

    Attendance::create([
        'user_id' => $request->user_id,
        'attendance_date' => $request->attendance_date,
        'check_in' => $request->check_in,
        'check_out' => $request->check_out,
        'status' => $status,
        'late_minutes' => $request->late_minutes ?? 0,
        'remarks' => $request->remarks,
        'work_duration' => $workDuration,
    ]);

    return redirect()->route('admin.attendance_list')
        ->with('success','Attendance added successfully');
}
}
