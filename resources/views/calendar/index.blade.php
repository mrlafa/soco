@extends('layouts.app')
@section('title', 'Content Calendar')
@section('content')
<div class="rounded border bg-white p-6"><div id="calendar"></div></div>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.15/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
    initialView: 'dayGridMonth',
    events: '{{ route('calendar.events') }}'
  });
  calendar.render();
});
</script>
@endsection
