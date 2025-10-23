<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('attendees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('eventbrite_attendee_id')->nullable();
            $table->string('eventbrite_order_id')->nullable();
            $table->json('answers')->nullable(); // store dob, contact pref etc.
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('attendees');
    }
};
