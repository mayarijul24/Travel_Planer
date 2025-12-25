<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <title>GoNexa</title>
  <link rel="stylesheet" href="{{ asset('css/sign_in.css') }}">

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
  <div class="signin-container">
    <div class="signin-card">
      <h2>Welcome Back</h2>
      <p>Sign in to plan your next amazing trip</p>
      @if(session('error'))
     <p style="color: red;">{{ session('error') }}</p>
     @endif

      @if(session('success'))
     <p style="color: green;">{{ session('success') }}</p>
      @endif

      <form action="{{ route('login') }}" method="POST">
    @csrf
        <div class="input-group">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" placeholder="Email Address" required>
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="options">
          <label><input type="checkbox"> Remember me</label>
          <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" class="btn">Sign In</button>

        <p class="signup-text">Don’t have an account? <a href="{{ url('/sign_up') }}">Create New Account</a></p>
        <div class="divider">Agent</div>

         <div class="agent-login">
           <p>Are you a hotel owner or have a travel agency?</p>
         <a href="{{ url('/agent/login') }}" class="agent-btn">Login as Agent</a>
        </div>
      </form>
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
    
  </script>
</body>
</html>
