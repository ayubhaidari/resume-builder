@extends('layouts.frontend')

@section('title', $resume->content['header']['fullname'] ?? 'Resume')

@section('content')
@php
    $content = $resume->content;

    // Ensure content is an array
    if(is_string($content)) {
        $decoded = json_decode($content, true);
        if(json_last_error() === JSON_ERROR_NONE) {
            $content = $decoded;
        } else {
            $content = [];
        }
    }

    function safePrint($value) {
        if(is_array($value)) return implode(' • ', $value);
        return $value ?? '';
    }
    
    // Helper function to check if a section has data
    function hasSectionData($section, $content) {
        return !empty($content[$section]) && is_array($content[$section]) && count($content[$section]) > 0;
    }
    
    // Get template from resume
    $template = $resume->template ?? 'classic';
    
    // Define template-specific styles
    $templateStyles = [
        'classic' => [
            'primary_color' => '#2c3e50',
            'secondary_color' => '#3498db',
            'bg_color' => '#ffffff',
            'header_border' => '2px solid #2c3e50',
            'section_border' => '1px solid #eee',
        ],
        'modern' => [
            'primary_color' => '#4a90e2',
            'secondary_color' => '#666',
            'bg_color' => '#ffffff',
            'header_border' => '1px solid #eaeaea',
            'section_border' => '2px solid #4a90e2',
        ],
        'professional' => [
            'primary_color' => '#1e3a8a',
            'secondary_color' => '#374151',
            'bg_color' => '#ffffff',
            'header_border' => '3px solid #1e3a8a',
            'section_border' => '2px solid #e5e7eb',
        ],
        'creative' => [
            'primary_color' => '#764ba2',
            'secondary_color' => '#667eea',
            'bg_color' => '#ffffff',
            'header_border' => '3px solid #667eea',
            'section_border' => '2px solid #f093fb',
        ],
    ];
    
    $style = $templateStyles[$template] ?? $templateStyles['classic'];
@endphp

