<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agent Dashboard</title>
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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
<div class="dashboard">

    <h2>Welcome Agent</h2>

    <div class="grid-box">

        <div class="upload-card">
            <h3>Upload Hotel Room</h3>

            <div class="preview">
                <img id="roomPreview" src="" alt="">
            </div>

            <form action="{{ url('/agent/upload-room') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label class="input-title">Room Photo</label>
                <input type="file" name="photo" accept="image/*" required onchange="previewImage(event, 'roomPreview')">

                <label class="input-title">Cost (BDT)</label>
                <input type="number" name="cost" placeholder="Enter cost" required>

                <label class="input-title">Details</label>
                <textarea name="details" placeholder="Enter room details" required></textarea>

                <button type="submit" class="upload-btn">Upload</button>
            </form>
        </div>

        <div class="upload-card">
            <h3>Upload Travel Package</h3>

            <div class="preview">
                <img id="packagePreview" src="" alt="">
            </div>

            <form action="{{ url('/agent/upload-package') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label class="input-title">Package Photo</label>
                <input type="file" name="photo" accept="image/*" required onchange="previewImage(event, 'packagePreview')">

                <label class="input-title">Cost (BDT)</label>
                <input type="number" name="cost" placeholder="Enter package cost" required>

                <label class="input-title">Details</label>
                <textarea name="details" placeholder="Enter package details" required></textarea>

                <button type="submit" class="upload-btn">Upload</button>
            </form>
        </div>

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
    function previewImage(event, previewId) {
    const output = document.getElementById(previewId);
    output.src = URL.createObjectURL(event.target.files[0]);
}

    
</script>
</body>
</html>
