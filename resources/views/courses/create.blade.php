@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">
                        <i class="fas fa-plus-circle me-2" style="color: #4361ee;"></i>
                        Create New Course
                    </h2>
                    <p class="text-muted">
                        <i class="fas fa-book-open me-1"></i>
                        Add a new course to the system
                    </p>
                </div>
                <div>
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Back to Courses
                    </a>
                </div>
            </div>

            <!-- Create Form -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-3">
                            <i class="fas fa-plus text-primary"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Course Information</h5>
                            <small class="text-muted">Fill in the details to create a new course</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('courses.store') }}" method="POST" id="createCourseForm">
                        @csrf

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
                                   value="{{ old('course_name') }}"
                                   placeholder="Enter course name (e.g., Advanced Web Development)"
                                   required
                                   autofocus>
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
                                   value="{{ old('course_code') }}"
                                   placeholder="Enter course code (e.g., WEB101)"
                                   required>
                            <small class="text-muted">Unique identifier for the course. Use uppercase letters and numbers.</small>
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
                                      placeholder="Enter detailed course description...">{{ old('description') }}</textarea>
                            <small class="text-muted">Provide a detailed description of the course content, objectives, and requirements.</small>
                            <div class="mt-1">
                                <span id="charCount" class="badge bg-secondary">0 characters</span>
                                <span id="charWarning" class="badge bg-info ms-2">Recommended: 100-500 characters</span>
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
                                <option value="Active" {{ old('status') == 'Active' ? 'selected' : 'selected' }}>
                                    <i class="fas fa-check-circle"></i> Active - Course is available immediately
                                </option>
                                <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>
                                    <i class="fas fa-times-circle"></i> Inactive - Save as draft
                                </option>
                            </select>
                            <small class="text-muted">Active courses will be visible to students and instructors immediately.</small>
                            @error('status')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Preview Section -->
                        <div class="mb-4 p-3 bg-light rounded" id="previewSection" style="display: none;">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-eye text-primary me-2"></i>
                                <strong class="text-primary">Live Preview</strong>
                            </div>
                            <div class="preview-content">
                                <h6 id="previewName" class="mb-1">Course Name</h6>
                                <code id="previewCode" class="small">COURSE101</code>
                                <p id="previewDescription" class="small text-muted mt-2 mb-0">Description will appear here...</p>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <div>
                                <button type="button" class="btn btn-danger" id="clearForm">
                                    <i class="fas fa-eraser me-2"></i>
                                    Clear Form
                                </button>
                            </div>
                            <div>
                                <a href="{{ route('courses.index') }}" class="btn btn-secondary me-2">
                                    <i class="fas fa-times me-2"></i>
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i>
                                    Create Course
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-info bg-opacity-10 p-2 me-3">
                            <i class="fas fa-lightbulb text-info"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Tips for Creating a Great Course</h6>
                            <small class="text-muted">Follow these guidelines for better course management</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Use clear and descriptive course names
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Course codes should be unique and memorable
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Add comprehensive descriptions for better understanding
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Set status to "Active" when course is ready
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Use consistent naming conventions
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Preview before final submission
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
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
#charCount, #charWarning {
    font-size: 0.75rem;
    padding: 3px 8px;
}

/* Preview section */
.preview-content {
    background: white;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid #4361ee;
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
document.addEventListener('DOMContentLoaded', function() {
    // Character counter for description
    const description = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    const charWarning = document.getElementById('charWarning');
    
    function updateCharCount() {
        const length = description.value.length;
        charCount.textContent = `${length} characters`;
        
        if (length > 500 && length <= 1000) {
            charCount.classList.remove('bg-secondary');
            charCount.classList.add('bg-warning');
            charWarning.textContent = '⚠️ Getting long! Consider being more concise.';
        } else if (length > 1000) {
            charCount.classList.remove('bg-warning');
            charCount.classList.add('bg-danger');
            charWarning.textContent = '❌ Too long! Please shorten the description.';
        } else {
            charCount.classList.remove('bg-warning', 'bg-danger');
            charCount.classList.add('bg-secondary');
            charWarning.textContent = '✅ Good length! (Recommended: 100-500 characters)';
        }
    }
    
    if (description) {
        updateCharCount();
        description.addEventListener('input', updateCharCount);
    }
    
    // Live preview
    const courseName = document.getElementById('course_name');
    const courseCode = document.getElementById('course_code');
    const previewSection = document.getElementById('previewSection');
    const previewName = document.getElementById('previewName');
    const previewCode = document.getElementById('previewCode');
    const previewDescription = document.getElementById('previewDescription');
    
    function updatePreview() {
        if (courseName.value || courseCode.value || description.value) {
            previewSection.style.display = 'block';
            previewName.textContent = courseName.value || 'Course Name';
            previewCode.textContent = courseCode.value || 'COURSE101';
            previewDescription.textContent = description.value || 'Description will appear here...';
        } else {
            previewSection.style.display = 'none';
        }
    }
    
    if (courseName) courseName.addEventListener('input', updatePreview);
    if (courseCode) courseCode.addEventListener('input', updatePreview);
    if (description) description.addEventListener('input', updatePreview);
    
    // Auto-uppercase for course code
    if (courseCode) {
        courseCode.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }
    
    // Clear form button
    const clearBtn = document.getElementById('clearForm');
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to clear all form fields?')) {
                document.getElementById('createCourseForm').reset();
                updateCharCount();
                updatePreview();
                document.getElementById('course_name').focus();
            }
        });
    }
    
    // Form validation
    const form = document.getElementById('createCourseForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const courseNameVal = document.getElementById('course_name').value.trim();
            const courseCodeVal = document.getElementById('course_code').value.trim();
            const statusVal = document.getElementById('status').value;
            
            if (!courseNameVal) {
                e.preventDefault();
                alert('Please enter the course name.');
                document.getElementById('course_name').focus();
                return false;
            }
            
            if (!courseCodeVal) {
                e.preventDefault();
                alert('Please enter the course code.');
                document.getElementById('course_code').focus();
                return false;
            }
            
            if (!statusVal) {
                e.preventDefault();
                alert('Please select a status for the course.');
                document.getElementById('status').focus();
                return false;
            }
            
            return true;
        });
    }
});
</script>

@endsection