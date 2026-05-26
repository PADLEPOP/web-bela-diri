<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class</title>
    <link rel="stylesheet" href="css/class.css">
</head>
<body>
@include('navbar')
<div class="heading">
   <h1>KELAS</h1>

<p>Di Lentera Pejuang <br>kami menawarkan berbagai jenis bela diri yang dapat membantu Anda mengembangkan kekuatan fisik, mental, dan spiritual</p>
</div>


<section class="packages">

   <h1 class="heading-title">Jenis Bela Diri</h1>

   <div class="box-container">

      <div class="box">
         <div class="image">
            <img src="img/Karate.jpg" alt="">
         </div>
         <div class="content">
            <h3> Karate </h3>
            <p>Teknik pukulan, tendangan, dan blok untuk meningkatkan kekuatan dan ketepatan.</p>
            <a href="{{ route('karate') }}" class="btn">Bergabung Sekarang</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="img/Taekwondo.png" alt="">
         </div>
         <div class="content">
            <h3>Taekwondo</h3>
            <p>Tendangan tinggi dan cepat serta pola gerakan untuk ketangkasan. </p>
            <a href="{{ route('taekwondo') }}" class="btn">Bergabung Sekarang</a>
         </div>
      </div>
      <div class="box">
         <div class="image">
            <img src="img/Judo.jpg" alt="">
         </div>
         <div class="content">
            <h3> Judo </h3>
            <p> Teknik lemparan dan kuncian untuk mengendalikan lawan.</p>
            <a href="{{ route('judo') }}" class="btn">Bergabung Sekarang</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="img/muaythai.png" alt="">
         </div>
         <div class="content">
            <h3>Muay Thai</h3>
            <p>Striking yang menggunakan pukulan, tendangan, siku, dan lutut. </p>
            <a href="{{ route('muaythai') }}" class="btn">Bergabung Sekarang</a>
         </div>
      </div>
      <div class="box">
         <div class="image">
            <img src="img/Kravmaga.jpeg" alt="">
         </div>
         <div class="content">
            <h3> Krav Maga </h3>
            <p>Pertahanan diri praktis dan efektif, fokus pada situasi nyata..</p>
            <a href="{{ route('kravmaga') }}" class="btn">Bergabung Sekarang</a>
         </div>
      </div>

      <div class="box">
         <div class="image">
            <img src="img/wingchun.jpg" alt="">
         </div>
         <div class="content">
            <h3>Wing Chun</h3>
            <p>Serangan cepat dan defensif dalam jarak dekat. </p>
            <a href="{{ route('Wing_Chun') }}" class="btn">Bergabung Sekarang</a>
         </div>
      </div>
      <div class="box">
         <div class="image">
            <img src="img/silat.jpg" alt="">
         </div>
         <div class="content">
            <h3>Silat</h3>
            <p>Bela diri tradisional Indonesia dengan teknik striking, grappling, dan senjata. </p>
            <a href="{{ route('Silat') }}" class="btn">Bergabung Sekarang</a>
         </div>
      </div>
      <div class="box">
         <div class="image">
         <img src="img/tinju.png" alt="">
         </div>
         <div class="content">
            <h3>Boxing (Tinju)</h3>
            <p>Pukulan, footwork, dan pertahanan dalam ring </p>
            <a href="{{ route('Boxing') }}" class="btn">Bergabung Sekarang</a>
         </div>
      </div>

      

   </div>


</section>
<h1> JADWAL KELAS</h1>
<div class="kelas-container" style="background-color: darkred;">
        <h2>Jadwal Kelas Karate</h2>
        <div class="jadwal-kelas">
            @foreach ($jadwalKelasKarate as $jadwal)
                <div class="jadwal-item">
                    <span class="hari">{{ $jadwal->hari }}</span>
                    <span class="jam">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="kelas-container" style="background-color: slategray;">
        <h2>Jadwal Kelas Taekwondo</h2>
        <div class="jadwal-kelas">
            @foreach ($jadwalKelasTaekwondo as $jadwal)
                <div class="jadwal-item">
                    <span class="hari">{{ $jadwal->hari }}</span>
                    <span class="jam">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="kelas-container" style="background-color: darkred;">
        <h2>Jadwal Kelas Judo</h2>
        <div class="jadwal-kelas">
            @foreach ($jadwalKelasJudo as $jadwal)
                <div class="jadwal-item">
                    <span class="hari">{{ $jadwal->hari }}</span>
                    <span class="jam">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="kelas-container" style="background-color: slategray;">
        <h2>Jadwal Kelas Muay Thai</h2>
        <div class="jadwal-kelas">
            @foreach ($jadwalKelasMuayThai as $jadwal)
                <div class="jadwal-item">
                    <span class="hari">{{ $jadwal->hari }}</span>
                    <span class="jam">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="kelas-container" style="background-color: slategray;">
        <h2>Jadwal Kelas Krav Maga</h2>
        <div class="jadwal-kelas">
            @foreach ($jadwalKelasKravMaga as $jadwal)
                <div class="jadwal-item">
                    <span class="hari">{{ $jadwal->hari }}</span>
                    <span class="jam">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="kelas-container" style="background-color: darkred;">
        <h2>Jadwal Kelas Wing Chun</h2>
        <div class="jadwal-kelas">
            @foreach ($jadwalKelasWingChun as $jadwal)
                <div class="jadwal-item">
                    <span class="hari">{{ $jadwal->hari }}</span>
                    <span class="jam">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="kelas-container" style="background-color: slategray;">
        <h2>Jadwal Kelas Silat</h2>
        <div class="jadwal-kelas">
            @foreach ($jadwalKelasSilat as $jadwal)
                <div class="jadwal-item">
                    <span class="hari">{{ $jadwal->hari }}</span>
                    <span class="jam">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="kelas-container" style="background-color: darkred;">
        <h2>Jadwal Kelas Boxing (Tinju)</h2>
        <div class="jadwal-kelas">
            @foreach ($jadwalKelasBoxing as $jadwal)
                <div class="jadwal-item">
                    <span class="hari">{{ $jadwal->hari }}</span>
                    <span class="jam">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                </div>
            @endforeach
        </div>
    </div>
    <section class="home-offer" >
   <div class="content" style="padding-top: 5rem;">
      <h3>Tunggu Apalagi</h3>
      <p>Bergabunglah dengan Lentera Pejuang dan temukan potensi tersembunyi Anda dalam bela diri. Mari kita bangun kekuatan, keterampilan, dan kepercayaan diri bersama-sama!</p>
   </div>
</section>
@include('footer')
</body>
</html>