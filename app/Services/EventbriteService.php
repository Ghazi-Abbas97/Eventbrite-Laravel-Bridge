<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EventbriteService
{
    protected $mock;

    public function __construct()
    {
        $this->mock = config('app.use_mock_eventbrite', env('USE_MOCK_EVENTBRITE', true));
    }

    /**
     * Publish an event to Eventbrite (mock or real)
     */
    public function publishEvent(Event $event)
    {
        // ✅ MOCK MODE
        if ($this->mock) {
            Log::info('🧪 Mock mode active - Event not sent to Eventbrite');
            return [
                'id' => 'MOCK-EB-EVENT-' . $event->id,
                'name' => ['html' => $event->title],
                'start' => ['utc' => $event->starts_at?->toIso8601String()],
                'status' => 'live',
                'published' => true,
            ];
        }

        // ✅ REAL MODE
        $token = env('EVENTBRITE_API_TOKEN');
        $orgId = env('EVENTBRITE_ORGANIZATION_ID');

        if (!$token || !$orgId) {
            throw new \Exception('Missing EVENTBRITE_API_TOKEN or EVENTBRITE_ORGANIZATION_ID in .env');
        }

$payload = [
    'event' => [
        'name' => ['html' => $event->title],
        'start' => [
            'utc' => $event->starts_at->copy()->utc()->format('Y-m-d\TH:i:s\Z'),
            'timezone' => config('app.timezone'),
        ],
        'end' => [
            'utc' => $event->starts_at->copy()->addHours(3)->utc()->format('Y-m-d\TH:i:s\Z'),
            'timezone' => config('app.timezone'),
        ],
        'currency' => 'USD',
        'listed' => true,
        'online_event' => true,
    ],
];

// Add either summary OR description, not both
if (!empty($event->description)) {
    $payload['event']['description'] = ['html' => $event->description];
} else {
    $payload['event']['summary'] = 'Created via Laravel Eventbrite demo integration';
}


        try {
            Log::info('📤 Sending Eventbrite event creation request', ['org' => $orgId]);

            // Create event (SSL verify disabled)
            $response = Http::withOptions(['verify' => false])
                ->withToken($token)
                ->post("https://www.eventbriteapi.com/v3/organizations/{$orgId}/events/", $payload);

            if (!$response->ok()) {
                Log::error('❌ Eventbrite create failed', ['body' => $response->body()]);
                throw new \Exception('Eventbrite event creation failed.');
            }

            $eventbriteEvent = $response->json();
            $eventbriteId = $eventbriteEvent['id'] ?? null;

            if (!$eventbriteId) {
                throw new \Exception('Eventbrite did not return event ID.');
            }

            // Publish event (SSL verify disabled)
            $publish = Http::withOptions(['verify' => false])
                ->withToken($token)
                ->post("https://www.eventbriteapi.com/v3/events/{$eventbriteId}/publish/");

            if (!$publish->ok()) {
                Log::warning('⚠️ Eventbrite publish failed', ['body' => $publish->body()]);
            } else {
                Log::info('✅ Event published successfully on Eventbrite');
            }

            return $eventbriteEvent;
        } catch (\Exception $e) {
            Log::error('Eventbrite API error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create attendee (mocked for demo)
     */
    public function createAttendeeSimulated($eventbriteEventId, $attendeeData)
    {
        if ($this->mock) {
            return [
                'attendee_id' => 'MOCK-ATT-' . rand(1000, 9999),
                'order_id' => 'MOCK-ORDER-' . rand(10000, 99999),
                'email' => $attendeeData['email'],
            ];
        }

        throw new \Exception('Real attendee creation not implemented in demo.');
    }
}
