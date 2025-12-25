<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <title>GoNexa</title>
  <link rel="stylesheet" href="{{ asset('css/cox.css') }}">
</head>

<body>
  <nav>
    <div class="nav-container">
      <div class="logo">
        <a href="{{ url('/home') }}">
           Go<span class="highlight">Nexa</span>
         </a>
      </div>
      <div class="links">
        <div class="link"><a href="{{ url('/home') }}">Home</a></div>
        <div class="link"><a href="{{ url('/service') }}">Alliance</a></div>
        <div class="link"> <a href="{{ url('/destinations') }}">Destinations</a></div>
        <div class="link"><a href="{{ url('/tour-booking') }}">Booking</a></div>
        <div class="link"><a href="{{ url('/sign_in') }}">Sign In</a></div>
      </div>
      <i class="fa-solid fa-bars sidebar" onclick="sidebar()"></i>
    </div>
    <div class="dropdown">
      <div class="links">
        <a href="{{ url('/home') }}">Home</a>
        <a href="{{ url('/service') }}">Alliance</a>
        <a href="{{ url('/destinations') }}">Destinations</a>
        <a href="{{ url('/tour-booking') }}">Booking</a>
        <a href="{{ url('/sign_in') }}">Sign In</a>
      </div>
      <i class="fa-solid fa-xmark cancel" onclick="cancel()"></i>
    </div>
  </nav>
  <section>

   <div class="packages">
    <h2>Package Details</h2>
   </div>
   <div class ="grid-container">
    <div class="box">
      <h2><i class="fa-solid fa-info-circle box-icon"></i> Package Overview</h2>
        <p>
          Enjoy the breathtaking sea beach, marine drive, and sunset views with our short but memorable
              Cox’s Bazar tour package designed for perfect weekend travel.
        </p>
        <img src="{{ asset('images/ph2.jpg') }}" alt="travel-photo">
    </div>
    <div class="box">
      <h2><i class="fa-solid fa-hotel box-icon"></i> Travel Facilities</h2>
        <ul class="box-ul">
            <li class="box-ul">AC Sleeper Bus Transport </li>
            <li class="box-ul">1 Night Hotel Stay </li>
            <li class="box-ul">Daily Breakfast, Lunch & Dinner</li>
            <li class="box-ul">Local Guide Support</li>
            <li class="box-ul">Beach Activities & Sightseeing</li>
        </ul>

    </div>
    <div class="box">
      <h2><i class="fa-solid fa-mountain-sun box-icon"></i> Activities on Tour</h2>
        <ul class="box-ul">
            <li class="box-ul">Visit Kolatoli, Sugandha & Laboni Beach</li>
            <li class="box-ul">Speed Boat Ride </li>
            <li class="box-ul">Himchori Waterfall & Inani Beach Tour</li>
            <li class="box-ul">Marine Drive Adventure</li>
            <li class="box-ul">Sunrise & Sunset Photography</li>
            <li class="box-ul">Night Beach Walk by Bonfire </li>
        </ul>
    </div>
    <div class="box">
     <h2><i class="fa-solid fa-bed box-icon"></i> Room Facilities </h2>
        <ul class="box-ul">
            <li class="box-ul">🛏 King Size Bed</li>
            <li class="box-ul">❄ Air Conditioning</li>
            <li class="box-ul">🌀 Ceiling Fan</li>
            <li class="box-ul">📶 High-Speed Wi-Fi Internet</li>
            <li class="box-ul">📺 Smart TV</li>
            <li class="box-ul">☕ Complementary Tea/Coffee</li>
        </ul>
    </div>
    </div>

</section>
  <section class="service-section">
     <h2>Travel Location Photos</h2>
    <div class ="grid-photo">   
    <div class="item">
       <img src="{{ asset('images/cox1.jpg') }}" alt="cox_bazar">
    </div>
    <div class="item">
      <img src="{{ asset('images/cox2.jpg') }}" alt="cox_bazar">
    </div>
    <div class="item">
      <img src="{{ asset('images/cox3.jpg') }}" alt="cox_bazar">
    </div>
    <div class="item">
      <img src="{{ asset('images/hero12.jpg') }}" alt="cox_bazar">
    </div>
  </div>
  </section>
<section class="service-section">
    <h2>Hotel Room Photos</h2>
  <div class ="grid-container">
    <div class="item">
       <img src="{{ asset('images/sea.jpg') }}" alt="room">
    </div>
    <div class="item">
      <img src="{{ asset('images/sea1.jpg') }}" alt="room">
    </div>
    <div class="item">
      <img src="{{ asset('images/sea3.jpg') }}" alt="room">
    </div>
    <div class="item">
      <img src="{{ asset('images/sea5.jpg') }}" alt="room">
    </div>
  </div>
     <div class="book">
      <h2>Package Price & Booking</h2>
      <p><strong>Price:</strong> 10000 BDT per person</p>
      <a href="/tour-booking" class="book-btn" data-name="${dest.name}" data-price="${dest.price}">Book Now !!</a>
    </div>
</section>

<footer class="footer">
  <div class="footer-container">

    <div class="footer-section">
      <h2 class="footer-logo">Go<span class="highlight">Nexa</span></h2>
      <p>Your trusted travel partner. Explore amazing destinations and book unforgettable trips with us.</p>
    </div>

    <div class="footer-section">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="{{ url('/home') }}">Home</a></li>
        <li><a href="{{ url('/service') }}">Alliance</a></li>
        <li><a href="{{ url('/destinations') }}">Destinations</a></li>
        <li><a href="{{ url('/tour-booking') }}">Booking</a></li>
        <li><a href="{{ url('/sign_in') }}">Sign In</a></li>
      </ul>
    </div>

    <div class="footer-section">
      <h3>Contact Info</h3>
      <ul>
        <li><i class="fa-solid fa-location-dot"></i> Dhaka, Bangladesh</li>
        <li><i class="fa-solid fa-phone"></i> +880 1774 260 348</li>
        <li><i class="fa-solid fa-envelope"></i> support@gonexa.com</li>
        <li><i class="fa-brands fa-whatsapp"></i> +8801774260348</li>
      </ul>
    </div>

    <div class="footer-section">
      <h3>Follow Us</h3>
      <div class="social-icons">
        <a href="#"><i class="fa-brands fa-facebook"></i></a>
        <a href="#"><i class="fa-brands fa-instagram"></i></a>
        <a href="#"><i class="fa-brands fa-youtube"></i></a>
      </div>
    </div>

  </div>

  <div class="copyright">
    <p>© 2025 GoNexa. All rights reserved.</p>
  </div>
</footer>


  <script>
    function sidebar() {
      const navbar = document.querySelector(".dropdown")
      navbar.style.transform = "translateY(0px)"
    }
    function cancel() {
      const navbar = document.querySelector(".dropdown")
      navbar.style.transform = "translateY(-500px)"
    }
    document.querySelectorAll(".book-btn").forEach(btn => {
    btn.addEventListener("click", function(e) {
        e.preventDefault();

        const destination = "Cox's Bazar";  
        const price = 10000;                

        window.location.href =
            `/tour-booking?destination=${encodeURIComponent(destination)}&price=${price}`;
    });
});
    
  </script>
</body>

</html>