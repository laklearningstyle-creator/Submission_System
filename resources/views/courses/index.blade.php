@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">
                        <i class="fas fa-graduation-cap me-2" style="color: #4361ee;"></i>
                        Course Management
                    </h2>
                    <p class="text-muted">
                        <i class="fas fa-database me-1"></i>
                        Manage, organize and monitor all available courses in the system
                    </p>
                </div>
                <div>
                    <a href="{{ route('courses.create') }}" class="btn btn-primary btn-lg shadow-sm">
                        <i class="fas fa-plus-circle me-2"></i>
                        Create New Course
                    </a>
                </div>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Statistics Dashboard -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm hover-card bg-gradient-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 opacity-75">Total Courses</h6>
                                    <h2 class="mb-0 fw-bold">{{ $courses->total() }}</h2>
                                    <small class="opacity-75">All courses in system</small>
                                </div>
                                <div class="rounded-circle bg-white bg-opacity-25 p-3">
                                    <i class="fas fa-book fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm hover-card bg-gradient-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 opacity-75">Active Courses</h6>
                                    <h2 class="mb-0 fw-bold">{{ $courses->where('status', 'Active')->count() }}</h2>
                                    <small class="opacity-75">Currently active</small>
                                </div>
                                <div class="rounded-circle bg-white bg-opacity-25 p-3">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm hover-card bg-gradient-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 opacity-75">Inactive Courses</h6>
                                    <h2 class="mb-0 fw-bold">{{ $courses->where('status', 'Inactive')->count() }}</h2>
                                    <small class="opacity-75">Currently inactive</small>
                                </div>
                                <div class="rounded-circle bg-white bg-opacity-25 p-3">
                                    <i class="fa-solid fa-book"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm hover-card bg-gradient-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 opacity-75">Unique Codes</h6>
                                    <h2 class="mb-0 fw-bold">{{ $courses->unique('course_code')->count() }}</h2>
                                    <small class="opacity-75">Unique course codes</small>
                                </div>
                                <div class="rounded-circle bg-white bg-opacity-25 p-3">
                                    <i class="fa-solid fa-book"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('courses.index') }}" id="filterForm">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-search me-1"></i> Search Courses
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control border-start-0" 
                                           name="search" 
                                           id="searchInput"
                                           placeholder="Course name, code, or description..."
                                           value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-filter me-1"></i> Status Filter
                                </label>
                                <select name="status" id="statusFilter" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-sort-amount-down me-1"></i> Per Page
                                </label>
                                <select name="perPage" class="form-select">
                                    <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10 entries</option>
                                    <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25 entries</option>
                                    <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50 entries</option>
                                    <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100 entries</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter me-2"></i>Apply Filters
                                    </button>
                                    <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-sync-alt me-2"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Courses Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-table me-2 text-primary"></i>
                            Courses List
                        </h5>
                        <div class="mt-2 mt-sm-0">
                            <span class="badge bg-primary rounded-pill me-2">
                                <i class="fas fa-layer-group me-1"></i>
                                Total: {{ $courses->total() }}
                            </span>
                            @if(request('search') || request('status'))
                                <span class="badge bg-info rounded-pill">
                                    <i class="fas fa-filter me-1"></i>
                                    Filtered Results
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="60" class="ps-4">
                                        <i class="fas fa-hashtag me-1"></i> ID
                                    </th>
                                    <th width="250">
                                        <i class="fas fa-book me-1"></i> Course Name
                                    </th>
                                    <th width="150">
                                        <i class="fas fa-code me-1"></i> Course Code
                                    </th>
                                    <th>
                                        <i class="fas fa-align-left me-1"></i> Description
                                    </th>
                                    <th width="100">
                                        <i class="fas fa-chart-line me-1"></i> Status
                                    </th>
                                    <th width="120">
                                        <i class="fas fa-user me-1"></i> Created By
                                    </th>
                                    <th width="180" class="text-center">
                                        <i class="fas fa-cogs me-1"></i> Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($courses as $course)
                                    <tr class="align-middle">
                                        <td class="ps-4 fw-semibold">
                                            <span class="badge bg-secondary bg-opacity-10 text-dark">
                                                #{{ $course->course_id }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <i class="fas fa-graduation-cap text-primary"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="fw-semibold">{{ $course->course_name }}</div>
                                                    <small class="text-muted">
                                                        <i class="far fa-clock me-1"></i>
                                                        ID: {{ $course->course_id }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 w-100">
                                                <i class="fas fa-tag me-1"></i>
                                                {{ $course->course_code }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($course->description)
                                                <div class="text-muted" style="max-width: 300px;">
                                                    <i class="fas fa-align-left me-1 opacity-50"></i>
                                                    {{ Str::limit($course->description, 60) }}
                                                </div>
                                            @else
                                                <span class="text-muted fst-italic">
                                                    <i class="fas fa-minus-circle me-1"></i>
                                                    No description available
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($course->status == 'Active')
                                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 w-100">
                                                    <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                                    Active
                                                </span>
                                            @else
                                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 w-100">
                                                    <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-secondary bg-opacity-10 p-1 me-2">
                                                    <i class="fas fa-user-circle text-secondary"></i>
                                                </div>
                                                <span>User #{{ $course->created_by }}</span>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <a href="{{ route('courses.edit', $course->course_id) }}" 
                                               class="btn btn-warning btn-sm me-1"
                                               data-bs-toggle="tooltip"
                                               data-bs-placement="top"
                                               title="Edit Course">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <button type="button"
                                                    class="btn btn-info btn-sm me-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#viewModal{{ $course->course_id }}"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            <form action="{{ route('courses.destroy', $course->course_id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Are you sure you want to delete this course? This action cannot be undone.')"
                                                        data-bs-toggle="tooltip"
                                                        data-bs-placement="top"
                                                        title="Delete Course">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- View Modal for each course -->
                                    <div class="modal fade" id="viewModal{{ $course->course_id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title">
                                                        <i class="fas fa-info-circle me-2"></i>
                                                        Course Details: {{ $course->course_name }}
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="fw-bold text-primary">Course ID</label>
                                                            <p class="mb-0">{{ $course->course_id }}</p>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="fw-bold text-primary">Course Code</label>
                                                            <p class="mb-0">
                                                                <span class="badge bg-info">{{ $course->course_code }}</span>
                                                            </p>
                                                        </div>
                                                        <div class="col-12 mb-3">
                                                            <label class="fw-bold text-primary">Course Name</label>
                                                            <p class="mb-0">{{ $course->course_name }}</p>
                                                        </div>
                                                        <div class="col-12 mb-3">
                                                            <label class="fw-bold text-primary">Description</label>
                                                            <p class="mb-0">{{ $course->description ?: 'No description provided' }}</p>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="fw-bold text-primary">Status</label>
                                                            <p class="mb-0">
                                                                @if($course->status == 'Active')
                                                                    <span class="badge bg-success">Active</span>
                                                                @else
                                                                    <span class="badge bg-danger">Inactive</span>
                                                                @endif
                                                            </p>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="fw-bold text-primary">Created By</label>
                                                            <p class="mb-0">User #{{ $course->created_by }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <a href="{{ route('courses.edit', $course->course_id) }}" class="btn btn-primary">
                                                        <i class="fas fa-edit"></i> Edit Course
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                                                <h5 class="text-muted">No Courses Found</h5>
                                                <p class="text-muted mb-3">Click the "Create New Course" button to add your first course.</p>
                                                <a href="{{ route('courses.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus-circle me-2"></i>Create First Course
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 pt-0 pb-3 px-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="text-muted small mt-2">
                            <i class="fas fa-info-circle me-1"></i>
                            Showing {{ $courses->firstItem() ?? 0 }} to {{ $courses->lastItem() ?? 0 }} of {{ $courses->total() }} entries
                        </div>
                        <div class="mt-2">
                            {{ $courses->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Gradient backgrounds for cards */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.bg-gradient-danger {
    background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.hover-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.15) !important;
}

.table > :not(caption) > * > * {
    padding: 1rem 0.75rem;
    vertical-align: middle;
}

.table-hover tbody tr {
    transition: all 0.2s ease;
}

.table-hover tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
    transform: scale(1.01);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.btn-sm {
    padding: 0.4rem 0.8rem;
    margin: 0 2px;
}

.btn-sm i {
    font-size: 0.9rem;
}

/* Custom badge styles */
.badge.bg-opacity-10 {
    backdrop-filter: blur(10px);
    font-weight: 500;
}

/* Pagination customization */
.pagination {
    margin-bottom: 0;
}

.page-link {
    border: none;
    color: #667eea;
    border-radius: 8px;
    margin: 0 3px;
    padding: 0.5rem 0.75rem;
    transition: all 0.2s ease;
}

.page-link:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    transform: translateY(-2px);
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.4);
}

/* Alert customization */
.alert {
    border-radius: 12px;
    border: none;
    animation: slideDown 0.5s ease;
}

@keyframes slideDown {
    from {
        transform: translateY(-20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Form controls */
.form-control:focus,
.form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .btn-sm {
        margin: 2px;
    }
    
    .table-responsive {
        font-size: 0.85rem;
    }
    
    .badge {
        font-size: 0.75rem;
    }
    
    .card-header .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
    }
}

/* Tooltip */
.tooltip-inner {
    background-color: #4361ee;
    border-radius: 8px;
    padding: 5px 10px;
}

/* Modal animation */
.modal.fade .modal-dialog {
    transform: scale(0.8);
    transition: transform 0.3s ease;
}

.modal.show .modal-dialog {
    transform: scale(1);
}
</style>

<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});

// Auto-submit on per page change
document.querySelector('select[name="perPage"]')?.addEventListener('change', function() {
    this.form.submit();
});

// Auto-submit on status change
document.querySelector('select[name="status"]')?.addEventListener('change', function() {
    this.form.submit();
});

// Debounced search (optional - submits after typing stops)
let searchTimeout;
document.getElementById('searchInput')?.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        document.getElementById('filterForm').submit();
    }, 500);
});
</script>

@endsection