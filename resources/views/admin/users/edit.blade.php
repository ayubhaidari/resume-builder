@extends('layouts.admin')

@section('title', 'Edit User: ' . $user->name)

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Edit User</h3>
            <p class="text-muted mb-0">ID: #{{ $user->id }} | {{ $user->email }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-info">
                <i class="fas fa-eye me-1"></i> View User
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Users
            </a>
        </div>
    </div>

    <!-- User Stats (Quick Overview) -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Resumes</h6>
                            <h3 class="mb-0">{{ $user->resumes()->count() }}</h3>
                        </div>
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card {{ $user->role === 'admin' ? 'bg-danger' : 'bg-success' }} text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Current Role</h6>
                            <h5 class="mb-0">{{ ucfirst($user->role) }}</h5>
                        </div>
                        <i class="fas fa-{{ $user->role === 'admin' ? 'user-shield' : 'user' }} fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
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
        <div class="col-md-3">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Member Since</h6>
                            <h5 class="mb-0">{{ $user->created_at->format('M Y') }}</h5>
                        </div>
                        <i class="fas fa-calendar-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="row">
        <!-- Left Column: Basic Information -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i> Edit User Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Name Field -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="name" class="col-form-label fw-medium">
                                    <i class="fas fa-user me-1 text-primary"></i> Full Name
                                </label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" 
                                       value="{{ old('name', $user->name) }}" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       placeholder="Enter user's full name"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="email" class="col-form-label fw-medium">
                                    <i class="fas fa-envelope me-1 text-primary"></i> Email Address
                                </label>
                            </div>
                            <div class="col-md-9">
                                <input type="email" id="email" name="email" 
                                       value="{{ old('email', $user->email) }}" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       placeholder="Enter email address"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    @if($user->email_verified_at)
                                        <span class="text-success">
                                            <i class="fas fa-check-circle me-1"></i>Email verified on {{ $user->email_verified_at->format('M d, Y') }}
                                        </span>
                                    @else
                                        <span class="text-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Email not verified
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Role Field -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="role" class="col-form-label fw-medium">
                                    <i class="fas fa-user-tag me-1 text-primary"></i> User Role
                                </label>
                            </div>
                            <div class="col-md-9">
                                <select id="role" name="role" 
                                        class="form-select @error('role') is-invalid @enderror" 
                                        required>
                                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>
                                        <i class="fas fa-user me-1"></i> Regular User
                                    </option>
                                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                        <i class="fas fa-user-shield me-1"></i> Administrator
                                    </option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <span class="text-danger">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Changing role to Admin will grant full system access
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Password Field (Optional) -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="password" class="col-form-label fw-medium">
                                    <i class="fas fa-key me-1 text-primary"></i> Password
                                </label>
                            </div>
                            <div class="col-md-9">
                                <input type="password" id="password" name="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       placeholder="Leave blank to keep current password"
                                       autocomplete="new-password">
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Minimum 8 characters. Leave empty to keep existing password.
                                </div>
                            </div>
                        </div>

                        <!-- Password Confirmation -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="password_confirmation" class="col-form-label fw-medium">
                                    <i class="fas fa-key me-1 text-primary"></i> Confirm Password
                                </label>
                            </div>
                            <div class="col-md-9">
                                <input type="password" id="password_confirmation" name="password_confirmation" 
                                       class="form-control" 
                                       placeholder="Confirm new password"
                                       autocomplete="new-password">
                            </div>
                        </div>

                        <!-- Email Verification Toggle -->
                        @if(auth()->id() !== $user->id)
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label class="col-form-label fw-medium">
                                    <i class="fas fa-envelope-check me-1 text-primary"></i> Email Verification
                                </label>
                            </div>
                            <div class="col-md-9">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" 
                                           id="verify_email" name="verify_email" 
                                           value="1" {{ $user->email_verified_at ? 'checked' : '' }}>
                                    <label class="form-check-label" for="verify_email">
                                        Verify user's email address
                                    </label>
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Toggle email verification status. Verified users can access all features.
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-md-9 offset-md-3">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-success px-4">
                                        <i class="fas fa-save me-1"></i> Update User
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="fas fa-redo me-1"></i> Reset
                                    </button>
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-danger">
                                        <i class="fas fa-times me-1"></i> Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column: User Info & Danger Zone -->
        <div class="col-md-4">
            <!-- User Information Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> User Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">Account Details</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-id-card me-2 text-primary"></i>
                                <strong>ID:</strong> #{{ $user->id }}
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                <strong>Created:</strong> {{ $user->created_at->format('M d, Y') }}
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-history me-2 text-primary"></i>
                                <strong>Updated:</strong> {{ $user->updated_at->diffForHumans() }}
                            </li>
                            <li>
                                <i class="fas fa-file-alt me-2 text-primary"></i>
                                <strong>Resumes:</strong> {{ $user->resumes()->count() }}/4
                            </li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6 class="alert-heading mb-2">
                            <i class="fas fa-lightbulb me-1"></i> Editing Tips
                        </h6>
                        <ul class="mb-0 small">
                            <li>Email changes require the user to verify their new email</li>
                            <li>Password changes take effect immediately</li>
                            <li>Role changes may affect user permissions</li>
                            <li>Always double-check before making changes</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            @if(auth()->id() !== $user->id)
            <div class="card shadow-sm border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i> Danger Zone</h5>
                </div>
                <div class="card-body">
                    <p class="text-danger mb-3">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        These actions are irreversible. Proceed with caution.
                    </p>
                    
                    <div class="d-grid gap-2">
                        <!-- Delete User Button -->
                        <button type="button" class="btn btn-outline-danger" 
                                data-bs-toggle="modal" data-bs-target="#deleteUserModal">
                            <i class="fas fa-trash-alt me-1"></i> Delete This User
                        </button>
                        
                        <!-- Reset Password Button -->
                        <button type="button" class="btn btn-outline-warning" 
                                data-bs-toggle="modal" data-bs-target="#resetPasswordModal">
                            <i class="fas fa-key me-1"></i> Reset Password
                        </button>
                    </div>
                </div>
            </div>
            @else
            <div class="card shadow-sm border-secondary">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i> Your Account</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <h6 class="alert-heading mb-2">
                            <i class="fas fa-info-circle me-1"></i> Important Note
                        </h6>
                        <p class="mb-0 small">
                            You are editing your own account. Some actions are restricted for security reasons. 
                            To change your own password or email, please use your profile page.
                        </p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-user-edit me-1"></i> Go to My Profile
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete User Modal -->
@if(auth()->id() !== $user->id)
<div class="modal fade" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i> Delete User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this user permanently?</p>
                <div class="alert alert-danger">
                    <strong>{{ $user->name }}</strong><br>
                    <small class="text-muted">
                        Email: {{ $user->email }}<br>
                        Role: {{ ucfirst($user->role) }}<br>
                        Resumes: {{ $user->resumes()->count() }}<br>
                        Joined: {{ $user->created_at->format('M d, Y') }}
                    </small>
                </div>
                <div class="alert alert-warning">
                    <h6 class="alert-heading">
                        <i class="fas fa-exclamation-circle me-1"></i> Warning
                    </h6>
                    <ul class="mb-0 small">
                        <li>This action cannot be undone</li>
                        <li>All user data will be permanently deleted</li>
                        <li>{{ $user->resumes()->count() }} resumes will be deleted</li>
                        <li>User will lose access to the system</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-1"></i>Delete User Permanently
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-warning">
                    <i class="fas fa-key me-2"></i> Reset Password
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Reset password for <strong>{{ $user->name }}</strong>?</p>
                <div class="alert alert-info">
                    <h6 class="alert-heading">
                        <i class="fas fa-info-circle me-1"></i> Password Reset Info
                    </h6>
                    <ul class="mb-0 small">
                        <li>User will receive a password reset email</li>
                        <li>They can set their own new password</li>
                        <li>Current password will become invalid</li>
                        <li>User remains logged out until password reset</li>
                    </ul>
                </div>
                <form action="{{ route('admin.users.reset-password', $user) }}" method="POST" id="resetPasswordForm">
                    @csrf
                    <div class="mb-3">
                        <label for="reset_reason" class="form-label small">Reason for reset (optional):</label>
                        <textarea class="form-control" id="reset_reason" name="reset_reason" rows="2" placeholder="e.g., User requested password reset"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="resetPasswordForm" class="btn btn-warning">
                    <i class="fas fa-key me-1"></i>Send Password Reset Email
                </button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
    .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }
    .border-danger {
        border: 2px solid #dc3545 !important;
    }
    .border-secondary {
        border: 2px solid #6c757d !important;
    }
</style>
@endpush