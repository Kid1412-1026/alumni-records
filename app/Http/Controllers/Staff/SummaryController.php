<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    public function index()
    {
        // For dropdown filters (unique values from DB)
        $degrees = DB::table('alumnis')->distinct()->pluck('degree');
        $years = DB::table('alumnis')->distinct()->pluck('intake_year');
        $locations = DB::table('alumnis')->distinct()->pluck('company_location');

        return view('pages.staff.alumni-summary', compact('degrees', 'years', 'locations'));
    }

    public function chartData(Request $request)
    {
        $query = DB::table('alumnis')
            ->select('intake_year', 'degree', 'company_location', 'salary', DB::raw('COUNT(*) as count'))
            ->groupBy('intake_year', 'degree', 'company_location', 'salary');

        if ($request->degree) {
            $query->where('degree', $request->degree);
        }

        if ($request->year) {
            $query->where('intake_year', $request->year);
        }

        if ($request->location) {
            $query->where('company_location', $request->location);
        }

        if ($request->salary) {
            $query->where('salary', $request->salary);
        }

        $data = $query->get();

        return response()->json($data);
    }
}





