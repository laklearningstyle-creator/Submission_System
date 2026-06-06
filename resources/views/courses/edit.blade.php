@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">
                        <i class="fas fa-edit me-2" style="color: #4361ee;"></i>
                        Edit Course
                    </h2>
                    <p class="text-muted">
                        <i class="fas fa-pencil-alt me-1"></i>
                        Update course information and settings
                    </p>
                </div>
                <div>
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Back to Courses
                    </a>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-3">
                            <i class="fas fa-book text-primary"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Course Information</h5>
                            <small class="text-muted">Edit the details of the course</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('courses.update', $course->course_id) }}" method="POST" id="editCourseForm">
                        @csrf
                        @method('PUT')

                        <!-- Course Name -->
                        <div class="mb-4">
                            <label for="course_name" class="form-label fw-semibold">
                                <i class="fas fa-graduation-cap me-1 text-primary"></i>
                                Course Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('course_name') is-invalid @enderror" 
                                   id="course_name" 
                                   name="course_name" 
                                   value="{{ old('course_name', $course->course_name) }}"
                                   placeholder="Enter course name (e.g., Advanced Web Development)"
                                   required>
                            <small class="text-muted">Choose a descriptive and unique name for the course.</small>
                            @error('course_name')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Course Code -->
                        <div class="mb-4">
                            <label for="course_code" class="form-label fw-semibold">
                                <i class="fas fa-code me-1 text-primary"></i>
                                Course Code <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('course_code') is-invalid @enderror" 
                                   id="course_code" 
                                   name="course_code" 
                                   value="{{ old('course_code', $course->course_code) }}"
                                   placeholder="Enter course code (e.g., WEB101)"
                                   required>
                            <small class="text-muted">Unique identifier for the course. Must be unique in the system.</small>
                            @error('course_code')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                <i class="fas fa-align-left me-1 text-primary"></i>
                                Description
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="5"
                                      placeholder="Enter detailed course description...">{{ old('description', $course->description) }}</textarea>
                            <small class="text-muted">Provide a detailed description of the course content and objectives.</small>
                            <div class="mt-1">
                                <span id="charCount" class="badge bg-secondary">0 characters</span>
                            </div>
                            @error('description')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">
                                <i class="fas fa-chart-line me-1 text-primary"></i>
                                Course Status <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="">Select Status</option>
                                <option value="Active" {{ old('status', $course->status) == 'Active' ? 'selected' : '' }}>
                                    Active - Course is available
                                </option>
                                <option value="Inactive" {{ old('status', $course->status) == 'Inactive' ? 'selected' : '' }}>
                                    Inactive - Course is hidden
                                </option>
                            </select>
                            <small class="text-muted">Active courses will be visible to students and instructors.</small>
                            @error('status')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Course Metadata (Read-only) -->
                        <div class="mb-4 p-3 bg-light rounded">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="fw-semibold text-muted small">
                                        <i class="fas fa-user-circle me-1"></i>
                                        Created By
                                    </label>
                                    <p class="mb-0">
                                        <i class="fas fa-user me-1"></i>
                                        User #{{ $course->created_by }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold text-muted small">
                                        <i class="fas fa-id-card me-1"></i>
                                        Course ID
                                    </label>
                                    <p class="mb-0">
                                        <i class="fas fa-hashtag me-1"></i>
                                        #{{ $course->course_id }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <div>
                                <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                                    <i class="fas fa-trash-alt me-2"></i>
                                    Delete Course
                                </button>
                            </div>
                            <div>
                                <a href="{{ route('courses.index') }}" class="btn btn-secondary me-2">
                                    <i class="fas fa-times me-2"></i>
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i>
                                    Update Course
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Help Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-info bg-opacity-10 p-2 me-3">
                            <i class="fas fa-info-circle text-info"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Important Notes</h6>
                            <small class="text-muted">Guidelines for editing courses</small>
                        </div>
                    </div>
                    <ul class="mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Course code must be unique across all courses
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Changing status to "Inactive" will hide the course from students
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Course name should be clear and descriptive
                        </li>
                        <li>
                            <i class="fas fa-check-circle text-success me-2"></i>
                            All changes are logged for audit purposes
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirm Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-trash-alt fa-4x text-danger mb-3"></i>
                    <h5>Are you sure you want to delete this course?</h5>
                    <p class="text-muted">This action cannot be undone. All associated data will be permanently removed.</p>
                </div>
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Course: {{ $course->course_name }}</strong><br>
                    Code: {{ $course->course_code }}
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <form action="{{ route('courses.destroy', $course->course_id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-2"></i>Yes, Delete Course
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Form styling */
.form-control, .form-select {
    border-radius: 10px;
    border: 2px solid #e0e0e0;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #4361ee;
    box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
}

.form-control-lg, .form-select-lg {
    font-size: 1rem;
    padding: 0.75rem 1rem;
}

/* Label styling */
.form-label {
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #2c3e50;
}

/* Card hover effect */
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

/* Button styling */
.btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-secondary:hover {
    transform: translateY(-1px);
}

.btn-danger:hover {
    transform: translateY(-1px);
}

/* Invalid feedback */
.invalid-feedback {
    font-size: 0.875rem;
    margin-top: 0.5rem;
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    animation: fadeInUp 0.5s ease;
}

/* Character counter */
#charCount {
    font-size: 0.75rem;
    padding: 3px 8px;
}

/* Responsive */
@media (max-width: 768px) {
    .btn-lg {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
    }
    
    .form-control-lg, .form-select-lg {
        font-size: 0.9rem;
    }
}
</style>

<script>
// Character counter for description
document.addEventListener('DOMContentLoaded', function() {
    const description = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    
    function updateCharCount() {
        const length = description.value.length;
        charCount.textContent = `${length} characters`;
        
        if (length > 500) {
            charCount.classList.remove('bg-secondary');
            charCount.classList.add('bg-warning');
        } else if (length > 1000) {
            charCount.classList.remove('bg-warning');
            charCount.classList.add('bg-danger');
        } else {
            charCount.classList.remove('bg-warning', 'bg-danger');
            charCount.classList.add('bg-secondary');
        }
    }
    
    updateCharCount();
    description.addEventListener('input', updateCharCount);
    
    // Auto-uppercase for course code
    const courseCode = document.getElementById('course_code');
    if (courseCode) {
        courseCode.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }
    
    // Form validation
    const form = document.getElementById('editCourseForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const courseName = document.getElementById('course_name').value.trim();
            const courseCode = document.getElementById('course_code').value.trim();
            const status = document.getElementById('status').value;
            
            if (!courseName) {
                e.preventDefault();
                alert('Please enter the course name.');
                document.getElementById('course_name').focus();
                return false;
            }
            
            if (!courseCode) {
                e.preventDefault();
                alert('Please enter the course code.');
                document.getElementById('course_code').focus();
                return false;
            }
            
            if (!status) {
                e.preventDefault();
                alert('Please select a status for the course.');
                document.getElementById('status').focus();
                return false;
            }
            
            return true;
        });
    }
    
    // Status change warning
    const statusSelect = document.getElementById('status');
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            if (this.value === 'Inactive') {
                if (!confirm('Setting this course to "Inactive" will hide it from students. Are you sure you want to continue?')) {
                    this.value = 'Active';
                }
            }
        });
    }
});

// Delete confirmation
function confirmDelete() {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>

@endsection