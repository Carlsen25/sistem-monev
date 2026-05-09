@extends('layouts.app')

@section('title', 'Evaluasi Kegiatan')

@section('content')
<h1 style="font-size:24px;margin-bottom:4px">Evaluasi Kegiatan</h1>
<p class="text-muted" style="margin-bottom:20px">Isi dan lihat hasil evaluasi kegiatan yang telah selesai</p>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px">
    <div class="card">
        <div class="card-header">Kegiatan Siap Dievaluasi</div>
        <div style="padding:16px">
            @forelse($kegiatanSelesai as $k)
            <div onclick="loadEvaluasi({{ $k->id }})" style="padding:12px;border:1px solid #30363d;border-radius:8px;margin-bottom:8px;cursor:pointer">
                <div style="display:flex;justify-content:space-between">
                    <strong>{{ $k->nama }}</strong>
                    <span class="badge {{ $k->has_evaluasi ? 'badge-green' : 'badge-amber' }}">{{ $k->has_evaluasi ? 'Sudah' : 'Belum' }}</span>
                </div>
                <div class="text-muted" style="font-size:11px">PIC: {{ $k->pic }}</div>
            </div>
            @empty
            <div style="text-align:center;padding:40px">Belum ada kegiatan selesai</div>
            @endforelse
        </div>
    </div>
    <div class="card" id="evalPanel">
        <div class="card-header">Form Evaluasi</div>
        <div style="padding:20px;text-align:center;color:#8b949e">Pilih kegiatan di sebelah kiri</div>
    </div>
</div>

<div class="card">
    <div class="card-header">Riwayat Evaluasi</div>
    <div style="overflow-x:auto">
        <table>
            <thead><tr><th>Kegiatan</th><th>Tanggal</th><th>Penilai</th><th>Nilai</th><th>Catatan</th></tr></thead>
            <tbody>
                @forelse($riwayatEvaluasi as $e)
                <tr>
                    <td>{{ $e->kegiatan_nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($e->created_at)->format('d/m/Y') }}</td>
                    <td>{{ $e->penilai }}</td>
                    <td>{{ array_sum($e->nilai_array)/5 }}/5</td>
                    <td>{{ $e->catatan ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:40px">Belum ada riwayat</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
let currentId=null,rating=[0,0,0,0,0],kriteria=['Kesesuaian Tujuan','Kualitas Pelaksanaan','Ketepatan Waktu','Efektivitas Anggaran','Kepuasan Peserta'];
function loadEvaluasi(id){currentId=id;fetch(`/evaluasi/${id}`).then(r=>r.json()).then(e=>{if(e&&e.nilai)rating=e.nilai;else rating=[0,0,0,0,0];renderForm(e);});}
function renderForm(ex){let canEdit=(!ex)&&({{ Auth::user()->role != 'pimpinan' ? 'true' : 'false' }});let html=`<div style="padding:20px">`;kriteria.forEach((kr,i)=>{html+=`<div style="margin-bottom:20px"><div style="display:flex;justify-content:space-between;margin-bottom:8px"><span>${kr}</span><span style="color:#2f81f7">${rating[i]||0}/5</span></div><div style="display:flex;gap:8px">${[1,2,3,4,5].map(n=>`<div onclick="${canEdit?`setRating(${i},${n})`:''}" style="width:36px;height:36px;border-radius:8px;background:#21262d;border:1px solid #30363d;display:flex;align-items:center;justify-content:center;cursor:${canEdit?'pointer':'default'};${rating[i]>=n?'background:rgba(210,153,34,0.12);border-color:#d29922':''}">${n}</div>`).join('')}</div></div>`;});html+=`<div style="margin-bottom:16px"><label style="display:block;margin-bottom:4px">Catatan</label><textarea id="evalCatatan" class="form-control" rows="3" ${!canEdit?'readonly':''}>${ex?ex.catatan||'':''}</textarea></div>`;if(canEdit)html+=`<button class="btn btn-primary" style="width:100%" onclick="saveEvaluasi()">Simpan Evaluasi</button>`;if(ex)html+=`<div style="margin-top:12px;padding:10px;background:rgba(63,185,80,0.12);border-radius:8px;color:#3fb950">✓ Evaluasi oleh ${ex.penilai}</div>`;html+=`</div>`;document.getElementById('evalPanel').innerHTML=`<div class="card-header">Form Evaluasi</div>${html}`;}
function setRating(i,v){rating[i]=v;loadEvaluasi(currentId);}
function saveEvaluasi(){fetch('/evaluasi',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:JSON.stringify({kegiatan_id:currentId,nilai:rating,catatan:document.getElementById('evalCatatan').value})}).then(()=>location.reload());}
</script>
@endsection