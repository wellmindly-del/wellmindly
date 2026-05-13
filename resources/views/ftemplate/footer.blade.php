  <style>
    .no-underline{
        text-decoration: none;
    }
  </style>
  <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>Empower</h5>
                    <p>Unlock your potential through personalized growth.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                    <a href="{{ route('create.university') }}" class="login-btn my-3 no-underline">Register as University</a>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Legalities</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('privacy-policies') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('term-services') }}">Terms of Service</a></li>
                        <li><a href="{{ route('cookie-privacy') }}">Cookie Policy</a></li>
                        <li><a href="{{ route('legalities') }}">Legalities</a></li>
                        <li><a href="{{ route('emergency-helplines') }}">Emergency Helplines</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 footer-fields mb-4">
                    <h5>Transform</h5>
                    <div class="mb-3">
                        <label for="email">Unlock Your Inner Potential Today*</label>
                        <input type="email" class="form-control" placeholder="Enter Your Email Address Here">
                    </div>
                    <div class="mb-3">
                        <label for="phone">Help us reach you faster</label>
                        <input type="text" class="form-control" placeholder="Please enter a valid phone number">
                    </div>
                </div>
            </div>
        </div>
    </footer>
