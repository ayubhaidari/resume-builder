@extends('layouts.admin')

@section('title', 'Edit Resume')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Edit Resume #{{ $resume->id }}</h3>
        <a href="{{ route('admin.resumes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Resumes
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.resumes.update', $resume) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Header Section --}}
                <h4 class="mb-3">Header</h4>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="header[fullname]" value="{{ $resume->header['fullname'] ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Role</label>
                        <input type="text" name="header[role]" value="{{ $resume->header['role'] ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Summary</label>
                        <textarea name="header[summary]" class="form-control" rows="2">{{ $resume->header['summary'] ?? '' }}</textarea>
                    </div>
                </div>

                {{-- Experience Section --}}
                <h4 class="mb-3">Experience</h4>
                @if(!empty($resume->experience))
                    @foreach($resume->experience as $index => $exp)
                        <div class="card mb-2 p-3">
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <label class="form-label">Role</label>
                                    <input type="text" name="experience[{{ $index }}][role]" value="{{ $exp['role'] ?? '' }}" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Company</label>
                                    <input type="text" name="experience[{{ $index }}][company]" value="{{ $exp['company'] ?? '' }}" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Duration</label>
                                    <input type="text" name="experience[{{ $index }}][duration]" value="{{ $exp['duration'] ?? '' }}" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="experience[{{ $index }}][description]" class="form-control" rows="1">{{ $exp['description'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No experience added.</p>
                @endif

                {{-- Education Section --}}
                <h4 class="mb-3">Education</h4>
                @if(!empty($resume->education))
                    @foreach($resume->education as $index => $edu)
                        <div class="card mb-2 p-3">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="form-label">Degree</label>
                                    <input type="text" name="education[{{ $index }}][degree]" value="{{ $edu['degree'] ?? '' }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">School</label>
                                    <input type="text" name="education[{{ $index }}][school]" value="{{ $edu['school'] ?? '' }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Duration</label>
                                    <input type="text" name="education[{{ $index }}][duration]" value="{{ $edu['duration'] ?? '' }}" class="form-control">
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No education added.</p>
                @endif

                {{-- Projects Section (optional) --}}
                @if(!empty($resume->projects))
                    <h4 class="mb-3">Projects</h4>
                    @foreach($resume->projects as $index => $project)
                        <div class="card mb-2 p-3">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label">Project Title</label>
                                    <input type="text" name="projects[{{ $index }}][title]" value="{{ $project['title'] ?? '' }}" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Description</label>
                                    <textarea name="projects[{{ $index }}][description]" class="form-control" rows="1">{{ $project['description'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

                <button type="submit" class="btn btn-success mt-3">Update Resume</button>
            </form>
        </div>
    </div>
</div>
@endsection
