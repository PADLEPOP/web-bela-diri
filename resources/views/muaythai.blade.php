<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jenis Beladiri - Muay Thai</title>
    <link rel="stylesheet" href="{{ asset('css/jenis.css') }}">
</head>
<body>
@include('navbar')
<div class="heading" style="background:url(img/muaythai.png) no-repeat">
   <h1>MUAY THAI</h1>
</div>
<section class="about">

   <div class="image">
      <img src="img/muaythai.png" alt="">
   </div>

   <div class="content">
     <h3>{{$MuayThai->nama_kelas }}</h3>
      <p><strong>Instruktur:</strong> {{ $MuayThai->instruktur }}</p>
      <p><strong>Biaya Membership:</strong> Rp {{ number_format( $MuayThai->biaya_membership, 0, ',', '.') }} per bulan</p>
   <div class="jadwal-kelas">
            @foreach ($jadwalKelasMuayThai as $jadwal)
                <div class="jadwal-item">
                <strong>Jadwal : </strong><span class="hari">{{ $jadwal->hari }}</span>
                    <span class="jam">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                </div>
            @endforeach
        </div>
        <form action="{{ route('bayar') }}" method="POST">
            @csrf
            <input type="hidden" name="jenis_beladiri" value="{{ $MuayThai->nama_kelas }}">
            <input type="hidden" name="biaya" value="{{ $MuayThai->biaya_membership }}">
            <button type="submit" class="btn">Bayar sekarang</button>
         </form>
   </div>

</section>

    @include('footer')
</body>
</html>
