<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jenis Beladiri - Judo</title>
    <link rel="stylesheet" href="{{ asset('css/jenis.css') }}">
</head>
<body>
@include('navbar')
<div class="heading" style="background:url(img/Judo.jpg) no-repeat">
   <h1>JUDO</h1>
</div>
<section class="about">

   <div class="image">
      <img src="img/Judo.jpg" alt="">
   </div>

   <div class="content">
     <h3>{{ $judo->nama_kelas }}</h3>
      <p><strong>Instruktur:</strong> {{ $judo->instruktur }}</p>
      <p><strong>Biaya Membership:</strong> Rp {{ number_format($judo->biaya_membership, 0, ',', '.') }} per bulan</p>
      <div class="jadwal-kelas">
            @foreach ($jadwalKelasJudo as $jadwal)
                <div class="jadwal-item">
                <strong>Jadwal : </strong><span class="hari">{{ $jadwal->hari }}</span>
                    <span class="jam">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                </div>
            @endforeach
        </div>
         <form action="{{ route('bayar') }}" method="POST">
            @csrf
            <input type="hidden" name="jenis_beladiri" value="{{ $judo->nama_kelas }}">
            <input type="hidden" name="biaya" value="{{ $judo->biaya_membership }}">
            <button type="submit" class="btn">Bayar sekarang</button>
         </form>
   </div>

</section>

@include('footer')
</body>
</html>
