@extends('layouts.admin')

@section('title', 'View Resume')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Resume Details</h3>
            <p class="text-muted mb-0">
                ID: #{{ $resume->id }} | 
                User: {{ $resume->user->name }} |
                Template: {{ ucfirst($resume->template) }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('resumes.show', $resume) }}" class="btn btn-outline-primary" target="_blank">
                <i class="fas fa-external-link-alt me-1"></i> View Live
            </a>
            <a href="{{ route('admin.resumes.export', $resume) }}" class="btn btn-outline-success">
                <i class="fas fa-download me-1"></i> Export PDF
            </a>
            <a href="{{ route('admin.resumes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <!-- Resume Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Template</h6>
                            <h5 class="mb-0">{{ ucfirst($resume->template) }}</h5>
                        </div>
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card {{ $resume->is_public ? 'bg-success' : 'bg-secondary' }} text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Status</h6>
                            <h5 class="mb-0">{{ $resume->is_public ? 'Public' : 'Private' }}</h5>
                        </div>
                        <i class="fas fa-{{ $resume->is_public ? 'eye' : 'eye-slash' }} fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Created</h6>
                            <h5 class="mb-0">{{ $resume->created_at->format('M d, Y') }}</h5>
                        </div>
                        <i class="fas fa-calendar-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50 mb-1">Last Updated</h6>
                            <h5 class="mb-0">{{ $resume->updated_at->format('M d, Y') }}</h5>
                        </div>
                        <i class="fas fa-history fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resume Content -->
    <div class="row">
        <!-- Left Column: Personal Information -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i> Personal Information</h5>
                </div>
                <div class="card-body">
                    @php
                        // Get content safely
                        $content = $resume->content;
                        if (is_string($content)) {
                            $content = json_decode($content, true) ?? [];
                        }
                        $header = $content['header'] ?? [];
                    @endphp
                    
                    <div class="text-center mb-4">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="fas fa-user fa-3x text-primary"></i>
                        </div>
                        <h4>{{ $header['fullname'] ?? 'No Name' }}</h4>
                        <p class="text-muted">{{ $header['role'] ?? 'No Role' }}</p>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <h6><i class="fas fa-envelope me-2 text-primary"></i> Contact</h6>
                        <ul class="list-unstyled ps-3">
                            @if(!empty($header['email']))
                                <li class="mb-2"><strong>Email:</strong> {{ $header['email'] }}</li>
                            @endif
                            @if(!empty($header['phone']))
                                <li class="mb-2"><strong>Phone:</strong> {{ $header['phone'] }}</li>
                            @endif
                            @if(!empty($header['linkedin']))
                                <li><strong>LinkedIn:</strong> 
                                    <a href="{{ $header['linkedin'] }}" target="_blank">{{ $header['linkedin'] }}</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                    
                    @if(!empty($header['summary']))
                        <div class="mt-4">
                            <h6><i class="fas fa-file-alt me-2 text-primary"></i> Summary</h6>
                            <p class="ps-3">{{ $header['summary'] }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Resume Sections -->
        <div class="col-md-8">
            <!-- Experience -->
            @if(!empty($content['experience']))
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-briefcase me-2"></i> Work Experience</h5>
                </div>
                <div class="card-body">
                    @foreach($content['experience'] as $index => $exp)
                        <div class="mb-4 {{ !$loop->last ? 'border-bottom pb-4' : '' }}">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="mb-1">{{ $exp['role'] ?? 'No Role' }}</h5>
                                    <h6 class="text-success mb-2">{{ $exp['company'] ?? 'No Company' }}</h6>
                                </div>
                                @if(!empty($exp['duration']))
                                    <span class="badge bg-light text-dark">{{ $exp['duration'] }}</span>
                                @endif
                            </div>
                            @if(!empty($exp['location']))
                                <p class="text-muted mb-2">
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $exp['location'] }}
                                </p>
                            @endif
                            @if(!empty($exp['description']))
                                <p class="mb-0">{{ $exp['description'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Education -->
            @if(!empty($content['education']))
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-graduation-cap me-2"></i> Education</h5>
                </div>
                <div class="card-body">
                    @foreach($content['education'] as $index => $edu)
                        <div class="mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="mb-1">{{ $edu['degree'] ?? 'No Degree' }}</h5>
                                    <h6 class="text-info mb-2">{{ $edu['school'] ?? 'No School' }}</h6>
                                </div>
                                @if(!empty($edu['duration']))
                                    <span class="badge bg-light text-dark">{{ $edu['duration'] }}</span>
                                @endif
                            </div>
                            @if(!empty($edu['grade']))
                                <p class="mb-0"><strong>Grade:</strong> {{ $edu['grade'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Skills -->
            @if(!empty($content['skills']))
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="fas fa-tools me-2"></i> Skills</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($content['skills'] as $skill)
                            <div class="col-md-6 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span>{{ $skill['name'] ?? 'Unnamed Skill' }}</span>
                                    @if(!empty($skill['level']))
                                        @php
                                            // Convert level to integer for calculation
                                            $level = is_numeric($skill['level']) ? (int)$skill['level'] : 0;
                                            $level = min(max($level, 0), 10); // Ensure between 0-10
                                        @endphp
                                        <span class="text-muted small">{{ $level }}/10</span>
                                    @endif
                                </div>
                                @if(!empty($skill['level']))
                                    @php
                                        $level = is_numeric($skill['level']) ? (int)$skill['level'] : 0;
                                        $level = min(max($level, 0), 10); // Ensure between 0-10
                                        $percentage = ($level / 10) * 100;
                                    @endphp
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-warning" 
                                            role="progressbar" 
                                            style="width: {{ $percentage }}%"></div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Two-column sections for smaller content -->
            <div class="row">
                <!-- Projects -->
                @if(!empty($content['projects']))
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-purple text-white">
                            <h5 class="mb-0"><i class="fas fa-project-diagram me-2"></i> Projects</h5>
                        </div>
                        <div class="card-body">
                            @foreach($content['projects'] as $project)
                                <div class="mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                                    <h6 class="mb-1">{{ $project['name'] ?? 'Unnamed Project' }}</h6>
                                    @if(!empty($project['description']))
                                        <p class="small mb-2">{{ $project['description'] }}</p>
                                    @endif
                                    @if(!empty($project['technologies']))
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach(explode(',', $project['technologies']) as $tech)
                                                <span class="badge bg-light text-dark">{{ trim($tech) }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Languages -->
                @if(!empty($content['languages']))
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0"><i class="fas fa-language me-2"></i> Languages</h5>
                        </div>
                        <div class="card-body">
                            @foreach($content['languages'] as $language)
                                <div class="mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>{{ $language['name'] ?? 'Unknown Language' }}</span>
                                        @if(!empty($language['proficiency']))
                                            <span class="badge bg-light text-dark">{{ $language['proficiency'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Achievements -->
            @if(!empty($content['achievements']))
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-trophy me-2"></i> Achievements</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($content['achievements'] as $achievement)
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <i class="fas fa-award text-warning me-3 mt-1"></i>
                                    <div>
                                        <h6 class="mb-1">{{ $achievement['title'] ?? 'Achievement' }}</h6>
                                        @if(!empty($achievement['description']))
                                            <p class="small mb-0">{{ $achievement['description'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- References -->
            @if(!empty($content['references']))
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i> References</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($content['references'] as $reference)
                            <div class="col-md-6 mb-4">
                                <div class="card border h-100">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $reference['name'] ?? 'Name Not Provided' }}</h6>
                                        <p class="card-text small mb-1">
                                            @if(!empty($reference['position']))
                                                {{ $reference['position'] }}
                                            @endif
                                            @if(!empty($reference['company']))
                                                at {{ $reference['company'] }}
                                            @endif
                                        </p>
                                        <div class="mt-3">
                                            @if(!empty($reference['email']))
                                                <p class="mb-1 small">
                                                    <i class="fas fa-envelope me-1"></i> 
                                                    <a href="mailto:{{ $reference['email'] }}">{{ $reference['email'] }}</a>
                                                </p>
                                            @endif
                                            @if(!empty($reference['phone']))
                                                <p class="mb-0 small">
                                                    <i class="fas fa-phone me-1"></i> {{ $reference['phone'] }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Admin Actions -->
    <div class="card shadow-sm mt-4">
        <div class="card-body text-center">
            <div class="btn-group">
                <form action="{{ route('admin.resumes.toggle-visibility', $resume) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-{{ $resume->is_public ? 'warning' : 'success' }} me-2">
                        <i class="fas fa-{{ $resume->is_public ? 'eye-slash' : 'eye' }} me-1"></i>
                        Make {{ $resume->is_public ? 'Private' : 'Public' }}
                    </button>
                </form>
                
                <button type="button" class="btn btn-danger me-2" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="fas fa-trash-alt me-1"></i> Delete Resume
                </button>
                
                <a href="{{ route('admin.resumes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> Close
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Resume</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this resume?</p>
                <div class="alert alert-danger">
                    <strong>{{ $header['fullname'] ?? 'Untitled Resume' }}</strong><br>
                    <small class="text-muted">
                        User: {{ $resume->user->name }}<br>
                        Created: {{ $resume->created_at->format('M d, Y') }}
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
@endsection

@push('styles')
<style>
    .bg-purple {
        background-color: #6f42c1 !important;
    }
    .progress {
        border-radius: 4px;
    }
    .progress-bar {
        border-radius: 4px;
    }
    .card-header {
        border-bottom: none;
    }
    .card {
        border: none;
    }
</style>
@endpush