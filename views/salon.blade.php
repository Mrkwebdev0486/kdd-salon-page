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
    <li><a id="main-a" href="{{ url('/photosalon') }}">Photos</a></li>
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


<div class="intro-section">
    <div class="intro-info">
<h1 class="intro-header">Welcome to the all braids salon</h1>
    <p class="intro-body">Hello, my name is Melissa and I've been a hairstylist for 10 years, and I decided to open my own business and pursue my passion. Feel free to take a look at my work below and if you like what you see you can book an appointment with me.</p>
<div class="intro-words">
<ul>
    <li>Braids</li>
    <li>Coloring</li>
    <li>Skincare</li>
    <li>Nails</li>
</ul>
</div>



    <a href="{{ url('/booking') }}" id="intro-btn">Make your Appointment</a>
    </div>
<div class="intro-filter"></div> 
</div>



<div class="review">
<h2 class="review-heading">Customer reviews</h2>
    
<div class="stars">
    <div class="review-section">
    <h6 class="review-title">Great prices your work is unmatched!</h6>
    
    <span> ★</span>
    <span> ★</span>
    <span> ★</span>
    <span> ★</span>
    <span class="empty-star"> ☆</span>


    <p>Shawna D.</p>
</div> <!--review section end tag-->

<div class="review-section">
<h6 class="review-title">She's very professional and takes good care of me</h6>

    <span> ★</span>
    <span> ★</span>
    <span> ★</span>
    <span> ★</span>
    <span> ★</span>


<p>Erika C.</p>
</div> <!--review section end tag-->

<div class="review-section">
    <h6 class="review-title">She took us in at the last moment because for daughter</h6>

    <span> ★</span>
    <span> ★</span>
    <span> ★</span>
    <span> ★</span>
    <span> ★</span>


<p>Renee A.</p>
</div> <!--review section end tag-->


    <div class="review-section">
    <h6 class="review-title">Excellent Sevices and she really goes above and beyond.</h6>

    <span> ★</span>
    <span> ★</span>
    <span> ★</span>
    <span> ★</span>
    <span> ★</span>


<p>Laurie L.</p>
</div>  <!--review section end tag-->
</div> <!--Stars-->
</div> <!--review-->



<div class="image-gallery">
    <div class="group">
        <div class="img-card">
            <img  class="gallary-img" id="header-img"  src="{{ asset('/images/braids0.jpg') }}" > 
    </div>

        <div class="img-card">   
            <img class="gallary-img"  src="{{ asset('/images/braidstyle2.jpg') }}" >  
        </div>


        <div class="img-card">
            <img class="gallary-img" src="{{ asset('/images/braidstyle3.jpeg') }}"  >   
        </div>

        <div class="img-card">
            <img class="gallary-img"   src="{{ asset('/images/braidstyle4.jpg') }}"  >  
        </div>

        <div class="img-card">
            <img class="gallary-img" src="{{ asset('/images/braidstyle5.jpg') }}" > 
        </div>

        <div class="img-card">
            <img class="gallary-img"  src="{{ asset('/images/braidstyle6.jpg') }}" > 
        </div>

        <div class="img-card">
            <img class="gallary-img"  src="{{ asset('/images/braidsimg.webp') }}"> 
        </div>

        <div class="img-card">
            <img class="gallary-img" src="{{ asset('/images/braidstyle8.jpg') }}"> 
        </div>

        <div class="img-card">
            <img class="gallary-img"   src="{{ asset('/images/braidstyle9.webp') }}"  > 
        </div>

        <div class="img-card">
            <img class="gallary-img"  src="{{ asset('/images/braids10.jpg') }}"  > 
        </div>

        <div class="img-card">
            <img class="gallary-img"  src="{{ asset('/images/braids11.jpg') }}"> 
        </div>

        <div class="img-card">
            <img class="gallary-img"  src="{{ asset('/images/braids12.jpg') }}"  > 
        </div>
    </div>




    <div aria-hidden class="group" id="img-group-two">
        <div class="img-card"><img  class="gallary-img" id="header-img"  src="{{ asset('/images/braids0.jpg') }}" > 
    </div>

        <div class="img-card">   
            <img class="gallary-img"  src="{{ asset('/images/braidstyle2.jpg') }}" >  
        </div>


        <div class="img-card">
            <img class="gallary-img" src="{{ asset('/images/braidstyle3.jpeg') }}"  >   
        </div>

        <div class="img-card">
            <img class="gallary-img"   src="{{ asset('/images/braidstyle4.jpg') }}"  >  
        </div>

        <div class="img-card">
            <img class="gallary-img" src="{{ asset('/images/braidstyle5.jpg') }}" > 
        </div>

        <div class="img-card">
            <img class="gallary-img"  src="{{ asset('/images/braidstyle6.jpg') }}" > 
        </div>

        <div class="img-card">
            <img class="gallary-img"  src="{{ asset('/images/braidsimg.webp') }}"> 
        </div>

        <div class="img-card">
            <img class="gallary-img" src="{{ asset('/images/braidstyle8.jpg') }}"> 
        </div>

        <div class="img-card">
            <img class="gallary-img"   src="{{ asset('/images/braidstyle9.webp') }}"  > 
        </div>

        <div class="img-card">
            <img class="gallary-img"  src="{{ asset('/images/braids10.jpg') }}"  > 
        </div>

        <div class="img-card">
            <img class="gallary-img"  src="{{ asset('/images/braids11.jpg') }}"> 
        </div>

        <div class="img-card">
            <img class="gallary-img"  src="{{ asset('/images/braids12.jpg') }}"  > 
        </div> 
    </div>
    

</div>   
</div>   


<div class="sales">
    <h1>Weekly Sales</h1>

    <div class="coupon-group">
    <div class="coupon coupon-one">
        <p>20% off first appointment</p>
        <p>New customers only</p>
        <div class="coupon-box"></div>
    </div>

    <div class="coupon coupon-two">
        <p>10% hair care products</p>
        <p>New customers only</p>
        <div class="coupon-box"></div>
    </div>



        <div class="coupon coupon-three">
        <p>15% off Pedicure or Manicure</p>
        <p>New customers only</p>
        <div class="coupon-box"></div>
    </div>

    <div class="coupon coupon-four">
        <p>10% off facials</p>
        <p>New customers only</p>
        <div class="coupon-box"></div>
    </div>
</div>

</div>
<main>



<footer>
    <strong><p>Hair Salon</p></strong>
    <p>Kennedy Digital Design 2024</p>
</footer>
</body>
</html>