<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Menentukan prefix route berdasarkan role.
     */
    private function routePrefix(): string
    {
        return auth()->user()->role === 'admin'
            ? 'admin.'
            : 'operator.';
    }

    /**
     * Menampilkan daftar Course.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $allowedStatuses = ['open', 'closed', 'draft'];

        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, $allowedStatuses, true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        if ($request->boolean('partial')) {
            return view('courses._results', compact('courses'));
        }

        return view('courses.index', compact(
            'courses',
            'search',
            'status'
        ));
    }

    /**
     * Form tambah Course.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Menyimpan Course baru.
     */
    public function store(StoreCourseRequest $request)
    {
        Course::create($request->validated());

        return to_route(
            $this->routePrefix() . 'courses.index'
        )->with('success', 'Kursus berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail Course.
     */
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    /**
     * Form edit Course.
     */
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    /**
     * Memperbarui Course.
     */
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ) {
        $course->update($request->validated());

        return to_route(
            $this->routePrefix() . 'courses.show',
            $course
        )->with('success', 'Kursus berhasil diperbarui.');
    }

    /**
     * Menghapus Course.
     * Route ini hanya tersedia untuk Admin.
     */
    public function destroy(Course $course)
    {
        abort_unless(
            auth()->user()->role === 'admin',
            403,
            'Operator tidak boleh menghapus Course.'
        );

        $course->delete();

        return to_route('admin.courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}