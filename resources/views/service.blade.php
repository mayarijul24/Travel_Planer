<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <title>GoNexa</title>
  <link rel="stylesheet" href="{{ asset('css/service.css') }}">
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
  <div class="service-section">
    <h2>Hotel Rooms</h2>
    <div class="uploaded-container">

      @foreach($hotels as $hotel)
      <div class="uploaded-box">
        <img src="{{ asset('uploads/hotels/'.$hotel->photo) }}" alt="Hotel" class="uploaded-img">
        <div class="text">
        <h4>Hotel Room</h4>
        <a href="/tour-booking" class="book-btn">Book Now !!</a>
        </div>
        <div class="text">
        <p><strong>Cost:</strong> BDT {{ $hotel->cost }}</p>
        <p>{{ $hotel->details }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div> 
  <div class="service-section">
      <h2>Travel Packages</h2>
    <div class="uploaded-container">

      @foreach($packages as $package)
      <div class="uploaded-box">
        <img src="{{ asset('uploads/packages/'.$package->photo) }}" alt="Package" class="uploaded-img">
        <div class="text">
        <h4>Travel Package</h4>
        <a href="/tour-booking" class="book-btn">Book Now !!</a>
        </div>
        <div class="text">
        <p><strong>Cost:</strong> BDT {{ $package->cost }}</p>
        <p>{{ $package->details }}</p>
        </div>
      </div>
      @endforeach

    </div>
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
        <li><i class="fa-solid fa-phone"></i> +8801774260348</li>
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
    
  </script>
</body>

</html>