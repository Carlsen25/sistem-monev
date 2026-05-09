@extends('layouts.app')

@section('title', 'Laporan & Statistik')

@section('content')
<h1 style="font-size:24px;margin-bottom:4px">Laporan & Statistik</h1>
<p class="text-muted" style="margin-bottom:20px">Ringkasan performa kegiatan organisasi</p>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card"><div class="stat-label">Rata-rata Progres</div><div class="stat-value" style="color:#2f81f7">{{ $avgProgres }}%</div></div>
    <div class="stat-card"><div class="stat-label">Nilai Evaluasi</div><div class="stat-value" style="color:#d29922">{{ $avgEvaluasi ?? '-' }}</div></div>
    <div class="stat-card"><div class="stat-label">Total Pengguna</div><div class="stat-value" style="color:#8957e5">{{ $totalUsers }}</div></div>
</div>

<div class="card">
    <div class="card-header">Rekap Kegiatan Lengkap</div>
    <div style="overflow-x:auto">
        <table>
            <thead><tr><th>Kegiatan</th><th>Tanggal</th><th>PIC</th><th>Progres</th><th>Status</th><th>Evaluasi</th></tr></thead>
            <tbody>
                @foreach($kegiatans as $k)
                <tr>
                    <td><strong>{{ $k->nama }}</strong>@if($k->lokasi)<br><small class="text-muted">📍 {{ $k->lokasi }}</small>@endif</td>
                    <td>{{ $k->tanggal_mulai }}@if($k->tanggal_selesai)<br>→ {{ $k->tanggal_selesai }}@endif</td>
                    <td>{{ $k->pic }}</td>
                    <td><div style="display:flex;align-items:center;gap:8px;width:120px"><div class="progress-bar" style="flex:1"><div class="progress-fill" style="width:{{ $k->progres }}%"></div></div><span>{{ $k->progres }}%</span></div></td>
                    <td><span class="badge @if($k->status=='Perencanaan') badge-blue @elseif($k->status=='Persiapan') badge-amber @elseif($k->status=='Berlangsung') badge-green @else badge-gray @endif">{{ $k->status }}</span></td>
                    <td>@if($k->nilai_rata) {{ number_format($k->nilai_rata,1) }}/5 @else - @endif</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection