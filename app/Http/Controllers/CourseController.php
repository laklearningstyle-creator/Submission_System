<?php

namespace App\Http\Controllers;
// use App\Models\Course::where();
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of courses with search and filter functionality.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $perPage = $request->get('perPage', 10);
        
        $courses = Course::query()
            ->when($search, function ($query, $search) {
                return $query->where('course_name', 'like', "%{$search}%")
                             ->orWhere('course_code', 'like', "%{$search}%")
                             ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('course_id', 'desc')
            ->paginate($perPage);
        
        return view('courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store a newly created course in storage.
     */
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'course_name' => 'required|string|max:100',
            'course_code' => 'required|string|max:50|unique:courses,course_code',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive'
        ], [
            'course_name.required' => 'The course name is required.',
            'course_code.required' => 'The course code is required.',
            'course_code.unique' => 'This course code already exists. Please use a different code.',
            'status.required' => 'Please select a status for the course.'
        ]);

        // Create the course
        Course::create([
            'course_name' => $request->course_name,
            'course_code' => $request->course_code,
            'description' => $request->description,
            'created_by' => Auth::id() ?? 1, // Use authenticated user ID or default to 1
            'status' => $request->status
        ]);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    /**
     * Display the specified course.
     */
    public function show($id)
    {
        $course = Course::findOrFail($id);
        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified course in storage.
     */
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        // Validate the request
        $validated = $request->validate([
            'course_name' => 'required|string|max:100',
            'course_code' => 'required|string|max:50|unique:courses,course_code,' . $id . ',course_id',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive'
        ], [
            'course_name.required' => 'The course name is required.',
            'course_code.required' => 'The course code is required.',
            'course_code.unique' => 'This course code already exists. Please use a different code.',
            'status.required' => 'Please select a status for the course.'
        ]);

        // Update the course
        $course->update([
            'course_name' => $request->course_name,
            'course_code' => $request->course_code,
            'description' => $request->description,
            'status' => $request->status
        ]);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    /**
     * Remove the specified course from storage.
     */
    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        
        // Optional: Check if course has any related records before deleting
        // You can add logic here to check for assignments, enrollments, etc.
        
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    /**
     * Bulk delete multiple courses.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'course_ids' => 'required|array',
            'course_ids.*' => 'exists:courses,course_id'
        ]);

        Course::whereIn('course_id', $request->course_id)->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Selected courses have been deleted successfully!');
    }

    /**
     * Toggle course status (Active/Inactive).
     */
    public function toggleStatus($id)
    {
        $course = Course::findOrFail($id);
        
        $newStatus = $course->status == 'Active' ? 'Inactive' : 'Active';
        $course->update(['status' => $newStatus]);

        $message = $newStatus == 'Active' 
            ? 'Course has been activated successfully!' 
            : 'Course has been deactivated successfully!';

        return redirect()
            ->route('courses.index')
            ->with('success', $message);
    }

    /**
     * Export courses to CSV.
     */
    public function export(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        
        $courses = Course::query()
            ->when($search, function ($query, $search) {
                return $query->where('course_name', 'like', "%{$search}%")
                             ->orWhere('course_code', 'like', "%{$search}%");
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('course_id', 'desc')
            ->get();

        $filename = 'courses_export_' . date('Y-m-d_His') . '.csv';
        
        $handle = fopen('php://output', 'w');
        
        // Add CSV headers
        fputcsv($handle, [
            'Course ID', 
            'Course Name', 
            'Course Code', 
            'Description', 
            'Status', 
            'Created By'
        ]);
        
        // Add data rows
        foreach ($courses as $course) {
            fputcsv($handle, [
                $course->course_id,
                $course->course_name,
                $course->course_code,
                $course->description,
                $course->status,
                $course->created_by
            ]);
        }
        
        fclose($handle);
        
        return response()->stream(
            function() use ($handle) {
                // Stream is already handled above
            },
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }

    /**
     * Get course statistics for dashboard.
     */
    public function statistics()
    {
        $statistics = [
            'total_courses' => Course::count(),
            'active_courses' => Course::where('status', 'Active')->count(),
            'inactive_courses' => Course::where('status', 'Inactive')->count(),
            'recent_courses' => Course::orderBy('course_id', 'desc')->take(5)->get(),
            'total_unique_codes' => Course::distinct('course_code')->count('course_code')
        ];
        
        return response()->json($statistics);
    }

    /**
     * Search courses API endpoint for AJAX requests.
     */
    public function searchAjax(Request $request)
    {
        $search = $request->get('q');
        
        $courses = Course::query()
            ->where('course_name', 'like', "%{$search}%")
            ->orWhere('course_code', 'like', "%{$search}%")
            ->limit(10)
            ->get(['course_id', 'course_name', 'course_code']);
        
        return response()->json($courses);
    }

    /**
     * Duplicate an existing course.
     */
    public function duplicate($id)
    {
        $originalCourse = Course::findOrFail($id);
        
        $newCourse = $originalCourse->replicate();
        $newCourse->course_code = $originalCourse->course_code . '_COPY_' . time();
        $newCourse->course_name = $originalCourse->course_name . ' (Copy)';
        $newCourse->created_by = Auth::id() ?? 1;
        $newCourse->save();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course duplicated successfully!');
    }
}