@extends('layouts.app')

@section('title', 'View Announcement - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>View Announcement</h2>
                <div>
                    <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left"></i> Back to Announcements
                    </a>
                    <a href="{{ route('admin.announcements.edit', $announcement->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h3>{{ $announcement->title }}</h3>
                            @if($announcement->popup_sticky_until_acknowledged)
                                <span class="badge bg-danger">High Priority</span>
                            @endif
                            <span class="badge bg-{{ $announcement->status === 'published' ? 'success' : ($announcement->status === 'draft' ? 'secondary' : 'dark') }}">
                                {{ ucfirst($announcement->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Message</h5>
                            <p class="text-muted">{{ $announcement->message }}</p>
                        </div>
                    </div>

                    @if($announcement->description)
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Description</h5>
                            <p class="text-muted">{{ $announcement->description }}</p>
                        </div>
                    </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Recipients</h5>
                            <ul class="list-unstyled">
                                @if($announcement->recipient_roles)
                                    <li><strong>Roles:</strong> {{ implode(', ', $announcement->recipient_roles) }}</li>
                                @endif
                                @if($announcement->recipient_user_ids)
                                    <li><strong>Users:</strong> {{ count($announcement->recipient_user_ids) }} selected</li>
                                @endif
                                @if($announcement->recipient_broker_ids)
                                    <li><strong>Channel Partners:</strong> {{ count($announcement->recipient_broker_ids) }} selected</li>
                                @endif
                            </ul>
                        </div>

                        <div class="col-md-6">
                            <h5>Publishing</h5>
                            <ul class="list-unstyled">
                                <li><strong>Status:</strong> {{ ucfirst($announcement->status) }}</li>
                                <li><strong>Published At:</strong> {{ $announcement->published_at ? $announcement->published_at->format('Y-m-d H:i') : '-' }}</li>
                                <li><strong>Expires At:</strong> {{ $announcement->expires_at ? $announcement->expires_at->format('Y-m-d H:i') : 'Never' }}</li>
                                <li><strong>Created By:</strong> {{ $announcement->creator->username ?? '-' }}</li>
                            </ul>
                        </div>
                    </div>

                    @if($announcement->popup_enabled)
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Popup Settings</h5>
                            <ul class="list-unstyled">
                                <li><strong>Popup Enabled:</strong> Yes</li>
                                <li><strong>Frequency:</strong> 
                                    @if($announcement->popup_frequency === 'once')
                                        Show Once
                                    @elseif($announcement->popup_frequency === 'n_times')
                                        Show {{ $announcement->popup_frequency_value ?? 1 }} times
                                    @elseif($announcement->popup_frequency === 'next_n_logins')
                                        Next {{ $announcement->popup_frequency_value ?? 1 }} logins
                                    @elseif($announcement->popup_frequency === 'every_x_hours')
                                        Every {{ $announcement->popup_frequency_value ?? 24 }} hours
                                    @elseif($announcement->popup_frequency === 'until_acknowledged')
                                        Until Acknowledged
                                    @endif
                                </li>
                                @if($announcement->popup_max_shows_per_user)
                                    <li><strong>Per-User Limit:</strong> {{ $announcement->popup_max_shows_per_user }}</li>
                                @endif
                                @if($announcement->popup_start_datetime)
                                    <li><strong>Schedule Start:</strong> {{ $announcement->popup_start_datetime->format('Y-m-d H:i') }}</li>
                                @endif
                                @if($announcement->popup_end_datetime)
                                    <li><strong>Schedule End:</strong> {{ $announcement->popup_end_datetime->format('Y-m-d H:i') }}</li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Notification & Email</h5>
                            <ul class="list-unstyled">
                                <li><strong>Show in Notification:</strong> {{ $announcement->send_notification ? 'Yes' : 'No' }}</li>
                                <li><strong>Send Email:</strong> {{ $announcement->send_email ? 'Yes' : 'No' }}</li>
                            </ul>
                        </div>
                    </div>

                    @if($announcement->userTrackings->count() > 0)
                    <div class="row">
                        <div class="col-md-12">
                            <h5>User Tracking ({{ $announcement->userTrackings->count() }} users)</h5>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Shown</th>
                                            <th>Logins</th>
                                            <th>Last Shown</th>
                                            <th>Acknowledged</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($announcement->userTrackings as $tracking)
                                            <tr>
                                                <td>{{ $tracking->user->username ?? '-' }}</td>
                                                <td>{{ $tracking->shows_sent }}</td>
                                                <td>{{ $tracking->login_count_shown }}</td>
                                                <td>{{ $tracking->last_shown_at ? $tracking->last_shown_at->format('Y-m-d H:i') : '-' }}</td>
                                                <td>
                                                    @if($tracking->is_acknowledged)
                                                        <span class="badge bg-success">Yes</span>
                                                        @if($tracking->acknowledged_at)
                                                            <small class="text-muted d-block">{{ $tracking->acknowledged_at->format('Y-m-d H:i') }}</small>
                                                        @endif
                                                    @else
                                                        <span class="badge bg-secondary">No</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

