<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book an Appointment</title>
        @vite('resources/css/salon.css')
@vite('resources/js/salon.js')
</head>


<body>
    <main>
<div class="sub-content">
@foreach($bookings as $booking) 
<div class="booking-info">
 <div class="booking-card">
  <div class="card-header">
<h2 class="booking-header">Your appointment has been booked {{ $booking->full_name }}!</h2>
  </div>   <!--booking header closed tag-->

  <div class="booking-body">
      <p>
        here are your booking details {{ $booking->booking_date }} 
        at {{ $booking->booking_time }}
     </p>

<p>
    If you need to cancel or <a id="edit" href="{{ route('bookings.edit', $booking->id) }}">reschedule</a> press the delete button to start over
    
</p>
  </div> <!--booking body closed tag-->
</div>   <!--booking card closed tag-->

   <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" >
@csrf
@method('DELETE')
<div class="booking-btns">
<button id="delete-info" type="submit" onclick="return confirm('Are you sure you you want to delete?')">Delete</button>

</div>  <!--booking btn end tag-->
</form>

</div><!--booking closed tag-->
@endforeach
    </main>

<div class="back-section">
    
<a id="back-btn" href="{{ url('/') }}">Back</a>
</div>

</body>
</html>