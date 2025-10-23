<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Attendee;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Services\EventbriteService;

class RegistrationController extends Controller
{
    public function show(Event $event)
    {
        return view('events.register', compact('event'));
    }

    public function register(Request $r, Event $event, EventbriteService $eb)
    {
        $data = $r->validate([
            'name'=>'required|string',
            'email'=>'required|email',
            'dob'=>'nullable|date',
            'contact_preference'=>'nullable|string',
            'photo'=>'nullable|image|max:2048'
        ]);

        // Save photo if present
        if ($r->hasFile('photo')) {
            $path = $r->file('photo')->store('photos','public');
            $data['photo_path'] = $path;
        }

        // Save local attendee BEFORE payment
        $att = Attendee::create([
            'event_id'=>$event->id,
            'name'=>$data['name'],
            'email'=>$data['email'],
            'answers' => [
                'dob'=> $data['dob'] ?? null,
                'contact_preference'=> $data['contact_preference'] ?? null,
                'photo'=>$data['photo_path'] ?? null
            ]
        ]);

        // Create local user if not exists, temporary password
        $password = Str::random(10);
        $user = User::firstOr(function() use($data,$password){
            return User::create([
                'name'=>$data['name'],
                'email'=>$data['email'],
                'password'=> Hash::make($password),
            ]);
        });

        // attach user -> attendee
        $att->user_id = $user->id;
        $att->save();

        // Start Eventbrite embedded checkout: in demo we redirect to a simulated payment page
        // In real, you'd generate and embed EB checkout widget or create order via API
        return view('events.checkout', compact('event','att','password'));
    }

    public function confirm(Event $event, Attendee $att)
    {
        return view('events.confirm', compact('event','att'));
    }
}
