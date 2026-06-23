<footer id="footer">

  {{-- Service Bar --}}
  <div class="pharma-footer-service">
    <div class="container">
      <div class="row g-3">
        <div class="col-6 col-md-3">
          <div class="pharma-footer-svc-item">
            <i class="fa fa-truck"></i>
            <div>
              <h6>Free Shipping</h6>
              <p>Orders over ৳99</p>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="pharma-footer-svc-item">
            <i class="fa fa-recycle"></i>
            <div>
              <h6>30-Day Guarantee</h6>
              <p>Money back promise</p>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="pharma-footer-svc-item">
            <i class="fa fa-credit-card-alt"></i>
            <div>
              <h6>Safe Payment</h6>
              <p>Secure online checkout</p>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="pharma-footer-svc-item">
            <i class="fa fa-life-ring"></i>
            <div>
              <h6>24/7 Support</h6>
              <p>We're here to help</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Main Footer --}}
  <div class="pharma-footer">
    <div class="container">
      <div class="row g-5 pb-4">

        {{-- About --}}
        <div class="col-lg-3 col-md-6">
          <div class="pharma-footer-col">
            <div class="mb-3">
              <svg xmlns="http://www.w3.org/2000/svg" width="155" height="44" viewBox="0 0 155 44">
                <rect x="0" y="2" width="40" height="40" rx="8" fill="#1F8A70"/>
                <text x="20" y="29" text-anchor="middle" fill="white" font-family="Poppins,Arial,sans-serif" font-weight="800" font-size="22">V</text>
                <text x="50" y="22" fill="white" font-family="Poppins,Arial,sans-serif" font-weight="800" font-size="15" letter-spacing="1">PHARMA</text>
                <text x="50" y="36" fill="rgba(255,255,255,0.55)" font-family="Poppins,Arial,sans-serif" font-weight="500" font-size="9" letter-spacing="2.5">HEALTHCARE</text>
              </svg>
            </div>
            <p>Your trusted healthcare partner since 2009. We provide quality medicines and healthcare products at affordable prices.</p>
            <div class="d-flex gap-3 mt-3">
              <a href="#" style="color:rgba(255,255,255,.6);font-size:18px;"><i class="fa fa-facebook"></i></a>
              <a href="#" style="color:rgba(255,255,255,.6);font-size:18px;"><i class="fa fa-twitter"></i></a>
              <a href="#" style="color:rgba(255,255,255,.6);font-size:18px;"><i class="fa fa-instagram"></i></a>
              <a href="#" style="color:rgba(255,255,255,.6);font-size:18px;"><i class="fa fa-youtube-play"></i></a>
            </div>
          </div>
        </div>

        {{-- Quick Links --}}
        <div class="col-lg-2 col-md-6 col-6">
          <div class="pharma-footer-col">
            <h5>Quick Links</h5>
            <ul>
              <li><a href="{{ route('home.index') }}">Home</a></li>
              <li><a href="{{ route('about_us.index') }}">About Us</a></li>
              <li><a href="{{ route('Our_Service.index') }}">Our Services</a></li>
              <li><a href="{{ route('FAQ.index') }}">FAQ</a></li>
              <li><a href="{{ route('Privacy_Policy.index') }}">Privacy Policy</a></li>
              <li><a href="{{ route('Terms_And_Conditions.index') }}">Terms &amp; Conditions</a></li>
            </ul>
          </div>
        </div>

        {{-- Categories --}}
        <div class="col-lg-3 col-md-6 col-6">
          <div class="pharma-footer-col">
            <h5>Categories</h5>
            <ul>
              @foreach($menuItems->take(7) as $item)
              <li>
                <a href="{{ route('Product_By_Category', [
                    'category_name'   => $item->name,
                    'auth_expired_key'=> 'eyJhbGciOiJFZERTQSIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.JkKWCY39IdWEQttmdqR7VdsvT-_QxheW_eb0S5wr_j83ltux_JDUIXs7a3Dtn3xuqzuhetiuJrWIvy5TzimeCg',
                    'category_id'     => $item->id,
                  ]) }}">{{ $item->name }}</a>
              </li>
              @endforeach
            </ul>
          </div>
        </div>

        {{-- Contact --}}
        <div class="col-lg-4 col-md-6">
          <div class="pharma-footer-col">
            <h5>Contact Us</h5>
            <div class="pharma-footer-contact-row">
              <i class="fa fa-map-marker"></i>
              <span>Narayanganj, Bangladesh</span>
            </div>
            <div class="pharma-footer-contact-row">
              <i class="fa fa-phone"></i>
              <span>+880 1330-473873</span>
            </div>
            <div class="pharma-footer-contact-row">
              <i class="fa fa-envelope"></i>
              <span>info@aponindustries.com</span>
            </div>
            <div class="pharma-footer-contact-row">
              <i class="fa fa-clock-o"></i>
              <span>Sat – Thu: 9:00 AM – 9:00 PM</span>
            </div>
          </div>
        </div>

      </div>
    </div>

    {{-- Footer bottom bar --}}
    <div class="pharma-footer-bottom">
      <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
          <span>Copyright &copy; 2026 PharmaHouse. All rights reserved.</span>
          <span>Design &amp; Developed by <a href="https://versedsoft.com/" target="_blank" rel="noopener">Versedsoft</a></span>
        </div>
      </div>
    </div>
  </div>

</footer>
