<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Audit Logs - KursusKu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #f7f6fb;
            color: #302a40;
        }

        .container {
            max-width: 1400px;
            margin: auto;
        }

        .header {
            background: linear-gradient(120deg, #512b9c, #8962d1);
            color: white;
            padding: 28px;
            border-radius: 15px;
            margin-bottom: 24px;
            box-shadow: 0 5px 18px rgba(81,43,156,.15);
        }

        .header h2 {
            margin: 0 0 9px;
            font-size: 25px;
        }

        .header p {
            margin: 0;
            opacity: .9;
        }

        .back {
            display: inline-block;
            margin-bottom: 18px;
            color: #7041c5;
            font-weight: 600;
            text-decoration: none;
        }

        .back:hover {
            color: #512b9c;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border: 1px solid #eee8f8;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(40,20,70,.04);
        }

        .stat-card .icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: #f0e9fc;
            color: #7041c5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 13px;
        }

        .stat-card p {
            margin: 0 0 7px;
            color: #888197;
            font-size: 13px;
        }

        .stat-card h3 {
            margin: 0;
            color: #302a40;
            font-size: 25px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 14px;
            border: 1px solid #eee8f8;
            box-shadow: 0 3px 12px rgba(40,20,70,.04);
        }

        .card h3 {
            margin: 0 0 20px;
            font-size: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 15px 13px;
            border-bottom: 1px solid #eeeaf5;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f3edfc;
            color: #512b9c;
            font-weight: 700;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #faf8fe;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            background: #eee6fc;
            color: #7041c5;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        .role {
            display: inline-block;
            padding: 5px 9px;
            background: #f2f0f6;
            color: #625a70;
            border-radius: 5px;
            font-size: 11px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #888197;
        }

        .pagination {
            margin-top: 22px;
            overflow-x: auto;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .pagination a,
        .pagination span {
            padding: 7px 12px;
            border-radius: 6px;
        }

        .pagination a {
            color: #7041c5;
        }

        .pagination a:hover {
            background: #eee6fc;
        }

        @media(max-width: 600px) {
            body {
                padding: 13px;
            }

            .header {
                padding: 20px;
            }

            .card {
                padding: 15px;
            }
        }
    </style>

</head>

<body>

<div class="container">

    <a href="{{ route('dashboard') }}" class="back">
        &larr; Kembali ke Dashboard
    </a>

    {{-- HEADER --}}
    <div class="header">

        <h2>📊 Audit Logs</h2>

        <p>
            Pantau dan kelola seluruh riwayat aktivitas
            pengguna pada sistem KursusKu.
        </p>

    </div>

    {{-- STATISTIK --}}
    <div class="stats">

        <div class="stat-card">

            <div class="icon">📋</div>

            <p>Total Aktivitas</p>

            <h3>{{ $logs->total() }}</h3>

        </div>

        <div class="stat-card">

            <div class="icon">👤</div>

            <p>Aktivitas Ditampilkan</p>

            <h3>{{ $logs->count() }}</h3>

        </div>

        <div class="stat-card">

            <div class="icon">📅</div>

            <p>Halaman Saat Ini</p>

            <h3>{{ $logs->currentPage() }}</h3>

        </div>

        <div class="stat-card">

            <div class="icon">📑</div>

            <p>Total Halaman</p>

            <h3>{{ $logs->lastPage() }}</h3>

        </div>

    </div>

    {{-- FILTER AUDIT LOG --}}
    <form method="GET" action="{{ route('audit-logs.index') }}" class="card mb-4" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;align-items:end">
        <label>Pengguna
            <input type="search" name="user" value="{{ request('user') }}" placeholder="Cari nama pengguna" style="display:block;width:100%;padding:10px;border:1px solid #ddd;border-radius:8px">
        </label>
        <label>Aktivitas
            <select name="action" style="display:block;width:100%;padding:10px;border:1px solid #ddd;border-radius:8px">
                <option value="">Semua aktivitas</option>
                @foreach($actions as $action)<option value="{{ $action }}" @selected(request('action')===$action)>{{ $action }}</option>@endforeach
            </select>
        </label>
        <label>Modul
            <select name="module" style="display:block;width:100%;padding:10px;border:1px solid #ddd;border-radius:8px">
                <option value="">Semua modul</option>
                @foreach($modules as $module)<option value="{{ $module }}" @selected(request('module')===$module)>{{ $module }}</option>@endforeach
            </select>
        </label>
        <div style="display:flex;gap:8px"><button type="submit" style="padding:10px 18px;border:0;border-radius:8px;background:#7041c5;color:white;font-weight:700">Filter</button><a href="{{ route('audit-logs.index') }}" style="padding:10px 18px;border:1px solid #ddd;border-radius:8px;color:#512b9c;text-decoration:none">Reset</a></div>
    </form>

    {{-- TABEL AUDIT LOGS --}}
    <div class="card">

        <h3>Riwayat Aktivitas Pengguna</h3>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                        <th>Waktu</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($logs as $log)

                    <tr>

                        <td>
                            {{ $logs->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>
                                {{ $log->user_name ?? 'Tidak diketahui' }}
                            </strong>
                        </td>

                        <td>
                            <span class="role">
                                {{ strtoupper($log->role ?? '-') }}
                            </span>
                        </td>

                        <td>
                            <span class="badge">
                                {{ $log->action ?? '-' }}
                            </span>
                        </td>

                        <td>
                            {{ $log->module ?? '-' }}
                        </td>

                        <td>
                            {{ $log->description ?? '-' }}
                        </td>

                        <td>
                            {{ $log->ip_address ?? '-' }}
                        </td>

                        <td>
                            {{ $log->created_at?->format('d-m-Y H:i:s') ?? '-' }}
                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8" class="empty">
                            <div style="font-size:35px;">📭</div>

                            <strong>Belum Ada Aktivitas</strong>

                            <p>
                                Aktivitas pengguna akan muncul
                                di halaman ini.
                            </p>
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">

            {{ $logs->links() }}

        </div>

    </div>

</div>

</body>
</html>