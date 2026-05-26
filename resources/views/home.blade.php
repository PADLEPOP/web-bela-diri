<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="css/home.css">
</head>
<body>
@include('navbar')
<div class="heading" style="background:url(img/gambar1.jpg) no-repeat">
   <h1>TIDAK PERNAH </h1><h2>TERLALU
   TERLAMBAT  UNTUK MEMBELA DIRI </h2>
</div>

<h1 class="heading-title">Pelayanan Kami</h1>

<section class="home-about">
   <div class="image">
      <img src="img/gambar5.jpg" alt="">
   </div>

   <div class="content">
      <h3>Pelatihan Dasar </h3>
      <p>Ini mencakup pengajaran teknik-teknik dasar dalam bela diri tertentu, seperti posisi dasar, pukulan dasar, tendangan, dan gerakan pertahanan.</p>
      
   </div>

</section>
<section class="home-about">

   <div class="content">
      <h3>Pengembangan Keterampilan </h3>
      <p> Lentera pejuang menawarkan program untuk mengembangkan keterampilan yang lebih tinggi, seperti teknik lanjutan, strategi, dan kombinasi teknik.</p>
      
   </div>
   <div class="image">
      <img src="img/gambaar2.png" alt="">
   </div>

</section>
<section class="home-about">

   <div class="image">
      <img src="img/gambar4.jpg" alt="">
   </div>

   <div class="content">
      <h3>Latihan Fisik</h3>
      <p> Ini meliputi latihan untuk meningkatkan kebugaran fisik, kekuatan, kelenturan, dan daya tahan, yang penting dalam bela diri untuk meningkatkan kinerja dan stamina.</p>
      
   </div>

</section>

<section class="home-offer" >
   <div class="content" style="padding-top: 5rem;">
      <h3>Tunggu Apalagi</h3>
      <p>Bergabunglah dengan Lentera Pejuang dan temukan potensi tersembunyi Anda dalam bela diri. Mari kita bangun kekuatan, keterampilan, dan kepercayaan diri bersama-sama!</p>
      <a href="{{ route('class') }}" class="btn"> Bergabung sekarang</a>
   </div>
</section>
@include('footer')
</body>
</html>