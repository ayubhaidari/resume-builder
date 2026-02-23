<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>{{ $resume->title ?? 'Resume' }}</title>
<style>
    * { 
        margin: 0; 
        padding: 0; 
        box-sizing: border-box; 
    }
    
    body { 
        font-family: 'Helvetica Neue', Arial, sans-serif; 
        color: #333333; 
        line-height: 1.6; 
        margin: 0;
        padding: 30px;
        font-size: 14px;
        background-color: #f5f5f5;
    }
    
    .resume-card {
        max-width: 850px;
        margin: 0 auto;
        background: white;
        padding: 50px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border-radius: 12px;
    }
    
    /* Header - Modern Style */
    .header {
        text-align: center;
        margin-bottom: 40px;
        padding-bottom: 30px;
        border-bottom: 1px solid #eaeaea;
    }
    
    .name {
        font-size: 42px;
        font-weight: 300;
        color: #222222;
        margin-bottom: 10px;
        letter-spacing: -1px;
    }
    
    .role {
        font-size: 20px;
        color: #4a90e2;
        margin-bottom: 25px;
        font-weight: 400;
    }
    
    /* Contact Information - Modern */
    .contact-info {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 25px;
        font-size: 15px;
        color: #666666;
    }
    
    .contact-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 15px;
        background: #f8f9fa;
        border-radius: 20px;
    }
    
    /* Modern Icons */
    .icon::before {
        font-size: 16px;
    }
    
    .icon-phone::before { content: "📱 "; }
    .icon-email::before { content: "📧 "; }
    .icon-linkedin::before { content: "💼 "; }
    
    /* Summary - Modern */
    .summary {
        margin-bottom: 35px;
        padding: 25px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 10px;
        font-size: 15px;
        line-height: 1.7;
        color: #444444;
    }
    
    /* Sections - Modern */
    .section {
        margin-bottom: 35px;
        page-break-inside: avoid;
    }
    
    .section-header {
        font-size: 20px;
        font-weight: 600;
        color: #222222;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 3px solid #4a90e2;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .section-icon {
        font-size: 18px;
    }
    
    /* Experience & Education - Modern */
    .entry {
        margin-bottom: 25px;
        padding: 20px;
        background: #ffffff;
        border-radius: 8px;
        border-left: 4px solid #4a90e2;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .entry-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }
    
    .entry-title {
        font-weight: 600;
        font-size: 17px;
        color: #222222;
    }
    
    .entry-subtitle {
        color: #4a90e2;
        font-size: 15px;
        font-weight: 500;
    }
    
    .entry-duration {
        background: #4a90e2;
        color: white;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
        white-space: nowrap;
    }
    
    .entry-location {
        color: #666666;
        font-size: 14px;
        margin: 8px 0;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .entry-description {
        font-size: 15px;
        color: #555555;
        line-height: 1.7;
        margin-top: 12px;
    }
    
    /* Skills - Modern Tags */
    .skills-container {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 15px;
    }
    
    .skill-tag {
        background: linear-gradient(135deg, #4a90e2 0%, #357ae8 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 3px 6px rgba(74, 144, 226, 0.2);
    }
    
    .skill-level {
        font-size: 12px;
        opacity: 0.9;
        background: rgba(255, 255, 255, 0.2);
        padding: 2px 8px;
        border-radius: 10px;
    }
    
    /* Projects - Modern Cards */
    .projects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .project-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        border: 1px solid #eaeaea;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .project-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .project-name {
        font-weight: 600;
        font-size: 18px;
        color: #222222;
        margin-bottom: 10px;
    }
    
    .project-technologies {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 15px 0;
    }
    
    .tech-badge {
        background: #f0f7ff;
        color: #4a90e2;
        padding: 5px 12px;
        border-radius: 15px;
        font-size: 13px;
        border: 1px solid #d0e3ff;
    }
    
    .project-description {
        font-size: 14px;
        color: #666666;
        line-height: 1.6;
    }
    
    /* Languages - Modern */
    .languages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }
    
    .language-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        border: 1px solid #eaeaea;
    }
    
    .language-name {
        font-weight: 600;
        font-size: 16px;
        color: #222222;
        margin-bottom: 10px;
    }
    
    .language-proficiency {
        color: #4a90e2;
        font-size: 14px;
        font-weight: 500;
        padding: 5px 15px;
        background: #f0f7ff;
        border-radius: 15px;
        display: inline-block;
    }
    
    /* Achievements - Modern */
    .achievements-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .achievement-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        border-left: 5px solid #ffc107;
        position: relative;
        overflow: hidden;
    }
    
    .achievement-card::before {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 24px;
        opacity: 0.1;
    }
    
    .achievement-title {
        font-weight: 600;
        font-size: 17px;
        color: #222222;
        margin-bottom: 10px;
    }
    
    .achievement-description {
        font-size: 14px;
        color: #666666;
        line-height: 1.6;
    }
    
    /* References - Modern */
    .references-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .reference-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        border: 1px solid #eaeaea;
        text-align: center;
    }
    
    .reference-name {
        font-weight: 600;
        font-size: 16px;
        color: #222222;
        margin-bottom: 5px;
    }
    
    .reference-position {
        color: #4a90e2;
        font-size: 14px;
        margin-bottom: 15px;
    }
    
    .reference-contact {
        color: #666666;
        font-size: 13px;
        line-height: 1.5;
    }
    
    /* Footer - Modern */
    .footer {
        margin-top: 40px;
        padding-top: 25px;
        border-top: 1px solid #eaeaea;
        text-align: center;
        font-size: 13px;
        color: #888888;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .footer-badge {
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .badge-public {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-private {
        background: #f3f4f6;
        color: #6b7280;
    }
    
    /* Print Optimization */
    @media print {
        body {
            padding: 20px !important;
            background: white !important;
        }
        
        .resume-card {
            box-shadow: none !important;
            padding: 30px !important;
        }
        
        .contact-item {
            background: transparent !important;
            padding: 0 !important;
        }
        
        .entry-duration {
            background: #4a90e2 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .skill-tag {
            background: #4a90e2 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .project-card:hover, .achievement-card::before {
            transform: none !important;
            box-shadow: none !important;
        }
        
        .footer {
            border-top: 1px solid #ddd !important;
        }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        body {
            padding: 15px !important;
        }
        
        .resume-card {
            padding: 25px !important;
        }
        
        .name {
            font-size: 32px !important;
        }
        
        .contact-info {
            gap: 15px !important;
            justify-content: flex-start !important;
        }
        
        .projects-grid,
        .achievements-grid,
        .references-grid {
            grid-template-columns: 1fr !important;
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
    
    // Section icons for modern template
    $sectionIcons = [
        'experience' => '💼',
        'education' => '🎓',
        'skills' => '🛠️',
        'projects' => '🚀',
        'languages' => '🌐',
        'achievements' => '🏆',
        'references' => '👥'
    ];
@endphp

<div class="resume-card">

    {{-- Header --}}
    <div class="header">
        <h1 class="name">{{ safePrint($content['header']['fullname'] ?? 'Untitled Resume') }}</h1>
        <h2 class="role">{{ safePrint($content['header']['role'] ?? '') }}</h2>
        
        {{-- Contact Information --}}
        <div class="contact-info">
            @if(!empty($content['header']['phone']))
            <div class="contact-item">
                <span class="icon icon-phone"></span>
                <span>{{ safePrint($content['header']['phone']) }}</span>
            </div>
            @endif
            
            @if(!empty($content['header']['email']))
            <div class="contact-item">
                <span class="icon icon-email"></span>
                <span>{{ safePrint($content['header']['email']) }}</span>
            </div>
            @endif
            
            @if(!empty($content['header']['linkedin']))
            <div class="contact-item">
                <span class="icon icon-linkedin"></span>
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
        <div class="section-header">
            <span class="section-icon">📝</span>
            <span>Professional Summary</span>
        </div>
        <div class="summary">
            {{ safePrint($content['header']['summary']) }}
        </div>
    </div>
    @endif

    {{-- Experience --}}
    @if(hasSectionData('experience', $content))
    <div class="section">
        <div class="section-header">
            <span class="section-icon">{{ $sectionIcons['experience'] }}</span>
            <span>Work Experience</span>
        </div>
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
            <div class="entry-location">
                <span>📍</span>
                <span>{{ safePrint($exp['location']) }}</span>
            </div>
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

    {{-- Education --}}
    @if(hasSectionData('education', $content))
    <div class="section">
        <div class="section-header">
            <span class="section-icon">{{ $sectionIcons['education'] }}</span>
            <span>Education</span>
        </div>
        @foreach($content['education'] as $edu)
        <div class="entry">
            <div class="entry-header">
                <div>
                    <div class="entry-title">{{ safePrint($edu['degree']) }}</div>
                    <div class="entry-subtitle">{{ safePrint($edu['school']) }}</div>
                </div>
                @if(!empty($edu['duration']))
                <div class="entry-duration">{{ safePrint($edu['duration']) }}</div>
                @endif
            </div>
            @if(!empty($edu['grade']))
            <div class="entry-description">
                <strong>Grade:</strong> {{ safePrint($edu['grade']) }}
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- Skills --}}
    @if(hasSectionData('skills', $content))
    <div class="section">
        <div class="section-header">
            <span class="section-icon">{{ $sectionIcons['skills'] }}</span>
            <span>Skills</span>
        </div>
        <div class="skills-container">
            @foreach($content['skills'] as $skill)
            <div class="skill-tag">
                <span>{{ safePrint($skill['name']) }}</span>
                @if(!empty($skill['level']))
                <span class="skill-level">{{ ucfirst($skill['level']) }}</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Projects --}}
    @if(hasSectionData('projects', $content))
    <div class="section">
        <div class="section-header">
            <span class="section-icon">{{ $sectionIcons['projects'] }}</span>
            <span>Projects</span>
        </div>
        <div class="projects-grid">
            @foreach($content['projects'] as $proj)
            <div class="project-card">
                <div class="project-name">{{ safePrint($proj['name']) }}</div>
                @if(!empty($proj['technologies']))
                <div class="project-technologies">
                    @php
                        $techs = explode(',', $proj['technologies']);
                    @endphp
                    @foreach($techs as $tech)
                    <span class="tech-badge">{{ trim($tech) }}</span>
                    @endforeach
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
    </div>
    @endif

    {{-- Languages --}}
    @if(hasSectionData('languages', $content))
    <div class="section">
        <div class="section-header">
            <span class="section-icon">{{ $sectionIcons['languages'] }}</span>
            <span>Languages</span>
        </div>
        <div class="languages-grid">
            @foreach($content['languages'] as $lang)
            <div class="language-card">
                <div class="language-name">{{ safePrint($lang['name']) }}</div>
                @if(!empty($lang['proficiency']))
                <div class="language-proficiency">{{ ucfirst($lang['proficiency']) }}</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Achievements --}}
    @if(hasSectionData('achievements', $content))
    <div class="section">
        <div class="section-header">
            <span class="section-icon">{{ $sectionIcons['achievements'] }}</span>
            <span>Achievements</span>
        </div>
        <div class="achievements-grid">
            @foreach($content['achievements'] as $ach)
            <div class="achievement-card">
                <div class="achievement-title">{{ safePrint($ach['title']) }}</div>
                @if(!empty($ach['description']))
                <div class="achievement-description">
                    {{ safePrint($ach['description']) }}
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- References --}}
    @if(hasSectionData('references', $content))
    <div class="section">
        <div class="section-header">
            <span class="section-icon">{{ $sectionIcons['references'] }}</span>
            <span>References</span>
        </div>
        <div class="references-grid">
            @foreach($content['references'] as $ref)
            <div class="reference-card">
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
                @if(!empty($ref['phone']))
                <div class="reference-contact">{{ safePrint($ref['phone']) }}</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        <div>
            <span>Resume generated on {{ date('F j, Y') }}</span>
        </div>
        <div>
            @if(isset($resume) && isset($resume->is_public))
            <span class="footer-badge {{ $resume->is_public ? 'badge-public' : 'badge-private' }}">
                {{ $resume->is_public ? 'Public Resume' : 'Private Resume' }}
            </span>
            @endif
        </div>
    </div>

</div>
</body>
</html>