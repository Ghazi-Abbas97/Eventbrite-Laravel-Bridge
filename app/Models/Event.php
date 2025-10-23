<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;
    protected $fillable = ['title','description','starts_at','venue','eventbrite_event_id','raw'];

    protected $casts = [
        'starts_at' => 'datetime',
        'raw' => 'array',
    ];

    public function attendees()
    {
        return $this->hasMany(Attendee::class);
    }
}
