@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Notifications</h3>
            <p class="text-muted small mb-0">Stay informed about new announcements, deadline updates, and comments.</p>
        </div>
        @if($unreadCount > 0)
            <div>
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm rounded-3">
                        <i class="bi bi-check-all me-1"></i> Mark All as Read ({{ $unreadCount }})
                    </button>
                </form>
            </div>
        @endif
    </div>

    <div class="card card-custom">
        <div class="card-body p-0">
            @if($notifications->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-bell-slash fs-1 text-muted opacity-50 mb-2"></i>
                    <h5 class="fw-bold text-dark">No notifications yet</h5>
                    <p class="text-muted small mb-0">You're all caught up! New classroom activity will appear here.</p>
                </div>
            @else
                <div class="list-group list-group-flush rounded-bottom-4">
                    @foreach($notifications as $notification)
                        <a href="{{ route('notifications.read', $notification->id) }}" class="list-group-item list-group-item-action p-3 {{ $notification->read_at ? 'opacity-75' : 'bg-light-subtle' }}">
                            <div class="d-flex align-items-start gap-3">
                                <div class="p-2 rounded-circle {{ $notification->read_at ? 'bg-secondary text-white' : 'bg-primary text-white' }} mt-1">
                                    <i class="bi bi-bell-fill fs-6"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="fw-bold text-dark mb-0 small">
                                            {{ $notification->data['title'] ?? 'Notification' }}
                                            @if(!$notification->read_at)
                                                <span class="badge bg-danger rounded-pill ms-1" style="font-size: 0.6rem;">New</span>
                                            @endif
                                        </h6>
                                        <span class="text-muted" style="font-size: 0.72rem;">{{ $notification->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-secondary small mb-0">{{ $notification->data['message'] ?? '' }}</p>
                                </div>
                                <i class="bi bi-chevron-right text-muted small mt-2"></i>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        @if($notifications->hasPages())
            <div class="card-footer bg-white border-top p-3">
                {{ $notifications->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
