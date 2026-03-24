<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class DashboardController extends Controller
{

    public function index(Request $request)
    {
        $hour = now()->hour;
        $greeting = match(true) {
            $hour < 12 => 'Good morning',
            $hour < 17 => 'Good afternoon',
            default    => 'Good evening',
        };

        $month = $request->has('month') ? (int) $request->month : now()->month;
        $year  = $request->has('year')  ? (int) $request->year  : now()->year;

        return view('users.calendar', [
            'greeting'       => $greeting,
            'currentYear'    => $year,
            'currentMonth'   => $month,
            'events'         => Event::with('user')
                                          ->whereMonth('date', $month)
                                          ->whereYear('date', $year)
                                          ->get(),
            'upcomingEvents' => Event::with('user')
                                          ->where('date', '>=', now())
                                          ->orderBy('date')
                                          ->take(8)
                                          ->get(),
        ]);
    }

    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'date'  => 'required|date',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        Event::create($validated);

        return back()->with('success', 'Event created.');
    }

    public function updateEvent(Request $request, Event $event)
    {
        abort_if(auth()->id() !== $event->user_id, 403);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'date'  => 'required|date',
            'description' => 'nullable|string',
        ]);

        $event->update($validated);

        return back()->with('success', 'Event updated.');
    }

    public function destroyEvent(Event $event)
    {
        abort_if(auth()->id() !== $event->user_id, 403);

        $event->delete();

        return back()->with('success', 'Event deleted.');
    }
}
