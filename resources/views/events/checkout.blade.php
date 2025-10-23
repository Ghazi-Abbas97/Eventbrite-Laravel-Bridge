@extends('layouts.app')
@section('content')
<div class="max-w-xl mx-auto">
  <div class="bg-white p-6 rounded-2xl shadow-lg text-center">
    <div class="mb-4">
      <div class="text-sm text-slate-400">Embedded Eventbrite Checkout (demo)</div>
      <h3 class="text-xl font-bold">Pay & Confirm</h3>
    </div>

    <div class="p-4 rounded-lg bg-indigo-50 mb-4">
      <div class="font-semibold">{{ $att->name }}</div>
      <div class="text-sm text-slate-500">{{ $att->email }}</div>
    </div>

    <form method="POST" action="{{ route('simulate.eb.success') }}">
      @csrf
      <input type="hidden" name="attendee_id" value="{{ $att->id }}">
      <button class="px-6 py-2 bg-indigo-600 text-white rounded-lg shadow">Simulate Payment</button>
    </form>

    <p class="mt-3 text-xs text-slate-400">Temporary password: <strong class="text-slate-700">{{ $password }}</strong></p>
  </div>
</div>
@endsection
