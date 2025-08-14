<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('is_archived', false)->latest()->get();
        return view('pages.alumni.event', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = $posterPath;
        }

        $validated['created_by'] = Auth::id();

        Event::create($validated);

        return redirect()->route('alumni.events')->with([
            'alert' => [
                'type' => 'success',
                'title' => 'Success!',
                'message' => 'Event added successfully!'
            ]
        ]);
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('pages.alumni.event', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'poster' => 'nullable|image|max:2048',
        ]);

        $event = Event::findOrFail($id);

        // Handle poster upload
        if ($request->hasFile('poster')) {
            // Delete old poster if exists
            if ($event->poster && \Storage::disk('public')->exists($event->poster)) {
                \Storage::disk('public')->delete($event->poster);
            }

            // Store new poster
            $posterPath = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = $posterPath;
        } else {
            // Don't overwrite existing poster if no new one uploaded
            unset($validated['poster']);
        }

        $event->update($validated);

        return redirect()->back()->with([
            'alert' => [
                'type' => 'success',
                'title' => 'Success!',
                'message' => 'Event updated successfully!'
            ]
        ]);
    }

    public function destroy($id)
    {
        try {
            $event = Event::findOrFail($id);

            // if ($event->poster) {
            //     Storage::disk('public')->delete($event->poster);
            // }

            $event->delete();

            return redirect()->route('alumni.events')->with([
                'alert' => [
                    'type' => 'success',
                    'title' => 'Deleted!',
                    'message' => 'Event has been deleted successfully.'
                ]
            ]);
        } catch (\Exception $e) {
            return redirect()->route('alumni.events')->with([
                'alert' => [
                    'type' => 'error',
                    'title' => 'Error!',
                    'message' => 'Failed to delete the event. Please try again.'
                ]
            ]);
        }
    }
}
