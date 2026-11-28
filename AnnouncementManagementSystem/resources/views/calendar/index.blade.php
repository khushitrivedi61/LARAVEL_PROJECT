@extends('layouts.app')

@section('title', 'Deadlines & Event Calendar')

@push('styles')
<!-- FullCalendar 6 CSS -->
<style>
    .fc {
        font-family: inherit;
    }
    .fc .fc-toolbar-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
    }
    .fc .fc-button-primary {
        background-color: #d97706;
        border-color: #d97706;
        border-radius: 0.5rem;
        padding: 0.4rem 0.8rem;
        font-weight: 600;
        font-size: 0.85rem;
    }
    .fc .fc-button-primary:hover {
        background-color: #b45309;
        border-color: #b45309;
    }
    .fc .fc-button-primary:disabled {
        background-color: #94a3b8;
        border-color: #94a3b8;
    }
    .fc-event {
        border-radius: 6px;
        padding: 2px 4px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.1s ease;
    }
    .fc-event:hover {
        transform: scale(1.02);
    }
    .fc-theme-standard td, .fc-theme-standard th {
        border-color: #e2e8f0;
    }
    .fc-theme-standard .fc-scrollgrid {
        border-color: #e2e8f0;
    }
    .fc-day-today {
        background-color: #fffbeb !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Deadlines & Schedule Calendar</h3>
            <p class="text-muted small mb-0">Track upcoming assignment due dates, scheduled examinations, and classroom events.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="small fw-semibold text-muted me-1">Legend:</span>
            @foreach($categories as $cat)
                <span class="badge border" style="background-color: {{ $cat->color }}; color: #ffffff;">
                    {{ $cat->name }}
                </span>
            @endforeach
        </div>
    </div>

    <!-- Calendar Card -->
    <div class="card card-custom p-4">
        <div id="calendar"></div>
    </div>
</div>
@endsection

@push('scripts')
<!-- FullCalendar 6 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
            },
            themeSystem: 'standard',
            events: '{{ route("calendar.events") }}',
            eventClick: function(info) {
                if (info.event.url) {
                    window.location.href = info.event.url;
                    info.jsEvent.preventDefault();
                }
            },
            height: 'auto',
            nowIndicator: true,
            eventTimeFormat: {
                hour: 'numeric',
                minute: '2-digit',
                meridiem: 'short'
            }
        });
        calendar.render();
    });
</script>
@endpush
