@extends('layouts.app')

@section('title', 'Data Participant')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Data Participant</h2>
            <p class="text-secondary mb-0">
                Kelola data peserta KursusKu.
            </p>
        </div>

        <a href="{{ route('participants.create') }}"
           class="btn btn-dark">
            + Tambah Participant
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Jumlah Course</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($participants as $participant)

                            <tr>
                                <td>
                                    {{ $participants->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if($participant->photo)
                                        <img
                                            src="{{ asset('storage/' . $participant->photo) }}"
                                            alt="Foto {{ $participant->name }}"
                                            width="50"
                                            height="50"
                                            class="rounded-circle"
                                            style="object-fit:cover">
                                    @else
                                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                             style="width:50px;height:50px;font-weight:bold">
                                            {{ strtoupper(substr($participant->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>

                                <td class="fw-semibold">
                                    {{ $participant->name }}
                                </td>

                                <td>{{ $participant->email }}</td>

                                <td>{{ $participant->phone ?? '-' }}</td>

                                <td>
                                    {{ $participant->enrollments->count() }}
                                </td>

                                <td>
                                    <div class="d-flex gap-1 flex-wrap">

                                        <a href="{{ route('participants.show', $participant->id) }}"
                                           class="btn btn-sm btn-info text-white">
                                            Detail
                                        </a>

                                        <a href="{{ route('participants.edit', $participant->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        @if(auth()->user()->role === 'admin')
                                            <form
                                                action="{{ route('participants.destroy', $participant->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus Participant ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">
                                    Belum ada data Participant.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $participants->links() }}
            </div>

        </div>
    </div>

</div>

@endsection