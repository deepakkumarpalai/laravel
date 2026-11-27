@extends('layouts.app')

@section('title', 'Edit Student - Student Management System')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-pencil-square me-2"></i>Edit Student #{{ $student->id }}
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('students.update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- ID Display (Read Only) -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Student ID</label>
                        <input type="text" class="form-control bg-light" value="{{ $student->id }}" readonly disabled>
                    </div>

                    <!-- Name Field -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $student->name) }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $student->email) }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Phone Number Field -->
                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="text" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone', $student->phone) }}" 
                                   required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Gender Field -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Gender <span class="text-danger">*</span></label>
                        @php
                            $selectedGender = old('gender', $student->gender);
                        @endphp
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input @error('gender') is-invalid @enderror" 
                                       type="radio" 
                                       name="gender" 
                                       id="gender_male" 
                                       value="Male" 
                                       {{ $selectedGender === 'Male' ? 'checked' : '' }} 
                                       required>
                                <label class="form-check-label" for="gender_male">Male</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input @error('gender') is-invalid @enderror" 
                                       type="radio" 
                                       name="gender" 
                                       id="gender_female" 
                                       value="Female" 
                                       {{ $selectedGender === 'Female' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_female">Female</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input @error('gender') is-invalid @enderror" 
                                       type="radio" 
                                       name="gender" 
                                       id="gender_other" 
                                       value="Other" 
                                       {{ $selectedGender === 'Other' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_other">Other</label>
                            </div>
                        </div>
                        @error('gender')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Course Field -->
                    <div class="mb-3">
                        <label for="course" class="form-label fw-semibold">Course / Program <span class="text-danger">*</span></label>
                        @php
                            $selectedCourse = old('course', $student->course);
                        @endphp
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-book"></i></span>
                            <select class="form-select @error('course') is-invalid @enderror" id="course" name="course" required>
                                <option value="" disabled>Select a course...</option>
                                <option value="Computer Science" {{ $selectedCourse === 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                <option value="Information Technology" {{ $selectedCourse === 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                                <option value="Business Administration" {{ $selectedCourse === 'Business Administration' ? 'selected' : '' }}>Business Administration</option>
                                <option value="Mechanical Engineering" {{ $selectedCourse === 'Mechanical Engineering' ? 'selected' : '' }}>Mechanical Engineering</option>
                                <option value="Data Science & AI" {{ $selectedCourse === 'Data Science & AI' ? 'selected' : '' }}>Data Science & AI</option>
                            </select>
                            @error('course')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Address Field -->
                    <div class="mb-4">
                        <label for="address" class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" 
                                  name="address" 
                                  rows="3" 
                                  required>{{ old('address', $student->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="bi bi-arrow-repeat me-1"></i> Update Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
