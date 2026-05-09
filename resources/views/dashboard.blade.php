@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 style="font-size: 24px; margin-bottom: 4px;">Dashboard</h1>
<p class="text-muted" style="margin-bottom: 24px;">Ringkasan aktivitas sistem monitoring dan evaluasi kegiatan</p>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Kegiatan</div>
        <div class="stat-value" style="color: #2f81f7;">{{ $totalKegiatan }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Sedang Berjalan</div>
        <div class="stat-value" style="color: #3fb950;">{{ $aktif }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Menunggu Evaluasi</div>
        <div class="stat-value" style="color: #d29922;">{{ $evalPending }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Sudah Selesai</div>
        <div class="stat-value" style="color: #8b949e;">{{ $selesai }}</div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
    <div class="card">
        <div class="card-header">Kegiatan Terkini</div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr><th>Nama</th><th>Status</th><th>Progres</th></tr>
                </thead>
                <tbody>
                    @forelse($recentKegiatan as $k)
                    <tr>
                        <td>{{ $k->nama }}</td>
                        <td>
                            <span class="badge 
                                @if($k->status == 'Perencanaan') badge-blue
                                @elseif($k->status == 'Persiapan') badge-amber
                                @elseif($k->status == 'Berlangsung') badge-green
                                @else badge-gray @endif">
                                {{ $k->status }}
                            </span>
                        </td>
                        <td style="width: 120px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="progress-bar" style="flex:1"><div class="progress-fill" style="width: {{ $k->progres }}%"></div></div>
                                <span>{{ $k->progres }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;padding:40px;">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Distribusi Status</div>
        <div style="padding: 20px; height: 280px;">
            <div style="display: flex; align-items: flex-end; gap: 16px; height: 100%; justify-content: center;">
                @php $maxCount = max($statusData) ?: 1; $colors = ['#2f81f7', '#d29922', '#3fb950', '#8b949e']; @endphp
                @foreach($statusData as $i => $val)
                <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:8px; height:100%; justify-content:flex-end;">
                    <div style="font-weight:600; color:{{ $colors[$i] }}">{{ $val }}</div>
                    <div style="width:100%; background:{{ $colors[$i] }}; border-radius:6px 6px 0 0; height:{{ max(20, ($val/$maxCount)*180) }}px"></div>
                    <div style="font-size:11px; color:#8b949e;">{{ $statusLabels[$i] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection