<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Services\EventbriteService;
use Illuminate\Support\Facades\Log;

class EventsController extends Controller
{
    /**
     * Display all events
     */
    public function index()
    {
        $events = Event::orderBy('starts_at', 'desc')->get();
        return view('events.index', compact('events'));
    }

    /**
     * Show event creation form
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store event locally and publish to Eventbrite
     */
    public function store(Request $request, EventbriteService $eventbrite)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'starts_at'   => 'nullable|date',
            'venue'       => 'nullable|string|max:255',
        ]);

        // 1️⃣ Create event locally
        $event = Event::create($data);

        // 2️⃣ Try publishing to Eventbrite
        try {
            $response = $eventbrite->publishEvent($event);

            $event->eventbrite_event_id = $response['id'] ?? null;
            $event->raw = $response;
            $event->save();

            Log::info("Event published to Eventbrite successfully", ['event_id' => $event->eventbrite_event_id]);
        } catch (\Exception $e) {
            Log::error("Eventbrite publish failed for event {$event->id}: " . $e->getMessage());
        }

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }
}