<div class="container py-3 py-md-4 py-lg-5">

    {{-- Header and Actions --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 mb-md-4 gap-2 gap-md-3">
        <div class="mb-2 mb-md-0">
            <h2 class="fw-bold mb-1 fs-4 fs-md-3">{{ safePrint($content['header']['fullname'] ?? 'Untitled Resume') }}</h2>
            <p class="text-muted mb-0 fs-6 fs-md-5">{{ safePrint($content['header']['role'] ?? '') }}</p>
            <small class="text-muted d-block mt-1 fs-7 fs-md-6">
                Created: {{ $resume->created_at->format('M d, Y') }} |
                Updated: {{ $resume->updated_at->format('M d, Y') }} |
                Template: <span class="badge" style="background-color: {{ $style['primary_color'] }}; color: white;">
                    {{ ucfirst($template) }}
                </span>
            </small>
        </div>
        <div class="d-flex flex-wrap gap-2 w-100 w-md-auto justify-content-start justify-content-md-end">
            @if(auth()->id() == $resume->user_id)
                <a href="{{ route('resumes.edit', $resume) }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-edit"></i> <span class="d-none d-sm-inline">Edit</span>
                </a>
            @endif
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> <span class="d-none d-sm-inline">Back</span>
            </a>
        </div>
    </div>

    {{-- Export PDF --}}
    <div class="text-end mb-3 mb-md-4">
        <a href="{{ route('resumes.export-pdf', $resume->id) }}" 
           class="btn btn-outline-primary btn-sm" 
           target="_blank" 
           rel="noopener">
           <i class="fas fa-file-pdf"></i> <span class="d-none d-sm-inline">Export as PDF</span>
        </a>
    </div>

    {{-- Resume Card --}}
    <div class="card shadow-sm border-0" style="background-color: {{ $style['bg_color'] }};">
        <div class="card-body p-3 p-md-4 p-lg-5">

            {{-- Personal Info Header --}}
            <div class="text-center mb-4 mb-md-5">
                <h1 class="fw-bold mb-2 fs-3 fs-md-2 fs-lg-1" style="color: {{ $style['primary_color'] }};">
                    {{ safePrint($content['header']['fullname'] ?? 'Untitled Resume') }}
                </h1>
                <h2 class="mb-3 mb-md-4 fs-5 fs-md-4 fs-lg-3" style="color: {{ $style['secondary_color'] }};">
                    {{ safePrint($content['header']['role'] ?? '') }}
                </h2>
                
                {{-- Contact Information - Responsive --}}
                <div class="mb-3">
                    @if(!empty($content['header']['phone']) || !empty($content['header']['email']) || !empty($content['header']['linkedin']))
                    <div style="display: inline-block; text-align: center; width: 100%;">
                        @if(!empty($content['header']['phone']))
                        <span class="badge rounded-pill me-1 me-md-2 mb-1 mb-md-2 d-inline-block" style="background-color: {{ $style['primary_color'] }}; color: white; padding: 6px 12px; font-size: 0.75rem;">
                            <i class="fas fa-phone me-1"></i>
                            <span class="d-none d-sm-inline">{{ safePrint($content['header']['phone']) }}</span>
                            <span class="d-inline d-sm-none">{{ substr(safePrint($content['header']['phone']), 0, 10) }}{{ strlen(safePrint($content['header']['phone'])) > 10 ? '...' : '' }}</span>
                        </span>
                        @endif
                        
                        @if(!empty($content['header']['email']))
                        <span class="badge rounded-pill me-1 me-md-2 mb-1 mb-md-2 d-inline-block" style="background-color: {{ $style['primary_color'] }}; color: white; padding: 6px 12px; font-size: 0.75rem;">
                            <i class="fas fa-envelope me-1"></i>
                            <span class="d-none d-md-inline">{{ safePrint($content['header']['email']) }}</span>
                            <span class="d-inline d-md-none">{{ substr(safePrint($content['header']['email']), 0, 15) }}{{ strlen(safePrint($content['header']['email'])) > 15 ? '...' : '' }}</span>
                        </span>
                        @endif
                        
                        @if(!empty($content['header']['linkedin']))
                        <span class="badge rounded-pill mb-1 mb-md-2 d-inline-block" style="background-color: {{ $style['primary_color'] }}; color: white; padding: 6px 12px; font-size: 0.75rem;">
                            <i class="fab fa-linkedin me-1"></i>
                            @php
                                $linkedinUrl = $content['header']['linkedin'];
                                $linkedinText = preg_replace('/^https?:\/\/(www\.)?linkedin\.com\//i', '', $linkedinUrl);
                                $linkedinText = trim($linkedinText, '/');
                            @endphp
                            <span class="d-none d-lg-inline">{{ $linkedinText }}</span>
                            <span class="d-inline d-lg-none">LinkedIn</span>
                        </span>
                        @endif
                    </div>
                    @endif
                </div>
                
                <hr class="my-3 my-md-4" style="border-color: {{ $style['primary_color'] }}; opacity: 0.3;">
            </div>

            {{-- Professional Summary --}}
            @if(!empty($content['header']['summary']))
            <div class="mb-4 mb-md-5">
                <h3 class="fw-bold border-bottom pb-2 mb-3 fs-5 fs-md-4" style="color: {{ $style['primary_color'] }}; border-bottom: {{ $style['section_border'] }};">
                    <i class="fas fa-user me-2"></i>PROFESSIONAL SUMMARY
                </h3>
                <div class="p-3 rounded" style="background-color: {{ $template === 'creative' ? '#f8f9ff' : '#f8f9fa' }}; border-left: 4px solid {{ $style['primary_color'] }};">
                    <p class="mb-0" style="line-height: 1.6; font-size: 0.9rem;">
                        {!! nl2br(e($content['header']['summary'])) !!}
                    </p>
                </div>
            </div>
            @endif

            {{-- Two Column Layout for Modern & Professional templates --}}
            @if(in_array($template, ['modern', 'professional', 'creative']))
            <div class="row gy-4">
                {{-- Main Column (Experience, Projects, Achievements) --}}
                <div class="col-lg-8">
            @endif

            {{-- Experience --}}
            @if(hasSectionData('experience', $content))
            <div class="mb-4 mb-md-5">
                <h3 class="fw-bold border-bottom pb-2 mb-3 fs-5 fs-md-4" style="color: {{ $style['primary_color'] }}; border-bottom: {{ $style['section_border'] }};">
                    <i class="fas fa-briefcase me-2"></i>EXPERIENCE
                </h3>
                @foreach($content['experience'] as $exp)
                    <div class="mb-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-2">
                            <div class="mb-2 mb-md-0">
                                <h4 class="fw-bold mb-1 fs-6 fs-md-5" style="color: {{ $style['primary_color'] }};">{{ safePrint($exp['role'] ?? '') }}</h4>
                                <h5 class="mb-1 fs-6" style="color: {{ $style['secondary_color'] }};">{{ safePrint($exp['company'] ?? '') }}</h5>
                                @if(!empty($exp['location']))
                                <div class="text-muted fs-7">
                                    <i class="fas fa-map-marker-alt me-1"></i>{{ safePrint($exp['location']) }}
                                </div>
                                @endif
                            </div>
                            @if(!empty($exp['duration']))
                            <div class="text-end mt-2 mt-md-0">
                                <span class="badge rounded-pill d-inline-block" style="background-color: {{ $style['primary_color'] }}; color: white; padding: 4px 10px; font-size: 0.7rem;">
                                    <i class="far fa-calendar-alt me-1"></i>{{ safePrint($exp['duration']) }}
                                </span>
                            </div>
                            @endif
                        </div>
                        @if(!empty($exp['description']))
                            <div class="ps-3 mt-2" style="border-left: 3px solid {{ $style['primary_color'] }}; color: #555; font-size: 0.85rem;">
                                {!! nl2br(e($exp['description'])) !!}
                            </div>
                        @endif
                    </div>
                    @if(!$loop->last)
                    <hr class="my-3" style="opacity: 0.2;">
                    @endif
                @endforeach
            </div>
            @endif

            {{-- Projects --}}
            @if(hasSectionData('projects', $content))
            <div class="mb-4 mb-md-5">
                <h3 class="fw-bold border-bottom pb-2 mb-3 fs-5 fs-md-4" style="color: {{ $style['primary_color'] }}; border-bottom: {{ $style['section_border'] }};">
                    <i class="fas fa-project-diagram me-2"></i>PROJECTS
                </h3>
                <div class="row gy-3">
                    @foreach($content['projects'] as $proj)
                    <div class="col-12 col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h4 class="fw-bold mb-2 fs-6" style="color: {{ $style['primary_color'] }};">{{ safePrint($proj['name'] ?? '') }}</h4>
                                @if(!empty($proj['technologies']))
                                <div class="mb-3">
                                    <small class="text-muted d-block mb-1 fs-7">Technologies:</small>
                                    <div class="d-flex flex-wrap gap-1">
                                        @php
                                            $techs = explode(',', $proj['technologies']);
                                        @endphp
                                        @foreach($techs as $tech)
                                        <span class="badge rounded-pill" style="background-color: {{ $style['secondary_color'] }}; color: white; opacity: 0.8; padding: 3px 8px; font-size: 0.7rem;">
                                            {{ trim($tech) }}
                                        </span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                @if(!empty($proj['description']))
                                <div class="mt-2 fs-7">
                                    {!! nl2br(e($proj['description'])) !!}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Achievements --}}
            @if(hasSectionData('achievements', $content))
            <div class="mb-4 mb-md-5">
                <h3 class="fw-bold border-bottom pb-2 mb-3 fs-5 fs-md-4" style="color: {{ $style['primary_color'] }}; border-bottom: {{ $style['section_border'] }};">
                    <i class="fas fa-trophy me-2"></i>ACHIEVEMENTS
                </h3>
                <div class="row gy-3">
                    @foreach($content['achievements'] as $ach)
                    <div class="col-12 mb-3">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="fas fa-award fs-4" style="color: {{ $style['primary_color'] }};"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-1 fs-6" style="color: {{ $style['primary_color'] }};">{{ safePrint($ach['title'] ?? '') }}</h5>
                                @if(!empty($ach['description']))
                                <p class="mb-0 fs-7">{!! nl2br(e($ach['description'])) !!}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Close main column and open sidebar for Modern & Professional templates --}}
            @if(in_array($template, ['modern', 'professional', 'creative']))
                </div>
                
                {{-- Sidebar Column (Skills, Education, Languages, References) --}}
                <div class="col-lg-4">
            @endif

            {{-- Skills --}}
            @if(hasSectionData('skills', $content))
            <div class="mb-4 mb-md-5">
                <h3 class="fw-bold border-bottom pb-2 mb-3 fs-5 fs-md-4" style="color: {{ $style['primary_color'] }}; border-bottom: {{ $style['section_border'] }};">
                    <i class="fas fa-tools me-2"></i>SKILLS
                </h3>
                <div class="row g-2">
                    @foreach($content['skills'] as $skill)
                    <div class="col-12 col-sm-6 col-lg-12 col-xl-6">
                        <div class="d-flex align-items-center mb-2 p-2 rounded" style="background-color: {{ $template === 'creative' ? '#f8f9ff' : '#f8f9fa' }};">
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ safePrint($skill['name'] ?? '') }}</div>
                                @if(!empty($skill['level']))
                                <div class="text-muted small">{{ ucfirst($skill['level']) }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Education --}}
            @if(hasSectionData('education', $content))
            <div class="mb-4 mb-md-5">
                <h3 class="fw-bold border-bottom pb-2 mb-3 fs-5 fs-md-4" style="color: {{ $style['primary_color'] }}; border-bottom: {{ $style['section_border'] }};">
                    <i class="fas fa-graduation-cap me-2"></i>EDUCATION
                </h3>
                @foreach($content['education'] as $edu)
                    <div class="mb-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-2">
                            <div class="mb-2 mb-md-0">
                                <h5 class="fw-bold mb-1 fs-6" style="color: {{ $style['primary_color'] }};">{{ safePrint($edu['degree'] ?? '') }}</h5>
                                <div class="fs-6" style="color: {{ $style['secondary_color'] }};">{{ safePrint($edu['school'] ?? '') }}</div>
                            </div>
                            @if(!empty($edu['duration']))
                            <div class="text-end">
                                <small class="text-muted fs-7">{{ safePrint($edu['duration']) }}</small>
                            </div>
                            @endif
                        </div>
                        @if(!empty($edu['grade']))
                        <div class="d-flex align-items-center mt-2 fs-7">
                            <i class="fas fa-star me-2" style="color: {{ $style['primary_color'] }};"></i>
                            <strong>Grade:</strong>&nbsp;{{ safePrint($edu['grade']) }}
                        </div>
                        @endif
                    </div>
                    @if(!$loop->last)
                    <hr class="my-3" style="opacity: 0.2;">
                    @endif
                @endforeach
            </div>
            @endif

            {{-- Languages --}}
            @if(hasSectionData('languages', $content))
            <div class="mb-4 mb-md-5">
                <h3 class="fw-bold border-bottom pb-2 mb-3 fs-5 fs-md-4" style="color: {{ $style['primary_color'] }}; border-bottom: {{ $style['section_border'] }};">
                    <i class="fas fa-language me-2"></i>LANGUAGES
                </h3>
                <div class="row gy-2">
                    @foreach($content['languages'] as $lang)
                    <div class="col-12 mb-2">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-3">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                                    <h6 class="fw-bold mb-0 fs-6" style="color: {{ $style['primary_color'] }};">{{ safePrint($lang['name'] ?? '') }}</h6>
                                    @if(!empty($lang['proficiency']))
                                    <span class="badge rounded-pill mt-1 mt-sm-0" style="background-color: {{ $style['secondary_color'] }}; color: white; padding: 3px 8px; font-size: 0.7rem;">
                                        {{ ucfirst($lang['proficiency']) }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- References --}}
            @if(hasSectionData('references', $content))
            <div class="mb-4">
                <h3 class="fw-bold border-bottom pb-2 mb-3 fs-5 fs-md-4" style="color: {{ $style['primary_color'] }}; border-bottom: {{ $style['section_border'] }};">
                    <i class="fas fa-users me-2"></i>REFERENCES
                </h3>
                <div class="row gy-3">
                    @foreach($content['references'] as $ref)
                    <div class="col-12 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-3">
                                <h6 class="fw-bold mb-2 fs-6" style="color: {{ $style['primary_color'] }};">{{ safePrint($ref['name'] ?? '') }}</h6>
                                @if(!empty($ref['position']) || !empty($ref['company']))
                                <p class="mb-2 fs-6" style="color: {{ $style['secondary_color'] }};">
                                    @if(!empty($ref['position']))
                                    {{ safePrint($ref['position']) }}
                                    @endif
                                    @if(!empty($ref['position']) && !empty($ref['company']))
                                    at
                                    @endif
                                    @if(!empty($ref['company']))
                                    {{ safePrint($ref['company']) }}
                                    @endif
                                </p>
                                @endif
                                <div class="mt-3 fs-7">
                                    @if(!empty($ref['email']))
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-envelope text-muted me-2"></i>
                                        <a href="mailto:{{ $ref['email'] }}" class="text-decoration-none text-truncate">
                                            {{ safePrint($ref['email']) }}
                                        </a>
                                    </div>
                                    @endif
                                    @if(!empty($ref['phone']))
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-phone text-muted me-2"></i>
                                        <span>{{ safePrint($ref['phone']) }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Close sidebar column for Modern & Professional templates --}}
            @if(in_array($template, ['modern', 'professional', 'creative']))
                </div>
            </div>
            @endif

        </div>

        {{-- Footer --}}
        <div class="card-footer d-flex flex-column flex-md-row justify-content-between align-items-center py-3" style="background-color: {{ $style['bg_color'] }};">
            <div class="mb-2 mb-md-0">
                @if($resume->is_public)
                    <span class="badge rounded-pill px-3 py-2 d-inline-block" style="background-color: #28a745; color: white; font-size: 0.75rem;">
                        <i class="fas fa-globe me-1"></i> Public Resume
                    </span>
                @else
                    <span class="badge rounded-pill px-3 py-2 d-inline-block" style="background-color: #6c757d; color: white; font-size: 0.75rem;">
                        <i class="fas fa-lock me-1"></i> Private Resume
                    </span>
                @endif
            </div>
            <div class="d-flex gap-2">
                @if(auth()->id() == $resume->user_id)
                    <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
                        <i class="fas fa-print me-1"></i> <span class="d-none d-sm-inline">Print</span>
                    </button>
                    <a href="{{ route('resumes.export-pdf', $resume->id) }}" 
                       class="btn btn-outline-primary btn-sm" 
                       target="_blank">
                        <i class="fas fa-file-pdf me-1"></i> <span class="d-none d-sm-inline">Export PDF</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Responsive font sizes */
    .fs-7 {
        font-size: 0.875rem !important;
    }
    
    @media (max-width: 768px) {
        .fs-1 { font-size: calc(1.375rem + 1.5vw) !important; }
        .fs-2 { font-size: calc(1.325rem + 0.9vw) !important; }
        .fs-3 { font-size: calc(1.3rem + 0.6vw) !important; }
        .fs-4 { font-size: calc(1.275rem + 0.3vw) !important; }
        .fs-5 { font-size: 1.25rem !important; }
        .fs-6 { font-size: 1rem !important; }
        .fs-7 { font-size: 0.85rem !important; }
        
        .card-body {
            padding: 1rem !important;
        }
        
        .container {
            padding-left: 0.75rem !important;
            padding-right: 0.75rem !important;
        }
        
        /* Better spacing on mobile */
        .mb-4, .mb-5 {
            margin-bottom: 1.5rem !important;
        }
        
        /* Stack buttons on mobile */
        .btn-group {
            flex-direction: column;
            width: 100%;
        }
        
        .btn-group .btn {
            margin-bottom: 0.5rem;
            width: 100%;
        }
    }
    
    /* Small mobile devices */
    @media (max-width: 576px) {
        .container {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        
        .card-body {
            padding: 0.75rem !important;
        }
        
        /* Adjust badge sizes */
        .badge {
            padding: 0.25rem 0.5rem !important;
            font-size: 0.7rem !important;
        }
        
        /* Adjust contact info badges */
        .contact-info .badge {
            margin-bottom: 0.5rem !important;
            display: block !important;
            width: fit-content;
            margin-left: auto !important;
            margin-right: auto !important;
        }
        
        /* Single column layout always on mobile */
        .two-columns {
            display: block !important;
        }
        
        .main-column, .sidebar {
            width: 100% !important;
            padding: 0 !important;
            border: none !important;
        }
    }
    
    /* Medium devices (tablets) */
    @media (min-width: 768px) and (max-width: 991px) {
        .container {
            max-width: 95% !important;
        }
        
        /* Adjust grid for tablets */
        .row-cols-md-2 > * {
            flex: 0 0 auto;
            width: 50%;
        }
    }
    
    /* Ensure text doesn't overflow */
    .text-truncate-multiline {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Better card spacing on mobile */
    .card {
        margin-bottom: 1rem;
    }
    
    /* Print styles */
    @media print {
        .btn, .text-end, .card-footer, .d-print-none {
            display: none !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
            margin-bottom: 0 !important;
        }
        
        .container {
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        
        body {
            padding: 10px !important;
            font-size: 12px !important;
        }
        
        /* Show all content in print */
        .d-none {
            display: block !important;
        }
        
        /* Keep colors in print */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        /* Better page breaks */
        .page-break {
            page-break-before: always;
        }
        
        /* Avoid breaking inside cards */
        .card {
            page-break-inside: avoid;
        }
    }
    
    /* Hover effects only on desktop */
    @media (hover: hover) and (pointer: fine) {
        .card:hover {
            transform: translateY(-2px);
            transition: transform 0.2s ease;
        }
    }
    
    /* Touch device optimizations */
    @media (hover: none) and (pointer: coarse) {
        .btn {
            padding: 0.75rem 1rem !important;
            min-height: 44px; /* Minimum touch target size */
        }
        
        .badge {
            padding: 0.5rem 0.75rem !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Add print functionality with confirmation
    document.addEventListener('DOMContentLoaded', function() {
        const printButton = document.querySelector('button[onclick*="print"]');
        if (printButton) {
            printButton.addEventListener('click', function(e) {
                if (confirm('Are you ready to print this resume?')) {
                    window.print();
                }
            });
        }
        
        // Make LinkedIn links open in new tab
        document.querySelectorAll('a[href*="linkedin"]').forEach(link => {
            if (!link.hasAttribute('target')) {
                link.setAttribute('target', '_blank');
                link.setAttribute('rel', 'noopener noreferrer');
            }
        });
        
        // Add touch feedback for mobile
        if ('ontouchstart' in window) {
            document.querySelectorAll('.card, .btn').forEach(element => {
                element.addEventListener('touchstart', function() {
                    this.classList.add('active');
                });
                element.addEventListener('touchend', function() {
                    this.classList.remove('active');
                });
            });
        }
        
        // Adjust layout on resize
        function adjustLayout() {
            const width = window.innerWidth;
            const container = document.querySelector('.container');
            
            if (width < 768) {
                // Mobile adjustments
                document.querySelectorAll('.card-body').forEach(el => {
                    el.style.padding = '1rem';
                });
            }
        }
        
        // Initial adjustment
        adjustLayout();
        
        // Adjust on resize
        window.addEventListener('resize', adjustLayout);
    });
</script>
@endpush