@extends('layouts.frontend')

@section('title', 'Edit Resume')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Edit Resume</h3>
            <p class="text-muted mb-0">Editing: {{ $resume->content['header']['fullname'] ?? 'Untitled Resume' }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('resumes.show', $resume) }}" class="btn btn-outline-primary" target="_blank">
                <i class="fas fa-eye"></i> View
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- LEFT SIDE - Multi-step Form --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <div class="progress mb-4" style="height: 8px;">
                        <div id="progress-bar" class="progress-bar bg-primary" role="progressbar" style="width: 11%;"></div>
                    </div>
                    
                    <form method="POST" action="{{ route('resumes.update', $resume) }}" id="resume-form" novalidate>
                        @csrf
                        @method('PUT')

                        {{-- Steps --}}
                        @php $steps = ['Header','Experience','Education','Projects','Achievements','Skills','Languages','References','Settings']; @endphp
                        @foreach($steps as $index => $step)
                        <div class="step card mb-3 {{ $index == 0 ? '' : 'd-none' }}" data-step="{{ $index + 1 }}">
                            <div class="card-body">
                                <h5 class="card-title mb-4 text-primary">
                                    <span class="badge bg-primary me-2">{{ $index + 1 }}</span>
                                    {{ $step }}
                                </h5>

                                {{-- Header Step --}}
                                @if($step == 'Header')
                                    <div class="mb-3">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" name="header[fullname]" 
                                               value="{{ old('header.fullname', $resumeData['header']['fullname'] ?? '') }}" 
                                               placeholder="John Doe" class="form-control form-input header-input" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Professional Title *</label>
                                        <input type="text" name="header[role]" 
                                               value="{{ old('header.role', $resumeData['header']['role'] ?? '') }}" 
                                               placeholder="Senior Web Developer" class="form-control form-input header-input" required>
                                    </div>

                                    {{-- Contact Details --}}
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">
                                                <i class="fas fa-phone text-primary me-1"></i> Phone
                                            </label>
                                            <input type="tel" name="header[phone]" 
                                                   value="{{ old('header.phone', $resumeData['header']['phone'] ?? '') }}" 
                                                   placeholder="+60 12 345 6789" class="form-control form-input header-input">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">
                                                <i class="fas fa-envelope text-primary me-1"></i> Email
                                            </label>
                                            <input type="email" name="header[email]" 
                                                   value="{{ old('header.email', $resumeData['header']['email'] ?? '') }}" 
                                                   placeholder="john@email.com" class="form-control form-input header-input">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">
                                                <i class="fab fa-linkedin text-primary me-1"></i> LinkedIn
                                            </label>
                                            <input type="url" name="header[linkedin]" 
                                                   value="{{ old('header.linkedin', $resumeData['header']['linkedin'] ?? '') }}" 
                                                   placeholder="https://linkedin.com/in/username" class="form-control form-input header-input">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Professional Summary</label>
                                        <textarea name="header[summary]" placeholder="Experienced professional with..." 
                                                  class="form-control form-input header-input" rows="4">{{ old('header.summary', $resumeData['header']['summary'] ?? '') }}</textarea>
                                        <small class="text-muted">Brief overview of your professional background</small>
                                    </div>
                                @endif

                                {{-- Experience --}}
                                @if($step == 'Experience')
                                    <div id="experience-wrapper">
                                        @if(isset($resumeData['experience']) && count($resumeData['experience']) > 0)
                                            @foreach($resumeData['experience'] as $index => $exp)
                                            <div class="entry">
                                                <button type="button" class="btn btn-sm btn-danger remove-btn">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Company *</label>
                                                        <input type="text" name="experience[{{ $index }}][company]" 
                                                               value="{{ $exp['company'] ?? '' }}" 
                                                               placeholder="Google Inc." class="form-control mb-2 form-input" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Role *</label>
                                                        <input type="text" name="experience[{{ $index }}][role]" 
                                                               value="{{ $exp['role'] ?? '' }}" 
                                                               placeholder="Senior Developer" class="form-control mb-2 form-input" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Duration</label>
                                                        <input type="text" name="experience[{{ $index }}][duration]" 
                                                               value="{{ $exp['duration'] ?? '' }}" 
                                                               placeholder="2020-2023" class="form-control mb-2 form-input">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Location</label>
                                                        <input type="text" name="experience[{{ $index }}][location]" 
                                                               value="{{ $exp['location'] ?? '' }}" 
                                                               placeholder="New York, NY" class="form-control mb-2 form-input">
                                                    </div>
                                                </div>
                                                <label class="form-label">Description</label>
                                                <textarea name="experience[{{ $index }}][description]" 
                                                          placeholder="Key responsibilities and achievements..." 
                                                          class="form-control mb-2 form-input" rows="3">{{ $exp['description'] ?? '' }}</textarea>
                                            </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-experience">
                                        <i class="fas fa-plus"></i> Add Experience
                                    </button>
                                @endif

                                {{-- Education --}}
                                @if($step == 'Education')
                                    <div id="education-wrapper">
                                        @if(isset($resumeData['education']) && count($resumeData['education']) > 0)
                                            @foreach($resumeData['education'] as $index => $edu)
                                            <div class="entry">
                                                <button type="button" class="btn btn-sm btn-danger remove-btn">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Institution *</label>
                                                        <input type="text" name="education[{{ $index }}][school]" 
                                                               value="{{ $edu['school'] ?? '' }}" 
                                                               placeholder="Stanford University" class="form-control mb-2 form-input" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Degree *</label>
                                                        <input type="text" name="education[{{ $index }}][degree]" 
                                                               value="{{ $edu['degree'] ?? '' }}" 
                                                               placeholder="Master of Science" class="form-control mb-2 form-input" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Duration</label>
                                                        <input type="text" name="education[{{ $index }}][duration]" 
                                                               value="{{ $edu['duration'] ?? '' }}" 
                                                               placeholder="2016-2020" class="form-control mb-2 form-input">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Grade/GPA</label>
                                                        <input type="text" name="education[{{ $index }}][grade]" 
                                                               value="{{ $edu['grade'] ?? '' }}" 
                                                               placeholder="3.8 GPA" class="form-control mb-2 form-input">
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-education">
                                        <i class="fas fa-plus"></i> Add Education
                                    </button>
                                @endif

                                {{-- Projects --}}
                                @if($step == 'Projects')
                                    <div id="projects-wrapper">
                                        @if(isset($resumeData['projects']) && count($resumeData['projects']) > 0)
                                            @foreach($resumeData['projects'] as $index => $project)
                                            <div class="entry">
                                                <button type="button" class="btn btn-sm btn-danger remove-btn">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <label class="form-label">Project Name *</label>
                                                <input type="text" name="projects[{{ $index }}][name]" 
                                                       value="{{ $project['name'] ?? '' }}" 
                                                       placeholder="E-commerce Platform" class="form-control mb-2 form-input" required>
                                                <label class="form-label">Technologies Used</label>
                                                <input type="text" name="projects[{{ $index }}][technologies]" 
                                                       value="{{ $project['technologies'] ?? '' }}" 
                                                       placeholder="Laravel, Vue.js, MySQL" class="form-control mb-2 form-input">
                                                <label class="form-label">Description</label>
                                                <textarea name="projects[{{ $index }}][description]" 
                                                          placeholder="Project details and your contributions..." 
                                                          class="form-control mb-2 form-input" rows="3">{{ $project['description'] ?? '' }}</textarea>
                                            </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-projects">
                                        <i class="fas fa-plus"></i> Add Project
                                    </button>
                                @endif

                                {{-- Achievements --}}
                                @if($step == 'Achievements')
                                    <div id="achievements-wrapper">
                                        @if(isset($resumeData['achievements']) && count($resumeData['achievements']) > 0)
                                            @foreach($resumeData['achievements'] as $index => $achievement)
                                            <div class="entry">
                                                <button type="button" class="btn btn-sm btn-danger remove-btn">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <label class="form-label">Achievement Title *</label>
                                                <input type="text" name="achievements[{{ $index }}][title]" 
                                                       value="{{ $achievement['title'] ?? '' }}" 
                                                       placeholder="Employee of the Year" class="form-control mb-2 form-input" required>
                                                <label class="form-label">Description</label>
                                                <textarea name="achievements[{{ $index }}][description]" 
                                                          placeholder="Details about the achievement..." 
                                                          class="form-control mb-2 form-input" rows="2">{{ $achievement['description'] ?? '' }}</textarea>
                                            </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-achievements">
                                        <i class="fas fa-plus"></i> Add Achievement
                                    </button>
                                @endif

                                {{-- Skills --}}
                                @if($step == 'Skills')
                                    <div id="skills-wrapper">
                                        @if(isset($resumeData['skills']) && count($resumeData['skills']) > 0)
                                            @foreach($resumeData['skills'] as $index => $skill)
                                            <div class="entry">
                                                <button type="button" class="btn btn-sm btn-danger remove-btn">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <label class="form-label">Skill Name *</label>
                                                        <input type="text" name="skills[{{ $index }}][name]" 
                                                               value="{{ $skill['name'] ?? '' }}" 
                                                               placeholder="JavaScript" class="form-control mb-2 form-input" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Proficiency</label>
                                                        <select name="skills[{{ $index }}][level]" class="form-control form-select form-input">
                                                            <option value="">Select Level</option>
                                                            <option value="beginner" {{ ($skill['level'] ?? '') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                                                            <option value="intermediate" {{ ($skill['level'] ?? '') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                                            <option value="advanced" {{ ($skill['level'] ?? '') == 'advanced' ? 'selected' : '' }}>Advanced</option>
                                                            <option value="expert" {{ ($skill['level'] ?? '') == 'expert' ? 'selected' : '' }}>Expert</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-skills">
                                        <i class="fas fa-plus"></i> Add Skill
                                    </button>
                                @endif

                                {{-- Languages --}}
                                @if($step == 'Languages')
                                    <div id="languages-wrapper">
                                        @if(isset($resumeData['languages']) && count($resumeData['languages']) > 0)
                                            @foreach($resumeData['languages'] as $index => $language)
                                            <div class="entry">
                                                <button type="button" class="btn btn-sm btn-danger remove-btn">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <label class="form-label">Language *</label>
                                                        <input type="text" name="languages[{{ $index }}][name]" 
                                                               value="{{ $language['name'] ?? '' }}" 
                                                               placeholder="Spanish" class="form-control mb-2 form-input" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Proficiency</label>
                                                        <select name="languages[{{ $index }}][proficiency]" class="form-control form-select form-input">
                                                            <option value="">Select Level</option>
                                                            <option value="basic" {{ ($language['proficiency'] ?? '') == 'basic' ? 'selected' : '' }}>Basic</option>
                                                            <option value="intermediate" {{ ($language['proficiency'] ?? '') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                                            <option value="fluent" {{ ($language['proficiency'] ?? '') == 'fluent' ? 'selected' : '' }}>Fluent</option>
                                                            <option value="native" {{ ($language['proficiency'] ?? '') == 'native' ? 'selected' : '' }}>Native</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-languages">
                                        <i class="fas fa-plus"></i> Add Language
                                    </button>
                                @endif

                                {{-- References --}}
                                @if($step == 'References')
                                    <div id="references-wrapper">
                                        @if(isset($resumeData['references']) && count($resumeData['references']) > 0)
                                            @foreach($resumeData['references'] as $index => $reference)
                                            <div class="entry">
                                                <button type="button" class="btn btn-sm btn-danger remove-btn">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <label class="form-label">Reference Name *</label>
                                                <input type="text" name="references[{{ $index }}][name]" 
                                                       value="{{ $reference['name'] ?? '' }}" 
                                                       placeholder="Jane Smith" class="form-control mb-2 form-input" required>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Position</label>
                                                        <input type="text" name="references[{{ $index }}][position]" 
                                                               value="{{ $reference['position'] ?? '' }}" 
                                                               placeholder="Senior Manager" class="form-control mb-2 form-input">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Company</label>
                                                        <input type="text" name="references[{{ $index }}][company]" 
                                                               value="{{ $reference['company'] ?? '' }}" 
                                                               placeholder="Tech Corp Inc." class="form-control mb-2 form-input">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Email</label>
                                                        <input type="email" name="references[{{ $index }}][email]" 
                                                               value="{{ $reference['email'] ?? '' }}" 
                                                               placeholder="jane@example.com" class="form-control mb-2 form-input">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Phone</label>
                                                        <input type="tel" name="references[{{ $index }}][phone]" 
                                                               value="{{ $reference['phone'] ?? '' }}" 
                                                               placeholder="(123) 456-7890" class="form-control mb-2 form-input">
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-references">
                                        <i class="fas fa-plus"></i> Add Reference
                                    </button>
                                @endif

                                {{-- Settings --}}
                                @if($step == 'Settings')
                                    <div class="mb-3">
                                        <label class="form-label">Select Template *</label>
                                        <select name="template" id="template-select" class="form-control form-select form-input header-input" required>
                                            <option value="">Choose a template...</option>
                                            @foreach($templates as $template)
                                                <option value="{{ $template }}" {{ $resume->template == $template ? 'selected' : '' }}>
                                                    {{ ucfirst($template) }} Template
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted d-block mt-1">Change affects the preview immediately</small>
                                    </div>
                                    <div class="form-check mt-3">
                                        <input type="checkbox" name="is_public" class="form-check-input form-input header-input" 
                                               id="is_public" value="1" {{ $resume->is_public ? 'checked' : '' }}>
                                        <label for="is_public" class="form-check-label">Make this resume public</label>
                                        <small class="text-muted d-block">Public resumes can be viewed by anyone with the link</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endforeach

                        {{-- Navigation Buttons --}}
                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-secondary" id="prev-step" style="display:none;">
                                <i class="fas fa-arrow-left"></i> Previous
                            </button>
                            <div class="ms-auto d-flex gap-2">
                                <button type="button" class="btn btn-primary" id="next-step">
                                    Next <i class="fas fa-arrow-right"></i>
                                </button>
                                <button type="submit" class="btn btn-success d-none" id="save-btn">
                                    <i class="fas fa-save"></i> Update Resume
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- RIGHT SIDE - Live Preview --}}
        <div class="col-lg-6">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-eye text-primary"></i> Live Preview
                        <small class="text-muted ms-2">Template: <span id="current-template">{{ ucfirst($resume->template) }}</span></small>
                    </h5>
                    <p class="text-muted small mb-3">Preview updates as you type. Template changes apply immediately.</p>
                    
                    {{-- Template Preview Tabs --}}
                    <div class="mb-3">
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-primary template-tab active" data-template="classic">
                                <i class="fas fa-file-alt"></i> Classic
                            </button>
                            <button type="button" class="btn btn-outline-primary template-tab" data-template="modern">
                                <i class="fas fa-file-medical-alt"></i> Modern
                            </button>
                            <button type="button" class="btn btn-outline-primary template-tab" data-template="professional">
                                <i class="fas fa-file-contract"></i> Professional
                            </button>
                            <button type="button" class="btn btn-outline-primary template-tab" data-template="creative">
                                <i class="fas fa-palette"></i> Creative
                            </button>
                        </div>
                    </div>
                    
                    <div id="resume-preview" class="border p-3 mt-2" style="min-height:500px; background:#fff; overflow:auto;">
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-file-alt fa-3x mb-3"></i>
                            <p>Start editing to see live preview...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Resume</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete "{{ $resume->content['header']['fullname'] ?? 'this resume' }}"? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('resumes.destroy', $resume) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Resume</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .step {
        transition: all 0.3s ease;
    }
    .entry {
        border-left: 3px solid #007bff;
        padding: 15px;
        margin-bottom: 15px;
        background: #f8f9fa;
        border-radius: 5px;
        position: relative;
    }
    .entry:hover {
        background: #f1f3f4;
    }
    .remove-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 0.75rem;
        padding: 2px 8px;
    }
    .step-title {
        color: #495057;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e9ecef;
    }
    .form-label {
        font-weight: 500;
        margin-bottom: 8px;
    }
    
    /* Template tabs */
    .template-tab.active {
        background-color: #4f46e5;
        color: white;
        border-color: #4f46e5;
    }
    
    /* Preview specific styles */
    .preview-classic {
        font-family: 'Segoe UI', Arial, sans-serif;
    }
    
    .preview-modern {
        font-family: 'Helvetica Neue', Arial, sans-serif;
    }
    
    .preview-professional {
        font-family: 'Times New Roman', Georgia, serif;
    }
    
    .preview-creative {
        font-family: 'Montserrat', 'Segoe UI', sans-serif;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Debug mode
    const DEBUG = false;
    
    // ===== STEP NAVIGATION =====
    let currentStep = 1;
    const steps = document.querySelectorAll('.step');
    const totalSteps = steps.length;
    const nextBtn = document.getElementById('next-step');
    const prevBtn = document.getElementById('prev-step');
    const saveBtn = document.getElementById('save-btn');
    const progressBar = document.getElementById('progress-bar');

    function showStep(step){
        // Hide all steps
        steps.forEach((s,i)=>{
            s.classList.toggle('d-none', i !== step-1);
        });
        
        // Update progress bar
        const progressPercent = (step / totalSteps) * 100;
        if(progressBar) {
            progressBar.style.width = `${progressPercent}%`;
            progressBar.setAttribute('aria-valuenow', progressPercent);
        }
        
        // Update navigation buttons
        if(prevBtn) prevBtn.style.display = (step === 1) ? 'none' : 'block';
        if(nextBtn) nextBtn.style.display = (step === totalSteps) ? 'none' : 'block';
        if(saveBtn) saveBtn.classList.toggle('d-none', step !== totalSteps);
        
        // Update current step
        currentStep = step;
        
        // Trigger preview update
        setTimeout(updatePreview, 100);
    }

    // Navigation buttons
    nextBtn?.addEventListener('click', () => currentStep < totalSteps && validateAndProceed());
    prevBtn?.addEventListener('click', () => currentStep > 1 && showStep(currentStep - 1));

    function validateAndProceed(){
        if(validateCurrentStep()){
            showStep(currentStep + 1);
            // Scroll to top of form
            document.querySelector('.step:not(.d-none)')?.scrollIntoView({behavior: 'smooth', block: 'start'});
        }
    }

    function validateCurrentStep(){
        const currentStepElement = steps[currentStep - 1];
        if(!currentStepElement) return true;
        
        const requiredInputs = currentStepElement.querySelectorAll('[required]');
        let isValid = true;
        
        requiredInputs.forEach(input => {
            if(!input.value.trim()){
                input.classList.add('is-invalid');
                if(isValid) input.focus();
                isValid = false;
                
                // Add error message
                if(!input.nextElementSibling?.classList?.contains('invalid-feedback')){
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = 'This field is required';
                    input.parentNode.appendChild(errorDiv);
                }
            } else {
                input.classList.remove('is-invalid');
                const errorMsg = input.nextElementSibling;
                if(errorMsg?.classList?.contains('invalid-feedback')){
                    errorMsg.remove();
                }
            }
        });
        
        return isValid;
    }

    // ===== DYNAMIC SECTIONS =====
    const wrappers = {
        experience: document.getElementById('experience-wrapper'),
        education: document.getElementById('education-wrapper'),
        projects: document.getElementById('projects-wrapper'),
        achievements: document.getElementById('achievements-wrapper'),
        skills: document.getElementById('skills-wrapper'),
        languages: document.getElementById('languages-wrapper'),
        references: document.getElementById('references-wrapper')
    };

    // Initialize counters based on existing entries
    const counters = {
        experience: document.querySelectorAll('#experience-wrapper .entry').length,
        education: document.querySelectorAll('#education-wrapper .entry').length,
        projects: document.querySelectorAll('#projects-wrapper .entry').length,
        achievements: document.querySelectorAll('#achievements-wrapper .entry').length,
        skills: document.querySelectorAll('#skills-wrapper .entry').length,
        languages: document.querySelectorAll('#languages-wrapper .entry').length,
        references: document.querySelectorAll('#references-wrapper .entry').length
    };

    const templates = {
        experience: i=>`
            <div class="entry">
                <button type="button" class="btn btn-sm btn-danger remove-btn">
                    <i class="fas fa-times"></i>
                </button>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Company *</label>
                        <input type="text" name="experience[${i}][company]" placeholder="Google Inc." class="form-control mb-2 form-input" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Role *</label>
                        <input type="text" name="experience[${i}][role]" placeholder="Senior Developer" class="form-control mb-2 form-input" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Duration</label>
                        <input type="text" name="experience[${i}][duration]" placeholder="2020-2023" class="form-control mb-2 form-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input type="text" name="experience[${i}][location]" placeholder="New York, NY" class="form-control mb-2 form-input">
                    </div>
                </div>
                <label class="form-label">Description</label>
                <textarea name="experience[${i}][description]" placeholder="Key responsibilities and achievements..." class="form-control mb-2 form-input" rows="3"></textarea>
            </div>
        `,
        education: i=>`
            <div class="entry">
                <button type="button" class="btn btn-sm btn-danger remove-btn">
                    <i class="fas fa-times"></i>
                </button>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Institution *</label>
                        <input type="text" name="education[${i}][school]" placeholder="Stanford University" class="form-control mb-2 form-input" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Degree *</label>
                        <input type="text" name="education[${i}][degree]" placeholder="Master of Science" class="form-control mb-2 form-input" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Duration</label>
                        <input type="text" name="education[${i}][duration]" placeholder="2016-2020" class="form-control mb-2 form-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Grade/GPA</label>
                        <input type="text" name="education[${i}][grade]" placeholder="3.8 GPA" class="form-control mb-2 form-input">
                    </div>
                </div>
            </div>
        `,
        projects: i=>`
            <div class="entry">
                <button type="button" class="btn btn-sm btn-danger remove-btn">
                    <i class="fas fa-times"></i>
                </button>
                <label class="form-label">Project Name *</label>
                <input type="text" name="projects[${i}][name]" placeholder="E-commerce Platform" class="form-control mb-2 form-input" required>
                <label class="form-label">Technologies Used</label>
                <input type="text" name="projects[${i}][technologies]" placeholder="Laravel, Vue.js, MySQL" class="form-control mb-2 form-input">
                <label class="form-label">Description</label>
                <textarea name="projects[${i}][description]" placeholder="Project details and your contributions..." class="form-control mb-2 form-input" rows="3"></textarea>
            </div>
        `,
        achievements: i=>`
            <div class="entry">
                <button type="button" class="btn btn-sm btn-danger remove-btn">
                    <i class="fas fa-times"></i>
                </button>
                <label class="form-label">Achievement Title *</label>
                <input type="text" name="achievements[${i}][title]" placeholder="Employee of the Year" class="form-control mb-2 form-input" required>
                <label class="form-label">Description</label>
                <textarea name="achievements[${i}][description]" placeholder="Details about the achievement..." class="form-control mb-2 form-input" rows="2"></textarea>
            </div>
        `,
        skills: i=>`
            <div class="entry">
                <button type="button" class="btn btn-sm btn-danger remove-btn">
                    <i class="fas fa-times"></i>
                </button>
                <div class="row">
                    <div class="col-md-8">
                        <label class="form-label">Skill Name *</label>
                        <input type="text" name="skills[${i}][name]" placeholder="JavaScript" class="form-control mb-2 form-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Proficiency</label>
                        <select name="skills[${i}][level]" class="form-control form-select form-input">
                            <option value="">Select Level</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                            <option value="expert">Expert</option>
                        </select>
                    </div>
                </div>
            </div>
        `,
        languages: i=>`
            <div class="entry">
                <button type="button" class="btn btn-sm btn-danger remove-btn">
                    <i class="fas fa-times"></i>
                </button>
                <div class="row">
                    <div class="col-md-8">
                        <label class="form-label">Language *</label>
                        <input type="text" name="languages[${i}][name]" placeholder="Spanish" class="form-control mb-2 form-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Proficiency</label>
                        <select name="languages[${i}][proficiency]" class="form-control form-select form-input">
                            <option value="">Select Level</option>
                            <option value="basic">Basic</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="fluent">Fluent</option>
                            <option value="native">Native</option>
                        </select>
                    </div>
                </div>
            </div>
        `,
        references: i=>`
            <div class="entry">
                <button type="button" class="btn btn-sm btn-danger remove-btn">
                    <i class="fas fa-times"></i>
                </button>
                <label class="form-label">Reference Name *</label>
                <input type="text" name="references[${i}][name]" placeholder="Jane Smith" class="form-control mb-2 form-input" required>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Position</label>
                        <input type="text" name="references[${i}][position]" placeholder="Senior Manager" class="form-control mb-2 form-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Company</label>
                        <input type="text" name="references[${i}][company]" placeholder="Tech Corp Inc." class="form-control mb-2 form-input">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="references[${i}][email]" placeholder="jane@example.com" class="form-control mb-2 form-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="tel" name="references[${i}][phone]" placeholder="(123) 456-7890" class="form-control mb-2 form-input">
                    </div>
                </div>
            </div>
        `
    };

    // Add buttons functionality
    const buttonMappings = {
        'add-experience': 'experience',
        'add-education': 'education',
        'add-projects': 'projects',
        'add-achievements': 'achievements',
        'add-skills': 'skills',
        'add-languages': 'languages',
        'add-references': 'references'
    };

    Object.keys(buttonMappings).forEach(btnId => {
        const btn = document.getElementById(btnId);
        if(btn) {
            btn.addEventListener('click', () => {
                const key = buttonMappings[btnId];
                const wrapper = wrappers[key];
                if(wrapper) {
                    wrapper.insertAdjacentHTML('beforeend', templates[key](counters[key]++));
                    attachRemove();
                    attachInput();
                    updatePreview();
                    // Smooth scroll to new entry
                    wrapper.lastElementChild?.scrollIntoView({behavior: 'smooth', block: 'nearest'});
                }
            });
        }
    });

    // Remove entries
    function attachRemove(){
        document.querySelectorAll('.remove-btn').forEach(btn => {
            btn.onclick = (e) => {
                e.target.closest('.entry')?.remove();
                updatePreview();
            };
        });
    }

    // ===== TEMPLATE SELECTION =====
    let currentTemplate = '{{ $resume->template }}';
    const templateSelect = document.getElementById('template-select');
    const templateTabs = document.querySelectorAll('.template-tab');
    const currentTemplateSpan = document.getElementById('current-template');
    
    // Template color schemes
    const templateStyles = {
        'classic': {
            primary_color: '#2c3e50',
            secondary_color: '#3498db',
            bg_color: '#ffffff',
            header_border: '2px solid #2c3e50',
            section_border: '1px solid #eee',
            font_family: "'Segoe UI', Arial, sans-serif"
        },
        'modern': {
            primary_color: '#4a90e2',
            secondary_color: '#666',
            bg_color: '#ffffff',
            header_border: '1px solid #eaeaea',
            section_border: '2px solid #4a90e2',
            font_family: "'Helvetica Neue', Arial, sans-serif"
        },
        'professional': {
            primary_color: '#1e3a8a',
            secondary_color: '#374151',
            bg_color: '#ffffff',
            header_border: '3px solid #1e3a8a',
            section_border: '2px solid #e5e7eb',
            font_family: "'Times New Roman', Georgia, serif"
        },
        'creative': {
            primary_color: '#764ba2',
            secondary_color: '#667eea',
            bg_color: '#ffffff',
            header_border: '3px solid #667eea',
            section_border: '2px solid #f093fb',
            font_family: "'Montserrat', 'Segoe UI', sans-serif"
        }
    };
    
    // Update template from select
    if (templateSelect) {
        templateSelect.addEventListener('change', function() {
            currentTemplate = this.value;
            currentTemplateSpan.textContent = currentTemplate.charAt(0).toUpperCase() + currentTemplate.slice(1);
            
            // Update active tab
            templateTabs.forEach(tab => {
                tab.classList.toggle('active', tab.dataset.template === currentTemplate);
            });
            
            updatePreview();
        });
    }
    
    // Template tabs functionality
    templateTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const template = this.dataset.template;
            
            // Update active tab
            templateTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Update select
            if (templateSelect) {
                templateSelect.value = template;
                templateSelect.dispatchEvent(new Event('change'));
            }
        });
    });
    
    // Set initial active tab
    templateTabs.forEach(tab => {
        tab.classList.toggle('active', tab.dataset.template === currentTemplate);
    });

    // ===== LIVE PREVIEW =====
    function attachInput(){
        // Listen to all form inputs
        document.querySelectorAll('input, textarea, select').forEach(input => {
            // Check if event listeners are already attached
            if (!input.hasAttribute('data-preview-listener')) {
                input.setAttribute('data-preview-listener', 'true');
                
                // Use input event for real-time updates
                input.addEventListener('input', function() {
                    if(DEBUG) {
                        console.log('Input changed:', this.name, this.value);
                    }
                    updatePreview();
                    
                    // Clear validation errors
                    if(this.value.trim() && this.classList.contains('is-invalid')) {
                        this.classList.remove('is-invalid');
                        const errorMsg = this.nextElementSibling;
                        if(errorMsg?.classList?.contains('invalid-feedback')) {
                            errorMsg.remove();
                        }
                    }
                });
                
                // Also listen for change events (for select elements)
                input.addEventListener('change', function() {
                    if(DEBUG) {
                        console.log('Select changed:', this.name, this.value);
                    }
                    updatePreview();
                });
            }
        });
    }

    let previewDebounce;
    function updatePreview(){
        clearTimeout(previewDebounce);
        previewDebounce = setTimeout(() => {
            const data = serializeData();
            const style = templateStyles[currentTemplate] || templateStyles['classic'];
            renderTemplatePreview(data, style);
        }, 300);
    }

    function serializeData(){
        const data = {};
        
        // Get all input values
        document.querySelectorAll('input, textarea, select').forEach(input => {
            const name = input.name;
            if(!name) return;
            
            let value;
            if(input.type === 'checkbox') {
                value = input.checked ? '1' : '0';
            } else if(input.type === 'radio') {
                if(input.checked) value = input.value;
            } else {
                value = input.value;
            }
            
            if(value === undefined || value === '') return;
            
            const keys = name.replace(/\]/g,'').split('[');
            let temp = data;
            
            keys.forEach((k,i) => {
                if(k === '') return;
                if(i === keys.length-1) {
                    temp[k] = value;
                } else {
                    temp[k] = temp[k] || {};
                    temp = temp[k];
                }
            });
        });
        
        return data;
    }

    function renderTemplatePreview(data, style){
        const preview = document.getElementById('resume-preview');
        if(!preview) return;
        
        // Check if we have header data
        const hasHeaderData = data.header?.fullname;
        
        if(!hasHeaderData) {
            preview.innerHTML = `
                <div class="text-center text-muted py-5">
                    <i class="fas fa-file-alt fa-3x mb-3"></i>
                    <p>Start editing to see live preview...</p>
                </div>`;
            return;
        }
        
        // Build preview HTML based on template
        let html = `<div style="font-family: ${style.font_family}; padding: 20px; color: #333; max-width: 800px; margin: 0 auto; background-color: ${style.bg_color};">`;
        
        // Apply template-specific styling
        html += renderHeaderSection(data, style);
        html += renderSummarySection(data, style);
        html += renderExperienceSection(data, style);
        html += renderEducationSection(data, style);
        html += renderSkillsSection(data, style);
        html += renderProjectsSection(data, style);
        html += renderLanguagesSection(data, style);
        html += renderAchievementsSection(data, style);
        html += renderReferencesSection(data, style);
        
        html += `</div>`;
        preview.innerHTML = html;
    }

    // Helper functions for each section
    function renderHeaderSection(data, style) {
        return `
        <div style="text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: ${style.header_border};">
            <h1 style="color:${style.primary_color}; margin: 0 0 10px 0; font-weight: 700; font-size: 32px; line-height: 1.2;">
                ${data.header.fullname || 'Your Name'}
            </h1>
            <h2 style="color:${style.secondary_color}; margin: 0 0 20px 0; font-weight: 500; font-size: 20px;">
                ${data.header.role || 'Professional Title'}
            </h2>
            ${renderContactInfo(data, style)}
        </div>`;
    }
    
    function renderContactInfo(data, style) {
        const contactItems = [];
        
        if(data.header.phone) {
            contactItems.push(`
                <div style="display: inline-flex; align-items: center; margin: 0 15px 10px 0;">
                    <i class="fas fa-phone" style="color: ${style.primary_color}; margin-right: 8px; font-size: 14px; width: 16px;"></i>
                    <span style="font-size: 14px; color: #555;">${data.header.phone}</span>
                </div>
            `);
        }
        
        if(data.header.email) {
            contactItems.push(`
                <div style="display: inline-flex; align-items: center; margin: 0 15px 10px 0;">
                    <i class="fas fa-envelope" style="color: ${style.primary_color}; margin-right: 8px; font-size: 14px; width: 16px;"></i>
                    <span style="font-size: 14px; color: #555;">${data.header.email}</span>
                </div>
            `);
        }
        
        if(data.header.linkedin) {
            const linkedinText = data.header.linkedin.replace(/^https?:\/\/(www\.)?linkedin\.com\//i, '');
            contactItems.push(`
                <div style="display: inline-flex; align-items: center; margin: 0 15px 10px 0;">
                    <i class="fab fa-linkedin" style="color: ${style.primary_color}; margin-right: 8px; font-size: 14px; width: 16px;"></i>
                    <span style="font-size: 14px; color: #555;">${linkedinText}</span>
                </div>
            `);
        }
        
        if(contactItems.length > 0) {
            return `<div style="text-align: center; margin-bottom: 20px; padding: 12px; background: #f8f9fa; border-radius: 6px;">${contactItems.join('')}</div>`;
        }
        return '';
    }
    
    function renderSummarySection(data, style) {
        if(!data.header.summary) return '';
        return `
        <div style="margin-bottom: 25px;">
            <h3 style="color: ${style.primary_color}; font-size: 18px; border-bottom: ${style.section_border}; padding-bottom: 8px; margin-bottom: 15px; font-weight: 600;">
                PROFESSIONAL SUMMARY
            </h3>
            <p style="color: #555; line-height: 1.6; font-size: 15px;">
                ${data.header.summary.replace(/\n/g, '<br>')}
            </p>
        </div>`;
    }
    
    function renderExperienceSection(data, style) {
        if(!data.experience || Object.keys(data.experience).length === 0) return '';
        
        let html = `<div style="margin-bottom: 25px;">
            <h3 style="color: ${style.primary_color}; font-size: 18px; border-bottom: ${style.section_border}; padding-bottom: 8px; margin-bottom: 15px; font-weight: 600;">
                EXPERIENCE
            </h3>`;
        
        Object.values(data.experience).forEach(exp => {
            html += `
            <div style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; color: ${style.primary_color}; font-size: 17px;">${exp.role || ''}</div>
                        <div style="color: ${style.secondary_color}; font-weight: 500; font-size: 15px;">${exp.company || ''}</div>
                        ${exp.location ? `<div style="color: #666; font-size: 14px; margin-top: 4px;"><i class="fas fa-map-marker-alt" style="margin-right: 5px; font-size: 12px;"></i>${exp.location}</div>` : ''}
                    </div>
                    ${exp.duration ? `<div style="color: #666; font-size: 14px; font-weight: 500; background: #f0f7ff; padding: 4px 10px; border-radius: 4px; white-space: nowrap;">${exp.duration}</div>` : ''}
                </div>
                ${exp.description ? `<div style="color: #555; line-height: 1.6; margin-top: 10px; font-size: 14px; padding-left: 10px; border-left: 3px solid #e0e0e0;">${exp.description.replace(/\n/g, '<br>')}</div>` : ''}
            </div>`;
        });
        
        html += `</div>`;
        return html;
    }
    
    function renderEducationSection(data, style) {
        if(!data.education || Object.keys(data.education).length === 0) return '';
        
        let html = `<div style="margin-bottom: 25px;">
            <h3 style="color: ${style.primary_color}; font-size: 18px; border-bottom: ${style.section_border}; padding-bottom: 8px; margin-bottom: 15px; font-weight: 600;">
                EDUCATION
            </h3>`;
        
        Object.values(data.education).forEach(edu => {
            html += `
            <div style="margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; color: ${style.primary_color}; font-size: 16px;">${edu.degree || ''}</div>
                        <div style="color: ${style.secondary_color}; font-size: 15px;">${edu.school || ''}</div>
                    </div>
                    ${edu.duration ? `<div style="color: #666; font-size: 14px; font-weight: 500;">${edu.duration}</div>` : ''}
                </div>
                ${edu.grade ? `<div style="color: #666; font-size: 14px; margin-top: 5px; padding: 3px 8px; background: #f8f9fa; display: inline-block; border-radius: 3px;">Grade: ${edu.grade}</div>` : ''}
            </div>`;
        });
        
        html += `</div>`;
        return html;
    }
    
    function renderSkillsSection(data, style) {
        if(!data.skills || Object.keys(data.skills).length === 0) return '';
        
        let html = `<div style="margin-bottom: 25px;">
            <h3 style="color: ${style.primary_color}; font-size: 18px; border-bottom: ${style.section_border}; padding-bottom: 8px; margin-bottom: 15px; font-weight: 600;">
                SKILLS
            </h3>
            <div style="display: flex; flex-wrap: wrap; gap: 8px;">`;
        
        Object.values(data.skills).forEach(skill => {
            const level = skill.level ? ` <span style="color: #666; font-size: 0.85em;">(${skill.level})</span>` : '';
            html += `<div style="background: ${style.primary_color}; color: white; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 500;">${skill.name}${level}</div>`;
        });
        
        html += `</div></div>`;
        return html;
    }
    
    function renderProjectsSection(data, style) {
        if(!data.projects || Object.keys(data.projects).length === 0) return '';
        
        let html = `<div style="margin-bottom: 25px;">
            <h3 style="color: ${style.primary_color}; font-size: 18px; border-bottom: ${style.section_border}; padding-bottom: 8px; margin-bottom: 15px; font-weight: 600;">
                PROJECTS
            </h3>`;
        
        Object.values(data.projects).forEach(proj => {
            html += `
            <div style="margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                <div style="font-weight: 600; color: ${style.primary_color}; font-size: 16px; margin-bottom: 5px;">${proj.name || ''}</div>
                ${proj.technologies ? `<div style="color: #666; font-size: 14px; margin-bottom: 8px;"><strong>Technologies:</strong> ${proj.technologies}</div>` : ''}
                ${proj.description ? `<div style="color: #555; line-height: 1.5; margin-top: 8px; font-size: 14px;">${proj.description.replace(/\n/g, '<br>')}</div>` : ''}
            </div>`;
        });
        
        html += `</div>`;
        return html;
    }
    
    function renderLanguagesSection(data, style) {
        if(!data.languages || Object.keys(data.languages).length === 0) return '';
        
        let html = `<div style="margin-bottom: 25px;">
            <h3 style="color: ${style.primary_color}; font-size: 18px; border-bottom: ${style.section_border}; padding-bottom: 8px; margin-bottom: 15px; font-weight: 600;">
                LANGUAGES
            </h3>
            <div style="display: flex; flex-wrap: wrap; gap: 8px;">`;
        
        Object.values(data.languages).forEach(lang => {
            const proficiency = lang.proficiency ? ` <span style="color: #666; font-size: 0.85em;">(${lang.proficiency})</span>` : '';
            html += `<div style="background: ${style.secondary_color}; color: white; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 500;">${lang.name}${proficiency}</div>`;
        });
        
        html += `</div></div>`;
        return html;
    }
    
    function renderAchievementsSection(data, style) {
        if(!data.achievements || Object.keys(data.achievements).length === 0) return '';
        
        let html = `<div style="margin-bottom: 25px;">
            <h3 style="color: ${style.primary_color}; font-size: 18px; border-bottom: ${style.section_border}; padding-bottom: 8px; margin-bottom: 15px; font-weight: 600;">
                ACHIEVEMENTS
            </h3>`;
        
        Object.values(data.achievements).forEach(ach => {
            html += `
            <div style="margin-bottom: 12px; padding-left: 20px; position: relative;">
                <div style="position: absolute; left: 0; top: 8px; width: 10px; height: 10px; background: ${style.primary_color}; border-radius: 50%;"></div>
                <div style="font-weight: 600; color: ${style.primary_color}; margin-bottom: 3px;">${ach.title || ''}</div>
                ${ach.description ? `<div style="color: #555; font-size: 14px;">${ach.description.replace(/\n/g, '<br>')}</div>` : ''}
            </div>`;
        });
        
        html += `</div>`;
        return html;
    }
    
    function renderReferencesSection(data, style) {
        if(!data.references || Object.keys(data.references).length === 0) return '';
        
        let html = `<div style="margin-bottom: 25px;">
            <h3 style="color: ${style.primary_color}; font-size: 18px; border-bottom: ${style.section_border}; padding-bottom: 8px; margin-bottom: 15px; font-weight: 600;">
                REFERENCES
            </h3>`;
        
        Object.values(data.references).forEach(ref => {
            html += `
            <div style="margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                <div style="font-weight: 600; color: ${style.primary_color}; font-size: 16px;">${ref.name || ''}</div>
                ${ref.position || ref.company ? `<div style="color: ${style.secondary_color}; margin-bottom: 5px; font-size: 14px;">${ref.position || ''} ${ref.position && ref.company ? 'at ' : ''}${ref.company || ''}</div>` : ''}
                <div style="color: #555; font-size: 13px;">
                    ${ref.email ? `<div style="margin-bottom: 3px;"><i class="fas fa-envelope" style="margin-right: 5px; width: 14px;"></i>${ref.email}</div>` : ''}
                    ${ref.phone ? `<div><i class="fas fa-phone" style="margin-right: 5px; width: 14px;"></i>${ref.phone}</div>` : ''}
                </div>
            </div>`;
        });
        
        html += `</div>`;
        return html;
    }

    // ===== FORM SUBMISSION =====
    const form = document.getElementById('resume-form');
    form?.addEventListener('submit', function(e){
        if(currentStep !== totalSteps) {
            e.preventDefault();
            alert('Please complete all steps before saving.');
            return;
        }
        
        // Validate all required fields
        const invalidFields = Array.from(form.querySelectorAll('[required]')).filter(f => !f.value.trim());
        if(invalidFields.length > 0){
            e.preventDefault();
            invalidFields[0].focus();
            invalidFields.forEach(f => f.classList.add('is-invalid'));
            alert(`Please fill ${invalidFields.length} required field${invalidFields.length > 1 ? 's' : ''}.`);
            return;
        }
        
        // Show loading state
        if(saveBtn){
            const originalText = saveBtn.innerHTML;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Updating...';
            saveBtn.disabled = true;
            
            // Reset button after 5 seconds (in case submission fails)
            setTimeout(() => {
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
            }, 5000);
        }
    });

    // Initialize
    attachInput();
    attachRemove();
    showStep(1);
    
    // Initial preview with existing data
    setTimeout(() => {
        updatePreview();
    }, 500);
});
</script>
@endpush