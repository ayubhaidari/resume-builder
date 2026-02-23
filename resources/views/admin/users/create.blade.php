@extends('layouts.admin')

@section('title', 'Add New User')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Create New User</h3>
            <p class="text-muted mb-0">Add a new user account to the system</p>
        </div>
        <div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Users
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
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
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Admin Accounts</h6>
                            <h3 class="mb-0">{{ $adminCount ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-user-shield fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Available Slots</h6>
                            <h3 class="mb-0">Unlimited</h3>
                        </div>
                        <i class="fas fa-user-plus fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Form -->
    <div class="row">
        <!-- Left Column: Create Form -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i> New User Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.users.store') }}" method="POST" id="createUserForm">
                        @csrf

                        <!-- Name Field -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="name" class="col-form-label fw-medium">
                                    <i class="fas fa-user me-1 text-primary"></i> Full Name
                                </label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" id="name" name="name" 
                                       value="{{ old('name') }}" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       placeholder="Enter user's full name"
                                       required
                                       autofocus>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Enter the user's full name (e.g., John Doe)
                                </div>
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
                                       value="{{ old('email') }}" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       placeholder="Enter email address"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Must be a valid email address. User will login with this email.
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
                                    <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select a role</option>
                                    <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>
                                        <i class="fas fa-user me-1"></i> Regular User
                                    </option>
                                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                                        <i class="fas fa-user-shield me-1"></i> Administrator
                                    </option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    <span class="text-danger">
                                        Admin users have full system access. Choose carefully.
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="password" class="col-form-label fw-medium">
                                    <i class="fas fa-key me-1 text-primary"></i> Password
                                </label>
                            </div>
                            <div class="col-md-9">
                                <div class="input-group">
                                    <input type="password" id="password" name="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           placeholder="Enter secure password"
                                           required
                                           autocomplete="new-password">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Minimum 8 characters. Include letters, numbers, and symbols for security.
                                </div>
                                
                                <!-- Password Strength Meter -->
                                <div class="mt-2">
                                    <div class="progress" style="height: 5px;">
                                        <div class="progress-bar" id="passwordStrength" 
                                             role="progressbar" style="width: 0%"></div>
                                    </div>
                                    <small class="text-muted" id="passwordHint">Password strength</small>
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
                                <div class="input-group">
                                    <input type="password" id="password_confirmation" name="password_confirmation" 
                                           class="form-control @error('password_confirmation') is-invalid @enderror" 
                                           placeholder="Confirm the password"
                                           required
                                           autocomplete="new-password">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirmation">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password_confirmation')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Re-enter the password to confirm.
                                </div>
                            </div>
                        </div>

                        <!-- Email Verification -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label class="col-form-label fw-medium">
                                    <i class="fas fa-envelope-check me-1 text-primary"></i> Email Verification
                                </label>
                            </div>
                            <div class="col-md-9">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" 
                                           id="auto_verify" name="auto_verify" value="1" checked>
                                    <label class="form-check-label" for="auto_verify">
                                        Auto-verify email address
                                    </label>
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    When checked, the user's email will be automatically verified.
                                    Uncheck if you want the user to verify their own email.
                                </div>
                            </div>
                        </div>

                        <!-- Send Welcome Email -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label class="col-form-label fw-medium">
                                    <i class="fas fa-paper-plane me-1 text-primary"></i> Welcome Email
                                </label>
                            </div>
                            <div class="col-md-9">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" 
                                           id="send_welcome_email" name="send_welcome_email" value="1" checked>
                                    <label class="form-check-label" for="send_welcome_email">
                                        Send welcome email with login instructions
                                    </label>
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Sends an email with account details and login instructions.
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-md-9 offset-md-3">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-success px-4">
                                        <i class="fas fa-user-plus me-1"></i> Create User Account
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="fas fa-redo me-1"></i> Clear Form
                                    </button>
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-danger">
                                        <i class="fas fa-times me-1"></i> Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column: Help & Guidelines -->
        <div class="col-lg-4">
            <!-- Guidelines Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-book me-2"></i> Creation Guidelines</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6 class="alert-heading mb-2">
                            <i class="fas fa-lightbulb me-1"></i> Best Practices
                        </h6>
                        <ul class="mb-0 small">
                            <li>Use the user's real name for easy identification</li>
                            <li>Ensure email is correct and accessible</li>
                            <li>Generate a strong, secure password</li>
                            <li>Choose appropriate role based on user needs</li>
                            <li>Send welcome email for new users</li>
                        </ul>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-shield-alt me-1"></i> Security Tips
                        </h6>
                        <ul class="list-unstyled small">
                            <li class="mb-1">
                                <i class="fas fa-check-circle text-success me-1"></i>
                                Use passwords with 8+ characters
                            </li>
                            <li class="mb-1">
                                <i class="fas fa-check-circle text-success me-1"></i>
                                Include uppercase & lowercase letters
                            </li>
                            <li class="mb-1">
                                <i class="fas fa-check-circle text-success me-1"></i>
                                Add numbers and special characters
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success me-1"></i>
                                Avoid common words and patterns
                            </li>
                        </ul>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-user-shield me-1"></i> Role Information
                        </h6>
                        <div class="border-start border-3 border-primary ps-3">
                            <h6 class="mb-1">Regular User</h6>
                            <p class="small mb-2">Can create and manage up to 4 resumes</p>
                            
                            <h6 class="mb-1">Administrator</h6>
                            <p class="small mb-0">Full system access including user management</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-1"></i> View All Users
                        </a>
                        <button type="button" class="btn btn-outline-success" id="generatePassword">
                            <i class="fas fa-random me-1"></i> Generate Secure Password
                        </button>
                        <button type="reset" form="createUserForm" class="btn btn-outline-warning">
                            <i class="fas fa-broom me-1"></i> Clear All Fields
                        </button>
                    </div>
                    
                    <hr>
                    
                    <div class="text-center">
                        <h6 class="text-muted mb-2">Need Help?</h6>
                        <p class="small mb-0">Check the user management documentation for detailed instructions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle functionality
    const togglePassword = document.getElementById('togglePassword');
    const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
    const passwordField = document.getElementById('password');
    const passwordConfirmationField = document.getElementById('password_confirmation');
    
    togglePassword.addEventListener('click', function() {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
    
    togglePasswordConfirmation.addEventListener('click', function() {
        const type = passwordConfirmationField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordConfirmationField.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
    
    // Password strength checker
    const passwordStrengthBar = document.getElementById('passwordStrength');
    const passwordHint = document.getElementById('passwordHint');
    
    passwordField.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;
        let hint = 'Very Weak';
        let color = 'bg-danger';
        
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        switch(strength) {
            case 1:
                hint = 'Very Weak';
                color = 'bg-danger';
                break;
            case 2:
                hint = 'Weak';
                color = 'bg-warning';
                break;
            case 3:
                hint = 'Fair';
                color = 'bg-info';
                break;
            case 4:
                hint = 'Good';
                color = 'bg-primary';
                break;
            case 5:
                hint = 'Strong';
                color = 'bg-success';
                break;
        }
        
        const percentage = (strength / 5) * 100;
        passwordStrengthBar.style.width = percentage + '%';
        passwordStrengthBar.className = 'progress-bar ' + color;
        passwordHint.textContent = hint;
        passwordHint.className = strength >= 3 ? 'text-success' : 'text-danger';
    });
    
    // Generate secure password
    document.getElementById('generatePassword').addEventListener('click', function() {
        const chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+-=[]{}|;:,.<>?';
        let password = '';
        
        // Ensure at least one of each required character type
        password += 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.charAt(Math.floor(Math.random() * 26));
        password += 'abcdefghijklmnopqrstuvwxyz'.charAt(Math.floor(Math.random() * 26));
        password += '0123456789'.charAt(Math.floor(Math.random() * 10));
        password += '!@#$%^&*()_+-='.charAt(Math.floor(Math.random() * 14));
        
        // Fill remaining characters
        for (let i = 4; i < 12; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        
        // Shuffle the password
        password = password.split('').sort(() => 0.5 - Math.random()).join('');
        
        // Set the password field
        passwordField.value = password;
        passwordConfirmationField.value = password;
        
        // Trigger password strength check
        passwordField.dispatchEvent(new Event('input'));
        
        // Show success message
        alert('Generated secure password: ' + password + '\n\nPassword has been copied to both fields.');
    });
    
    // Form validation
    document.getElementById('createUserForm').addEventListener('submit', function(e) {
        const password = passwordField.value;
        const confirm = passwordConfirmationField.value;
        
        if (password !== confirm) {
            e.preventDefault();
            alert('Passwords do not match. Please check and try again.');
            passwordConfirmationField.focus();
            return false;
        }
        
        if (password.length < 8) {
            e.preventDefault();
            alert('Password must be at least 8 characters long.');
            passwordField.focus();
            return false;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Creating User...';
        submitBtn.disabled = true;
        
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 3000);
    });
});
</script>
@endpush

@push('styles')
<style>
    .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }
    .progress-bar {
        transition: width 0.3s ease;
    }
    .border-start {
        border-color: #0d6efd !important;
    }
</style>
@endpush