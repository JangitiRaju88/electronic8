<style>
    .custom-header {
        background: #f7f7f7;
        border-bottom: 1px solid #e5e5e5;
        padding: 14px 0;
        position: relative;
        z-index: 9999;
    }

    .custom-header-inner {
        display: flex;
        align-items: center;
        gap: 28px;
    }

    .custom-header-logo {
        flex: 0 0 auto;
    }

    .custom-header-logo img {
        max-height: 42px;
        width: auto;
        display: block;
    }

    .custom-header-nav {
        flex: 0 0 auto;
    }

    .custom-header-nav > ul {
        margin: 0;
        padding: 0;
        list-style: none;
        display: flex;
        align-items: center;
        gap: 34px;
    }

    .custom-header-nav > ul > li {
        position: relative;
    }

    .custom-header-nav > ul > li > a {
        color: #222;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 12px 0;
        white-space: nowrap;
        transition: 0.3s ease;
    }

    .custom-header-nav > ul > li > a:hover {
        color: #e53935;
    }

    .arrow {
        line-height: 1;
        font-size: 11px;
    }

    .custom-header-search {
        flex: 1;
        max-width: 520px;
        margin-left: auto;
    }

    .search-box {
        position: relative;
        width: 100%;
    }

    .search-box input {
        width: 100%;
        height: 54px;
        border: 1px solid #d9d9d9;
        border-radius: 40px;
        padding: 0 20px 0 50px;
        background: #fff;
        outline: none;
        box-shadow: none;
    }

    .search-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #666;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .has-dropdown {
        position: relative;
    }

    .has-dropdown::after {
        content: "";
        position: absolute;
        left: 0;
        top: 100%;
        width: 100%;
        height: 14px;
        background: transparent;
    }

    .dropdown-menu-custom {
        position: absolute;
        top: 100%;
        left: 0;
        min-width: 230px;
        background: #fff;
        border: 1px solid #ececec;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
        padding: 10px 0;
        margin-top: 8px;
        list-style: none;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transform: translateY(8px);
        transition: all 0.25s ease;
        pointer-events: none;
    }

    .dropdown-menu-custom li {
        width: 100%;
    }

    .dropdown-menu-custom li a {
        display: block;
        width: 100%;
        padding: 12px 18px;
        text-decoration: none;
        color: #222;
        font-weight: 500;
        white-space: nowrap;
        transition: 0.3s ease;
    }

    .dropdown-menu-custom li a:hover {
        background: #f8f8f8;
        color: #e53935;
    }

    .has-dropdown:hover .dropdown-menu-custom {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
        pointer-events: auto;
    }

    .custom-header-right {
        flex: 0 0 auto;
    }

    .custom-header-right .tf-btn,
    .custom-header-right .business-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 52px;
        padding: 0 28px;
        border-radius: 40px;
        white-space: nowrap;
    }

    .mobile-toggle {
        display: none;
        width: 42px;
        height: 42px;
        border: none;
        background: transparent;
        padding: 0;
        flex-direction: column;
        justify-content: center;
        gap: 5px;
    }

    .mobile-toggle span {
        display: block;
        width: 24px;
        height: 2px;
        background: #222;
        border-radius: 2px;
    }

    .mobile-nav {
        display: none;
        background: #fff;
        border-top: 1px solid #eee;
        padding: 0 20px 20px;
    }

    .mobile-nav.active {
        display: block;
    }

    .mobile-nav ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .mobile-nav ul li {
        border-bottom: 1px solid #f1f1f1;
    }

    .mobile-nav > ul > li > a:not(.mobile-btn-small),
    .mobile-dropdown-toggle {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
        text-decoration: none;
        color: #222;
        font-weight: 600;
        background: transparent;
        border: none;
        text-align: left;
    }

    .mobile-submenu {
        display: none;
        padding-bottom: 10px;
    }

    .mobile-submenu li {
        border-bottom: none;
    }

    .mobile-submenu li a {
        display: block;
        padding: 10px 0 10px 14px;
        font-weight: 500;
        color: #555;
        text-decoration: none;
    }

    .mobile-dropdown.active .mobile-submenu {
        display: block;
    }

    .mobile-btn-wrap {
        border-bottom: none !important;
        padding-top: 14px;
    }

    .mobile-btn-small {
        width: auto !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        padding: 10px 22px !important;
        border-radius: 30px !important;
        min-height: auto !important;
        white-space: nowrap;
    }

    @media (max-width: 1199px) {
        .custom-header-inner {
            flex-wrap: wrap;
            gap: 14px;
        }

        .custom-header-nav {
            display: none;
        }

        .mobile-toggle {
            display: flex;
            order: 1;
        }

        .custom-header-logo {
            order: 2;
        }

        .custom-header-right {
            order: 3;
            margin-left: auto;
        }

        .custom-header-search {
            order: 4;
            flex: 0 0 100%;
            max-width: 100%;
            margin-left: 0;
        }
    }

    @media (max-width: 767px) {
        .custom-header {
            padding: 10px 0;
        }

        .custom-header-inner {
            gap: 10px;
        }

        .custom-header-logo img {
            max-height: 34px;
        }

        .custom-header-right .tf-btn,
        .custom-header-right .business-btn {
            height: 42px;
            padding: 0 16px;
        }

        .search-box input {
            height: 46px;
            padding: 0 16px 0 44px;
            border-radius: 30px;
        }

        .search-icon {
            left: 16px;
        }
    }

    @media (max-width: 575px) {
        .custom-header-right {
            display: none;
        }

        .custom-header-logo {
            flex: 1;
        }

        .custom-header-search {
            flex: 0 0 100%;
        }
    }
