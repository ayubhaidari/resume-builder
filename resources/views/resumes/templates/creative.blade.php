<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>{{ $resume->title ?? 'Resume' }}</title>
<style>
    /* CREATIVE TEMPLATE - Colorful and modern */
    * { 
        margin: 0; 
        padding: 0; 
        box-sizing: border-box; 
    }
    
    body { 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        color: #333333; 
        line-height: 1.5; 
        margin: 0;
        padding: 20px;
        font-size: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
    }
    
    .resume-container {
        max-width: 8.5in;
        margin: 0 auto;
        padding: 30px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    /* Header - Creative Style */
    .header {
        text-align: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 3px solid #667eea;
        position: relative;
    }
    
    .header::after {
        position: absolute;
        bottom: -3px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: linear-gradient(to right, #667eea, #764ba2);
    }
    
    .name {
        font-size: 28px;
        font-weight: 700;
        color: #764ba2;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    
    .role {
        font-size: 16px;
        color: #667eea;
        margin-bottom: 15px;
        font-weight: 500;
        font-style: italic;
    }
    
    /* Contact Information - Creative */
    .contact-info {
        display: inline-block;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
        font-size: 11px;
        color: #000;
        margin-top: 10px;
    }
    
    .contact-item {
        display: inline-block;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: #667eea;
        border-radius: 20px;
        font-weight: 500;
    }
    
    /* Summary - Creative */
    .summary {
        margin-bottom: 25px;
        padding: 15px;
        background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
        border-left: 4px solid #f093fb;
        font-size: 12px;
        line-height: 1.5;
        color: #555;
        border-radius: 0 8px 8px 0;
    }
    
    /* Two Column Layout */
    .two-columns {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 25px;
        margin-top: 10px;
    }
    
    .main-column {
        padding-right: 20px;
        border-right: 2px dashed #e0e0e0;
    }
    
    .sidebar {
        padding-left: 15px;
    }
    
    /* Sections - Creative */
    .section {
        margin-bottom: 25px;
    }
    
    .section-header {
        font-size: 16px;
        font-weight: 700;
        color: #764ba2;
        margin-bottom: 12px;
        padding-bottom: 6px;
        border-bottom: 2px solid #f093fb;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        padding-left: 20px;
    }
    
    .section-header::before {
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 10px;
        height: 10px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
    }
    
    /* Experience Entries - Creative */
    .entry {
        margin-bottom: 20px;
        position: relative;
        padding-left: 15px;
    }
    
    .entry::before {
        position: absolute;
        left: 0;
        top: 8px;
        width: 8px;
        height: 8px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
    }
    
    .entry-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 5px;
        flex-wrap: wrap;
    }
    
    .entry-title {
        font-weight: 600;
        font-size: 14px;
        color: #222;
    }
    
    .entry-subtitle {
        color: #667eea;
        font-size: 12px;
        font-weight: 500;
    }
    
    .entry-duration {
        color: white;
        font-size: 11px;
        font-weight: 500;
        white-space: nowrap;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 3px 10px;
        border-radius: 15px;
    }
    
    .entry-location {
        color: #666;
        font-size: 11px;
        margin: 4px 0;
        font-style: italic;
    }
    
    .entry-description {
        font-size: 12px;
        color: #555;
        line-height: 1.4;
        margin-top: 8px;
        text-align: justify;
    }
    
    /* Skills - Creative */
    .skills-category {
        margin-bottom: 15px;
    }
    
    .category-title {
        font-weight: 600;
        font-size: 13px;
        color: #764ba2;
        margin-bottom: 8px;
        padding-bottom: 4px;
        border-bottom: 1px dashed #e0e0e0;
    }
    
    .skills-list {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }
    
    .skills-list li {
        margin-bottom: 6px;
        padding-left: 15px;
        position: relative;
        font-size: 11px;
        color: #555;
    }
    
    .skills-list li::before {
        position: absolute;
        left: 0;
        color: #f093fb;
        font-size: 10px;
    }
    
    /* Education - Creative */
    .education-item {
        margin-bottom: 15px;
        padding-bottom: 12px;
        border-bottom: 1px dashed #e0e0e0;
    }
    
    .education-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .education-degree {
        font-weight: 600;
        font-size: 13px;
        color: #222;
        margin-bottom: 3px;
    }
    
    .education-school {
        color: #667eea;
        font-size: 12px;
        margin-bottom: 3px;
    }
    
    .education-duration {
        color: #666;
        font-size: 11px;
        font-style: italic;
    }
    
    .education-grade {
        color: #222;
        font-size: 11px;
        margin-top: 4px;
        font-weight: 500;
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        padding: 2px 8px;
        border-radius: 15px;
        display: inline-block;
    }
    
    /* Languages - Creative */
    .language-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        padding: 8px 12px;
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        border-radius: 8px;
    }
    
    .language-name {
        font-weight: 600;
        font-size: 12px;
        color: #333;
    }
    
    .language-proficiency {
        color: #764ba2;
        font-size: 11px;
        font-weight: 500;
        background: white;
        padding: 2px 10px;
        border-radius: 15px;
    }
    
    /* Projects - Creative */
    .project-item {
        margin-bottom: 20px;
        padding: 15px;
        background: linear-gradient(135deg, #a8edea20 0%, #fed6e320 100%);
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        border-left: 4px solid #667eea;
    }
    
    .project-name {
        font-weight: 600;
        font-size: 14px;
        color: #222;
        margin-bottom: 8px;
    }
    
    .project-technologies {
        color: #764ba2;
        font-size: 11px;
        font-style: italic;
        margin-bottom: 10px;
    }
    
    .project-description {
        font-size: 12px;
        color: #555;
        line-height: 1.4;
    }
    
    /* Achievements - Creative */
    .achievement-item {
        margin-bottom: 15px;
        padding-left: 15px;
        position: relative;
    }
    
    .achievement-item::before {
        position: absolute;
        left: 0;
        color: #f093fb;
        font-weight: bold;
    }
    
    .achievement-title {
        font-weight: 600;
        font-size: 13px;
        color: #222;
        margin-bottom: 5px;
    }
    
    .achievement-description {
        font-size: 11px;
        color: #555;
        line-height: 1.4;
    }
    
    /* References - Creative */
    .reference-item {
        margin-bottom: 20px;
        padding: 15px;
        background: linear-gradient(135deg, #a8edea20 0%, #fed6e320 100%);
        border-left: 4px solid #f093fb;
        border-radius: 0 8px 8px 0;
    }
    
    .reference-name {
        font-weight: 600;
        font-size: 14px;
        color: #222;
        margin-bottom: 5px;
    }
    
    .reference-position {
        color: #667eea;
        font-size: 12px;
        font-style: italic;
        margin-bottom: 8px;
    }
    
    .reference-contact {
        color: #666;
        font-size: 11px;
        line-height: 1.4;
    }
    
    /* Footer - Creative */
    .footer {
        margin-top: 40px;
        padding-top: 20px;
        border-top: 2px dashed #e0e0e0;
        text-align: center;
        font-size: 11px;
        color: #888;
    }
    
    .status-badge {
        display: inline-block;
        padding: 5px 15px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
        margin-left: 10px;
    }
    
    .status-public {
        background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
    }
    
    /* Print Optimization */
    @media print {
        body {
            padding: 10px !important;
            background: white !important;
        }
        
        .resume-container {
            box-shadow: none !important;
            border-radius: 0 !important;
            padding: 20px !important;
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
        
        .contact-item {
            background: #transparent !important;
            color: #000 !important;
        }
        
        .entry-duration, .status-badge {
            background: #667eea !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .education-grade {
            background: #f6d365 !important;
        }
        
        .language-item {
            background: #f0f0f0 !important;
        }
        
        .project-item, .reference-item, .summary {
            background: #f9f9f9 !important;
            border: 1px solid #ddd !important;
        }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        body {
            padding: 10px !important;
        }
        
        .resume-container {
            padding: 20px !important;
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
        
        .contact-info {
            gap: 10px !important;
        }
        
        .contact-item {
            padding: 4px 8px !important;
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
        <div class="name">{{ safePrint($content['header']['fullname'] ?? 'Untitled Resume') }}</div>
        <div class="role">{{ safePrint($content['header']['role'] ?? '') }}</div>
        
        {{-- Contact Information --}}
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
                    <div class="education-grade">Grade: {{ safePrint($edu['grade']) }}</div>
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
        <span>Resume generated on {{ date('F j, Y') }}</span>
        @if(isset($resume) && isset($resume->is_public))
        <span class="status-badge {{ $resume->is_public ? 'status-public' : '' }}">
            {{ $resume->is_public ? 'Public Resume' : 'Private Resume' }}
        </span>
        @endif
    </div>

</div>
</body>
</html>