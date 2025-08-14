<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AlumniController extends Controller
{
    public function manage(Request $request)
    {
        $query = \App\Models\Alumni::query();

        // Apply filters
        if ($request->filled('degree')) {
            $query->where('degree', $request->input('degree'));
        }

        if ($request->filled('company_location')) {
            $query->where('company_location', 'like', '%' . $request->input('company_location') . '%');
        }

        if ($request->filled('salary_range')) {
            switch ($request->input('salary_range')) {
                case '0-999':
                    $query->whereBetween('salary', [0, 999]);
                    break;
                case '1000-1999':
                    $query->whereBetween('salary', [1000, 1999]);
                    break;
                case '2000-2999':
                    $query->whereBetween('salary', [2000, 2999]);
                    break;
                case '3000-3999':
                    $query->whereBetween('salary', [3000, 3999]);
                    break;
                case '4000-4999':
                    $query->whereBetween('salary', [4000, 4999]);
                    break;
                case '5000-above':
                    $query->where('salary', '>=', 5000);
                    break;
            }
        }

        if ($request->filled('intake_year')) {
            $query->where('intake_year', $request->input('intake_year'));
        }

        $alumni = $query->get();

        // For dropdown filter options
        $degrees = \App\Models\Alumni::select('degree')->distinct()->pluck('degree');
        $locations = \App\Models\Alumni::select('company_location')->distinct()->pluck('company_location');
        $years = \App\Models\Alumni::select('intake_year')->distinct()->orderBy('intake_year', 'desc')->pluck('intake_year');

        return view('pages.staff.manage-alumni', compact('alumni', 'degrees', 'locations', 'years'));
    }

    public function exportPdf(Request $request)
    {
        $query = \App\Models\Alumni::query();

        // Optional filters
        if ($request->filled('year')) {
            $query->where('intake_year', $request->input('year'));
        }

        if ($request->filled('degree')) {
            $query->where('degree', $request->input('degree'));
        }

        // Get the result
        $alumni = $query->get();

        // Pass the data to the PDF view
        $pdf = Pdf::loadView('pdfs.alumni', compact('alumni'));

        return $pdf->stream('alumni_export.pdf');
    }
}
