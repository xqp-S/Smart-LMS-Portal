@extends('layouts.dashboard')

@section('title', 'Notifications')
@section('page-title', 'My Notifications')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-bell me-2"></i> System Alerts</span>
                
                @if($notifications->count() > 0)
                    <form action="{{ route('notifications.read') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-check-double"></i> Mark All Read
                        </button>
                    </form>
                @endif
            </div>
            <div class="list-group list-group-flush">
                @forelse($notifications as $notification)
                    <div class="list-group-item list-group-item-action d-flex gap-3 py-3 {{ $notification->read_at ? 'bg-light' : 'bg-white border-start border-4 border-primary' }}">
                        <div class="d-flex gap-2 w-100 justify-content-between">
                            <div>
                                <h6 class="mb-0">
                                    {{ $notification->data['title'] ?? 'New Notification' }}
                                </h6>
                                <p class="mb-0 opacity-75">{{ $notification->data['message'] ?? '' }}</p>
                            </div>
                            <small class="opacity-50 text-nowrap">
                                {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="far fa-bell-slash fa-2x mb-3"></i>
                        <p>No new notifications.</p>
                    </div>
                @endforelse
            </div>
            
            @if($notifications->hasPages())
                <div class="card-footer">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection