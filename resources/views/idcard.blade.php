<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card Pembayaran</title>
    <link rel="stylesheet" href="{{ asset('css/idcard.css') }}">
</head>
<body>
@include('navbar')

<div class="idcard-container">
    <div class="idcard">
        <h2>ID Card Pembayaran Membership</h2>
        <p><strong>Nama:</strong> {{ $pembayaran->nama }}</p>
        <p><strong>Nama Akun:</strong> {{ $pembayaran->nama_akun }}</p>
        <p><strong>Jenis Beladiri:</strong> {{ $pembayaran->jenis_beladiri }}</p>
        <p><strong>Biaya Membership:</strong> Rp {{ number_format($pembayaran->biaya, 0, ',', '.') }}</p>
    </div>
</div>

</body>
</html>
