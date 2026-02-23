@extends('layouts.admin')

@section('title', 'Manage Resumes')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Resume Management</h3>
            <p class="text-muted mb-0">Total: {{ $resumes->total() }} resumes | Public: {{ $publicCount }} | Private: {{ $privateCount }}</p>
        </div>
        <div class="d-flex gap-2">
            <!-- Search Form -->
            <form action="{{ route('admin.resumes.index') }}" method="GET" class="me-2">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by user or template..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.resumes.index') }}" class="btn btn-outline-danger">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>
            </form>
            
            <!-- Filters -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('admin.resumes.index') }}">All Resumes</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('admin.resumes.index', ['status' => 'public']) }}">
                        <i class="fas fa-eye text-success me-2"></i>Public Only
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.resumes.index', ['status' => 'private']) }}">
                        <i class="fas fa-eye-slash text-secondary me-2"></i>Private Only
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    @foreach(['classic', 'modern', 'professional', 'creative'] as $template)
                        <li><a class="dropdown-item" href="{{ route('admin.resumes.index', ['template' => $template]) }}">
                            <i class="fas fa-file-alt me-2"></i>{{ ucfirst($template) }} Template
                        </a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Total Resumes</h6>
                            <h3 class="mb-0">{{ $totalResumes }}</h3>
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
                            <h3 class="mb-0">{{ $publicCount }}</h3>
                        </div>
                        <i class="fas fa-eye fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Private Resumes</h6>
                            <h3 class="mb-0">{{ $privateCount }}</h3>
                        </div>
                        <i class="fas fa-eye-slash fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Users with Resumes</h6>
                            <h3 class="mb-0">{{ $usersWithResumes }}</h3>
                        </div>
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumes Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Resume Name</th>
                            <th>Template</th>
                            <th>Visibility</th>
                            <th>Created</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resumes as $resume)
                            @php
                                // SAFE WAY TO GET CONTENT - handles both array and JSON string
                                $content = $resume->content;
                                if (is_string($content)) {
                                    $content = json_decode($content, true) ?? [];
                                }
                                
                                $resumeName = $content['header']['fullname'] ?? 'Untitled Resume';
                                $userEmail = $resume->user->email ?? 'N/A';
                            @endphp
                            <tr>
                                <td><strong>#{{ $resume->id }}</strong></td>
                                <td>
                                    <div>
                                        <strong>{{ $resume->user->name }}</strong>
                                        <div class="text-muted small">{{ $userEmail }}</div>
                                    </div>
                                </td>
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
                                    <form action="{{ route('admin.resumes.toggle-visibility', $resume) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm p-0 border-0 bg-transparent">
                                            <span class="badge bg-{{ $resume->is_public ? 'success' : 'secondary' }} cursor-pointer">
                                                <i class="fas fa-{{ $resume->is_public ? 'eye' : 'eye-slash' }} me-1"></i>
                                                {{ $resume->is_public ? 'Public' : 'Private' }}
                                            </span>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div>{{ $resume->created_at->format('M d, Y') }}</div>
                                    <div class="text-muted small">{{ $resume->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="text-center">
                                    <!-- View Button -->
                                    <a href="{{ route('admin.resumes.show', $resume) }}" 
                                       class="btn btn-sm btn-info me-1" 
                                       title="View Resume">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <!-- View as User Button -->
                                    <a href="{{ route('resumes.show', $resume) }}" 
                                       class="btn btn-sm btn-outline-primary me-1" 
                                       title="View as User" target="_blank">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                    
                                    <!-- Download PDF Button -->
                                    <a href="{{ route('admin.resumes.export', $resume) }}" 
                                       class="btn btn-sm btn-outline-success me-1"
                                       title="Download PDF">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    
                                    <!-- Delete Button -->
                                    <button type="button" 
                                            class="btn btn-sm btn-danger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteResumeModal{{ $resume->id }}"
                                            title="Delete Resume">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>

                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteResumeModal{{ $resume->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Delete Resume</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete this resume?</p>
                                                    <div class="alert alert-warning">
                                                        <strong>{{ $resumeName }}</strong><br>
                                                        <small class="text-muted">
                                                            User: {{ $resume->user->name }}<br>
                                                            Template: {{ ucfirst($resume->template) }}
                                                        </small>
                                                    </div>
                                                    <p class="text-danger mb-0">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                                        This action cannot be undone.
                                                    </p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <form action="{{ route('admin.resumes.destroy', $resume) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">
                                                            <i class="fas fa-trash-alt me-1"></i>Delete Resume
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-file-alt fa-3x mb-3"></i>
                                        <h5>No resumes found</h5>
                                        @if(request()->anyFilled(['search', 'status', 'template']))
                                            <p>Try changing your filters or search term</p>
                                            <a href="{{ route('admin.resumes.index') }}" class="btn btn-outline-primary">
                                                Clear Filters
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($resumes->hasPages())
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Showing {{ $resumes->firstItem() }} to {{ $resumes->lastItem() }} of {{ $resumes->total() }} entries
                    </div>
                    <div>
                        {{ $resumes->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .cursor-pointer {
        cursor: pointer;
    }
    .badge:hover {
        opacity: 0.9;
    }
</style>
@endpush