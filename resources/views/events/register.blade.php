@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto">
  <div class="bg-white p-6 rounded-2xl shadow-lg">
    <div class="flex items-center gap-4">
      <div class="w-16 h-16 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-xl">{{ Str::upper(substr($event->title,0,2)) }}</div>
      <div>
        <div class="text-lg font-semibold">Register: {{ $event->title }}</div>
        <div class="text-sm text-slate-500">{{ $event->starts_at?->format('M d, Y • h:i A') ?? 'Date TBA' }}</div>
      </div>
    </div>

    <form method="POST" action="{{ route('events.register', $event) }}" enctype="multipart/form-data" class="mt-6 space-y-4">
      @csrf
      <div class="grid md:grid-cols-2 gap-4">
        <input name="name" placeholder="Full name" required class="rounded-lg p-3 border" />
        <input name="email" type="email" placeholder="Email" required class="rounded-lg p-3 border" />
      </div>

      <div class="grid md:grid-cols-3 gap-4">
        <input name="dob" type="date" class="rounded-lg p-3 border" />
        <input name="contact_preference" placeholder="Contact preference" class="rounded-lg p-3 border" />
        <div x-data="{photo:null}" class="">
          <label class="block text-sm text-slate-600 mb-2">Photo</label>
          <input @change="photo = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null" type="file" name="photo" accept="image/*" class="block" />
          <template x-if="photo">
            <img :src="photo" class="mt-2 w-28 h-28 object-cover rounded-lg shadow" />
          </template>
        </div>
      </div>

      <div class="flex items-center justify-between">
        <div class="text-sm text-slate-500">Payments handled by Eventbrite (demo).</div>
        <button class="px-6 py-2 bg-rose-600 text-white rounded-lg shadow hover:scale-105 transition">Proceed to Payment</button>
      </div>
    </form>
  </div>
</div>
@endsection
