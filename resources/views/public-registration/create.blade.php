<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran KursusKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #faf5ff;
            font-family: Arial, sans-serif;
        }

        .card-registration {
            max-width: 650px;
            margin: 45px auto;
            border: none;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(91,33,182,.12);
        }

        .header {
            background: #7c3aed;
            color: white;
            padding: 25px;
            text-align: center;
            border-radius: 18px 18px 0 0;
        }

        .btn-register {
            background: #7c3aed;
            color: white;
            width: 100%;
        }

        .btn-register:hover {
            background: #5b21b6;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card card-registration">

        <div class="header">
            <h2>Daftar KursusKu</h2>
            <p>Silakan lengkapi data pendaftaran kamu</p>
        </div>

        <div class="card-body p-4">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('public-registration.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Course</label>

                    <select name="course_id" class="form-select" required>
                        <option value="">-- Pilih Course --</option>

                        @foreach($courses as $course)
                            <option value="{{ $course->id }}"
                                {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>

                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Participant</label>

                    <input type="file"
                           name="photo"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <button type="submit" class="btn btn-register py-2">
                    Daftar Sekarang
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>