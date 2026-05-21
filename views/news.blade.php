<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hair Salon</title>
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
    <li><a id="main-a" href="#photo">Photos</a></li>
  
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



<div class="salon-news">
    <h1>News</h1>
    <div class="news-body">
        <img  id="news-image"  src="{{ asset('/images/african-braids.jpg') }}" alt="">
        <h3>Now teaching hair braiding classes!</h3>
        <p>
            Have you always wanted to learn how to braid but don't know where to start?
            Sign up for the All braids salon hairstylist classes today with 10% off admission
        </p>
    </div>


     <div class="news-body">
        <img  id="news-image"  src="{{ asset('/images/face-cream-6144219.webp') }}" alt="">
        <h3>New item in stock!</h3>
        <p>
           Coming to store shelves soon All braids facial cream made with all fresh ingreidents including Cocoa butter and coconut oil to keep your skin smooth. Order now for $25.00
        </p>
    </div>


         <div class="news-body">
        <img  id="news-image"  src="{{ asset('/images/haircare.jpg') }}" alt="">
        <h3>All braids shampoo is now on store shelves</h3>
        <p>
         All braids shampoo is now in stores made with aloe, jojova oil, mineral oil and all natural ingreidents that is Guaranteed to clean and maiantain your hair and help split ends.
        </p>
    </div>
</div>

<main>



<footer>
    <strong><p>Hair Salon</p></strong>
    <p>Kennedy Digital Design 2024</p>
</footer>
</body>
</html>