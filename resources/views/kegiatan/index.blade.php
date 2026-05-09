@extends('layouts.app')

@section('title', 'Daftar Kegiatan')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 style="font-size: 24px;">Daftar Kegiatan</h1>
        <p class="text-muted">Kelola semua kegiatan organisasi</p>
    </div>
    @if(Auth::user()->role != 'pimpinan')
    <button class="btn btn-primary" id="btnTambahKegiatan">+ Tambah Kegiatan</button>
    @endif
</div>

<div class="card">
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr><th>Nama</th><th>Tanggal</th><th>PIC</th><th>Progres</th><th>Status</th>@if(Auth::user()->role != 'pimpinan')<th>Aksi</th>@endif</thead>
            <tbody id="kegiatanTableBody">
                @foreach($kegiatans as $k)
                <tr id="row-{{ $k->id }}">
                    <td><strong>{{ $k->nama }}</strong>@if($k->lokasi)<br><small class="text-muted">📍 {{ $k->lokasi }}</small>@endif</td>
                    <td>{{ $k->tanggal_mulai }}@if($k->tanggal_selesai)<br>→ {{ $k->tanggal_selesai }}@endif</td>
                    <td>{{ $k->pic }}</td>
                    <td style="width:140px"><div style="display:flex;align-items:center;gap:8px"><div class="progress-bar" style="flex:1"><div class="progress-fill" style="width:{{ $k->progres }}%"></div></div><span>{{ $k->progres }}%</span></div></td>
                    <td><span class="badge @if($k->status=='Perencanaan') badge-blue @elseif($k->status=='Persiapan') badge-amber @elseif($k->status=='Berlangsung') badge-green @else badge-gray @endif">{{ $k->status }}</span></td>
                    @if(Auth::user()->role != 'pimpinan')
                    <td>
                        <button class="btn btn-outline btn-edit" data-id="{{ $k->id }}" style="padding:4px 8px;font-size:11px;">Edit</button>
                        <button class="btn btn-outline btn-update" data-id="{{ $k->id }}" style="padding:4px 8px;font-size:11px;">Update</button>
                        <button class="btn btn-outline btn-delete" data-id="{{ $k->id }}" style="padding:4px 8px;font-size:11px;color:#f85149;">Hapus</button>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Kegiatan -->
<div id="kegiatanModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <strong id="modalTitle">Tambah Kegiatan</strong>
            <button class="close-modal" style="background:none;border:none;color:white;font-size:20px;cursor:pointer;">×</button>
        </div>
        <form id="kegiatanForm">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">
            <input type="hidden" name="id" id="kegiatanId">
            <div class="modal-body">
                <div style="margin-bottom:12px;"><label style="display:block;font-size:12px;color:#8b949e;">Nama Kegiatan *</label><input type="text" name="nama" id="nama" class="form-control" required></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;"><div><label style="display:block;font-size:12px;color:#8b949e;">Tanggal Mulai *</label><input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" required></div><div><label style="display:block;font-size:12px;color:#8b949e;">Tanggal Selesai</label><input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"></div></div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;"><div><label style="display:block;font-size:12px;color:#8b949e;">PIC *</label><input type="text" name="pic" id="pic" class="form-control" required></div><div><label style="display:block;font-size:12px;color:#8b949e;">Status</label><select name="status" id="status" class="form-control"><option value="Perencanaan">Perencanaan</option><option value="Persiapan">Persiapan</option><option value="Berlangsung">Berlangsung</option><option value="Selesai">Selesai</option></select></div></div>
                <div style="margin-bottom:12px;"><label style="display:block;font-size:12px;color:#8b949e;">Lokasi</label><input type="text" name="lokasi" id="lokasi" class="form-control"></div>
                <div style="margin-bottom:12px;"><label style="display:block;font-size:12px;color:#8b949e;">Deskripsi</label><textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"></textarea></div>
                <div style="margin-bottom:12px;"><label style="display:block;font-size:12px;color:#8b949e;">Progres (%)</label><input type="number" name="progres" id="progres" class="form-control" min="0" max="100" value="0"></div>
                <div><label style="display:block;font-size:12px;color:#8b949e;">Job Deskripsi (satu per baris)</label><textarea name="jobdesc" id="jobdesc" class="form-control" rows="3" placeholder="Koordinasi tim&#10;Persiapan logistik"></textarea></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline close-modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Progres -->
