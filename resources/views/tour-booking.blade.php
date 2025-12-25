<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>GoNexa</title>
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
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
                <div class="link"><a href="{{ url('/destinations') }}">Destinations</a></div>
                <div class="link"><a href="{{ url('/tour-booking') }}">Booking</a></div>
                <div class="link"><a href="{{ url('/sign_in') }}">Sign In</a></div>
            </div>

            <i class="fa-solid fa-bars sidebar" onclick="openSidebar()"></i>
        </div>

        <div class="dropdown">
            <div class="links">
                <a href="{{ url('/home') }}">Home</a>
                <a href="{{ url('/service') }}">Alliance</a>
                <a href="{{ url('/destinations') }}">Destinations</a>
                <a href="{{ url('/tour-booking') }}">Booking</a>
                <a href="{{ url('/sign_in') }}">Sign In</a>
            </div>
            <i class="fa-solid fa-xmark cancel" onclick="closeSidebar()"></i>
        </div>
    </nav>

    <section class="booking-section">
        <div class="booking-container">

            <h2>Book your amazing trip</h2>

            @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
            @endif

            <form action="{{ route('tour.store') }}" method="POST" class="booking-form">
                @csrf

                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Enter your full name" required>
                </div>

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="input-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="Enter phone number" required>
                </div>

                <div class="input-group">
                  <label>Destination</label>
                    <select name="destination" id="destination-dropdown" required>
                        <option value="">Choose destination...</option>
                        @foreach($destinations as $dest)
                        <option value="{{ $dest->name }}" data-price="{{ $dest->price }}">
                            {{ $dest->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="input-group">
                    <label>Price</label>
                    <input type="text" id="price-field" name="price" readonly>
                </div>

                <div class="input-group">
                    <label>Tour Date</label>
                    <input type="date" name="date" required>
                </div>

                <div class="input-group">
                    <label>Total Persons</label>
                    <input type="number" name="persons" min="1" required>
                </div>

                <div class="input-group full">
                    <label>Message (Optional)</label>
                    <textarea name="message" placeholder="Write any message..."></textarea>
                </div>

                <button type="submit" class="book-btn">Book Now</button>

            </form>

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
        function openSidebar() {
            document.querySelector(".dropdown").style.transform = "translateY(0)";
        }
        function closeSidebar() {
            document.querySelector(".dropdown").style.transform = "translateY(-500px)";
        }

        function getQueryParams() {
            const params = new URLSearchParams(window.location.search);
            return {
                destination: params.get('destination'),
                price: params.get('price')
            };
        }

        document.addEventListener("DOMContentLoaded", function () {
            const query = getQueryParams();

            const dropdown = document.getElementById("destination-dropdown");
            const priceField = document.getElementById("price-field");

            if (query.destination) {
                dropdown.value = query.destination;
            }

            if (query.price) {
                priceField.value = query.price + " BDT";
            }

            dropdown.addEventListener("change", function () {
                const selectedOption = dropdown.options[dropdown.selectedIndex];
                const selectedPrice = selectedOption.getAttribute("data-price");

                priceField.value = selectedPrice ? selectedPrice + " BDT" : "";
            });
        });
    </script>

</body>
</html>
