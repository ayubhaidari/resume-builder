@extends('layouts.admin')

@section('title', 'Manage Users')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>User Management</h3>
            <p class="text-muted mb-0">Total: {{ $users->total() }} users | Admins: {{ $adminCount ?? 0 }} | Regular Users: {{ $userCount ?? 0 }}</p>
        </div>
        <div class="d-flex gap-2">
            <!-- Search Form -->
            <form action="{{ route('admin.users.index') }}" method="GET" class="me-2">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or email..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-danger">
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
                    <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">All Users</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('admin.users.index', ['role' => 'admin']) }}">
                        <i class="fas fa-user-shield text-danger me-2"></i>Admins Only
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.users.index', ['role' => 'user']) }}">
                        <i class="fas fa-user text-primary me-2"></i>Regular Users
                    </a></li>
                </ul>
            </div>
            
            <!-- Add User Button -->
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add User
            </a>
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Stats Cards (Simplified) -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Total Users</h6>
                            <h3 class="mb-0">{{ $totalUsers ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Admins</h6>
                            <h3 class="mb-0">{{ $adminCount ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-user-shield fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Users with Resumes</h6>
                            <h3 class="mb-0">{{ $usersWithResumes ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table (Simplified) -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Resumes</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td><strong>#{{ $user->id }}</strong></td>
                                <td>
                                    <div>
                                        <strong>{{ $user->name }}</strong>
                                        @if($user->email_verified_at)
                                            <span class="badge bg-success ms-1" title="Email Verified">
                                                <i class="fas fa-check-circle"></i>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>{{ $user->email }}</div>
                                    @if(!$user->email_verified_at)
                                        <span class="badge bg-warning text-dark small">Not Verified</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'primary' }}">
                                        <i class="fas fa-{{ $user->role === 'admin' ? 'user-shield' : 'user' }} me-1"></i>
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $resumeCount = $user->resumes()->count();
                                        $maxResumes = 4; // Your limit
                                    @endphp
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                            <div class="progress-bar bg-{{ $resumeCount >= $maxResumes ? 'danger' : 'success' }}" 
                                                 role="progressbar" 
                                                 style="width: {{ min(($resumeCount / $maxResumes) * 100, 100) }}%">
                                            </div>
                                        </div>
                                        <span class="small">{{ $resumeCount }}/{{ $maxResumes }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($user->email_verified_at)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Verified
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-times-circle me-1"></i>Unverified
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $user->created_at->format('M d, Y') }}</div>
                                    <div class="text-muted small">{{ $user->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="text-center">
                                    <!-- View Button -->
                                    <a href="{{ route('admin.users.show', $user) }}" 
                                       class="btn btn-sm btn-info me-1" 
                                       title="View User">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.users.edit', $user) }}" 
                                       class="btn btn-sm btn-warning me-1" 
                                       title="Edit User">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <!-- Delete Button -->
                                    @if(auth()->id() !== $user->id)
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteUserModal{{ $user->id }}"
                                                title="Delete User">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    @else
                                        <span class="btn btn-sm btn-secondary disabled" title="Cannot delete yourself">
                                            <i class="fas fa-trash-alt"></i>
                                        </span>
                                    @endif

                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1">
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
                                                            Resumes: {{ $user->resumes()->count() }}
                                                        </small>
                                                    </div>
                                                    <p class="text-danger mb-0">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                                        This will also delete all their resumes and cannot be undone.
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
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-3x mb-3"></i>
                                        <h5>No users found</h5>
                                        @if(request()->anyFilled(['search', 'role']))
                                            <p>Try changing your filters or search term</p>
                                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">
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
            @if($users->hasPages())
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries
                    </div>
                    <div>
                        {{ $users->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .progress {
        min-width: 60px;
    }
</style>
@endpush