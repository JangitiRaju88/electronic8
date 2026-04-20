<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">
  <!--<![endif]-->

  <head>
    <meta charset="utf-8" />
    <title>Index Page</title>

    <meta name="author" content="themesflat.com" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, maximum-scale=1"
    />
    <meta name="description" content="" />

    <!-- font -->
    <link rel="stylesheet" href="fonts/fonts.css" />
    <link rel="stylesheet" href="fonts/font-icons.css" />
    <!-- css -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/swiper-bundle.min.css" />
    <link rel="stylesheet" href="css/animate.css" />
    <link rel="stylesheet" type="text/css" href="css/styles.css" />

    <!-- Favicon and Touch Icons  -->
    <link rel="shortcut icon" href="" />
    <link rel="apple-touch-icon-precomposed" href="" />

    <style>
      .ht-contact-section-info {
        position: relative;
      }

      .info-box2 {
        background: #f8fafc;
        border: 1px solid rgba(30, 58, 138, 0.08);
        border-radius: 22px;
        padding: 38px 28px 32px;
        margin-bottom: 30px;
        text-align: center;
        height: 100%;
        min-height: 260px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;

        transition: all 0.4s ease;
      }

      .info-box2 .icon {
        width: 78px;
        height: 78px;
        background: linear-gradient(135deg, #1e3a8a, #1e3a8a);
        border-radius: 50%;
        font-size: 32px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;

        transition: all 0.4s ease;
      }

      .info-box2 .info-content {
        width: 100%;
      }

      .info-box2 address,
      .info-box2 p,
      .info-box2 a {
        font-size: 16px;
        line-height: 1.8;
        color: #475569;
        margin: 0;
        text-decoration: none;
        word-break: break-word;
        transition: all 0.3s ease;
      }

      .info-box2 address {
        font-style: normal;
      }

      @media (max-width: 991px) {
        .info-box2 {
          min-height: 230px;
          padding: 30px 22px;
        }

        .info-box2 .section-title {
          font-size: 21px;
        }
      }

      @media (max-width: 767px) {
        .info-box2 {
          min-height: auto;
          padding: 28px 20px;
          border-radius: 18px;
        }

        .info-box2 .icon {
          width: 70px;
          height: 70px;
          font-size: 28px;
        }

        .info-box2 .section-title {
          font-size: 20px;
        }

        .info-box2 address,
        .info-box2 p,
        .info-box2 a {
          font-size: 15px;
          line-height: 1.7;
        }
      }
      .section-title {
        font-size: 23px;
        line-height: 44px;
        letter-spacing: -0.02em;
      }
    </style>
  </head>

  <body>
    <!-- Scroll Top -->
    <button id="goTop">
      <span class="border-progress"></span>
      <span class="icon icon-arrow-right"></span>
    </button>

    <div id="wrapper">
      <?php
        include 'header.php';
        ?>
      <!-- Title Page -->
      <section class="tf-page-title">
        <div class="container">
          <div class="box-title text-center">
            <h4 class="title">Contact Us</h4>
            <div class="breadcrumb-list">
              <a class="breadcrumb-item" href="index.php">Home</a>
              <div class="breadcrumb-item dot"><span></span></div>
              <div class="breadcrumb-item current">Contact Us</div>
            </div>
          </div>
        </div>
      </section>
      <!-- /Title Page -->
      <div
        class="ht-contact-section-info pt-140 pt-lg-100 pb-30 pb-lg-20 mt-5 mb-5"
      >
        <div class="container custom-container-1430">
          <div class="row justify-content-center g-4">
            <div class="col-xl-4 col-lg-6 col-md-6">
              <div class="info-box2">
                <div class="icon">
                  <i class="bi bi-geo-alt-fill"></i>
                </div>
                <div class="info-content">
                  <h3 class="section-title">Our Address</h3>
                  <address>Saidabad, Hyderabad.</address>
                </div>
              </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6">
              <div class="info-box2">
                <div class="icon">
                  <i class="bi bi-telephone-fill"></i>
                </div>
                <div class="info-content">
                  <h3 class="section-title">Phone Number</h3>
                  <p><a href="tel:+919123456789">+91 9123456789</a></p>
                </div>
              </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6">
              <div class="info-box2">
                <div class="icon">
                  <i class="bi bi-envelope-fill"></i>
                </div>
                <div class="info-content">
                  <h3 class="section-title">Email Address</h3>
                  <p>
                    <a href="mailto:support@example.com">
                      support@example.com
                    </a>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <section class="s-contact flat-spacing-13">
        <div class="container">
          <div class="wg-map">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d243647.34203469747!2d78.24323295399326!3d17.41228101608658!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb99daeaebd2c7%3A0xae93b78392bafbc2!2sHyderabad%2C%20Telangana!5e0!3m2!1sen!2sin!4v1773739207495!5m2!1sen!2sin"
              width="100%"
              height="450"
              style="border-radius: 20px;"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="content-left">
                <div class="title fw-medium display-md-2">Contact Us</div>
                <p class="sub-title text-main">
                  Have a question? Please contact us using the customer support
                  <br />
                  channels below.
                </p>
                <ul class="contact-list">
                  <li>
                    <p>
                      Address:
                      <a
                        class="link"
                        href="https://www.google.com/maps?q=15Yarranst,Punchbowl,NSW,Australia"
                        target="_blank"
                      >
                      Saidabad, Hyderabad.
                      </a>
                    </p>
                  </li>
                  <li>
                    <p>
                      Phone number:
                      <a class="link" href="tel:+91 9123456789"> +91 9123456789 </a>
                    </p>
                  </li>
                  <li>
                    <p>
                      Email:
                      <a class="link" href="mailto:contact@vineta.com">
                        support@example.com
                      </a>
                    </p>
                  </li>

                </ul>
                <ul class="tf-social-icon style-large">
                  <li>
                    <a
                      href="https://www.facebook.com/"
                      class="social-item social-facebook"
                    >
                      <i class="icon icon-fb"></i>
                    </a>
                  </li>
                  <li>
                    <a
                      href="https://www.instagram.com/"
                      class="social-item social-instagram"
                    >
                      <i class="icon icon-instagram"></i>
                    </a>
                  </li>
                  <li>
                    <a href="https://x.com/" class="social-item social-x">
                      <i class="icon icon-x"></i>
                    </a>
                  </li>
                  <li>
                    <a
                      href="https://www.snapchat.com/"
                      class="social-item social-snapchat"
                      ><i class="icon icon-snapchat"></i
                    ></a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="content-right">
                <div class="title fw-medium display-md-2">Get In Touch</div>
                <p class="sub-title text-main">
                  Please submit all general enquiries in the contact form below
                  and we look forward to hearing from you soon.
                </p>
                <div class="form-contact-wrap">
                  <form
                    method="post"
                    class="form-default"
                    id="contactform"
                    action="./contact/contact-process.php"
                  >
                    <div class="wrap">
                      <div class="cols">
                        <fieldset>
                          <label for="name">Your name*</label>
                          <input
                            name="name"
                            id="name"
                            class="radius-8"
                            type="text"
                            required
                          />
                        </fieldset>
                        <fieldset>
                          <label for="email">Your email*</label>
                          <input
                            name="email"
                            id="email"
                            class="radius-8"
                            type="email"
                            required
                          />
                        </fieldset>
                      </div>
                      <div class="cols">
                        <fieldset class="textarea">
                          <label for="message">Message*</label>
                          <textarea
                            name="message"
                            id="message"
                            required
                            class="radius-8"
                          ></textarea>
                        </fieldset>
                      </div>
                      <div class="button-submit send-wrap">
                        <button class="tf-btn animate-btn" type="submit">
                          Send
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- /Contact -->

      <!-- Footer -->
      <?php
        include 'footer.php'
        ?>
      <!-- /Footer -->
    </div>

    <!-- Javascript -->
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/swiper-bundle.min.js"></script>
    <script src="js/carousel.js"></script>
    <script src="js/bootstrap-select.min.js"></script>
    <script src="js/lazysize.min.js"></script>
    <script src="js/count-down.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/multiple-modal.js"></script>

    <script src="js/main.js"></script>
  </body>
</html>
