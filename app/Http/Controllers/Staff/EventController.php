<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\UpcomingEventsEmail;
use App\Models\Alumni;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('is_archived', false)->get();
        $archivedEvents = Event::where('is_archived', true)->get();
        return view('pages.staff.event', compact('events', 'archivedEvents')); // not 'events.index'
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

        return redirect()->route('staff.events')->with([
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
        return view('pages.staff.event', compact('event'));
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

            return redirect()->route('staff.events')->with([
                'alert' => [
                    'type' => 'success',
                    'title' => 'Deleted!',
                    'message' => 'Event has been deleted successfully.'
                ]
            ]);
        } catch (\Exception $e) {
            return redirect()->route('staff.events')->with([
                'alert' => [
                    'type' => 'error',
                    'title' => 'Error!',
                    'message' => 'Failed to delete the event. Please try again.'
                ]
            ]);
        }
    }

    public function sendEmail()
    {
        $events = Event::where('event_date', '>', now())
            ->where('is_archived', false) // ✅ Only unarchived events
            ->where('email_sent', false)
            ->get();

        if ($events->isEmpty()) {
            return response()->json(['message' => 'No upcoming events to send.']);
        }

        $alumnis = Alumni::all();

        foreach ($events as $event) {
            foreach ($alumnis as $alumni) {
                $email = $alumni->personal_email ?? null;

                if (!$email)
                    continue;

                try {
                    Mail::to($email)->send(new UpcomingEventsEmail($alumni, $event));
                } catch (\Exception $e) {
                    \Log::error("Failed to send email to {$email}: " . $e->getMessage());
                }
            }

            $event->email_sent = true;
            $event->save();
        }

        return response()->json(['message' => 'Emails have been sent successfully.']);
    }
}
