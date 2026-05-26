<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal Kelas</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    

<div class="container">
    <h2>Tambah Jadwal Kelas</h2>
    <form method="POST" action="{{ route('admin.jadwal.store') }}">
        @csrf
        <label for="nama_kelas">Nama Kelas:</label>
        <input type="text" id="nama_kelas" name="nama_kelas" required>

        <label for="hari">Hari:</label>
        <input type="text" id="hari" name="hari" required>

        <label for="jam_mulai">Jam Mulai:</label>
        <input type="text" id="jam_mulai" name="jam_mulai" required>

        <label for="jam_selesai">Jam Selesai:</label>
        <input type="text" id="jam_selesai" name="jam_selesai" required>

        <button type="submit">Tambah</button>
    </form>
</div>
</body>
</html>
