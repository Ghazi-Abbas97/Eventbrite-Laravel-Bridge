@extends('layouts.app')
@section('content')
<div class="grid md:grid-cols-3 gap-6">
  <div class="md:col-span-2">
    <div class="card-blur p-6 rounded-2xl shadow-md">
      <div class="flex items-start justify-between">
        <div>
          <h2 class="text-2xl font-bold">Upcoming Events</h2>
          <p class="text-sm text-slate-500 mt-1">Attendees register on your site while Eventbrite handles payments. Demo mode: mocked Eventbrite.</p>
        </div>
        <div class="text-right">
          <div class="text-xs text-slate-400">Events</div>
          <div class="text-xl font-semibold">{{ $events->count() }}</div>
        </div>
      </div>

      <div class="mt-6 space-y-4">
        @forelse($events as $e)
          <a href="{{ route('events.register.show',$e) }}" class="group block p-4 rounded-xl bg-white shadow hover:shadow-xl transition transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
              <div>
                <div class="text-lg font-semibold">{{ $e->title }}</div>
                <div class="text-sm text-slate-500">{{ $e->starts_at?->format('M d, Y • h:i A') ?? 'TBA' }} • {{ $e->venue ?? 'Venue' }}</div>
              </div>
              <div class="flex items-center gap-3">
                <div class="text-indigo-600 font-medium">Register</div>
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
              </div>
            </div>
            <p class="mt-3 text-sm text-slate-500 group-hover:text-slate-700 transition">{{ Str::limit($e->description,120) }}</p>
          </a>
        @empty
          <div class="text-slate-500">No events yet. <a href="{{ route('events.create') }}" class="text-indigo-600">Create one</a>.</div>
        @endforelse
      </div>
    </div>
  </div>

  <aside class="space-y-4">
    <div class="p-4 rounded-xl bg-white shadow">
      <div class="text-xs text-slate-400">Quick Actions</div>
      <a href="{{ route('events.create') }}" class="mt-3 inline-flex w-full items-center justify-center px-3 py-2 bg-indigo-600 text-white rounded-lg">Create Event</a>
    </div>

    <div class="p-4 rounded-xl bg-gradient-to-br from-rose-50 to-yellow-50 shadow">
      <div class="text-sm font-semibold">Demo • Controls</div>
      <div class="mt-3 text-xs text-slate-600">Use mock checkout to simulate Eventbrite payment.</div>
    </div>
  </aside>
</div>
@endsection
