<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
@include('navbaradmin')
<div class="sidebar">
    <div class="sidebar-header">
        <h2>Admin Panel</h2>
    </div>
    <ul class="sidebar-nav">
    <li><a href="{{ route('admin.jadwal.add') }}">Tambah Jadwal Kelas</a></li>
    </ul>
</div>
<div class="main-content">
    <div class="container">
        <h2>Daftar Anggota Membership</h2>
        <div class="user-info">
            <p><strong>Admin:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Nama Akun</th>
                    <th>Jenis Bela Diri</th>
                    <th>Biaya</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($memberships as $membership)
                    <tr>
                        <td>{{ $membership->nama }}</td>
                        <td>{{ $membership->nama_akun }}</td>
                        <td>{{ $membership->jenis_beladiri }}</td>
                        <td>{{ $membership->biaya }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.memberships.update', $membership->id) }}" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <input type="text" name="jenis_beladiri" value="{{ $membership->jenis_beladiri }}" required>
                                <input type="number" step="0.01" name="biaya" value="{{ $membership->biaya }}" required>
                                <button type="submit">Update</button>
                            </form>
                            <form method="POST" action="{{ route('admin.memberships.delete', $membership->id) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this item?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h2>Jadwal Kelas</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Kelas</th>
                    <th>Hari</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jadwalKelas as $jadwal)
                    <tr>
                        <td>{{ $jadwal->nama_kelas }}</td>
                        <td>{{ $jadwal->hari }}</td>
                        <td>{{ $jadwal->jam_mulai }}</td>
                        <td>{{ $jadwal->jam_selesai }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.jadwal.update', $jadwal->id) }}" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <input type="text" name="nama_kelas" value="{{ $jadwal->nama_kelas }}" required>
                                <input type="text" name="hari" value="{{ $jadwal->hari }}" required>
                                <input type="text" name="jam_mulai" value="{{ $jadwal->jam_mulai }}" required>
                                <input type="text" name="jam_selesai" value="{{ $jadwal->jam_selesai }}" required>
                                <button type="submit">Update</button>
                            </form>
                            <form method="POST" action="{{ route('admin.jadwal.delete', $jadwal->id) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this item?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
