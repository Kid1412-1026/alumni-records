<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DetailsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $alumni = Alumni::where('user_id', $user->id)->first();

        return view('pages.alumni.details', compact('alumni'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'phone' => 'nullable|string|max:20',
            'current_employed_pose' => 'nullable|string|max:255',
            'current_company' => 'nullable|string|max:255',
            'company_location' => 'required|string',
            'custom_company_location' => 'nullable|required_if:company_location,Others|string|max:255',
            'salary' => 'required|string',
            'social_media' => 'nullable|string|max:255',
            'job_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $alumni = Alumni::findOrFail($id);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($alumni->image && \Storage::disk('public')->exists($alumni->image)) {
                \Storage::disk('public')->delete($alumni->image);
            }

            // Store new image
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('profile_images', $imageName, 'public');
            $validated['image'] = $imagePath;
        }

        // If "Others" is selected, use the custom input
        $companyLocation = $validated['company_location'];
        if ($companyLocation === 'Others') {
            $companyLocation = $validated['custom_company_location'];
        }

        $updateData = [
            'phone' => $validated['phone'],
            'current_employed_pose' => $validated['current_employed_pose'],
            'current_company' => $validated['current_company'],
            'company_location' => $companyLocation,
            'salary' => $validated['salary'],
            'social_media' => $validated['social_media'],
            'job_description' => $validated['job_description'],
        ];

        // Only update image if new one was uploaded
        if (isset($validated['image'])) {
            $updateData['image'] = $validated['image'];
        }

        $alumni->update($updateData);

        return redirect()->back()->with([
            'alert' => [
                'type' => 'success',
                'title' => 'Success!',
                'message' => 'Record changed successfully!'
            ]
        ]);
    }

    public function store(Request $request)
    {
        // Duplicate fallback before validation
        if (
            Alumni::where('matric_number', $request->input('matric_number'))
                ->orWhere('personal_email', $request->input('personal_email'))
                ->exists()
        ) {
            return redirect()->route('alumni.details')->with([
                'alert' => [
                    'type' => 'warning',
                    'title' => 'Duplicate Record',
                    'message' => 'This record already exists in our system.'
                ]
            ]);
        }

        // Validate form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'matric_number' => 'required|string|max:255',
            'personal_email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'degree' => 'required|string|max:255',
            'intake_year' => 'required|integer',
            'current_employed_pose' => 'nullable|string|max:255',
            'current_company' => 'nullable|string|max:255',
            'company_location' => 'nullable|string|max:255',
            'job_description' => 'nullable|string',
            'salary' => 'nullable|string',
            'social_media' => 'nullable|url',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('profile_images', $imageName, 'public');
            $validated['image'] = $imagePath;
        }

        // Replace location if "Others" selected
        if ($validated['company_location'] === 'Others') {
            $validated['company_location'] = $request->input('other_location');
        }

        // Add user_id of current logged-in user
        $validated['user_id'] = auth()->id();

        // Save data
        Alumni::create($validated);

        return redirect()->route('alumni.details')->with([
            'alert' => [
                'type' => 'success',
                'title' => 'Success!',
                'message' => 'Record saved successfully!'
            ]
        ]);
    }
}




