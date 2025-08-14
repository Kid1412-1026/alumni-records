<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Alumni;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $nextWeek = Carbon::today()->addDays(7);

        $upcomingEvents = Event::whereBetween('event_date', [$today, $nextWeek])
            ->orderBy('event_date', 'asc')
            ->get();

        $totalAlumni = Alumni::count(); // optional, if you still show this

    // Fetch all staff members
    $staff = \App\Models\User::where('userrole', 'staff')->get();

        return view('pages.alumni.dashboard', compact('upcomingEvents', 'totalAlumni', 'staff'));
    }
}
