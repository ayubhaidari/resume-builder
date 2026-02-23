{{-- preview.blade.php --}}
<div style="font-family: Arial, sans-serif; padding: 15px;">

    {{-- Header --}}
    @if(!empty($data['header']) && is_array($data['header']))
        <h2>{{ $data['header']['fullname'] ?? '' }}</h2>
        <h4>{{ $data['header']['role'] ?? '' }}</h4>
        <p>{{ $data['header']['summary'] ?? '' }}</p>
        <hr>
    @endif

    {{-- Experience --}}
    @if(!empty($data['experience']) && is_array($data['experience']))
        <h5>Experience</h5>
        @foreach($data['experience'] as $exp)
            @php $exp = (array)$exp; @endphp
            <div style="margin-bottom: 10px;">
                <strong>{{ $exp['role'] ?? '' }}</strong> at <strong>{{ $exp['company'] ?? '' }}</strong><br>
                <small>{{ $exp['duration'] ?? '' }}</small>
                @if(!empty($exp['description']))
                    <p>{{ $exp['description'] }}</p>
                @endif
            </div>
        @endforeach
        <hr>
    @endif

    {{-- Education --}}
    @if(!empty($data['education']) && is_array($data['education']))
        <h5>Education</h5>
        @foreach($data['education'] as $edu)
            @php $edu = (array)$edu; @endphp
            <div style="margin-bottom: 10px;">
                <strong>{{ $edu['degree'] ?? '' }}</strong> at <strong>{{ $edu['school'] ?? '' }}</strong><br>
                <small>{{ $edu['duration'] ?? '' }}</small>
                @if(!empty($edu['grade']))
                    <p>Grade: {{ $edu['grade'] }}</p>
                @endif
            </div>
        @endforeach
        <hr>
    @endif

    {{-- Projects --}}
    @if(!empty($data['projects']) && is_array($data['projects']))
        <h5>Projects</h5>
        @foreach($data['projects'] as $proj)
            @php $proj = (array)$proj; @endphp
            <div style="margin-bottom: 10px;">
                <strong>{{ $proj['name'] ?? '' }}</strong>
                @if(!empty($proj['technologies']))
                    <div><em>Technologies:</em> {{ $proj['technologies'] }}</div>
                @endif
                @if(!empty($proj['description']))
                    <p>{{ $proj['description'] }}</p>
                @endif
            </div>
        @endforeach
        <hr>
    @endif

    {{-- Achievements --}}
    @if(!empty($data['achievements']) && is_array($data['achievements']))
        <h5>Achievements</h5>
        @foreach($data['achievements'] as $ach)
            @php $ach = (array)$ach; @endphp
            <div style="margin-bottom: 10px;">
                <strong>{{ $ach['title'] ?? '' }}</strong>
                @if(!empty($ach['description']))
                    <p>{{ $ach['description'] }}</p>
                @endif
            </div>
        @endforeach
        <hr>
    @endif

    {{-- Skills --}}
    @if(!empty($data['skills']) && is_array($data['skills']))
        <h5>Skills</h5>
        <div style="display: flex; flex-wrap: wrap; gap: 5px;">
            @foreach($data['skills'] as $skill)
                @php $skill = (array)$skill; @endphp
                <div style="background: #eee; padding: 5px 10px; border-radius: 4px;">
                    {{ $skill['name'] ?? '' }}
                    @if(!empty($skill['level']))
                        ({{ ucfirst($skill['level']) }})
                    @endif
                </div>
            @endforeach
        </div>
        <hr>
    @endif

    {{-- Languages --}}
    @if(!empty($data['languages']) && is_array($data['languages']))
        <h5>Languages</h5>
        <div style="display: flex; flex-wrap: wrap; gap: 5px;">
            @foreach($data['languages'] as $lang)
                @php $lang = (array)$lang; @endphp
                <div style="background: #eee; padding: 5px 10px; border-radius: 4px;">
                    {{ $lang['name'] ?? '' }}
                    @if(!empty($lang['proficiency']))
                        ({{ ucfirst($lang['proficiency']) }})
                    @endif
                </div>
            @endforeach
        </div>
        <hr>
    @endif

    {{-- References --}}
    @if(!empty($data['references']) && is_array($data['references']))
        <h5>References</h5>
        @foreach($data['references'] as $ref)
            @php $ref = (array)$ref; @endphp
            <div style="margin-bottom: 10px;">
                <strong>{{ $ref['name'] ?? '' }}</strong><br>
                @if(!empty($ref['position'])) Position: {{ $ref['position'] }}<br>@endif
                @if(!empty($ref['company'])) Company: {{ $ref['company'] }}<br>@endif
                @if(!empty($ref['email'])) Email: {{ $ref['email'] }}<br>@endif
                @if(!empty($ref['phone'])) Phone: {{ $ref['phone'] }}<br>@endif
            </div>
        @endforeach
        <hr>
    @endif

</div>