<div id="progresModal" class="modal-overlay">
    <div class="modal" style="width:400px">
        <div class="modal-header">
            <strong>Update Progres</strong>
            <button class="close-modal" style="background:none;border:none;color:white;font-size:20px;cursor:pointer;">×</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="updateId">
            <div style="margin-bottom:12px;"><label style="display:block;font-size:12px;color:#8b949e;">Kegiatan</label><input type="text" id="updateNama" class="form-control" readonly></div>
            <div style="margin-bottom:12px;"><label>Progres: <span id="updateProgresVal">0</span>%</label><input type="range" id="updateProgres" min="0" max="100" value="0" style="width:100%"></div>
            <div style="margin-bottom:12px;"><label>Status</label><select id="updateStatus" class="form-control"><option value="Perencanaan">Perencanaan</option><option value="Persiapan">Persiapan</option><option value="Berlangsung">Berlangsung</option><option value="Selesai">Selesai</option></select></div>
            <div><label>Catatan</label><textarea id="updateCatatan" class="form-control" rows="3"></textarea></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline close-modal">Batal</button>
            <button class="btn btn-primary" id="btnSaveProgres">Simpan</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Fungsi untuk modal
    function openModal(modalId) {
        document.getElementById(modalId).classList.add('open');
    }
    
    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('open');
    }
    
    // Event Listeners
    document.addEventListener('DOMContentLoaded', function() {
        // Tombol Tambah Kegiatan
        var btnTambah = document.getElementById('btnTambahKegiatan');
        if (btnTambah) {
            btnTambah.addEventListener('click', function() {
                document.getElementById('kegiatanForm').reset();
                document.getElementById('methodField').value = 'POST';
                document.getElementById('kegiatanId').value = '';
                document.getElementById('modalTitle').innerHTML = 'Tambah Kegiatan';
                openModal('kegiatanModal');
            });
        }
        
        // Tombol Edit
        document.querySelectorAll('.btn-edit').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var id = this.getAttribute('data-id');
                fetch('/kegiatan/' + id)
                    .then(function(response) { return response.json(); })
                    .then(function(data) {
                        document.getElementById('kegiatanId').value = data.id;
                        document.getElementById('nama').value = data.nama;
                        document.getElementById('tanggal_mulai').value = data.tanggal_mulai;
                        document.getElementById('tanggal_selesai').value = data.tanggal_selesai || '';
                        document.getElementById('pic').value = data.pic;
                        document.getElementById('status').value = data.status;
                        document.getElementById('lokasi').value = data.lokasi || '';
                        document.getElementById('deskripsi').value = data.deskripsi || '';
                        document.getElementById('progres').value = data.progres;
                        var jobdescText = '';
                        if (data.jobdesc && Array.isArray(data.jobdesc)) {
                            jobdescText = data.jobdesc.map(function(j) { return j.label; }).join('\n');
                        }
                        document.getElementById('jobdesc').value = jobdescText;
                        document.getElementById('methodField').value = 'PUT';
                        document.getElementById('modalTitle').innerHTML = 'Edit Kegiatan';
                        openModal('kegiatanModal');
                    })
                    .catch(function(error) { console.error('Error:', error); });
            });
        });
        
        // Tombol Delete
        document.querySelectorAll('.btn-delete').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var id = this.getAttribute('data-id');
                if (confirm('Hapus kegiatan ini?')) {
                    fetch('/kegiatan/' + id, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(function(response) { 
                        if (response.redirected) {
                            window.location.href = response.url;
                        } else {
                            location.reload();
                        }
                    })
                    .catch(function(error) { console.error('Error:', error); });
                }
            });
        });
        
        // Tombol Update Progres
        document.querySelectorAll('.btn-update').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var id = this.getAttribute('data-id');
                fetch('/kegiatan/' + id)
                    .then(function(response) { return response.json(); })
                    .then(function(data) {
                        document.getElementById('updateId').value = data.id;
                        document.getElementById('updateNama').value = data.nama;
                        document.getElementById('updateProgres').value = data.progres;
                        document.getElementById('updateProgresVal').innerHTML = data.progres;
                        document.getElementById('updateStatus').value = data.status;
                        openModal('progresModal');
                    })
                    .catch(function(error) { console.error('Error:', error); });
            });
        });
        
        // Submit form kegiatan
        document.getElementById('kegiatanForm').addEventListener('submit', function(e) {
            e.preventDefault();
            var id = document.getElementById('kegiatanId').value;
            var url = id ? '/kegiatan/' + id : '/kegiatan';
            var formData = new FormData(this);
            
            if (id) {
                formData.append('_method', 'PUT');
            }
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(function(response) {
                if (response.redirected) {
                    window.location.href = response.url;
                } else {
                    location.reload();
                }
            })
            .catch(function(error) { console.error('Error:', error); });
        });
        
        // Submit update progres
        document.getElementById('btnSaveProgres').addEventListener('click', function() {
            var id = document.getElementById('updateId').value;
            var data = {
                progres: document.getElementById('updateProgres').value,
                status: document.getElementById('updateStatus').value,
                catatan: document.getElementById('updateCatatan').value,
                _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                _method: 'PUT'
            };
            
            fetch('/kegiatan/' + id + '/progres', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': data._token
                },
                body: JSON.stringify(data)
            })
            .then(function(response) {
                if (response.redirected) {
                    window.location.href = response.url;
                } else {
                    location.reload();
                }
            })
            .catch(function(error) { console.error('Error:', error); });
        });
        
        // Tombol close modal
        document.querySelectorAll('.close-modal').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var modal = this.closest('.modal-overlay');
                if (modal) {
                    modal.classList.remove('open');
                }
            });
        });
        
        // Update progres slider
        var slider = document.getElementById('updateProgres');
        if (slider) {
            slider.addEventListener('input', function() {
                document.getElementById('updateProgresVal').innerHTML = this.value;
            });
        }
    });
    
    // Fungsi global untuk monitoring
    function updateProgres(id) {
        fetch('/kegiatan/' + id)
            .then(function(response) { return response.json(); })
            .then(function(data) {
                document.getElementById('updateId').value = data.id;
                document.getElementById('updateNama').value = data.nama;
                document.getElementById('updateProgres').value = data.progres;
                document.getElementById('updateProgresVal').innerHTML = data.progres;
                document.getElementById('updateStatus').value = data.status;
                openModal('progresModal');
            });
    }
</script>
@endpush
@endsection