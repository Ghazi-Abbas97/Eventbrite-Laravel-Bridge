@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto">
  <div class="bg-white p-6 rounded-2xl shadow-lg">
    <h2 class="text-xl font-bold mb-4">Create Event</h2>
    <form method="POST" action="{{ route('events.store') }}" class="space-y-4">
      @csrf
      <input name="title" placeholder="Event title" class="w-full rounded-lg p-3 border focus:outline-none focus:ring-0 focus:input-focus" />
      <input name="starts_at" type="datetime-local" class="w-full rounded-lg p-3 border" />
      <input name="venue" placeholder="Venue" class="w-full rounded-lg p-3 border" />
      <textarea name="description" placeholder="Short description" class="w-full rounded-lg p-3 border"></textarea>

      <div class="flex items-center justify-end">
        <button class="px-5 py-2 bg-indigo-600 text-white rounded-lg shadow hover:scale-105 transition">Publish & Push to Eventbrite</button>
      </div>
    </form>
  </div>
</div>
@endsection
