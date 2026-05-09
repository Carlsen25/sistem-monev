@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <div><h1 style="font-size:24px">Manajemen Pengguna</h1><p class="text-muted">Kelola akun dan hak akses pengguna</p></div>
    <button class="btn btn-primary" onclick="showUserModal()">+ Tambah Pengguna</button>
</div>

<div class="card">
    <div style="overflow-x:auto">
        <table>
            <thead><tr><th>Nama</th><th>Username</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td style="font-family:monospace">{{ $u->username }}</td>
                    <td><span class="badge @if($u->role=='admin') badge-purple @elseif($u->role=='pimpinan') badge-blue @else badge-green @endif">@if($u->role=='admin') Admin @elseif($u->role=='pimpinan') Pimpinan @else Panitia @endif</span></td>
                    <td><span class="badge {{ $u->is_active ? 'badge-green' : 'badge-red' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>@if($u->id != Auth::id())<form method="POST" action="{{ route('users.toggle', $u->id) }}" style="display:inline">@csrf<button type="submit" class="btn btn-outline" style="padding:4px 8px;font-size:11px">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>@else<span class="text-muted">Akun ini</span>@endif</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="userModal" class="modal-overlay">
    <div class="modal" style="width:400px">
        <div class="modal-header"><strong>Tambah Pengguna</strong><button onclick="closeModal('userModal')" style="background:none;border:none;color:white;font-size:20px">×</button></div>
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="modal-body">
                <div style="margin-bottom:12px"><label style="display:block;font-size:12px;color:#8b949e">Nama Lengkap</label><input type="text" name="name" class="form-control" required></div>
                <div style="margin-bottom:12px"><label style="display:block;font-size:12px;color:#8b949e">Username</label><input type="text" name="username" class="form-control" required></div>
                <div style="margin-bottom:12px"><label style="display:block;font-size:12px;color:#8b949e">Password</label><input type="password" name="password" class="form-control" required></div>
                <div><label style="display:block;font-size:12px;color:#8b949e">Peran</label><select name="role" class="form-control"><option value="panitia">Panitia</option><option value="pimpinan">Pimpinan</option><option value="admin">Admin</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('userModal')">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>

<script>
function showUserModal(){document.getElementById('userModal').classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}
</script>
@endsection