</style>

<header class="custom-header">
    <div class="container">
        <div class="custom-header-inner">

            <!-- Mobile Toggle -->
            <button class="mobile-toggle" id="mobileToggle" aria-label="Open Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Logo -->
            <div class="custom-header-logo">
                <!-- <a href="index.php">
                    <img src="images/logo/logo.svg" alt="Logo">
                </a> -->
              <a href="index.php"><h3>Logo</h3></a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="custom-header-nav">
                <ul>
                    <li class="has-dropdown">
                        <a href="javascript:void(0);">Shop by Category <span class="arrow">&#9662;</span></a>
                        <ul class="dropdown-menu-custom">
                            <li><a href="#">Fans</a></li>
                            <li><a href="#">Lights</a></li>
                            <li><a href="#">Switches</a></li>
                            <li><a href="#">Wires</a></li>
                            <li><a href="#">Appliances</a></li>
                        </ul>
                    </li>
                    <li><a href="#">See Our Brands</a></li>
                    <li><a href="contact-us.php">Support</a></li>
                </ul>
            </nav>

            <!-- Search -->
            <div class="custom-header-search">
                <form action="#" method="get">
                    <div class="search-box">
                        <span class="search-icon">
                            <i class="icon icon-search"></i>
                        </span>
                        <input type="text" name="search" placeholder="Search Products">
                    </div>
                </form>
            </div>
            <!-- Desktop Button -->
            <div class="custom-header-right">
                <a href="" class="tf-btn btn-dark2 animate-btn">Shop Now</a>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="mobile-nav" id="mobileNav">
        <ul>
            <li class="mobile-dropdown">
                <button type="button" class="mobile-dropdown-toggle">
                    Shop by Category <span class="mobile-plus">+</span>
                </button>
                <ul class="mobile-submenu">
                    <li><a href="#">Fans</a></li>
                    <li><a href="#">Lights</a></li>
                    <li><a href="#">Switches</a></li>
                    <li><a href="#">Wires</a></li>
                    <li><a href="#">Appliances</a></li>
                </ul>
            </li>

            <li><a href="#">See Our Brands</a></li>
            <li><a href="#">Support</a></li>

            <li class="mobile-btn-wrap">
                <a href="" class="tf-btn btn-dark2 animate-btn mobile-btn-small">
                    Shop Now
                </a>
            </li>
        </ul>
    </div>
</header>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const mobileToggle = document.getElementById("mobileToggle");
    const mobileNav = document.getElementById("mobileNav");
    const mobileDropdownToggle = document.querySelector(".mobile-dropdown-toggle");
    const mobileDropdown = document.querySelector(".mobile-dropdown");
    const mobilePlus = document.querySelector(".mobile-plus");

    if (mobileToggle && mobileNav) {
        mobileToggle.addEventListener("click", function () {
            mobileNav.classList.toggle("active");
        });
    }

    if (mobileDropdownToggle && mobileDropdown) {
        mobileDropdownToggle.addEventListener("click", function () {
            mobileDropdown.classList.toggle("active");
            if (mobilePlus) {
                mobilePlus.textContent = mobileDropdown.classList.contains("active") ? "-" : "+";
            }
        });
    }
});
</script>