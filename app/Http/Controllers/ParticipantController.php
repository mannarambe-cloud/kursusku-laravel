<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    // ==========================================
    // 1. MENAMPILKAN DATA PARTICIPANT
    // ==========================================

    public function index()
    {
        $participants = Participant::with('enrollments.course')
            ->orderBy('name')
            ->paginate(10);

        return view('participants.index', compact('participants'));
    }


    // ==========================================
    // 2. FORM TAMBAH PARTICIPANT
    // ==========================================

    public function create()
    {
        return view('participants.create');
    }


    // ==========================================
    // 3. MENYIMPAN PARTICIPANT BARU
    // ==========================================

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:participants,email',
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
        ]);

        // Upload foto jika tersedia
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('participants', 'public');
        }

        Participant::create($data);

        return redirect()
            ->route('participants.index')
            ->with('success', 'Participant berhasil ditambahkan.');
    }


    // ==========================================
    // 4. DETAIL PARTICIPANT
    // ==========================================

    public function show(Participant $participant)
    {
        $participant->load('enrollments.course');

        return view('participants.show', compact('participant'));
    }


    // ==========================================
    // 5. FORM EDIT PARTICIPANT
    // ==========================================

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }


    // ==========================================
    // 6. UPDATE DATA PARTICIPANT
    // ==========================================

    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('participants', 'email')
                    ->ignore($participant->id),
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
        ]);

        // Mengganti foto lama dengan foto baru
        if ($request->hasFile('photo')) {

            // Hapus foto lama
            if ($participant->photo) {
                Storage::disk('public')->delete($participant->photo);
            }

            // Simpan foto baru
            $data['photo'] = $request->file('photo')
                ->store('participants', 'public');
        }

        $participant->update($data);

        return redirect()
            ->route('participants.index')
            ->with('success', 'Data Participant berhasil diperbarui.');
    }


    // ==========================================
    // 7. HAPUS PARTICIPANT
    // ==========================================

    public function destroy(Participant $participant)
    {
        // Hapus foto Participant
        if ($participant->photo) {
            Storage::disk('public')->delete($participant->photo);
        }

        // Hapus Participant
        $participant->delete();

        return redirect()
            ->route('participants.index')
            ->with('success', 'Participant berhasil dihapus.');
    }
}