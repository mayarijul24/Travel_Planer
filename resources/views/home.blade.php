<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <title>GoNexa</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
    <div class="main-container">
      <div class="image">
        <img src="{{ asset('images/bus1.png') }}" alt="Traveler">
      </div>
      <div class="content">
        <p class="tagline">Explore Bangladesh’s Most Beautiful Places.....!!</p>
        <h1>Travel, enjoy, and live a full life filled with new experiences.</h1>
        <p class="description"> Discover Bangladesh’s top destinations and enjoy the beauty of nature, cultural heritage, and breathtaking landscapes.
                                Every journey becomes a new story—filled with surprises, adventure, and unforgettable memories....!!</p>
        <div class="btn">
          <a href="{{ url('/tour-booking') }}">
             <button type="button">Book Now!!</button>
          </a>
        </div>
      </div>
    </div>
  </section>
<section class="destination">

    <h2>Popular Packages</h2>
  
    <div class="grid-container" id="destination-list">
     

      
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
    
    document.addEventListener("DOMContentLoaded", function() {
      loadDestinations();
    });

    function loadDestinations() {
      fetch("/api/destinations")
        .then(response => response.json())
        .then(data => {
          const container = document.getElementById("destination-list");
          container.innerHTML = "";

          data.forEach(dest => {
            container.innerHTML += `
              <div class="item">
                <a href="${dest.link}">
                  <img src="${dest.image}" alt="${dest.name}">
                </a>
                <div class="text">
                  <h4>${dest.name}</h4>
                  <button class="book-btn" data-name="${dest.name}" data-price="${dest.price}">Book Now !!</button>
                </div>
                <div class="text">
                  <p><strong>Cost:</strong> ${dest.price} BDT</p>
                  <p>${dest.duration}</p>
                </div>
              </div>
            `;
          });

          document.querySelectorAll(".book-btn").forEach(btn => {
            btn.addEventListener("click", function() {
              const destination = this.dataset.name;
              const price = this.dataset.price;
              window.location.href = `/tour-booking?destination=${encodeURIComponent(destination)}&price=${price}`;
            });
          });
        })
        .catch(err => console.error("Error loading destinations:", err));
    }
    
  </script>
</body>

</html>