@extends('layouts.app')

@section('title', 'Student Details - ' . $student->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-person-badge-fill me-2"></i>Student Details
                </h5>
                <span class="badge bg-light text-dark fs-6">ID #{{ $student->id }}</span>
            </div>
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="avatar-circle bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 80px; height: 80px; font-size: 32px; font-weight: bold;">
                        {{ strtoupper(substr($student->name, 0, 1)) }}
                    </div>
                    <h4 class="fw-bold mb-0">{{ $student->name }}</h4>
                    <span class="badge bg-info-subtle text-info-emphasis mt-1">{{ $student->course }}</span>
                </div>

                <div class="list-group list-group-flush border rounded-3 mb-4">
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="bi bi-hash me-2 text-primary"></i>Student ID</span>
                        <span class="fw-semibold">{{ $student->id }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="bi bi-envelope me-2 text-primary"></i>Email Address</span>
                        <span class="fw-semibold"><a href="mailto:{{ $student->email }}" class="text-decoration-none">{{ $student->email }}</a></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="bi bi-telephone me-2 text-primary"></i>Phone Number</span>
                        <span class="fw-semibold">{{ $student->phone }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="bi bi-gender-ambiguous me-2 text-primary"></i>Gender</span>
                        <span class="fw-semibold">
                            @if($student->gender === 'Male')
                                <span class="badge bg-primary-subtle text-primary">Male</span>
                            @elseif($student->gender === 'Female')
                                <span class="badge bg-danger-subtle text-danger">Female</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Other</span>
                            @endif
                        </span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="bi bi-mortarboard me-2 text-primary"></i>Enrolled Course</span>
                        <span class="fw-semibold">{{ $student->course }}</span>
                    </div>
                    <div class="list-group-item py-3">
                        <div class="text-muted mb-1"><i class="bi bi-geo-alt me-2 text-primary"></i>Address</div>
                        <div class="fw-semibold ps-4">{{ $student->address }}</div>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center py-2 bg-light">
                        <small class="text-muted">Registered: {{ $student->created_at->format('M d, Y h:i A') }}</small>
                        <small class="text-muted">Last Updated: {{ $student->updated_at->diffForHumans() }}</small>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between align-items-center pt-2">
                    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Back to List
                    </a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>
                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this student record?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
