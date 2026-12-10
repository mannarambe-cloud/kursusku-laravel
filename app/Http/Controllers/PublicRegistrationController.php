<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PublicRegistrationController extends Controller
{
    // Menampilkan form pendaftaran
    public function create()
    {
        $courses = Course::where('status', 'open')->get();

        return view('public-registration.create', compact('courses'));
    }

    // Menyimpan pendaftaran
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')
                ->store('participants', 'public');
        }

        try {
            DB::transaction(function () use (
                $validated,
                $photoPath
            ) {
                // Pastikan Course masih open
                $course = Course::where('id', $validated['course_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$course || $course->status !== 'open') {
                    throw ValidationException::withMessages([
                        'course_id' => 'Course sudah ditutup atau tidak tersedia.'
                    ]);
                }

                // Cari Participant berdasarkan email
                $participant = Participant::where(
                    'email',
                    $validated['email']
                )->first();

                // Jika belum ada, buat Participant baru
                if (!$participant) {
                    $participant = Participant::create([
                        'name' => $validated['name'],
                        'email' => $validated['email'],
                        'phone' => $validated['phone'] ?? null,
                        'photo' => $photoPath,
                    ]);
                } else {
                    // Gunakan Participant lama.
                    // Perbarui foto jika pengunjung mengunggah foto baru.
                    if ($photoPath) {
                        $oldPhoto = $participant->photo;

                        $participant->update([
                            'photo' => $photoPath,
                        ]);

                        if ($oldPhoto) {
                            Storage::disk('public')->delete($oldPhoto);
                        }
                    }
                }

                // Cek pendaftaran ganda
                $alreadyRegistered = Enrollment::where(
                    'participant_id',
                    $participant->id
                )->where(
                    'course_id',
                    $course->id
                )->exists();

                if ($alreadyRegistered) {
                    throw ValidationException::withMessages([
                        'course_id' => 'Anda sudah terdaftar pada Course ini.'
                    ]);
                }

                // Simpan Enrollment
                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'status' => 'pending',
                ]);
            });

            return redirect()
                ->route('public-registration.create')
                ->with('success', 'Pendaftaran berhasil dikirim!');

        } catch (\Throwable $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $e;
        }
    }
}