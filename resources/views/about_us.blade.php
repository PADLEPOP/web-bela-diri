<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang kami</title>
    <link rel="stylesheet" href="css/aboutUs.css">
       <!-- swiper css link  -->
   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
   <!-- Tag untuk menghubungkan stylesheet Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Smooch&display=swap" rel="stylesheet">
   <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@500&display=swap" rel="stylesheet">
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
@include('navbar')
<div class="heading" style="background:url(img/gambar.png) no-repeat">
   <h1>Mulailah Perjalanan Anda Hari Ini</h1>
</div>

<!-- about section starts  -->

<section class="about">

   <div class="image">
      <img src="img/gambar7.jpg" alt="">
   </div>

   <div class="content">
     <h3>Selamat Datang di Lentera Pejuang</h3>
      <p>Lentera Pejuang adalah pusat pelatihan bela diri terkemuka yang berkomitmen untuk membentuk pribadi yang kuat, berani, dan berintegritas melalui seni bela diri. Kami menawarkan berbagai kelas jenis aliran bela diri sesuai dengan minat anda . Di sini, Anda tidak hanya belajar teknik bela diri, tetapi juga mengembangkan disiplin, ketahanan mental, dan rasa percaya diri.</p>

      </div>
   </div>

</section>

<!-- about section ends -->

<!-- reviews section starts  -->

<section class="reviews">

   <h1 class="heading-title">  Pelatih/Instruktur </h1>

   <div class="swiper reviews-slider">

      <div class="swiper-wrapper">
         <div class="swiper-slide slide">
            <h3>Faldi</h3>
            <span>Karate </span>
            <img src="img/faldi.jpg" alt="">
         </div>

         <div class="swiper-slide slide">
            <h3>Fadel </h3>
            <span>Taekwondo</span>
            <img src="img/fadel.jpg" alt="">
         </div>

         <div class="swiper-slide slide">
            <h3>chiwank</h3>
            <span> Judo</span>
            <img src="img/ciwank.jpg" alt="">
         </div>

         <div class="swiper-slide slide">
            <h3>Reski</h3>
            <span>Muay Thai</span>
            <img src="img/th (1).jpeg" alt="">
         </div>

         <div class="swiper-slide slide">
            <h3>Bayu</h3>
            <span> Krav Maga</span>
            <img src="img/th (2).jpeg" alt="">
         </div>

         <div class="swiper-slide slide">
            <h3>Dhimas</h3>
            <span>Wing Chun</span>
            <img src="img/th.jpeg" alt="">
         </div>

         <div class="swiper-slide slide">
            <h3>Dito</h3>
            <span>Silat</span>
            <img src="img/th.jpeg" alt="">
         </div>

         <div class="swiper-slide slide">
            <h3>makbul</h3>
            <span>Boxing (Tinju)</span>
            <img src="img/th.jpeg" alt="">
         </div>

      </div>

   </div>

</section>
<!-- swiper js link  -->
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>

@include('footer')
</body>
</html>