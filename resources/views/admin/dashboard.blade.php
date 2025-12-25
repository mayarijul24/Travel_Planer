<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <title>GoNexa - Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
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
    <div class="admin-container">

        <h2 class="admin-title">Admin Dashboard</h2>

        <div class="admin-grid">
            
            <a href="{{ url('/admin/users') }}" class="admin-card">
                <i class="fas fa-users admin-icon"></i>
                 <h3>Total Users</h3>
                 <p>{{ $users }}</p>
             </a>

             <a href="{{ url('/admin/agents') }}" class="admin-card">
                 <i class="fas fa-user-tie admin-icon"></i>
                 <h3>Total Agents</h3>
                <p>{{ $agents }}</p>
             </a>


            <a href="{{ url('/admin/packages') }}" class="admin-card">
                <i class="fas fa-layer-group admin-icon"></i>
                <h3>Total Agent Packages</h3>
                <p>{{ $package }}</p>
            </a>

            <a href="{{ url('/admin/hotels') }}" class="admin-card">
                 <i class="fas fa-hotel admin-icon"></i>
                 <h3>Total Agents Hotels</h3>
                <p>{{ $hotel }}</p>
             </a>

            <a href="{{ url('/admin/destinations') }}" class="admin-card">
                 <i class="fas fa-globe-asia admin-icon"></i>
                 <h3>Total Destinations</h3>
                 <p>{{ $destinations }}</p>
             </a>

            <a href="{{ url('/admin/bookings') }}" class="admin-card">
                <i class="fas fa-book admin-icon"></i>
                <h3>Total Bookings</h3>
                <p>{{ $bookings }}</p>
            </a>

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
        <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
        <li><a href="{{ url('/user') }}">Users</a></li>
        <li><a href="{{ url('/agent') }}">Agents</a></li>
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
    document.querySelector(".dropdown").style.transform = "translateY(0px)"
  }
  function cancel() {
    document.querySelector(".dropdown").style.transform = "translateY(-500px)"
  }
</script>

</body>
</html>
