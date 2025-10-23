<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

class Attendee extends Model
{
    use HasFactory;
    protected $fillable = [
        'event_id','user_id','name','email','eventbrite_attendee_id','eventbrite_order_id','answers'
    ];

    protected $casts = [
        'answers' => 'array',
    ];

    public function event() { return $this->belongsTo(Event::class); }
    public function user() { return $this->belongsTo(User::class); }
}
