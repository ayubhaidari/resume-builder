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
        font-family: 'Times New Roman', Times, serif; 
        color: #000000; 
        line-height: 1.4; 
        margin: 0;
        padding: 40px;
        font-size: 12pt;
        background-color: #ffffff;
    }
    
    .container {
        width: 100%;
        max-width: 8.5in;
        margin: 0 auto;
    }
    
    /* Header - Classic Style */
    .header {
        text-align: left;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #000000;
    }
    
    .name {
        font-size: 28pt;
        font-weight: bold;
        color: #000000;
        margin-bottom: 5px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    
    .role {
        font-size: 14pt;
        color: #333333;
        margin-bottom: 15px;
        font-style: italic;
    }
    
    /* Contact Information */
    .contact-info {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-start;
        gap: 20px;
        font-size: 11pt;
        margin-bottom: 10px;
    }
    
    .contact-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    /* Classic Icons */
    .icon::before {
        font-weight: bold;
    }
    
    .icon-phone::before { content: "📞 "; }
    .icon-email::before { content: "✉️ "; }
    .icon-linkedin::before { content: "🔗 "; }
    
    /* Summary */
    .summary {
        margin-bottom: 25px;
        padding: 15px;
        background: #f9f9f9;
        border-left: 3px solid #000;
        font-size: 11pt;
        line-height: 1.5;
    }
    
    /* Sections */
    .section {
        margin-bottom: 25px;
        page-break-inside: avoid;
    }
    
    .section-header {
        font-size: 16pt;
        font-weight: bold;
        color: #000000;
        margin-bottom: 12px;
        padding-bottom: 5px;
        border-bottom: 1px solid #cccccc;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    /* Experience & Education Entries */
    .entry {
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px dotted #ddd;
    }
    
    .entry:last-child {
        border-bottom: none;
    }
    
    .entry-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 8px;
    }
    
    .entry-title {
        font-weight: bold;
        font-size: 13pt;
        color: #000000;
    }
    
    .entry-subtitle {
        color: #333333;
        font-size: 11pt;
        font-style: italic;
    }
    
    .entry-duration {
        color: #666666;
        font-size: 10pt;
        font-weight: normal;
        white-space: nowrap;
    }
    
    .entry-location {
        color: #666666;
        font-size: 10pt;
        margin: 5px 0;
    }
    
    .entry-description {
        font-size: 11pt;
        color: #444444;
        line-height: 1.4;
        margin-top: 8px;
        text-align: justify;
    }
    
    /* Skills - Classic List */
    .skills-list {
        list-style-type: none;
        padding-left: 15px;
    }
    
    .skills-list li {
        margin-bottom: 8px;
        position: relative;
        padding-left: 15px;
    }
    
    .skills-list li::before {
        position: absolute;
        left: 0;
        color: #000000;
        font-weight: bold;
    }
    
    /* Projects */
    .project-item {
        margin-bottom: 15px;
    }
    
    .project-name {
        font-weight: bold;
        font-size: 12pt;
        color: #000000;
        margin-bottom: 5px;
    }
    
    .project-technologies {
        color: #666666;
        font-size: 10pt;
        font-style: italic;
        margin-bottom: 8px;
    }
    
    .project-description {
        font-size: 11pt;
        color: #444444;
        line-height: 1.4;
    }
    
    /* Languages */
    .language-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .language-name {
        font-weight: bold;
        font-size: 11pt;
    }
    
    .language-proficiency {
        color: #666666;
        font-size: 10pt;
    }
    
    /* Achievements */
    .achievement-item {
        margin-bottom: 10px;
        padding-left: 15px;
        position: relative;
    }
    
    .achievement-item::before {
        position: absolute;
        left: 0;
        color: #000000;
    }
    
    .achievement-title {
        font-weight: bold;
        font-size: 11pt;
        color: #000000;
    }
    
    .achievement-description {
        font-size: 10pt;
        color: #444444;
        line-height: 1.4;
        margin-top: 3px;
    }
    
    /* References */
    .reference-item {
        margin-bottom: 15px;
        padding: 12px;
        border: 1px solid #ddd;
        background: #f9f9f9;
    }
    
    .reference-name {
        font-weight: bold;
        font-size: 11pt;
        color: #000000;
        margin-bottom: 5px;
    }
    
    .reference-position {
        color: #333333;
        font-size: 10pt;
        font-style: italic;
        margin-bottom: 5px;
    }
    
    .reference-contact {
        color: #666666;
        font-size: 10pt;
    }
    
    /* Footer */
    .footer {
        margin-top: 30px;
        padding-top: 15px;
        border-top: 1px solid #cccccc;
        text-align: center;
        font-size: 9pt;
        color: #666666;
    }
    
    /* Print Optimization */
    @media print {
        body {
            padding: 20px !important;
            font-size: 11pt !important;
        }
        
        .container {
            max-width: 100% !important;
        }
        
        .name { font-size: 24pt; }
        .role { font-size: 13pt; }
        .section-header { font-size: 14pt; }
        
        .summary {
            background: transparent !important;
            padding: 10px 0 !important;
        }
        
        .reference-item {
            border: none !important;
            background: transparent !important;
            padding: 5px 0 !important;
        }
        
        /* Page breaks */
        .section {
            page-break-inside: avoid;
        }
        
        .entry {
            page-break-inside: avoid;
        }
        
        /* No colors in print */
        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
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

<div class="container">

    {{-- Header --}}
    <div class="header">
        <div class="name">{{ safePrint($content['header']['fullname'] ?? 'Untitled Resume') }}</div>
        <div class="role">{{ safePrint($content['header']['role'] ?? '') }}</div>
        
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
        <div class="section-header">Professional Summary</div>
        <div class="summary">
            {{ safePrint($content['header']['summary']) }}
        </div>
    </div>
    @endif

    {{-- Experience --}}
    @if(hasSectionData('experience', $content))
    <div class="section">
        <div class="section-header">Work Experience</div>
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

    {{-- Education --}}
    @if(hasSectionData('education', $content))
    <div class="section">
        <div class="section-header">Education</div>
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
        <div class="section-header">Skills</div>
        <ul class="skills-list">
            @foreach($content['skills'] as $skill)
            <li>
                {{ safePrint($skill['name']) }}
                @if(!empty($skill['level']))
                <span style="color: #666; font-style: italic;">({{ ucfirst($skill['level']) }})</span>
                @endif
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Projects --}}
    @if(hasSectionData('projects', $content))
    <div class="section">
        <div class="section-header">Projects</div>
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

    {{-- Languages --}}
    @if(hasSectionData('languages', $content))
    <div class="section">
        <div class="section-header">Languages</div>
        <div>
            @foreach($content['languages'] as $lang)
            <div class="language-item">
                <span class="language-name">{{ safePrint($lang['name']) }}</span>
                <span class="language-proficiency">{{ safePrint($lang['proficiency'] ?? '') }}</span>
            </div>
            @endforeach
        </div>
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

    {{-- References --}}
    @if(hasSectionData('references', $content))
    <div class="section">
        <div class="section-header">References</div>
        <div>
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
        Resume generated on {{ date('F j, Y') }}
        @if(isset($resume) && isset($resume->is_public))
            | {{ $resume->is_public ? 'Public Resume' : 'Private Resume' }}
        @endif
    </div>

</div>
</body>
</html>