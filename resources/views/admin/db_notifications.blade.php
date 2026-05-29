@extends('admin.layouts.app')

@section('title', $title)

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm mt-3">
                    <!-- Page Heading -->
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h4 class="mb-0">Notifications</h4>
                        <div>
                            @if(auth()->user()->unreadNotifications->count())
                                <a href="{{ route('ch-admin.notifications.markAllAsRead') }}" class="btn btn-sm btn-primary me-2">
                                    <i class="fa fa-solid fa-check"></i> Mark All as Read
                                </a>
                            @endif
                            @if(auth()->user()->notifications->count())
                                <a href="{{ route('ch-admin.notifications.deleteAll') }}" class="btn btn-sm btn-danger" >
                                    <i class="fa fa-regular fa-trash"></i> Delete All
                                </a>
                            @endif
                        </div>
                    </div>
                    <!-- Notifications Sections -->
                    <div class="card-body p-0">
                        <ul class="list-unstyled mb-0" id="notification-list">
                            @forelse(auth()->user()->notifications()->latest()->get() as $notification)
                                @php
                                    $service = app('App\Services\NotificationService');
                                    $message = $service->getMessageDetails($notification);
                                @endphp

                                @if($message)
                                    <li class="d-flex align-items-start px-3 py-2" @if(isset($notification->read_at)) style="background-color: #CDCDCD" @endif>
                                        <div class="me-3 d-flex justify-content-center align-items-center rounded-circle bg-light" style="width: 50px; height: 50px;">
                                            <i class="{{ $message['icon'] }} fs-5"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <a href="{{ $message['link'] }}" class="text-decoration-none">
                                                {{ $message['text'] }}
                                            </a>

                                            <div class="text-muted small">{{ $notification->created_at->diffForHumans() }}</div>
                                        </div>
                                        @if(!isset($notification->read_at))
                                            <div>
                                                <a href="{{ route('ch-admin.notifications.markAsRead', $notification->id) }}" class="btn btn-sm btn-success rounded"><i class="fa fa-solid fa-check"></i> Mark as Read</a>
                                            </div>
                                        @endif
                                    </li>
                                @endif

                                @if(!$loop->last)
                                    <hr class="border my-0">
                                @endif
                            @empty
                                <div class="text-center text-muted p-5">No notifications available.</div>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
