@extends('layouts.admin')

@section('title', 'View User: ' . $user->name)

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>User Details</h3>
            <p class="text-muted mb-0">ID: #{{ $user->id }} | Registered: {{ $user->created_at->diffForHumans() }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Edit User
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Users
            </a>
        </div>
    </div>

    <!-- User Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Total Resumes</h6>
                            <h3 class="mb-0">{{ $resumeCount }}</h3>
                        </div>
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Public Resumes</h6>
                            <h3 class="mb-0">{{ $publicResumeCount }}</h3>
                        </div>
                        <i class="fas fa-eye fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Resume Limit</h6>
                            <h3 class="mb-0">{{ $resumeCount }}/4</h3>
                        </div>
                        <i class="fas fa-chart-bar fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card {{ $user->email_verified_at ? 'bg-success' : 'bg-warning' }} text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Account Status</h6>
                            <h5 class="mb-0">{{ $user->email_verified_at ? 'Verified' : 'Unverified' }}</h5>
                        </div>
                        <i class="fas fa-{{ $user->email_verified_at ? 'check-circle' : 'exclamation-triangle' }} fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Information -->
    <div class="row">
        <!-- Left Column: Basic Info -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i> Basic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">User ID:</div>
                        <div class="col-md-8">
                            <span class="badge bg-dark">#{{ $user->id }}</span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">Full Name:</div>
                        <div class="col-md-8">{{ $user->name }}</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">Email Address:</div>
                        <div class="col-md-8">
                            <div>{{ $user->email }}</div>
                            @if($user->email_verified_at)
                                <span class="badge bg-success small mt-1">
                                    <i class="fas fa-check-circle me-1"></i>Verified
                                </span>
                            @else
                                <span class="badge bg-warning text-dark small mt-1">
                                    <i class="fas fa-exclamation-triangle me-1"></i>Not Verified
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">Account Role:</div>
                        <div class="col-md-8">
                            <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'primary' }}">
                                <i class="fas fa-{{ $user->role === 'admin' ? 'user-shield' : 'user' }} me-1"></i>
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">Registration Date:</div>
                        <div class="col-md-8">
                            <div>{{ $user->created_at->format('F d, Y') }}</div>
                            <div class="text-muted small">{{ $user->created_at->format('h:i A') }}</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 fw-medium">Last Updated:</div>
                        <div class="col-md-8">
                            <div>{{ $user->updated_at->format('F d, Y') }}</div>
                            <div class="text-muted small">{{ $user->updated_at->diffForHumans() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Account Status & Actions -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i> Account Statistics</h5>
                </div>
                <div class="card-body">
                    <!-- Resume Usage Progress -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-medium">Resume Usage</span>
                            <span class="text-muted">{{ $resumeCount }}/4 ({{ min(($resumeCount / 4) * 100, 100) }}%)</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-{{ $resumeCount >= 4 ? 'danger' : 'success' }}" 
                                 role="progressbar" 
                                 style="width: {{ min(($resumeCount / 4) * 100, 100) }}%">
                            </div>
                        </div>
                        <div class="mt-1 text-muted small">
                            @if($resumeCount >= 4)
                                <i class="fas fa-exclamation-triangle text-danger me-1"></i>
                                User has reached maximum resume limit
                            @else
                                Can create {{ 4 - $resumeCount }} more resumes
                            @endif
                        </div>
                    </div>
                    
                    <!-- Public/Private Resumes -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-medium">Resume Visibility</span>
                        </div>
                        <div class="d-flex">
                            <div class="flex-fill text-center">
                                <div class="display-6 text-success">{{ $publicResumeCount }}</div>
                                <div class="small">Public</div>
                            </div>
                            <div class="flex-fill text-center">
                                <div class="display-6 text-secondary">{{ $privateResumeCount }}</div>
                                <div class="small">Private</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Account Age -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-medium">Account Age</span>
                        </div>
                        <div class="text-center">
                            <div class="display-6 text-primary">{{ $accountAgeDays }}</div>
                            <div class="small">Days since registration</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User's Resumes -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i> User's Resumes ({{ $resumeCount }})</h5>
            @if($resumeCount > 0)
                <a href="{{ route('admin.resumes.index') }}?search={{ $user->email }}" class="btn btn-sm btn-outline-light">
                    <i class="fas fa-search me-1"></i> View All
                </a>
            @endif
        </div>
        <div class="card-body">
            @if($resumeCount > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Resume Name</th>
                                <th>Template</th>
                                <th>Visibility</th>
                                <th>Created</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->resumes as $resume)
                                @php
                                    // Safely get resume content
                                    $content = $resume->content;
                                    if (is_string($content)) {
                                        $content = json_decode($content, true) ?? [];
                                    }
                                    $resumeName = $content['header']['fullname'] ?? 'Untitled Resume';
                                @endphp
                                <tr>
                                    <td><strong>#{{ $resume->id }}</strong></td>
                                    <td>
                                        <div class="fw-medium">{{ $resumeName }}</div>
                                        @if(!empty($content['header']['role']))
                                            <div class="text-muted small">{{ $content['header']['role'] }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            <i class="fas fa-file-alt me-1"></i>{{ ucfirst($resume->template) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $resume->is_public ? 'success' : 'secondary' }}">
                                            <i class="fas fa-{{ $resume->is_public ? 'eye' : 'eye-slash' }} me-1"></i>
                                            {{ $resume->is_public ? 'Public' : 'Private' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>{{ $resume->created_at->format('M d, Y') }}</div>
                                        <div class="text-muted small">{{ $resume->created_at->diffForHumans() }}</div>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.resumes.show', $resume) }}" 
                                           class="btn btn-sm btn-info me-1" 
                                           title="View Resume">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('resumes.show', $resume) }}" 
                                           class="btn btn-sm btn-outline-primary me-1" 
                                           title="View Live" target="_blank">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <a href="{{ route('admin.resumes.export', $resume) }}" 
                                           class="btn btn-sm btn-outline-success me-1"
                                           title="Download PDF">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="text-muted">
                        <i class="fas fa-file-alt fa-3x mb-3"></i>
                        <h5>No Resumes Created</h5>
                        <p>This user hasn't created any resumes yet.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Admin Actions -->
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <div class="btn-group">
                @if(auth()->id() !== $user->id)
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning me-3">
                        <i class="fas fa-edit me-1"></i> Edit User
                    </a>
                    
                    <button type="button" class="btn btn-danger me-3" data-bs-toggle="modal" data-bs-target="#deleteUserModal">
                        <i class="fas fa-trash-alt me-1"></i> Delete User
                    </button>
                @else
                    <span class="btn btn-secondary disabled me-3" title="Cannot edit your own account here">
                        <i class="fas fa-edit me-1"></i> Edit User
                    </span>
                    <span class="btn btn-secondary disabled me-3" title="Cannot delete yourself">
                        <i class="fas fa-trash-alt me-1"></i> Delete User
                    </span>
                @endif
                
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-1"></i> Close
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
@if(auth()->id() !== $user->id)
<div class="modal fade" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this user?</p>
                <div class="alert alert-danger">
                    <strong>{{ $user->name }}</strong><br>
                    <small class="text-muted">
                        Email: {{ $user->email }}<br>
                        Role: {{ ucfirst($user->role) }}<br>
                        Resumes: {{ $resumeCount }}<br>
                        Joined: {{ $user->created_at->format('M d, Y') }}
                    </small>
                </div>
                <p class="text-danger mb-0">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    This will also delete all {{ $resumeCount }} resumes and cannot be undone.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-1"></i>Delete User
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
    .progress {
        border-radius: 5px;
    }
    .progress-bar {
        border-radius: 5px;
    }
    .display-6 {
        font-size: 2.5rem;
        font-weight: 300;
    }
</style>
@endpush