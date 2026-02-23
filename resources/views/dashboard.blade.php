@extends('layouts.frontend')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">

    {{-- Header Row --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">My Resumes</h4>
        @php
        $resumeCount = auth()->user()->resumes->count();
        $remaining = 4 - $resumeCount;
        @endphp

        @if($resumeCount < 4)
            <a href="{{ route('resumes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create Resume ({{ $remaining }} left)
            </a>
        @else
            <button class="btn btn-secondary" disabled>
                <i class="fas fa-lock"></i> Resume limit reached (4/4)
            </button>
        @endif
    </div>

    {{-- Resume Limits Info --}}
    <div class="alert alert-info mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-info-circle fa-lg me-3"></i>
            <div>
                <h6 class="alert-heading mb-1">Resume Limits</h6>
                <p class="mb-0">
                    You can create up to <strong>4 resumes total</strong>. 
                    You can use any template combination. 
                    To create a new resume, delete an existing one first.
                </p>
            </div>
        </div>
    </div>

    {{-- Resume Usage Progress --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <span class="fw-semibold">Resume Usage</span>
                <span>{{ $resumeCount }}/4</span>
            </div>
            <div class="progress" style="height: 10px;">
                <div class="progress-bar 
                    @if($resumeCount <= 2) bg-success
                    @elseif($resumeCount == 3) bg-warning
                    @else bg-danger
                    @endif" 
                    role="progressbar" 
                    style="width: {{ ($resumeCount/4)*100 }}%">
                </div>
            </div>
            <div class="mt-2 text-muted small">
                @if($resumeCount < 4)
                    You have {{ $remaining }} resume{{ $remaining > 1 ? 's' : '' }} remaining.
                @else
                    You've reached the maximum limit of 4 resumes.
                @endif
            </div>
        </div>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Empty State --}}
    @if($resumes->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
            <h5>No resumes yet</h5>
            <p class="text-muted">Create your first resume to get started.</p>
            <a href="{{ route('resumes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create Resume
            </a>
        </div>
    @else

    {{-- Resumes Grid (4 per row) --}}
    <div class="row g-4">
        @foreach($resumes as $resume)
            @php
                // FIX: Properly decode the JSON content
                $content = $resume->content;
                if (is_string($content)) {
                    $content = json_decode($content, true);
                }
                $header = $content['header'] ?? [];
                
                $templateColors = [
                    'classic' => '#4f46e5',
                    'modern' => '#10b981',
                    'professional' => '#3b82f6',
                    'creative' => '#f59e0b',
                ];
                $color = $templateColors[$resume->template] ?? '#6b7280';
                $templateIcons = [
                    'classic' => 'fas fa-file-alt',
                    'modern' => 'fas fa-file-medical-alt',
                    'professional' => 'fas fa-file-contract',
                    'creative' => 'fas fa-palette',
                ];
                $icon = $templateIcons[$resume->template] ?? 'fas fa-file-alt';
                
                // Count stats - FIX: Use decoded content
                $experienceCount = count($content['experience'] ?? []);
                $skillsCount = count($content['skills'] ?? []);
                $projectsCount = count($content['projects'] ?? []);
            @endphp

            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm resume-card">

                    {{-- Card Header --}}
                    <div class="card-header d-flex justify-content-between align-items-center"
                         style="border-top:4px solid {{ $color }}; background: linear-gradient(90deg, {{ $color }}15, transparent);">
                        <div class="d-flex align-items-center">
                            <i class="{{ $icon }} me-2" style="color: {{ $color }}"></i>
                            <span class="badge text-white template-badge" style="background:{{ $color }}">
                                {{ ucfirst($resume->template) }}
                            </span>
                        </div>

                        <div class="d-flex gap-1">
                            @if($resume->is_public)
                                <span class="badge bg-success" data-bs-toggle="tooltip" title="Public - Anyone can view">
                                    <i class="fas fa-globe"></i>
                                </span>
                            @else
                                <span class="badge bg-secondary" data-bs-toggle="tooltip" title="Private - Only you can view">
                                    <i class="fas fa-lock"></i>
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Card Body --}}
                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold mb-1">
                            {{ $header['fullname'] ?? 'Untitled Resume' }}
                        </h6>

                        <small class="text-muted mb-2">
                            {{ $header['role'] ?? 'No role specified' }}
                        </small>

                        @if(!empty($header['summary']))
                            <p class="small text-muted">
                                {{ Str::limit($header['summary'], 90) }}
                            </p>
                        @endif

                        {{-- Template Switcher --}}
                        <div class="mt-2 mb-3">
                            <label class="form-label small text-muted mb-1">Template:</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text" style="background-color: {{ $color }}; color: white;">
                                    <i class="{{ $icon }}"></i>
                                </span>
                                <select class="form-select template-switcher" data-id="{{ $resume->id }}">
                                    @foreach(['classic', 'modern', 'professional', 'creative'] as $tpl)
                                        <option value="{{ $tpl }}" {{ $resume->template === $tpl ? 'selected' : '' }}>
                                            {{ ucfirst($tpl) }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="input-group-text">
                                    <i class="fas fa-chevron-down"></i>
                                </span>
                            </div>
                            <small class="text-muted d-block mt-1">Changes apply immediately</small>
                        </div>

                        {{-- Resume Stats --}}
                        <div class="mb-3">
                            <div class="row g-1">
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center" data-bs-toggle="tooltip" title="Experience entries">
                                        <small class="text-muted d-block">Exp</small>
                                        <strong>{{ $experienceCount }}</strong>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center" data-bs-toggle="tooltip" title="Skills listed">
                                        <small class="text-muted d-block">Skills</small>
                                        <strong>{{ $skillsCount }}</strong>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2 text-center" data-bs-toggle="tooltip" title="Projects">
                                        <small class="text-muted d-block">Projects</small>
                                        <strong>{{ $projectsCount }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('resumes.show', $resume) }}"
                                   class="btn btn-outline-primary" target="_blank" data-bs-toggle="tooltip" title="Preview">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('resumes.edit', $resume) }}"
                                   class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="{{ route('resumes.export-pdf', $resume) }}"
                                   class="btn btn-outline-success" target="_blank" data-bs-toggle="tooltip" title="Export PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>

                                <button class="btn btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-id="{{ $resume->id }}"
                                        data-name="{{ $header['fullname'] ?? 'Untitled Resume' }}"
                                        data-bs-toggle="tooltip" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>

                            <small class="text-muted" data-bs-toggle="tooltip" title="{{ $resume->updated_at->format('M d, Y h:i A') }}">
                                {{ $resume->updated_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    @endif
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Resume</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                    <p id="deleteText" class="mb-0"></p>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                <form method="POST" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.resume-card {
    transition: transform .2s ease, box-shadow .2s ease;
    border: 1px solid #e9ecef;
}
.resume-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,.08) !important;
}
.template-badge {
    font-size: 0.7rem;
    padding: 3px 8px;
}
/* Toast notifications */
.toast-container {
    z-index: 1090;
}
.toast {
    backdrop-filter: blur(10px);
}
@media (max-width: 576px) {
    .toast-container {
        bottom: 20px;
        right: 20px;
        left: 20px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Delete Modal
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (e) {
            const btn = e.relatedTarget;
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');
            const text = document.getElementById('deleteText');
            const form = document.getElementById('deleteForm');

            text.textContent = `Are you sure you want to delete "${name}"? This will free up a slot for a new resume.`;
            form.action = `/resumes/${id}`;
        });
    }

    // Template Switcher
    document.querySelectorAll('.template-switcher').forEach(select => {
        select.addEventListener('change', async function() {
            const resumeId = this.dataset.id;
            const template = this.value;
            const card = this.closest('.resume-card');
            const badge = card.querySelector('.template-badge');
            const icon = card.querySelector('.card-header i');
            
            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!csrfToken) {
                showToast('Security token not found. Please refresh the page.', 'danger');
                this.value = badge.textContent.toLowerCase();
                return;
            }

            // Colors and icons mapping
            const colors = {
                'classic': '#4f46e5',
                'modern': '#10b981',
                'professional': '#3b82f6',
                'creative': '#f59e0b',
            };
            const icons = {
                'classic': 'fas fa-file-alt',
                'modern': 'fas fa-file-medical-alt',
                'professional': 'fas fa-file-contract',
                'creative': 'fas fa-palette',
            };

            // Store original values
            const originalTemplate = badge.textContent.toLowerCase();
            const originalColor = colors[originalTemplate];
            const originalIcon = icons[originalTemplate];

            // Show loading state
            const originalBadgeText = badge.textContent;
            badge.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            badge.style.opacity = '0.7';
            this.disabled = true;

            try {
                // Use FormData for reliable CSRF handling
                const formData = new FormData();
                formData.append('template', template);
                formData.append('_token', csrfToken);
                
                const response = await fetch(`/resumes/${resumeId}/switch-template`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: formData
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const data = await response.json();
                
                if (data.success) {
                    // Update UI
                    badge.textContent = template.charAt(0).toUpperCase() + template.slice(1);
                    badge.style.background = colors[template] || '#6b7280';
                    badge.style.opacity = '1';
                    
                    // Update icon
                    if (icon) {
                        icon.className = icons[template] || 'fas fa-file-alt';
                        icon.style.color = colors[template] || '#6b7280';
                    }
                    
                    // Update input group color
                    const inputGroup = card.querySelector('.input-group-text');
                    if (inputGroup) {
                        inputGroup.style.backgroundColor = colors[template];
                    }
                    
                    // Update card border
                    const header = card.querySelector('.card-header');
                    if (header) {
                        header.style.borderTopColor = colors[template];
                        header.style.background = `linear-gradient(90deg, ${colors[template]}15, transparent)`;
                    }
                    
                    showToast('Template updated successfully!', 'success');
                } else {
                    throw new Error(data.message || 'Failed to update template');
                }
            } catch (error) {
                console.error('Template switch error:', error);
                
                // Reset to original values
                badge.textContent = originalBadgeText;
                badge.style.background = originalColor;
                badge.style.opacity = '1';
                this.value = originalTemplate;
                
                if (icon) {
                    icon.className = originalIcon;
                    icon.style.color = originalColor;
                }
                
                showToast(error.message || 'Failed to update template. Please try again.', 'danger');
            } finally {
                this.disabled = false;
            }
        });
    });

    // Toast notification function
    function showToast(message, type = 'info') {
        // Remove existing toasts
        const existingToasts = document.querySelectorAll('.toast-container');
        existingToasts.forEach(toast => toast.remove());
        
        // Create toast container if not exists
        let toastContainer = document.querySelector('.toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
            document.body.appendChild(toastContainer);
        }

        // Create toast
        const toastId = 'toast-' + Date.now();
        const toast = document.createElement('div');
        toast.id = toastId;
        toast.className = `toast align-items-center text-bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas ${getToastIcon(type)} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        
        // Initialize and show toast
        const bsToast = new bootstrap.Toast(toast, {
            autohide: true,
            delay: 3000
        });
        bsToast.show();
        
        // Remove toast after hide
        toast.addEventListener('hidden.bs.toast', function () {
            toast.remove();
        });
    }

    function getToastIcon(type) {
        switch(type) {
            case 'success': return 'fa-check-circle';
            case 'danger': return 'fa-exclamation-circle';
            case 'warning': return 'fa-exclamation-triangle';
            default: return 'fa-info-circle';
        }
    }
});
</script>
@endpush