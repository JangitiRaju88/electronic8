<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
  .elec-footer {
    position: relative;
    background: linear-gradient(180deg, #0b0f19 0%, #06080f 100%);
    color: #cfd6e4;
    overflow: hidden;
    padding-top: 80px;
    border-top: 1px solid rgba(255, 255, 255, 0.06);
  }

  .elec-footer::before {
    content: "";
    position: absolute;
    top: -120px;
    left: -120px;
    width: 320px;
    height: 320px;
    background: rgba(0, 183, 255, 0.12);
    border-radius: 50%;
    filter: blur(120px);
    pointer-events: none;
  }

  .elec-footer::after {
    content: "";
    position: absolute;
    right: -100px;
    bottom: -80px;
    width: 280px;
    height: 280px;
    background: rgba(0, 255, 200, 0.08);
    border-radius: 50%;
    filter: blur(120px);
    pointer-events: none;
  }

  .elec-footer-top {
    position: relative;
    z-index: 2;
    padding-bottom: 45px;
  }

  .elec-footer-widget h4 {
    font-size: 22px;
    font-weight: 500;
    color: #ffffff;
    margin-bottom: 24px;
    position: relative;
  }

  .elec-footer-widget h4::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -8px;
    width: 38px;
    height: 2px;
    background: linear-gradient(90deg, #00b7ff, #00ffd0);
    border-radius: 10px;
  }

  .elec-footer-logo {
    display: inline-block;
    font-size: 30px;
    font-weight: 800;
    color: #ffffff;
    text-decoration: none;
    margin-bottom: 18px;
    letter-spacing: 0.5px;
  }

  .elec-footer-logo span {
    color: #00b7ff;
  }

  .elec-footer-about p {
    font-size: 15px;
    line-height: 1.9;
    color: #aeb8cc;
    margin-bottom: 24px;
    max-width: 320px;
  }

  .elec-footer-widget ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .elec-footer-widget ul li {
    margin-bottom: 12px;
    font-size: 15px;
    color: #b8c2d3;
  }

  .elec-footer-widget ul li a {
    color: #b8c2d3;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
  }

  .elec-footer-widget ul li a:hover {
    color: #00b7ff;
    padding-left: 6px;
  }

  .elec-socials {
    display: flex;
    gap: 12px;
  }

  .elec-socials a {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    text-decoration: none;
    transition: all 0.35s ease;
    font-size: 16px;
  }

  .elec-socials a:hover {
    transform: translateY(-4px);
    background: rgba(255, 255, 255, 0.12);
  }

  /* Original brand colors only on hover */
  .elec-socials a.facebook:hover {
    color: #1877f2;
  }

  .elec-socials a.instagram:hover {
    color: #e4405f;
  }

  .elec-socials a.twitter:hover {
    color: #000000;
    background: #ffffff;
  }

  .elec-socials a.linkedin:hover {
    color: #0a66c2;
  }

  .elec-contact-info li {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    line-height: 1.7;
  }

  .elec-contact-info li i {
    color: #00b7ff;
    font-size: 16px;
    margin-top: 3px;
  }

  .elec-footer-bottom {
    position: relative;
    z-index: 2;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    padding: 22px 0;
  }

  .elec-footer-bottom p {
    margin: 0;
    font-size: 14px;
    color: #97a3ba;
  }

  .elec-payment-icons {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    flex-wrap: wrap;
  }

  .elec-payment-icons span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 72px;
    height: 36px;
    padding: 0 14px;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 500;
    color: #dce6f5;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
  }

  @media (max-width: 991px) {
    .elec-footer {
      padding-top: 65px;
    }
  }

  @media (max-width: 767px) {
    .elec-footer {
      padding-top: 55px;
    }

    .elec-footer-logo {
      font-size: 26px;
    }

    .elec-footer-widget h4 {
      font-size: 17px;
      margin-bottom: 20px;
    }

    .elec-footer-about p,
    .elec-footer-widget ul li {
      font-size: 14px;
    }

    .elec-footer-bottom p {
      text-align: center;
    }

    .elec-payment-icons {
      justify-content: center;
    }
  }
</style>

<footer class="elec-footer">
  <div class="container">
    <div class="elec-footer-top">
      <div class="row g-4">

        <!-- About -->
        <div class="col-lg-4 col-md-6">
          <div class="elec-footer-widget elec-footer-about">
          <a href="index.php"><h3 class="mb-2 text-light">Logo</h3></a>
            <p>
              Your trusted destination for premium electronics, smart gadgets,
              accessories, and reliable tech solutions — all in one place.
            </p>

            <div class="elec-socials">
              <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
              <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
              <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
              <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
            </div>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="col-lg-2 col-md-6 col-6">
          <div class="elec-footer-widget">
            <h4>Quick Links</h4>
            <ul>
              <li><a href="index.php">Home</a></li>
              <li><a href="about-us.php">About Us</a></li>
              <li><a href="#">Shop By Category</a></li>
              <li><a href="#">Our Brands</a></li>

              <li><a href="#">Contact</a></li>
            </ul>
          </div>
        </div>

        <!-- Categories -->
        <div class="col-lg-2 col-md-6 col-6">
          <div class="elec-footer-widget">
            <h4>Categories</h4>
            <ul>
              <li><a href="#">Laptops</a></li>
              <li><a href="#">Mobiles</a></li>
              <li><a href="#">Headphones</a></li>
              <li><a href="#">Smart Watches</a></li>
              <li><a href="#">Accessories</a></li>
            </ul>
          </div>
        </div>

        <!-- Support -->
        <div class="col-lg-2 col-md-6 col-6">
          <div class="elec-footer-widget">
            <h4>Support</h4>
            <ul>
              <li><a href="#">Help Center</a></li>
              <li><a href="#">Shipping Info</a></li>
              <li><a href="#">Returns</a></li>
              <li><a href="#">Warranty</a></li>
              <li><a href="#">Privacy Policy</a></li>
            </ul>
          </div>
        </div>

        <!-- Contact -->
        <div class="col-lg-2 col-md-6">
          <div class="elec-footer-widget">
            <h4>Contact</h4>
            <ul class="elec-contact-info">
              <li><i class="bi bi-geo-alt"></i> Hyderabad, India</li>
              <li><i class="bi bi-telephone"></i> +91 98765 43210</li>
              <li><i class="bi bi-envelope"></i> info@electrohub.com</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom -->
    <div class="elec-footer-bottom">
      <div class="row align-items-center g-3">
        <div class="col-md-6">
          <p>© 2026 Electronics. All Rights Reserved.</p>
        </div>
        <div class="col-md-6">
          <div class="elec-payment-icons">
            <span>Visa</span>
            <span>Mastercard</span>
            <span>UPI</span>
            <span>PayPal</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>