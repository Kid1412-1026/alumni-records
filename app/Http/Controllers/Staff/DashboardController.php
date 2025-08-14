<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlumni = DB::table('alumnis')->count();

        // Get alumni count grouped by intake year (latest 5 years)
        $yearlyAlumni = DB::table('alumnis')
            ->select(DB::raw('intake_year, COUNT(*) as total'))
            ->groupBy('intake_year')
            ->orderByDesc('intake_year')
            ->limit(5)
            ->get()
            ->reverse()
            ->values();

        // List of recognized Malaysian states + territories
        $recognizedStates = [
            'Johor',
            'Kedah',
            'Kelantan',
            'Melaka',
            'Negeri Sembilan',
            'Pahang',
            'Pulau Pinang',
            'Perak',
            'Perlis',
            'Sabah',
            'Sarawak',
            'Selangor',
            'Terengganu',
            'Kuala Lumpur',
            'Labuan',
            'Putrajaya'
        ];

        // Get counts grouped by location
        $rawLocationData = DB::table('alumnis')
            ->select(DB::raw('company_location, COUNT(*) as total'))
            ->groupBy('company_location')
            ->get();

        // Initialize location data array
        $locationData = array_fill_keys(array_merge($recognizedStates, ['Others']), 0);

        // Fill location data
        foreach ($rawLocationData as $entry) {
            $location = trim($entry->company_location); // Remove whitespace
            if (in_array($location, $recognizedStates)) {
                $locationData[$location] += $entry->total;
            } else {
                $locationData['Others'] += $entry->total;
            }
        }
        return view('pages.staff.dashboard', compact(
            'totalAlumni',
            'yearlyAlumni',
            'locationData'
        ));
    }
}
