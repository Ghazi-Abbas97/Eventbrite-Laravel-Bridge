<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WebhookController extends Controller
{
    /**
     * Handle real Eventbrite webhooks (payment, order, attendee updates, etc.)
     */
    public function handle(Request $request)
    {
        $payload = $request->all();
        Log::info('Eventbrite webhook received', $payload);

        if (($payload['type'] ?? '') === 'payment.success') {
            $attData = $payload['attendee'] ?? [];

            $attendee = Attendee::where('eventbrite_attendee_id', $attData['id'] ?? '')
                ->orWhere(function ($q) use ($attData) {
                    $q->where('email', $attData['email'] ?? '')
                      ->whereHas('event', function ($query) use ($attData) {
                          $query->where('eventbrite_event_id', $attData['event_id'] ?? null);
                      });
                })
                ->first();

            if ($attendee) {
                $attendee->update([
                    'eventbrite_attendee_id' => $attData['id'],
                    'eventbrite_order_id' => $attData['order_id'] ?? null,
                ]);

                $user = $attendee->user ?? User::firstOrCreate(
                    ['email' => $attData['email']],
                    ['name' => $attData['name'] ?? 'Unknown User', 'password' => bcrypt(Str::random(10))]
                );

                $attendee->update(['user_id' => $user->id]);
            } else {
                $event = Event::where('eventbrite_event_id', $attData['event_id'])->first();
                if ($event) {
                    Attendee::create([
                        'event_id' => $event->id,
                        'name' => $attData['name'] ?? 'Unknown',
                        'email' => $attData['email'] ?? '',
                        'eventbrite_attendee_id' => $attData['id'] ?? '',
                        'eventbrite_order_id' => $attData['order_id'] ?? '',
                        'answers' => [],
                    ]);
                }
            }
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Simulate webhook locally (for demo/testing)
     */
    public function simulatePaymentSuccess(Request $request)
    {
        $attendeeId = $request->input('attendee_id');
        $att = Attendee::findOrFail($attendeeId);

        $payload = [
            'type' => 'payment.success',
            'attendee' => [
                'id' => 'MOCK-EB-ATT-' . $att->id . '-' . rand(100, 999),
                'order_id' => 'MOCK-ORDER-' . rand(1000, 9999),
                'email' => $att->email,
                'event_id' => $att->event->eventbrite_event_id ?? 'MOCK-EB-EVENT-1',
                'name' => $att->name,
            ],
        ];

        $this->handle(new Request($payload));

        return redirect()->route('events.register.confirm', ['event' => $att->event_id, 'attendee' => $att->id])
            ->with('success', 'Simulated payment and webhook processed.');
    }
}
