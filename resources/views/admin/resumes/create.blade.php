@extends('layouts.admin')

@section('title', 'Add Resume')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Add New Resume</h3>
        <a href="{{ route('admin.resumes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Resumes
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.resumes.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">User</label>
                    <select name="user_id" class="form-control" required>
                        @foreach(\App\Models\User::all() as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Template</label>
                    <input type="text" name="template" class="form-control" value="{{ old('template') }}" required>
                    @error('template')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Public</label>
                    <select name="is_public" class="form-control" required>
                        <option value="1" {{ old('is_public') == 1 ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ old('is_public') == 0 ? 'selected' : '' }}>No</option>
                    </select>
                    @error('is_public')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <hr>
                <h5>Header</h5>
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="header[fullname]" class="form-control" value="{{ old('header.fullname') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input type="text" name="header[role]" class="form-control" value="{{ old('header.role') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Summary</label>
                    <textarea name="header[summary]" class="form-control" rows="3">{{ old('header.summary') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-plus me-1"></i> Add Resume
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
