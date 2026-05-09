@extends('layouts.app')

@section('title', 'Monitoring Progres')

@section('content')
<h1 style="font-size:24px;margin-bottom:4px">Monitoring Progres</h1>
<p class="text-muted" style="margin-bottom:20px">Pantau progres kegiatan secara real-time</p>

<div class="card">
    <div style="overflow-x:auto">
        <table>
            <thead><tr><th>Kegiatan</th><th>PIC</th><th>Jadwal</th><th>Progres</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($kegiatans as $k)
                <tr>
                    <td><strong>{{ $k->nama }}</strong>@if($k->lokasi)<br><small>📍 {{ $k->lokasi }}</small>@endif</td>
                    <td>{{ $k->pic }}</td>
                    <td>{{ $k->tanggal_mulai }}@if($k->tanggal_selesai)<br>→ {{ $k->tanggal_selesai }}@endif</td>
                    <td style="width:150px"><div style="display:flex;align-items:center;gap:8px"><div class="progress-bar" style="flex:1"><div class="progress-fill" style="width:{{ $k->progres }}%"></div></div><span>{{ $k->progres }}%</span></div></td>
                    <td><span class="badge @if($k->status=='Perencanaan') badge-blue @elseif($k->status=='Persiapan') badge-amber @elseif($k->status=='Berlangsung') badge-green @else badge-gray @endif">{{ $k->status }}</span></td>
                    <td>@if(Auth::user()->role != 'pimpinan')<button class="btn btn-outline" onclick="updateProgres({{ $k->id }})" style="padding:4px 8px;font-size:11px">Update</button>@endif</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
function updateProgres(id){fetch(`/kegiatan/${id}`).then(r=>r.json()).then(d=>{let modal=document.createElement('div');modal.className='modal-overlay';modal.style.display='flex';modal.innerHTML=`<div class="modal" style="width:400px"><div class="modal-header"><strong>Update Progres</strong><button onclick="this.closest('.modal-overlay').remove()" style="background:none;border:none;color:white;font-size:20px">×</button></div><div class="modal-body"><input type="hidden" id="upId" value="${d.id}"><div style="margin-bottom:12px"><label>Kegiatan</label><input type="text" class="form-control" value="${d.nama}" readonly></div><div style="margin-bottom:12px"><label>Progres: <span id="upVal">${d.progres}</span>%</label><input type="range" id="upSlider" min="0" max="100" value="${d.progres}" oninput="document.getElementById('upVal').textContent=this.value" style="width:100%"></div><div style="margin-bottom:12px"><label>Status</label><select id="upStatus" class="form-control"><option value="Perencanaan" ${d.status=='Perencanaan'?'selected':''}>Perencanaan</option><option value="Persiapan" ${d.status=='Persiapan'?'selected':''}>Persiapan</option><option value="Berlangsung" ${d.status=='Berlangsung'?'selected':''}>Berlangsung</option><option value="Selesai" ${d.status=='Selesai'?'selected':''}>Selesai</option></select></div><div><label>Catatan</label><textarea id="upCatatan" class="form-control" rows="3"></textarea></div></div><div class="modal-footer"><button class="btn btn-outline" onclick="this.closest('.modal-overlay').remove()">Batal</button><button class="btn btn-primary" onclick="submitUpdate()">Simpan</button></div></div>`;document.body.appendChild(modal);});}
function submitUpdate(){let id=document.getElementById('upId').value;let data={progres:document.getElementById('upSlider').value,status:document.getElementById('upStatus').value,catatan:document.getElementById('upCatatan').value,_token:'{{ csrf_token() }}',_method:'PUT'};fetch(`/kegiatan/${id}/progres`,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':data._token},body:JSON.stringify(data)}).then(()=>location.reload());}
</script>
@endsection