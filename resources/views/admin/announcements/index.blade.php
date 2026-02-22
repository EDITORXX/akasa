@extends('layouts.app')

@section('title', 'Announcements - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Announcements</h2>
                <div>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.announcements.settings') }}" class="btn btn-secondary me-2">
                            <i class="bi bi-gear"></i> Settings
                        </a>
                    @endif
                    <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Create Announcement
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Popup</th>
                                    <th>Frequency</th>
                                    <th>Recipients</th>
                                    <th>Created By</th>
                                    <th>Published At</th>
                                    <th>Expires At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($announcements as $announcement)
                                    <tr>
                                        <td>
                                            <strong>{{ $announcement->title }}</strong>
                                            @if($announcement->popup_sticky_until_acknowledged)
                                                <span class="badge bg-danger ms-2">High Priority</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($announcement->status === 'published')
                                                <span class="badge bg-success">Published</span>
                                            @elseif($announcement->status === 'draft')
                                                <span class="badge bg-secondary">Draft</span>
                                            @else
                                                <span class="badge bg-dark">Archived</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($announcement->popup_enabled)
                                                <span class="badge bg-info">Enabled</span>
                                            @else
                                                <span class="text-muted">Disabled</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($announcement->popup_enabled)
                                                <small>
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
                                                    @else
                                                        -
                                                    @endif
                                                </small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>
                                                @if($announcement->recipient_roles)
                                                    Roles: {{ implode(', ', $announcement->recipient_roles) }}<br>
                                                @endif
                                                @if($announcement->recipient_user_ids)
                                                    Users: {{ count($announcement->recipient_user_ids) }}<br>
                                                @endif
                                                @if($announcement->recipient_broker_ids)
                                                    Channel Partners: {{ count($announcement->recipient_broker_ids) }}
                                                @endif
                                            </small>
                                        </td>
                                        <td>{{ $announcement->creator->username ?? '-' }}</td>
                                        <td>
                                            @if($announcement->published_at)
                                                {{ $announcement->published_at->format('Y-m-d H:i') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($announcement->expires_at)
                                                {{ $announcement->expires_at->format('Y-m-d H:i') }}
                                            @else
                                                <span class="text-muted">Never</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.announcements.show', $announcement->id) }}" 
                                                   class="btn btn-info" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.announcements.edit', $announcement->id) }}" 
                                                   class="btn btn-warning" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.announcements.destroy', $announcement->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">
                                            No announcements found. <a href="{{ route('admin.announcements.create') }}">Create one</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $announcements->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

