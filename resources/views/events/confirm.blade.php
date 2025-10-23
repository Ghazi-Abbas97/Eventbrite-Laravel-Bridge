@extends('layouts.app')
@section('content')
<div class="max-w-xl mx-auto">
  <div class="bg-white p-8 rounded-2xl shadow-lg text-center transform transition duration-700 ease-out animate-fade-in">
    <div class="mb-4">
      <div class="text-indigo-600 text-4xl font-bold">✓</div>
      <h2 class="text-2xl font-bold mt-2">Registration Confirmed</h2>
      <p class="mt-2 text-slate-600">Thanks, {{ $att->name }} — your registration is complete. You can log in to view match selection after the event.</p>
    </div>
    <div class="mt-4">
      <a href="{{ route('events.index') }}" class="inline-block px-5 py-2 bg-indigo-600 text-white rounded-lg">Back to events</a>
    </div>
  </div>
</div>
@endsection
