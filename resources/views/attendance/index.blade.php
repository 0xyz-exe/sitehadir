<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiteHadir — Presensi Karyawan</title>
    @vite('resources/css/app.css')
</head>
<body>
    <header class="top">
        <div class="brand">Site<span>Hadir</span></div>
        <small>Presensi karyawan berbasis lokasi kerja</small>
    </header>

    <main class="wrap">
        <div class="intro">
            <div>
                <h1>Dashboard Presensi</h1>
                <p>Ringkasan kehadiran karyawan outsourcing.</p>
            </div>
            <div class="clock">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }} · {{ now()->format('H:i') }} WIB
            </div>
        </div>

        @if (session('success'))
            <div class="flash success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="flash error" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="flash error" role="alert">ID karyawan atau filter tidak valid.</div>
        @endif

        <section class="stats" aria-label="Ringkasan hari ini">
            <div class="card">
                <div class="stat-label">Total karyawan</div>
                <div class="stat-value">{{ $employees->count() }}</div>
            </div>
            <div class="card">
                <div class="stat-label">Sudah absen masuk</div>
                <div class="stat-value">{{ $todayCount }}</div>
            </div>
            <div class="card">
                <div class="stat-label">Sudah absen pulang</div>
                <div class="stat-value">{{ $checkedOutCount }}</div>
            </div>
        </section>

        <div class="layout">
            <section class="card">
                <h2>Catat presensi</h2>
                <form method="POST" action="{{ route('attendance.check-in') }}">
                    @csrf
                    <label class="field" for="employee_id">Pilih karyawan</label>
                    <select id="employee_id" name="employee_id" required>
                        <option value="">Pilih nama karyawan…</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}">
                                {{ $employee->full_name }} — {{ $employee->employee_code }} ({{ $employee->site->name }})
                            </option>
                        @endforeach
                    </select>
                    <div class="actions">
                        <button class="primary" type="submit">Absen masuk</button>
                        <button class="secondary" type="submit" formaction="{{ route('attendance.check-out') }}">Absen pulang</button>
                    </div>
                    <p class="help">Waktu, tanggal, dan lokasi berasal dari server. Absen pulang hanya dapat dilakukan setelah absen masuk.</p>
                </form>
            </section>

            <section class="card">
                <div class="section-head">
                    <h2>Riwayat presensi</h2>
                </div>
                <form class="filters" method="GET" action="{{ route('attendance.index') }}">
                    <div>
                        <label class="field" for="date">Tanggal</label>
                        <input id="date" type="date" name="date" value="{{ $date }}">
                    </div>
                    <div>
                        <label class="field" for="site">Lokasi kerja</label>
                        <select id="site" name="site">
                            <option value="">Semua lokasi</option>
                            @foreach ($sites as $site)
                                <option value="{{ $site->id }}" @selected((string) $siteId === (string) $site->id)>
                                    {{ $site->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn" type="submit">Terapkan</button>
                    <a class="btn reset" href="{{ route('attendance.index') }}">Reset</a>
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Karyawan</th>
                                <th>Lokasi</th>
                                <th>Tanggal</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($attendances as $attendance)
                                <tr>
                                    <td>
                                        <strong>{{ $attendance->employee->full_name }}</strong>
                                        <span class="sub">{{ $attendance->employee->employee_code }}</span>
                                    </td>
                                    <td>{{ $attendance->site->name }}</td>
                                    <td>{{ $attendance->attendance_date->format('d/m/Y') }}</td>
                                    <td>{{ $attendance->check_in_at->format('H:i') }}</td>
                                    <td>{{ $attendance->check_out_at?->format('H:i') ?? '—' }}</td>
                                    <td>
                                        <span class="pill">{{ $attendance->check_out_at ? 'Selesai' : 'Di lokasi' }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty">Belum ada catatan presensi untuk filter ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <p class="footer">SiteHadir · Demo assessment dengan data karyawan fiktif</p>
    </main>
</body>
</html>
