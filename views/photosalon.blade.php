<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery</title>
      @vite('resources/css/salon.css')
@vite('resources/js/salon.js')
</head>
<body>
<nav class="social-links">
<div class="address">
    <h3>123 Address Lane Miami FL 33161</h3>
</div>

<ul class="socials">
        <li><a href="{{ route('bookings.index') }}">Bookings</a></li>
        <li><a href="#"><img  id="social-link-img"  src="{{ asset('/images/facebook.png') }}" alt=""></a></li>
        <li><a href="#"><img  id="social-link-img"  src="{{ asset('/images/link.png') }}" alt=""></a></li>
        <li><a href="#"><img  id="social-link-img"  src="{{ asset('/images/instagramnb.png') }}" alt=""></a></li>
    </ul>
</nav>
<header>
<div class="container-flex">
        <div class="site-title">
    <h1>All braids</h1>
    <p class="subtitle">Hair Salon</p>
    </div>


<nav class='main-nav'>
<ul class="main-links">
      <li><a id="main-a" href="{{ url('/') }}">Home</a></li>
    <li><a id="main-a" href="{{ url('/news') }}">News</a></li>
    <li>
        <div class="dropdown">
        <a id="services" href="#">Services</a>
        <div class="content">
            <a id="dropdown-links" href="#">Hair</a>
            <a id="dropdown-links" href="#">Nails</a>
            <a id="dropdown-links" href="#">Skincare</a>
        </div>
</div>
    </li>
</ul>
</nav>
    </div>
</header>


<h1 id="photo-h1">Pick your Style</h1>
    <div class="image-gallery-photo-page">
    <div class="group-photo-page">
        <div class="img-card-photo-page">
            <img  class="gallary-img-photo-page" id="header-img"  src="{{ asset('/images/photogallpage.jpg') }}" > 
    </div>

        <div class="img-card-photo-page">   
            <img class="gallary-img-photo-page"  src="{{ asset('/images/photogallpage2.jpg') }}" >  
        </div>


        <div class="img-card-photo-page">
            <img class="gallary-img-photo-page" src="{{ asset('/images/photogallpage3.jpg') }}"  >   
        </div>

        <div class="img-card-photo-page">
            <img class="gallary-img-photo-page"   src="{{ asset('/images/photogallpage4.jpg') }}"  >  
        </div>

        <div class="img-card-photo-page">
            <img class="gallary-img-photo-page" src="{{ asset('/images/photogallpage5.jpg') }}" > 
        </div>

        <div class="img-card-photo-page">
            <img class="gallary-img-photo-page"  src="{{ asset('/images/photopage6.jpg') }}" > 
        </div>

        <div class="img-card-photo-page">
            <img class="gallary-img-photo-page"  src="{{ asset('/images/photogall7.jpg') }}"> 
        </div>

        <div class="img-card-photo-page">
            <img class="gallary-img-photo-page" src="{{ asset('/images/photogallpage8.webp') }}"> 
        </div>

        <div class="img-card-photo-page">
            <img class="gallary-img-photo-page"   src="{{ asset('/images/photogallpage9.jpg') }}"  > 
        </div>

        <div class="img-card-photo-page">
            <img class="gallary-img-photo-page"  src="{{ asset('/images/photogallpage10.jpg') }}"  > 
        </div>

        <div class="img-card-photo-page">
            <img class="gallary-img-photo-page"  src="{{ asset('/images/photogallpage11.jpg') }}"> 
        </div>

        <div class="img-card-photo-page">
            <img class="gallary-img-photo-page"  src="{{ asset('/images/photogallpage13.avif') }}"  > 
        </div>
    </div>



    <footer>
    <strong><p>Hair Salon</p></strong>
    <p>Kennedy Digital Design 2024</p>
</footer>
</body>
</html>