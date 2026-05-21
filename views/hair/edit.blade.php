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
    <li><a id="main-a" href="#">News</a></li>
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
    


<form class="edit-form" method="POST" action="{{ route('bookings.update', $booking->id) }}" >
            <h3>Edit appointment</h3>
        @csrf
        @method('PUT')
        
<div class="form-group">
    <label for="date">Date:</label>
   <input type="date" name="booking_date" value="{{ old('booking_date', $booking->booking_date) }}">
</div>


<div class="form-group">
    <label for="booking_time">Time:</label>
<input type="time" name="booking_time" value="{{ old('booking_time', $booking->booking_time) }}">
</div>

        <button id="edit-btn"  type="submit">Update</button>
        
    </form>

   <footer>
        <strong><p>Hair Salon</p></strong>
        <p>Kennedy Digital Design 2024</p>
    </footer>
</body>
</html>