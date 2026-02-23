@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #6f42c1, #6610f2); color: #fff;">
                <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-between">
                    <div>
                        <h1 class="display-6 mb-2">Welcome, {{ auth()->user()->name }}!</h1>
                        <p class="mb-0 lead">
                            <i class="fas fa-chart-line me-1"></i>
                            Admin Dashboard - Monitor and manage your platform
                        </p>
                        <div class="mt-2">
                            <span class="badge bg-light text-dark me-2">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ now()->format('l, F j, Y') }}
                            </span>
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-clock me-1"></i>
                                {{ now()->format('h:i A') }}
                            </span>
                        </div>
                    </div>
                    <div class="mt-3 mt-md-0 text-center">
                        <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-user-shield fa-3x text-primary"></i>
                        </div>
                        <div class="mt-2">
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-star me-1"></i>Administrator
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted text-uppercase small">Total Users</h6>
                            <h2 class="mb-0">{{ $totalUsers }}</h2>
                        </div>
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-users fa-2x text-white"></i>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-success">
                            <i class="fas fa-arrow-up me-1"></i>
                            {{ $newUsersToday }} today
                        </span>
                        <a href="{{ route('admin.users.index') }}" class="text-decoration-none small">
                            View all <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted text-uppercase small">Total Resumes</h6>
                            <h2 class="mb-0">{{ $totalResumes }}</h2>
                        </div>
                        <div class="bg-success rounded-circle p-3">
                            <i class="fas fa-file-alt fa-2x text-white"></i>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-success">
                            <i class="fas fa-arrow-up me-1"></i>
                            {{ $newResumesToday }} today
                        </span>
                        <a href="{{ route('admin.resumes.index') }}" class="text-decoration-none small">
                            View all <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted text-uppercase small">Admins</h6>
                            <h2 class="mb-0">{{ $adminCount }}</h2>
                        </div>
                        <div class="bg-danger rounded-circle p-3">
                            <i class="fas fa-user-shield fa-2x text-white"></i>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">
                            <i class="fas fa-user me-1"></i>
                            {{ $adminPercentage }}% of users
                        </span>
                        <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="text-decoration-none small">
                            View <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="text-muted text-uppercase small">Public Resumes</h6>
                            <h2 class="mb-0">{{ $publicResumes }}</h2>
                        </div>
                        <div class="bg-info rounded-circle p-3">
                            <i class="fas fa-eye fa-2x text-white"></i>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">
                            <i class="fas fa-chart-pie me-1"></i>
                            {{ $publicPercentage }}% of resumes
                        </span>
                        <a href="{{ route('admin.resumes.index', ['status' => 'public']) }}" class="text-decoration-none small">
                            View <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Detailed Stats -->
    <div class="row mb-4">
        <!-- Recent Users -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-user-clock text-primary me-2"></i>Recent Users
                    </h5>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">
                        View All
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentUsers as $user)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                     style="width: 36px; height: 36px;">
                                                    <i class="fas fa-user text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-medium">{{ $user->name }}</div>
                                                    <div class="text-muted small">{{ $user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'primary' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="small">{{ $user->created_at->format('M d') }}</div>
                                            <div class="text-muted smaller">{{ $user->created_at->diffForHumans() }}</div>
                                        </td>
                                        <td>
                                            @if($user->email_verified_at)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>Verified
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Resumes -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-file-medical text-success me-2"></i>Recent Resumes
                    </h5>
                    <a href="{{ route('admin.resumes.index') }}" class="btn btn-sm btn-outline-success">
                        View All
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Resume</th>
                                    <th>User</th>
                                    <th>Template</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentResumes as $resume)
                                    @php
                                        $content = $resume->content;
                                        if (is_string($content)) {
                                            $content = json_decode($content, true) ?? [];
                                        }
                                        $resumeName = $content['header']['fullname'] ?? 'Untitled Resume';
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-medium">{{ Str::limit($resumeName, 20) }}</div>
                                            <div class="text-muted small">#{{ $resume->id }}</div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                     style="width: 28px; height: 28px;">
                                                    <i class="fas fa-user fa-xs text-primary"></i>
                                                </div>
                                                <div class="small">{{ $resume->user->name }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                {{ ucfirst($resume->template) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $resume->is_public ? 'success' : 'secondary' }}">
                                                <i class="fas fa-{{ $resume->is_public ? 'eye' : 'eye-slash' }} me-1"></i>
                                                {{ $resume->is_public ? 'Public' : 'Private' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row mb-4">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px;">
                        <i class="fas fa-users fa-2x text-white"></i>
                    </div>
                    <h3>{{ $usersWithResumes }}</h3>
                    <p class="text-muted mb-0">Users with Resumes</p>
                    <div class="mt-2 small">
                        {{ $resumeUserPercentage }}% of users have created resumes
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px;">
                        <i class="fas fa-chart-bar fa-2x text-white"></i>
                    </div>
                    <h3>{{ $avgResumesPerUser }}</h3>
                    <p class="text-muted mb-0">Avg. Resumes per User</p>
                    <div class="mt-2 small">
                        Max: {{ $maxResumesPerUser }} resumes by a single user
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="bg-dark rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px;">
                        <i class="fas fa-calendar-alt fa-2x text-white"></i>
                    </div>
                    <h3>{{ $totalResumesToday }}</h3>
                    <p class="text-muted mb-0">Resumes Created Today</p>
                    <div class="mt-2 small">
                        <i class="fas fa-arrow-up text-success me-1"></i>
                        {{ $resumeGrowth }}% increase from yesterday
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <a href="{{ route('admin.users.create') }}" class="btn btn-outline-primary w-100 h-100 py-3">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-user-plus fa-2x mb-2"></i>
                                    <span>Add New User</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-success w-100 h-100 py-3">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-users fa-2x mb-2"></i>
                                    <span>Manage Users</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="{{ route('admin.resumes.index') }}" class="btn btn-outline-info w-100 h-100 py-3">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-file-alt fa-2x mb-2"></i>
                                    <span>View Resumes</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning w-100 h-100 py-3">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-sync-alt fa-2x mb-2"></i>
                                    <span>Refresh Stats</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Status -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">System Status</h6>
                            <div class="d-flex align-items-center">
                                <div class="bg-success rounded-circle me-2" style="width: 10px; height: 10px;"></div>
                                <span class="small">All systems operational</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted">Last updated: {{ now()->format('h:i A') }}</div>
                            <div class="small">
                                <i class="fas fa-database me-1"></i>
                                {{ \App\Models\User::count() + \App\Models\Resume::count() }} total records
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        transition: transform 0.2s ease-in-out;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .smaller {
        font-size: 0.75rem;
    }
    .btn-outline-primary, .btn-outline-success, .btn-outline-info, .btn-outline-warning {
        transition: all 0.3s ease;
    }
    .btn-outline-primary:hover {
        background-color: #0d6efd;
        color: white;
    }
    .btn-outline-success:hover {
        background-color: #198754;
        color: white;
    }
    .btn-outline-info:hover {
        background-color: #0dcaf0;
        color: white;
    }
    .btn-outline-warning:hover {
        background-color: #ffc107;
        color: black;
    }
</style>
@endpush