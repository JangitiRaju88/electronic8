<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">
<!--<![endif]-->

<head>
  <meta charset="utf-8" />
  <title>Index Page</title>

  <meta name="author" content="themesflat.com" />
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1, maximum-scale=1" />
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
    .vision-mission-section {
      position: relative;
      padding: 100px 0;
      /* background:
    radial-gradient(circle at top left, rgba(37, 99, 235, 0.08), transparent 25%),
    radial-gradient(circle at bottom right, rgba(6, 182, 212, 0.08), transparent 28%),
    linear-gradient(180deg, #f8fbff 0%, #eef4fb 100%); */
      background: #f8fafc;
      overflow: hidden;
    }

    .vision-mission-head {
      max-width: 760px;
      margin: 0 auto 55px;
    }

    .vm-kicker {
      display: inline-block;
      padding: 8px 18px;
      border-radius: 999px;
      background: rgba(37, 99, 235, 0.08);
      border: 1px solid rgba(37, 99, 235, 0.14);
      color: #2563eb;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      margin-bottom: 16px;
    }



    .vision-mission-head p {
      font-size: 16px;
      line-height: 1.9;
      color: #667085;
      margin: 0;
    }

    .vm-card {
      position: relative;
      height: 100%;
      padding: 34px 28px;
      border-radius: 26px;
      background: rgba(255, 255, 255, 0.84);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid rgba(17, 24, 39, 0.06);
      box-shadow: 0 18px 45px rgba(15, 23, 42, 0.07);
      transition: all 0.35s ease;
      overflow: hidden;
    }

    .vm-card::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg,
          rgba(255, 255, 255, 0.18),
          transparent 70%);
      pointer-events: none;
    }

    .vm-card:hover {
      transform: translateY(-3px);
      /* box-shadow: 0 26px 55px rgba(37, 99, 235, 0.13); */
    }

    .vm-vision {
      border-top: 4px solid #2563eb;
    }

    .vm-mission {
      border-top: 4px solid #2563eb;
    }

    .vm-promise {
      border-top: 4px solid #2563eb;
    }

    .vm-icon {
      width: 66px;
      height: 66px;
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      color: #ffffff;
      box-shadow: 0 14px 30px rgba(37, 99, 235, 0.16);
    }

    .vm-vision .vm-icon {
      background: linear-gradient(135deg, #0f172a, #334155);
    }

    .vm-mission .vm-icon {
      background: linear-gradient(135deg, #0f172a, #334155);
    }

    .vm-promise .vm-icon {
      background: linear-gradient(135deg, #0f172a, #334155);
    }

    .vm-icon svg {
      width: 28px;
      height: 28px;
    }

 

    .vm-card p {
      font-size: 15px;
      line-height: 1.9;
      color: #667085;
      margin: 0;
    }

    @media (max-width: 991px) {
      .vision-mission-section {
        padding: 80px 0;
      }


    }

    @media (max-width: 767px) {
      .vision-mission-section {
        padding: 65px 0;
      }

      .vision-mission-head {
        margin-bottom: 35px;
      }


      .vision-mission-head p {
        font-size: 15px;
      }

      .vm-card {
        padding: 28px 22px;
      }

      .vm-card h3 {
        font-size: 22px;
      }
    }
  </style>
  <style>
    .about-electro-premium {
      position: relative;
      padding: 110px 0;
      overflow: hidden;
      background: #f2f2f2;
      /* background:
          radial-gradient(circle at top left, rgba(37, 99, 235, 0.10), transparent 24%),
          radial-gradient(circle at bottom right, rgba(6, 182, 212, 0.10), transparent 28%),
          linear-gradient(180deg, #f9fcff 0%, #edf5ff 100%);
      } */

      .about-electro-visual-wrap {
        position: relative;
        padding: 30px;
      }

      .about-electro-shape {
        position: absolute;
        border-radius: 50%;
        filter: blur(10px);
        z-index: 0;
      }

      /* .shape-one {
        width: 180px;
        height: 180px;
        background: rgba(37, 99, 235, 0.12);
        top: 0;
        left: 0;
      }

      .shape-two {
        width: 220px;
        height: 220px;
        background: rgba(6, 182, 212, 0.12);
        bottom: 20px;
        right: 10px;
      } */

      .about-electro-main-image {
        position: relative;
        z-index: 2;
        border-radius: 34px;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.70);
        border: 1px solid rgba(37, 99, 235, 0.08);
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.08);
      }

      .about-electro-main-image img {
        width: 100%;
        height: 560px;
        object-fit: cover;
        display: block;
      }

      .about-electro-mini-card {
        position: absolute;
        z-index: 3;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 18px;
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(37, 99, 235, 0.08);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        backdrop-filter: blur(10px);
        border-radius: 18px;
        min-width: 240px;
      }

      .card-one {
        top: 55px;
        left: -10px;
      }

      .card-two {
        bottom: 55px;
        right: -10px;
      }

      .mini-card-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #dbeafe, #cffafe);
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .mini-card-icon svg {
        width: 24px;
        height: 24px;
      }

      .about-electro-mini-card h6 {
        font-size: 17px;
        font-weight: 600;
        color: #111827;
        margin-bottom: 3px;
      }

      .about-electro-mini-card p {
        margin: 0;
        font-size: 13px;
        color: #667085;
        line-height: 1.6;
      }

      .about-electro-content-wrap {
        padding-left: 10px;
      }

      .about-electro-badge {
        display: inline-block;
        padding: 8px 18px;
        border-radius: 999px;
        background: rgba(37, 99, 235, 0.08);
        border: 1px solid rgba(37, 99, 235, 0.12);
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        margin-bottom: 18px;
      }

      .about-electro-content-wrap h2 {
        font-size: 46px;
        line-height: 1.18;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 18px;
      }

      .about-electro-content-wrap h2 span {
        background: linear-gradient(90deg, #2563eb, #06b6d4);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
      }

      .about-electro-desc {
        font-size: 16px;
        line-height: 1.9;
        color: #667085;
        margin-bottom: 14px;
      }

      .about-electro-feature-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-top: 30px;
      }

      .about-electro-feature-box {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 18px;
        border-radius: 22px;
        background: rgba(255, 255, 255, 0.75);
        border: 1px solid rgba(37, 99, 235, 0.08);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.05);
        transition: all 0.3s ease;
      }

      .about-electro-feature-box:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 34px rgba(37, 99, 235, 0.10);
      }

      .feature-icon-wrap {
        width: 48px;
        height: 48px;
        min-width: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e0f2fe, #dbeafe);
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .feature-icon-wrap svg {
        width: 22px;
        height: 22px;
      }

      .about-electro-feature-box h5 {
        font-size: 17px;
        font-weight: 600;
        color: #111827;
        margin-bottom: 4px;
      }

      .about-electro-feature-box p {
        margin: 0;
        font-size: 13.5px;
        line-height: 1.7;
        color: #667085;
      }

      .about-electro-btn-wrap {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        margin-top: 32px;
      }

      .about-electro-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 52px;
        padding: 0 24px;
        border-radius: 14px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
      }

      .about-electro-btn.primary-btn {
        background: linear-gradient(135deg, #2563eb, #06b6d4);
        color: #fff;
        box-shadow: 0 14px 30px rgba(37, 99, 235, 0.18);
      }

      .about-electro-btn.primary-btn:hover {
        color: #fff;
        transform: translateY(-3px);
      }

      .about-electro-btn.secondary-btn {
        background: rgba(255, 255, 255, 0.82);
        border: 1px solid rgba(37, 99, 235, 0.10);
        color: #2563eb;
      }

      .about-electro-btn.secondary-btn:hover {
        transform: translateY(-3px);
        color: #2563eb;
      }

      @media (max-width: 1199px) {
        .about-electro-content-wrap h2 {
          font-size: 40px;
        }

        .about-electro-main-image img {
          height: 500px;
        }
      }

      @media (max-width: 991px) {
        .about-electro-premium {
          padding: 85px 0;
        }

        .about-electro-content-wrap {
          padding-left: 0;
        }

        .about-electro-content-wrap h2 {
          font-size: 34px;
        }

        .about-electro-feature-grid {
          grid-template-columns: 1fr 1fr;
        }

        .card-one {
          left: 10px;
        }

        .card-two {
          right: 10px;
        }
      }

      @media (max-width: 767px) {
        .about-electro-premium {
          padding: 65px 0;
        }

        .about-electro-visual-wrap {
          padding: 0;
        }

        .about-electro-main-image img {
          height: 360px;
        }

        .about-electro-content-wrap h2 {
          font-size: 28px;
        }

        .about-electro-desc {
          font-size: 15px;
        }

        .about-electro-feature-grid {
          grid-template-columns: 1fr;
        }

        .about-electro-mini-card {
          position: static;
          margin-top: 14px;
          min-width: auto;
        }

        .about-electro-btn-wrap {
          flex-direction: column;
        }

        .about-electro-btn {
          width: 100%;
        }
      }
  </style>
  <style>
    .electro-showcase-section {
      background: #fffaf7;
    }

    .electro-showcase-title {
      font-size: 42px;
      font-weight: 700;
      line-height: 1.2;
      color: #1e1e1e;
      margin-bottom: 12px;
    }

    .electro-showcase-subtitle {
      font-size: 16px;
      line-height: 1.8;
      color: #666;
      max-width: 700px;
      margin: 0 auto;
    }

    .electro-showcase-card {
      position: relative;
      overflow: hidden;
      border-radius: 24px;
      height: 460px;
      box-shadow: 0 14px 40px rgba(0, 0, 0, 0.08);
    }

    .electro-showcase-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.6s ease;
    }

    .electro-showcase-card:hover img {
      transform: scale(1.08);
    }

    .electro-showcase-overlay {
      position: absolute;
      left: 0;
      bottom: 0;
      width: 100%;
      padding: 28px 22px 22px;
      background: linear-gradient(to top,
          rgba(0, 0, 0, 0.82),
          rgba(0, 0, 0, 0.1));
      color: #fff;
    }

    .electro-showcase-tag {
      display: inline-block;
      font-size: 12px;
      letter-spacing: 1px;
      text-transform: uppercase;
      border: 1px solid rgba(255, 255, 255, 0.35);
      padding: 6px 12px;
      border-radius: 50px;
      margin-bottom: 14px;
    }

    .electro-showcase-overlay h4 {
      font-size: 25px;
      font-weight: 500;
      margin-bottom: 10px;
      line-height: 1.3;
      color: #fff;
    }

    .electro-showcase-overlay p {
      font-size: 14px;
      line-height: 1.7;
      margin: 0;
      color: rgba(255, 255, 255, 0.88);
    }

    @media (max-width: 991px) {
      .electro-showcase-title {
        font-size: 34px;
      }

      .electro-showcase-card {
        height: 400px;
      }
    }

    @media (max-width: 767px) {
      .electro-showcase-title {
        font-size: 28px;
      }

      .electro-showcase-subtitle {
        font-size: 14px;
        line-height: 1.7;
      }

      .electro-showcase-card {
        height: 340px;
        border-radius: 18px;
      }

      .electro-showcase-overlay {
        padding: 20px 16px 16px;
      }

      .electro-showcase-overlay h4 {
        font-size: 20px;
      }

      .electro-showcase-overlay p {
        font-size: 13px;
        line-height: 1.6;
      }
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
          <h4 class="title">About us</h4>
          <div class="breadcrumb-list">
            <a class="breadcrumb-item" href="index.php">Home</a>
            <div class="breadcrumb-item dot"><span></span></div>
            <div class="breadcrumb-item current">About us</div>
          </div>
        </div>
      </div>
    </section>

    <section class="flat-spacing-3">
  <div class="container">
    <div class="row">
      
      <div class="col-xl-6 col-md-6">
        <div class="image radius-16 overflow-hidden w-100 h-100">
          <img src="images/company/about-us2.png" data-src="images/company/about-us2.png" alt="Our story" class="w-100 h-100 object-fit-cover ls-is-cached lazyloaded">
        </div>
      </div>

      <div class="col-xl-6 col-md-6">
        <ul class="list-esd d-md-flex flex-md-column justify-content-md-center h-100">
          <li class="item">
            
            <h2 class="featured-categories-title mt-10 section-title">
              Our Journey Towards Smarter Living
            </h2>

            <p class="text-md text-main">
              What started as a simple idea to make everyday technology more accessible has grown into a platform that connects people with smarter, more efficient living solutions. We believe that technology should not only solve problems but also enhance the way you live, work, and experience comfort.
            </p>

            <p class="text-md text-main">
              Over time, we have carefully built a collection of trusted electronics and home solutions that combine innovation, reliability, and style. Our focus has always been on delivering value, quality, and a seamless shopping experience that customers can rely on.
            </p>

            <p class="text-md text-main">
              Today, we continue to evolve with one goal in mind — to bring smarter living into every home through thoughtfully chosen technology and a customer-first approach.
            </p>

            <div class="why-premium-actions">
              <a href="#" class="tf-btn btn-dark2 animate-btn">Discover Our Collection</a>
            </div>

          </li>
        </ul>
      </div>

    </div>
  </div>
</section>
    <section class="vision-mission-section">
      <div class="container">
        <div class="vision-mission-head text-center">
          <!-- <span class="vm-kicker">our foundation</span> -->
          <h2 class="featured-categories-title mt-10 section-title">
            Driven by Innovation, Built on Trust
          </h2>
          <p>
            We combine technology, quality, and customer-first service to
            create a smarter shopping experience for modern lifestyles.
          </p>
        </div>

        <div class="row g-4">
          <!-- Vision -->
          <div class="col-lg-4 col-md-6">
            <div class="vm-card vm-vision">
              <div class="vm-icon">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z" />
                  <circle cx="12" cy="12" r="3" />
                </svg>
              </div>
              <h3 class="why-premium-card-title">Our Vision</h3>
              <p>
                To shape the future of smart living by making innovative,
                reliable, and high-performance electronics accessible for
                every modern home.
              </p>
            </div>
          </div>

          <!-- Mission -->
          <div class="col-lg-4 col-md-6">
            <div class="vm-card vm-mission">
              <div class="vm-icon">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  xmlns="http://www.w3.org/2000/svg">
                  <path d="M12 3l7 7-7 11-7-11 7-7z" />
                  <circle cx="12" cy="10" r="2.5" />
                </svg>
              </div>
              <h3 class="why-premium-card-title">Our Mission</h3>
              <p>
                To deliver quality electronics, seamless shopping, and
                dependable customer support that create real value and
                long-term satisfaction.
              </p>
            </div>
          </div>

          <!-- Promise -->
          <div class="col-lg-4 col-md-6">
            <div class="vm-card vm-promise">
              <div class="vm-icon">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.8"
                  xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M12 3l7 3v5c0 5-3.5 8-7 10-3.5-2-7-5-7-10V6l7-3z" />
                  <path d="M9 12l2 2 4-4" />
                </svg>
              </div>
              <h3 class="why-premium-card-title">Our Promise</h3>
              <p>
                To offer genuine products, fair pricing, and a premium buying
                experience backed by trust, service, and lasting performance.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="why-premium-section">
      <div class="container">
        <div class="why-premium-wrap">
          <div class="why-premium-grid">
            <!-- Left -->
            <div class="why-premium-left">
              <div>
                <span class="why-premium-kicker">
                  ★ Trusted Shopping Experience
                </span>

                <h2 class="featured-categories-title mt-10 section-title">
                  Why Choose Us
                </h2>

                <p class="why-premium-text">
                  Discover a smarter way to shop with carefully curated
                  products, dependable service, and a premium buying
                  experience designed for modern lifestyles. From trusted
                  brands to seamless support, every detail is built to give
                  your home the upgrade it deserves.
                </p>

                <div class="why-premium-actions">
                  <a href="#" class="tf-btn btn-dark2 animate-btn">Explore Collection</a>
                  <a href="#" class="why-premium-btn secondary">Learn More</a>
                </div>
              </div>

              <div class="why-premium-mini">
                <span class="why-premium-mini-icon">
                  <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M12 3l7 3v5c0 5-3.5 8-7 10-3.5-2-7-5-7-10V6l7-3z" />
                    <path d="M9 12l2 2 4-4" />
                  </svg>
                </span>
                <span>Authentic products, better value, reliable delivery, and
                  customer-first service — all in one premium platform.</span>
              </div>
            </div>

            <!-- Right -->
            <div class="why-premium-right">
              <div class="why-premium-card">
                <div class="why-premium-icon">
                  <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M12 3l7 3v5c0 5-3.5 8-7 10-3.5-2-7-5-7-10V6l7-3z" />
                    <path d="M9 12l2 2 4-4" />
                  </svg>
                </div>
                <h3 class="why-premium-card-title">Genuine Brand Products</h3>
                <p class="why-premium-card-text">
                  We bring authentic electronics and appliances from trusted
                  names so you shop with total confidence.
                </p>
              </div>

              <div class="why-premium-card">
                <div class="why-premium-icon">
                  <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    xmlns="http://www.w3.org/2000/svg">
                    <rect x="4" y="5" width="16" height="14" rx="2" />
                    <path d="M8 9h8M8 13h5" />
                  </svg>
                </div>
                <h3 class="why-premium-card-title">
                  Easy EMI & Smart Pricing
                </h3>
                <p class="why-premium-card-text">
                  Flexible payment options and competitive pricing help you
                  upgrade your lifestyle without compromise.
                </p>
              </div>

              <div class="why-premium-card">
                <div class="why-premium-icon">
                  <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 7h11v8H3z" />
                    <path d="M14 10h3l3 3v2h-6z" />
                    <circle cx="7" cy="17" r="2" />
                    <circle cx="17" cy="17" r="2" />
                  </svg>
                </div>
                <h3 class="why-premium-card-title">
                  Fast & Reliable Delivery
                </h3>
                <p class="why-premium-card-text">
                  Timely shipping, smooth order handling, and dependable
                  service from checkout to doorstep.
                </p>
              </div>

              <div class="why-premium-card">
                <div class="why-premium-icon">
                  <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 6v6l4 2" />
                    <circle cx="12" cy="12" r="9" />
                  </svg>
                </div>
                <h3 class="why-premium-card-title">
                  Support That Stays With You
                </h3>
                <p class="why-premium-card-text">
                  From product guidance to post-purchase help, our team
                  ensures a smooth premium experience.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="electro-showcase-section py-5">
      <div class="container">
        <div class="row mb-4 text-center">
          <div class="col-lg-7 mx-auto">
            <h2 class="featured-categories-title mt-10 section-title">
              Explore Electronics That Fit Your Lifestyle
            </h2>
          </div>
        </div>

        <div class="row g-4">
          <!-- Card 1 -->
          <div class="col-md-6 col-lg-4">
            <div class="electro-showcase-card">
              <img
                src="images/new-images/about-gallery1.png"
                alt="Smart Gadgets" />
              <div class="electro-showcase-overlay">
                <span class="electro-showcase-tag">Smart Collection</span>
                <h4>Latest Gadgets & Devices</h4>
                <p>
                  Explore stylish, innovative, and high-performance
                  electronics for daily use.
                </p>
              </div>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="col-md-6 col-lg-4">
            <div class="electro-showcase-card">
              <img
                src="images/new-images/about-gallery2.png"
                alt="Fast Delivery" />
              <div class="electro-showcase-overlay">
                <span class="electro-showcase-tag">Reliable Service</span>
                <h4>Fast & Secure Delivery</h4>
                <p>
                  Seamless order handling with safe packaging and quick
                  doorstep delivery.
                </p>
              </div>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="col-md-12 col-lg-4">
            <div class="electro-showcase-card">
              <img
                src="images/new-images/about-gallery3.png"
                alt="Smart Home Electronics" />
              <div class="electro-showcase-overlay">
                <span class="electro-showcase-tag">Modern Living</span>
                <h4>Home & Smart Electronics</h4>
                <p>
                  Upgrade your lifestyle with smart appliances and trusted
                  electronic solutions.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php
    include 'testimonial.php'
    ?>
    <?php
    include 'contact-form.php'
    ?>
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