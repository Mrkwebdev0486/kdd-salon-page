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



<form  id="booking" method="POST"  action="{{  route('bookings.store')  }}" enctype="multipart/form-data">
@csrf
<h1>Book your appointment</h1>

<div class="booking-form">
<div class="form-group">
    <label for="full_name">Full name</label>
    <input type="text" name="full_name">
</div>


<div class="form-group">
    <label for="date">Date:</label>
    <input type="date" name="booking_date">
</div>


<div class="form-group">
    <label for="booking_time">Time:</label>
    <input type="time" name="booking_time">
</div>

<div class="form-group">
    <label for="email">Email:</label>
    <input type="email" name="email" placeholder="Enter your email">
</div>


<div class="form-group">
    <label for="phone">Phone:</label>
    <input type="tel" name="phone" placeholder="123-456-7890">
</div>

</div>

<button  id="booking-btn"  type="submit">Book</button>
</form>

    
<footer>
        <strong><p>Hair Salon</p></strong>
        <p>Kennedy Digital Design 2024</p>
    </footer>
</body>
</html>