<!doctype html>
<html lang="en" x-data>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{{ config('app.name','EventBridge') }}</title>
  @vite(['resources/js/app.js'])
</head>
<body class="bg-gradient-to-b from-slate-50 to-white min-h-screen text-slate-800">
  <header class="sticky top-0 z-40 bg-white/60 backdrop-blur-sm border-b border-slate-100">
    <div class="max-w-6xl mx-auto px-5 py-3 flex items-center justify-between">
      <a href="{{ route('events.index') }}" class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-600 to-pink-500 text-white flex items-center justify-center font-bold text-lg shadow-lg animate-float">EB</div>
        <div>
          <div class="text-lg font-semibold">EventBridge</div>
          <div class="text-xs text-slate-500">Eventbrite Bridge</div>
        </div>
      </a>
      <div class="flex items-center gap-3">
        <a href="{{ route('events.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl shadow hover:shadow-xl transition transform hover:-translate-y-0.5">Create Event</a>
      </div>
    </div>
  </header>

  <main class="max-w-6xl mx-auto p-6">
    @if(session('success'))
      <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-100 text-green-700">
        {{ session('success') }}
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="text-center text-xs text-slate-400 pb-8">Demo • Built by Ghazi Abbas</footer>
</body>
</html>
