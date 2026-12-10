<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    // ==========================================
    // 1. FORM PENDAFTARAN PUBLIK
    // ==========================================

    public function create()
    {
        $courses = DB::table('courses')
            ->whereRaw("LOWER(TRIM(status)) = ?", ['open'])
            ->orderBy('name', 'asc')
            ->get();


        return view('enrollments.create', compact('courses'));
    }


    // ==========================================
    // 2. MENYIMPAN PENDAFTARAN PUBLIK
    // ==========================================

    public function store(Request $request)
    {
        $data = $request->validate([

            'course_id' => [
                'required',
                Rule::exists('courses', 'id')
                    ->where(function ($query) {
                        $query->whereRaw(
                            "LOWER(TRIM(status)) = ?",
                            ['open']
                        );
                    }),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

        ], [

            'course_id.required' =>
                'Course wajib dipilih.',

            'course_id.exists' =>
                'Course tidak tersedia atau tidak aktif.',

            'name.required' =>
                'Nama lengkap wajib diisi.',

            'email.required' =>
                'Email wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',

            'photo.image' =>
                'File harus berupa gambar.',

            'photo.mimes' =>
                'Foto harus JPG, JPEG, PNG, atau WEBP.',

            'photo.max' =>
                'Ukuran foto maksimal 2 MB.',

        ]);

        // Mencari participant berdasarkan email
        $participant = Participant::where(
            'email',
            $data['email']
        )->first();

        // Membuat participant baru jika belum ada
        if (!$participant) {
            $participant = new Participant();
        }

        // Memeriksa pendaftaran ganda
        if ($participant->exists) {

            $alreadyRegistered = Enrollment::where(
                'participant_id',
                $participant->id
            )
            ->where('course_id', $data['course_id'])
            ->exists();

            if ($alreadyRegistered) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'email' =>
                            'Kamu sudah terdaftar pada course tersebut.',
                    ]);
            }
        }

        // Mengisi data participant
        $participant->name = $data['name'];
        $participant->email = $data['email'];
        $participant->phone = $data['phone'] ?? null;

        // Menyimpan foto participant
        if ($request->hasFile('photo')) {

            if ($participant->photo) {
                Storage::disk('public')->delete(
                    $participant->photo
                );
            }

            $participant->photo = $request->file('photo')
                ->store('participants', 'public');
        }

        // Menyimpan participant dan enrollment
        DB::transaction(function () use (
            $participant,
            $data
        ) {

            $participant->save();

            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id' => $data['course_id'],
                'status' => 'registered',
            ]);

        });

        return redirect()
            ->route('enrollments.create')
            ->with('success', 'Pendaftaran course berhasil!');
    }


    // ==========================================
    // 3. FORM TAMBAH ENROLLMENT ADMIN
    // ==========================================

    public function createAdmin()
    {
        $participants = Participant::orderBy('name')
            ->get();

        $courses = DB::table('courses')
            ->whereRaw("LOWER(TRIM(status)) = ?", ['open'])
            ->orderBy('name', 'asc')
            ->get();

        return view(
            'enrollments.admin-create',
            compact('participants', 'courses')
        );
    }


    // ==========================================
    // 4. MENYIMPAN ENROLLMENT ADMIN
    // ==========================================

    public function storeAdmin(Request $request)
    {
        $data = $request->validate([

            'participant_id' => [
                'required',
                'exists:participants,id',
            ],

            'course_id' => [
                'required',

                Rule::exists('courses', 'id')
                    ->where(function ($query) {
                        $query->whereRaw(
                            "LOWER(TRIM(status)) = ?",
                            ['open']
                        );
                    }),

                Rule::unique('enrollments', 'course_id')
                    ->where(function ($query) use ($request) {
                        return $query->where(
                            'participant_id',
                            $request->participant_id
                        );
                    }),
            ],

        ], [

            'participant_id.required' =>
                'Participant wajib dipilih.',

            'participant_id.exists' =>
                'Participant tidak ditemukan.',

            'course_id.required' =>
                'Course wajib dipilih.',

            'course_id.exists' =>
                'Course tidak tersedia atau tidak aktif.',

            'course_id.unique' =>
                'Participant sudah terdaftar pada course tersebut.',

        ]);

        $data['status'] = 'registered';

        Enrollment::create($data);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment berhasil ditambahkan.');
    }


    // ==========================================
    // 5. DAFTAR ENROLLMENT
    // ==========================================

    public function index()
    {
        $enrollments = Enrollment::with([
            'participant',
            'course',
        ])
        ->latest()
        ->get();

        return view(
            'enrollments.index',
            compact('enrollments')
        );
    }


    // ==========================================
    // 6. UPDATE STATUS ENROLLMENT
    // ==========================================

    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:registered,paid,cancelled,completed'],
        ]);

        $enrollment->update($data);

        return redirect()->route('enrollments.index')
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    // ==========================================
    // 7. MENGHAPUS ENROLLMENT
    // ==========================================

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment berhasil dihapus.');
    }
}