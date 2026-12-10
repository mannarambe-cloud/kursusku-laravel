<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));
        $allowedStatuses = ['open', 'closed', 'draft'];

        $courses = Course::query()
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")))
            ->when(in_array($status, $allowedStatuses, true), fn ($query) => $query->where('status', $status))
            ->withCount('enrollments')
            ->orderBy('name')->paginate(10)->withQueryString();

        if ($request->boolean('partial')) {
            return view('courses._results', compact('courses'));
        }

        return view('courses.index', compact('courses', 'search', 'status'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $data = $request->validated();
        unset($data['cover_image'], $data['icon_image'], $data['intro_video']);

        foreach (['cover_image', 'icon_image', 'intro_video'] as $field) {
            if ($request->hasFile($field)) {
                $folder = $field === 'intro_video' ? 'courses/videos' : 'courses/images';
                $data[$field] = $request->file($field)->store($folder, 'public');
            }
        }

        $course = Course::create($data);

        return to_route('courses.show', $course)->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        $course->loadCount('enrollments');
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $data = $request->validated();
        unset($data['cover_image'], $data['icon_image'], $data['intro_video'],
            $data['remove_cover_image'], $data['remove_icon_image'], $data['remove_intro_video']);

        foreach (['cover_image', 'icon_image', 'intro_video'] as $field) {
            $removeFlag = 'remove_' . $field;

            if ($request->boolean($removeFlag) && $course->{$field}) {
                Storage::disk('public')->delete($course->{$field});
                $data[$field] = null;
            }

            if ($request->hasFile($field)) {
                $folder = $field === 'intro_video' ? 'courses/videos' : 'courses/images';
                $newPath = $request->file($field)->store($folder, 'public');
                if ($course->{$field}) {
                    Storage::disk('public')->delete($course->{$field});
                }
                $data[$field] = $newPath;
            }
        }

        $course->update($data);

        return to_route('courses.show', $course)->with('success', 'Detail kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        foreach (['cover_image', 'icon_image', 'intro_video'] as $field) {
            if ($course->{$field}) {
                Storage::disk('public')->delete($course->{$field});
            }
        }

        $course->delete();
        return to_route('courses.index')->with('success', 'Kursus berhasil dihapus.');
    }
}
