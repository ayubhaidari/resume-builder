<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>{{ $resume->title ?? 'Resume' }}</title>
<style>
    /* PROFESSIONAL TEMPLATE - Corporate style */
    * { 
        margin: 0; 
        padding: 0; 
        box-sizing: border-box; 
    }
    
    body { 
        font-family: 'Calibri', 'Segoe UI', Arial, sans-serif; 
        color: #333333; 
        line-height: 1.5; 
        margin: 0;
        padding: 35px;
        font-size: 13px;
        background-color: #ffffff;
    }
    
    .resume-container {
        max-width: 8.5in;
        margin: 0 auto;
        border: 1px solid #d1d5db;
        padding: 40px;
        background: #ffffff;
    }
    
    /* Header - Professional Style */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 3px solid #1e3a8a;
    }
    
    .personal-info {
        flex: 2;
    }
    
    .contact-info {
        flex: 1;
        text-align: right;
    }
    
    .name {
        font-size: 28px;
        font-weight: 700;
        color: #1e3a8a;
        margin-bottom: 5px;
    }
    
    .role {
        font-size: 18px;
        color: #374151;
        margin-bottom: 15px;
        font-weight: 500;
    }
    
    /* Contact Information */
    .contact-item {
        margin-bottom: 8px;
        font-size: 12px;
        color: #4b5563;
    }
    
    .contact-label {
        font-weight: 600;
        color: #1f2937;
        margin-right: 5px;
    }
    
    /* Summary */
    .summary {
        margin-bottom: 30px;
        padding: 20px;
        background: #f9fafb;
        border-left: 4px solid #1e3a8a;
        font-size: 13px;
        line-height: 1.6;
        color: #4b5563;
    }
    
    /* Two Column Layout */
    .two-columns {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }
    
    .main-column {
        padding-right: 20px;
        border-right: 1px solid #e5e7eb;
    }
    
    .sidebar {
        padding-left: 20px;
    }
    
    /* Sections */
    .section {
        margin-bottom: 30px;
    }
    
    .section-header {
        font-size: 18px;
        font-weight: 700;
        color: #1e3a8a;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid #e5e7eb;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    /* Experience Entries */
    .entry {
        margin-bottom: 25px;
        position: relative;
        padding-left: 15px;
    }
    
    .entry::before {
        position: absolute;
        left: 0;
        top: 8px;
        width: 8px;
        height: 8px;
        background: #1e3a8a;
        border-radius: 50%;
    }
    
    .entry-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 8px;
    }
    
    .entry-title {
        font-weight: 600;
        font-size: 15px;
        color: #111827;
    }
    
    .entry-subtitle {
        color: #1e3a8a;
        font-size: 13px;
        font-weight: 500;
    }
    
    .entry-duration {
        color: #6b7280;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }
    
    .entry-location {
        color: #6b7280;
        font-size: 12px;
        margin: 5px 0;
        font-style: italic;
    }
    
    .entry-description {
        font-size: 13px;
        color: #4b5563;
        line-height: 1.5;
        margin-top: 10px;
    }
    
    /* Skills - Professional */
    .skills-category {
        margin-bottom: 20px;
    }
    
    .category-title {
        font-weight: 600;
        font-size: 14px;
        color: #1e3a8a;
        margin-bottom: 10px;
        padding-bottom: 5px;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .skills-list {
        list-style-type: none;
        padding: 0;
    }
    
    .skills-list li {
        margin-bottom: 8px;
        padding-left: 15px;
        position: relative;
        font-size: 12px;
        color: #4b5563;
    }
    
    .skills-list li::before {
        position: absolute;
        left: 0;
        color: #1e3a8a;
    }
    
    /* Education */
    .education-item {
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .education-item:last-child {
        border-bottom: none;
    }
    
    .education-degree {
        font-weight: 600;
        font-size: 14px;
        color: #111827;
        margin-bottom: 5px;
    }
    
    .education-school {
        color: #1e3a8a;
        font-size: 13px;
        margin-bottom: 5px;
    }
    
    .education-duration {
        color: #6b7280;
        font-size: 12px;
        font-style: italic;
    }
    
    .education-grade {
        color: #111827;
        font-size: 12px;
        margin-top: 5px;
        font-weight: 500;
    }
    
    /* Languages */
    .language-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        padding: 10px;
        background: #f3f4f6;
        border-radius: 4px;
    }
    
    .language-name {
        font-weight: 600;
        font-size: 13px;
        color: #374151;
    }
    
    .language-proficiency {
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 500;
    }
    
    /* Projects */
    .project-item {
        margin-bottom: 20px;
        padding: 15px;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
    }
    
    .project-name {
        font-weight: 600;
        font-size: 14px;
        color: #111827;
        margin-bottom: 8px;
    }
    
    .project-technologies {
        color: #6b7280;
        font-size: 12px;
        font-style: italic;
        margin-bottom: 10px;
    }
    
    .project-description {
        font-size: 13px;
        color: #4b5563;
        line-height: 1.5;
    }
    
    /* Achievements */
    .achievement-item {
        margin-bottom: 15px;
        padding-left: 15px;
        position: relative;
    }
    
    .achievement-item::before {
        position: absolute;
        left: 0;
        color: #1e3a8a;
        font-weight: bold;
    }
    
    .achievement-title {
        font-weight: 600;
        font-size: 13px;
        color: #111827;
        margin-bottom: 5px;
    }
    
    .achievement-description {
        font-size: 12px;
        color: #4b5563;
        line-height: 1.4;
    }
    
    /* References */
    .reference-item {
        margin-bottom: 20px;
        padding: 15px;
        background: #f9fafb;
        border-left: 3px solid #1e3a8a;
    }
    
    .reference-name {
        font-weight: 600;
        font-size: 14px;
        color: #111827;
        margin-bottom: 5px;
    }
    
    .reference-position {
        color: #1e3a8a;
        font-size: 13px;
        font-style: italic;
        margin-bottom: 8px;
    }
    
    .reference-contact {
        color: #6b7280;
        font-size: 12px;
        line-height: 1.4;
    }
    
    /* Footer */
    .footer {
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
        text-align: center;
        font-size: 11px;
        color: #9ca3af;
    }
    
    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        background: #e5e7eb;
        color: #4b5563;
        border-radius: 3px;
        font-size: 11px;
        font-weight: 500;
        margin-left: 10px;
    }
    
    .status-public {
        background: #d1fae5;
        color: #065f46;
    }
    
    /* Print Optimization */
    @media print {
        body {
            padding: 20px !important;
        }
        
        .resume-container {
            border: none !important;
            padding: 30px !important;
            max-width: 100% !important;
        }
        
        .two-columns {
            display: block !important;
        }
        
        .main-column {
            border-right: none !important;
            padding-right: 0 !important;
        }
        
        .sidebar {
            padding-left: 0 !important;
        }
        
        .summary, .project-item, .reference-item {
            background: transparent !important;
            border: 1px solid #ddd !important;
        }
        
        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        body {
            padding: 15px !important;
        }
        
        .resume-container {
            padding: 20px !important;
        }
        
        .header {
            flex-direction: column;
        }
        
        .contact-info {
            text-align: left;
            margin-top: 15px;
        }
        
        .two-columns {
            grid-template-columns: 1fr !important;
            gap: 20px !important;
        }
        
        .main-column {
            border-right: none !important;
            padding-right: 0 !important;
        }
        
        .sidebar {
            padding-left: 0 !important;
        }
    }
</style>
</head>
<body>
@php
    // Decode JSON content
    $content = $resume->content;
    if (is_string($content)) {
        $decoded = json_decode($content, true);
        $content = $decoded ?: [];
    }
    
    // Helper function to safely print values
    function safePrint($value) {
        if(is_array($value)) return implode(', ', $value);
        return $value ?? '';
    }
    
    // Helper function to check if a section has data
    function hasSectionData($section, $content) {
        return !empty($content[$section]) && is_array($content[$section]) && count($content[$section]) > 0;
    }
@endphp

<div class="resume-container">

    {{-- Header --}}
    <div class="header">
        <div class="personal-info">
            <div class="name">{{ safePrint($content['header']['fullname'] ?? 'Untitled Resume') }}</div>
            <div class="role">{{ safePrint($content['header']['role'] ?? '') }}</div>
        </div>
        
        <div class="contact-info">
            @if(!empty($content['header']['phone']))
            <div class="contact-item">
                <span class="contact-label">Phone:</span>
                <span>{{ safePrint($content['header']['phone']) }}</span>
            </div>
            @endif
            
            @if(!empty($content['header']['email']))
            <div class="contact-item">
                <span class="contact-label">Email:</span>
                <span>{{ safePrint($content['header']['email']) }}</span>
            </div>
            @endif
            
            @if(!empty($content['header']['linkedin']))
            <div class="contact-item">
                <span class="contact-label">LinkedIn:</span>
                @php
                    $linkedinUrl = safePrint($content['header']['linkedin']);
                    $linkedinText = preg_replace('/^https?:\/\/(www\.)?linkedin\.com\//i', '', $linkedinUrl);
                    $linkedinText = trim($linkedinText, '/');
                @endphp
                <span>{{ $linkedinText }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- Professional Summary --}}
    @if(!empty($content['header']['summary']))
    <div class="section">
        <div class="section-header">Professional Summary</div>
        <div class="summary">
            {{ safePrint($content['header']['summary']) }}
        </div>
    </div>
    @endif

    {{-- Two Column Layout --}}
    <div class="two-columns">

        {{-- Main Column (Experience & Projects) --}}
        <div class="main-column">
            {{-- Experience --}}
            @if(hasSectionData('experience', $content))
            <div class="section">
                <div class="section-header">Professional Experience</div>
                @foreach($content['experience'] as $exp)
                <div class="entry">
                    <div class="entry-header">
                        <div>
                            <div class="entry-title">{{ safePrint($exp['role']) }}</div>
                            <div class="entry-subtitle">{{ safePrint($exp['company']) }}</div>
                        </div>
                        @if(!empty($exp['duration']))
                        <div class="entry-duration">{{ safePrint($exp['duration']) }}</div>
                        @endif
                    </div>
                    @if(!empty($exp['location']))
                    <div class="entry-location">{{ safePrint($exp['location']) }}</div>
                    @endif
                    @if(!empty($exp['description']))
                    <div class="entry-description">
                        {{ safePrint($exp['description']) }}
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            {{-- Projects --}}
            @if(hasSectionData('projects', $content))
            <div class="section">
                <div class="section-header">Key Projects</div>
                @foreach($content['projects'] as $proj)
                <div class="project-item">
                    <div class="project-name">{{ safePrint($proj['name']) }}</div>
                    @if(!empty($proj['technologies']))
                    <div class="project-technologies">
                        <strong>Technologies:</strong> {{ safePrint($proj['technologies']) }}
                    </div>
                    @endif
                    @if(!empty($proj['description']))
                    <div class="project-description">
                        {{ safePrint($proj['description']) }}
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            {{-- Achievements --}}
            @if(hasSectionData('achievements', $content))
            <div class="section">
                <div class="section-header">Achievements</div>
                @foreach($content['achievements'] as $ach)
                <div class="achievement-item">
                    <div class="achievement-title">{{ safePrint($ach['title']) }}</div>
                    @if(!empty($ach['description']))
                    <div class="achievement-description">
                        {{ safePrint($ach['description']) }}
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Sidebar (Skills, Education, Languages, References) --}}
        <div class="sidebar">
            {{-- Skills --}}
            @if(hasSectionData('skills', $content))
            <div class="section">
                <div class="section-header">Core Competencies</div>
                @php
                    // Group skills by level or category
                    $skillGroups = [];
                    foreach ($content['skills'] as $skill) {
                        $level = $skill['level'] ?? 'general';
                        if (!isset($skillGroups[$level])) {
                            $skillGroups[$level] = [];
                        }
                        $skillGroups[$level][] = $skill;
                    }
                @endphp
                
                @foreach($skillGroups as $level => $skills)
                <div class="skills-category">
                    <div class="category-title">{{ ucfirst($level) }} Skills</div>
                    <ul class="skills-list">
                        @foreach($skills as $skill)
                        <li>{{ safePrint($skill['name']) }}</li>
                        @endforeach
                    </ul>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Education --}}
            @if(hasSectionData('education', $content))
            <div class="section">
                <div class="section-header">Education</div>
                @foreach($content['education'] as $edu)
                <div class="education-item">
                    <div class="education-degree">{{ safePrint($edu['degree']) }}</div>
                    <div class="education-school">{{ safePrint($edu['school']) }}</div>
                    @if(!empty($edu['duration']))
                    <div class="education-duration">{{ safePrint($edu['duration']) }}</div>
                    @endif
                    @if(!empty($edu['grade']))
                    <div class="education-grade">GPA: {{ safePrint($edu['grade']) }}</div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            {{-- Languages --}}
            @if(hasSectionData('languages', $content))
            <div class="section">
                <div class="section-header">Languages</div>
                @foreach($content['languages'] as $lang)
                <div class="language-item">
                    <span class="language-name">{{ safePrint($lang['name']) }}</span>
                    <span class="language-proficiency">{{ safePrint($lang['proficiency'] ?? '') }}</span>
                </div>
                @endforeach
            </div>
            @endif

            {{-- References --}}
            @if(hasSectionData('references', $content))
            <div class="section">
                <div class="section-header">References</div>
                @foreach($content['references'] as $ref)
                <div class="reference-item">
                    <div class="reference-name">{{ safePrint($ref['name']) }}</div>
                    @if(!empty($ref['position']) || !empty($ref['company']))
                    <div class="reference-position">
                        {{ safePrint($ref['position']) }}
                        @if(!empty($ref['position']) && !empty($ref['company'])) at @endif
                        {{ safePrint($ref['company']) }}
                    </div>
                    @endif
                    @if(!empty($ref['email']))
                    <div class="reference-contact">{{ safePrint($ref['email']) }}</div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <span>Document generated on {{ date('F j, Y') }}</span>
        @if(isset($resume) && isset($resume->is_public))
        <span class="status-badge {{ $resume->is_public ? 'status-public' : '' }}">
            {{ $resume->is_public ? 'Public Document' : 'Confidential' }}
        </span>
        @endif
    </div>

</div>
</body>
</html>