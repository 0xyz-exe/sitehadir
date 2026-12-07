<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiteHadir — Presensi Karyawan</title>
    <style>
        :root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:#142b40;background:#f3f7f8;font-synthesis:none}*{box-sizing:border-box}body{margin:0}.top{background:#102a43;color:white;padding:22px max(20px,calc((100% - 1160px)/2));display:flex;justify-content:space-between;align-items:center;gap:15px}.brand{font-size:23px;font-weight:800;letter-spacing:-.6px}.brand span{color:#42d6c0}.top small{color:#cfdae3}.wrap{max-width:1160px;margin:32px auto;padding:0 20px}.intro{display:flex;justify-content:space-between;align-items:end;gap:16px;margin-bottom:24px}.intro h1{font-size:28px;margin:0 0 5px}.intro p{margin:0;color:#63778a}.clock{font-weight:700;color:#0d827b}.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:22px}.card{background:white;border:1px solid #e1e9ec;border-radius:14px;padding:20px;box-shadow:0 3px 12px #102a4308}.stat-label{color:#607486;font-size:14px}.stat-value{font-size:30px;font-weight:800;margin-top:9px}.layout{display:grid;grid-template-columns:minmax(280px, .85fr) minmax(0,1.5fr);gap:20px}.card h2{font-size:18px;margin:0 0 16px}.field{display:block;font-size:13px;font-weight:650;color:#4c6072;margin:14px 0 7px}select,input{font:inherit;width:100%;min-width:0;border:1px solid #cdd9df;border-radius:9px;padding:11px 12px;background:white;color:#142b40;min-height:44px}button,.btn{font:inherit;font-weight:700;border:0;border-radius:9px;min-height:44px;padding:11px 14px;cursor:pointer;text-decoration:none;text-align:center}.actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:16px}.primary{background:#087f78;color:#fff}.secondary{background:#e5eef1;color:#1c3a50}.help{font-size:12px;color:#748697;line-height:1.5;margin:13px 0 0}.flash{padding:12px 14px;border-radius:9px;margin:0 0 16px}.success{background:#def7ed;color:#116548}.error{background:#feebeb;color:#a52d2d}.filters{display:flex;align-items:end;gap:10px;flex-wrap:wrap;margin-bottom:16px}.filters>div{flex:1;min-width:140px}.filters .btn{background:#102a43;color:white}.filters .reset{background:#e8eff2;color:#294357}.table-wrap{overflow-x:auto}table{border-collapse:collapse;width:100%;min-width:620px;text-align:left}th{font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#718394;background:#f7fafb}th,td{padding:13px 12px;border-bottom:1px solid #edf1f2}td{font-size:13px}.sub{display:block;font-size:12px;color:#708496;margin-top:3px}.pill{display:inline-block;background:#e0f5ef;color:#08705c;font-weight:700;border-radius:999px;padding:5px 9px;font-size:11px}.empty{text-align:center;padding:28px;color:#748697}.site-tag{font-size:11px;color:#536a7e}.section-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:13px}.section-head h2{margin:0}.footer{text-align:center;color:#8393a0;font-size:12px;margin:22px 0 32px}
        @media(max-width:760px){.wrap{margin:23px auto;padding:0 14px}.top{padding:17px 16px}.top small{font-size:12px}.intro{align-items:flex-start;flex-direction:column}.intro h1{font-size:24px}.stats{gap:9px}.stats .card{padding:14px}.stat-label{font-size:12px}.stat-value{font-size:25px}.layout{grid-template-columns:minmax(0,1fr)}.card{padding:17px}}
        @media(max-width:380px){.top{align-items:flex-start;flex-direction:column}.stats{grid-template-columns:1fr}.stats .card{display:flex;justify-content:space-between;align-items:center}.stat-value{margin:0}.actions{grid-template-columns:1fr}.filters>div{min-width:100%}}
    </style>
</head>
<body>
<header class="top"><div class="brand">Site<span>Hadir</span></div><small>Presensi karyawan berbasis lokasi kerja</small></header>
<main class="wrap">
    <div class="intro"><div><h1>Dashboard Presensi</h1><p>Ringkasan kehadiran karyawan outsourcing.</p></div><div class="clock">{{ now()->locale('id')->translatedFormat('l, d F Y') }} · {{ now()->format('H:i') }} WIB</div></div>
    @if(session('success'))<div class="flash success" role="status">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="flash error" role="alert">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="flash error" role="alert">ID karyawan tidak valid. Pilih nama dari daftar.</div>@endif
    <section class="stats" aria-label="Ringkasan hari ini">
        <div class="card"><div class="stat-label">Total karyawan</div><div class="stat-value">{{ $employees->count() }}</div></div>
        <div class="card"><div class="stat-label">Sudah absen masuk</div><div class="stat-value">{{ $todayCount }}</div></div>
        <div class="card"><div class="stat-label">Sudah absen pulang</div><div class="stat-value">{{ $checkedOutCount }}</div></div>
    </section>
    <div class="layout">
        <section class="card"><h2>Catat presensi</h2>
            <form method="POST" action="{{ route('attendance.check-in') }}">@csrf
                <label class="field" for="employee_id">Pilih karyawan</label>
                <select id="employee_id" name="employee_id" required><option value="">Pilih nama karyawan…</option>@foreach($employees as $employee)<option value="{{ $employee->id }}">{{ $employee->full_name }} — {{ $employee->employee_code }} ({{ $employee->site->name }})</option>@endforeach</select>
                <div class="actions"><button class="primary" type="submit">Absen masuk</button><button class="secondary" type="submit" formaction="{{ route('attendance.check-out') }}">Absen pulang</button></div>
                <p class="help">Waktu, tanggal, dan site ditentukan server. Check-out hanya tersedia setelah check-in hari ini.</p>
            </form>
        </section>
        <section class="card">
            <div class="section-head"><h2>Riwayat presensi</h2></div>
            <form class="filters" method="GET" action="{{ route('attendance.index') }}">
                <div><label class="field" for="date">Tanggal</label><input id="date" type="date" name="date" value="{{ $date }}"></div>
                <div><label class="field" for="site">Lokasi kerja</label><select id="site" name="site"><option value="">Semua lokasi</option>@foreach($sites as $site)<option value="{{ $site->id }}" @selected((string)$siteId === (string)$site->id)>{{ $site->name }}</option>@endforeach</select></div>
                <button class="btn" type="submit">Terapkan</button><a class="btn reset" href="{{ route('attendance.index') }}">Reset</a>
            </form>
            <div class="table-wrap"><table><thead><tr><th>Karyawan</th><th>Site</th><th>Tanggal</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr></thead><tbody>
                @forelse($attendances as $attendance)
                    <tr><td><strong>{{ $attendance->employee->full_name }}</strong><span class="sub">{{ $attendance->employee->employee_code }}</span></td><td>{{ $attendance->site->name }}</td><td>{{ $attendance->attendance_date->format('d/m/Y') }}</td><td>{{ $attendance->check_in_at->format('H:i') }}</td><td>{{ $attendance->check_out_at?->format('H:i') ?? '—' }}</td><td><span class="pill">{{ $attendance->check_out_at ? 'Selesai' : 'Di lokasi' }}</span></td></tr>
                @empty
                    <tr><td colspan="6" class="empty">Belum ada catatan presensi untuk filter ini.</td></tr>
                @endforelse
            </tbody></table></div>
        </section>
    </div>
    <p class="footer">SiteHadir · Demo assessment dengan data karyawan fiktif</p>
</main>
</body>
</html>
