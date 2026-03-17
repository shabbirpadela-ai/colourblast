<!DOCTYPE html>
<html lang="en">

<head>
  <!-- <title>WEBSITE TITILE HERE</title> -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- All Head Tags Paste Here -->
   <title>{{ config('app.name', 'Colour Blast') }} </title>
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/header.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/footer.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/home.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/register.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/find&donate.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/programs.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/about.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/faq.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/help-guide.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/update-details.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/product-safety.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/online-safety.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/general-enquiry.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/event-enquiry.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/user-support.css')}}">
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/svgs.css')}}"> 
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/sp-registration.css')}}"> 
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/3step-register.css')}}"> 
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/enviro-focus.css')}}"> 
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/terms-condition.css')}}"> 
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/privacy-policy.css')}}">  
  <link rel="stylesheet" href="{{ url('public/frontend/assets/css/update-pass.css')}}"> 
  <link rel="shortcut icon" href="{{ url('public/backend/assets/images/favicon.png')}}" /> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/4.0.7/css/swiper.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="{{ url('public/svgavatars/css/spectrum.css')}}" rel="stylesheet">
  <link href="{{ url('public/svgavatars/css/svgavatars.css')}}" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:400,300,700|Roboto:400,300,500,700&subset=latin,cyrillic-ext,cyrillic,latin-ext" rel="stylesheet">



  <!-- jQuery (Load first) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
  <!-- Slick Carousel CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick-theme.min.css">

  <script>
    window.APP_CONFIG = {
        pathToFolder: "<?php echo url('public/svgavatars/'); ?>"
    };
</script>
<style>
    .lineGreen,
    .linePink,
    .lineBlue,
    .linePurple,
    .lineYellow{
        width: 100%;
    }
    /*.buttons a:nth-child(2) {*/
    /*    padding: 10px 25px 8px;*/
    /*    font-size: 17px;*/
    /*}*/
        .logged-in-bg {
        background-color: #000000;
        box-shadow: 0px 3px 0px 0px #000;
    }
    
    .guest-bg {
        background-color: #03aad6; 
    }
</style>

</head>

<body>
  <header>
    <div class="top-btns">
      <div class="colorful-lines">
        <div class="lineGreen"></div>
        <div class="linePink"></div>
        <div class="lineBlue"></div>
        <div class="linePurple"></div>
        <div class="lineYellow"></div>
      </div>
      <div class="buttons">
        <a href="{{ url('/findmyschoolorclub')}}">REGISTER</a>
        @if(Auth::user())
            @if(Auth::user()->role == 'parent')
                <a href="{{ url('/parentDashbaord')}}">DASHBOARD</a>   
            @elseif(Auth::user()->role == 'school')
                <a href="{{ url('/dashboard')}}">DASHBOARD</a>
            @endif
          <!-- <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">LOGOUT</a>       -->
        @else
          <a href="{{ url('/login')}}">LOGIN</a>
        @endif
        <a>
          <span>SHOP
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.8 12.8C13.2243 12.8 13.6313 12.9686 13.9314 13.2686C14.2314 13.5687 14.4 13.9757 14.4 14.4C14.4 14.8243 14.2314 15.2313 13.9314 15.5314C13.6313 15.8314 13.2243 16 12.8 16C12.3757 16 11.9687 15.8314 11.6686 15.5314C11.3686 15.2313 11.2 14.8243 11.2 14.4C11.2 13.512 11.912 12.8 12.8 12.8ZM0 0H2.616L3.368 1.6H15.2C15.4122 1.6 15.6157 1.68429 15.7657 1.83431C15.9157 1.98434 16 2.18783 16 2.4C16 2.536 15.96 2.672 15.904 2.8L13.04 7.976C12.768 8.464 12.24 8.8 11.64 8.8H5.68L4.96 10.104L4.936 10.2C4.936 10.253 4.95707 10.3039 4.99458 10.3414C5.03209 10.3789 5.08296 10.4 5.136 10.4H14.4V12H4.8C4.37565 12 3.96869 11.8314 3.66863 11.5314C3.36857 11.2313 3.2 10.8243 3.2 10.4C3.2 10.12 3.272 9.856 3.392 9.632L4.48 7.672L1.6 1.6H0V0ZM4.8 12.8C5.22435 12.8 5.63131 12.9686 5.93137 13.2686C6.23143 13.5687 6.4 13.9757 6.4 14.4C6.4 14.8243 6.23143 15.2313 5.93137 15.5314C5.63131 15.8314 5.22435 16 4.8 16C4.37565 16 3.96869 15.8314 3.66863 15.5314C3.36857 15.2313 3.2 14.8243 3.2 14.4C3.2 13.512 3.912 12.8 4.8 12.8ZM12 7.2L14.224 3.2H4.112L6 7.2H12Z" fill="white"></path>
            </svg>
          </span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
          </form>
      </div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-white bg-gray">
      <div class="container-fluid">
        <div class=" nav-back ">
            <!--Mobile Responsive Start-->
            <nav class="navbar-mobile">
                <a class="toggler-navbar-mobile">
                    <div class="hamburger-menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </a>
                <a class="logo-mobile" href="">
                    
                </a>
            </nav>
            <div class="sidebar-mobile">
                <ul>
                    <li class="{{ Request::is('/') ? 'active' : '' }}">
                        <a href="{{ url('/')}}">Home</a>
                    </li>
                    <li class="{{ Request::is('findmyschoolorclub') ? 'active' : '' }}">
                        <a href="{{ url('/findmyschoolorclub')}}">Register</a>
                    </li>
                    <li class="{{ Request::is('donate') ? 'active' : '' }}">
                        <a href="{{ url('/donate')}}">Find & Donate</a>
                    </li>
                    <li class="{{ Request::is('programs') ? 'active' : '' }}">
                        <a href="{{ url('/programs')}}">Programs</a>
                    </li>
                    <!---->
                    <li class="dropdown-section {{ Request::is('about','faq','product-safety','online-platform') ? 'active' : '' }}">
                       <button class="sub-btn">
                         FAQ's & Information
                         <i class="fa fa-angle-down dropdown-icon"></i>
                       </button>
                       <ul class="sub-menu" style="{{ Request::is('about','faq','product-safety','online-platform') ? 'display:block;' : '' }}">
                         <li><a href="{{ url('/about')}}" class="{{ Request::is('about') ? 'active' : '' }}">About Us</a></li>
                         <li><a href="{{ url('/faq')}}" class="{{ Request::is('faq') ? 'active' : '' }}">FAQ's</a></li>
                         <li><a href="{{ url('/product-safety')}}" class="{{ Request::is('product-safety') ? 'active' : '' }}">Product Safety</a></li>
                         <li><a href="{{ url('/online-platform')}}" class="{{ Request::is('online-platform') ? 'active' : '' }}">Online Platform</a></li>
                       </ul>
                    </li>
                    <li class="dropdown-section">
                       <button class="sub-btn">
                         Contact Us
                         <i class="fa fa-angle-down dropdown-icon {{ Request::is('general-enquiry','event-enquiry','user-enquiry') ? 'active' : '' }}"></i>
                       </button>
                       <ul class="sub-menu" style="{{ Request::is('general-enquiry','event-enquiry','user-enquiry') ? 'display:block;' : '' }}">
                         <!--<li><a href="{{ url('/general-enquiry')}}" class="{{ Request::is('general-enquiry') ? 'active' : '' }}">General Enquiry</a></li>-->
                         <li><a href="{{ url('/event-enquiry')}}" class="{{ Request::is('event-enquiry') ? 'active' : '' }}">Event Enquiry</a></li>
                         <li><a href="{{ url('/user-enquiry')}}" class="{{ Request::is('user-enquiry') ? 'active' : '' }}">User Support</a></li>
                       </ul>
                    </li>
                </ul>
            </div>
            <!--Mobile Responsive End-->
          <a class="navbar-brand nav-logo" href="{{ url('/')}}"><img src="{{ url('public/frontend/assets/images/logo/Logo.png')}}" alt=""></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse justify-content-right" id="navbarSupportedContent">
            <ul class="navbar-nav mb-2 mb-lg-0 text-center">
              <li class="nav-item">
                <a class="nav-link active text-light" aria-current="page" href="{{ url('/')}}">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-light" href="{{ url('/findmyschoolorclub')}}">Register</a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-light" href="{{ url('/donate')}}">Find & Donate</a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-light" href="{{ url('/programs')}}">Programs</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link text-light dropdown-toggle">
                  FAQ's & Information
                </a>
                <ul class="dropdown-menu dm-4">
                  <li><a class="dropdown-item" href="{{ url('/about')}}">About Us</a></li>
                  <li><a class="dropdown-item" href="{{ url('/faq')}}">FAQ's</a></li>
                  <li><a class="dropdown-item" href="{{ url('/product-safety')}}">Product Safety</a></li>
                  <li><a class="dropdown-item" href="{{ url('/online-platform')}}">Online Platform</a></li>
                </ul>
              </li>

              <li class="nav-item dropdown">
                <a class="nav-link text-light dropdown-toggle">
                  Contact Us
                </a>
                <ul class="dropdown-menu">
                  <!--<li><a class="dropdown-item" href="{{ url('/general-enquiry')}}">General Enquiry</a></li>-->
                  <li><a class="dropdown-item" href="{{ url('/event-enquiry')}}">Event Enquiry</a></li>
                  <li><a class="dropdown-item" href="{{ url('/user-enquiry')}}">User Support</a></li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </nav>
  </header>
 
    @yield('content') 
<footer class="footer-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="footer-logo">
                    <img src="{{ url('public/frontend/assets/images/logo/footer-logo.png')}}" alt="">
                </div>
                <a href="mailto:support@colourblast.com.au" class="foot-support">
                    <span>
                        <img src="{{ url('public/frontend/assets/icons/footer-star.png')}}" alt="">
                        support@colourblast.com.au
                    </span>
                </a>
                <div class="foot-icons">
                    <a href="https://www.facebook.com/colourfrenzy/" target="_blank"><img src="{{ url('public/frontend/assets/icons/facebook.png')}}" alt=""></a>
                    <a href="https://colourfrenzy.com.au/tickets/" target="_blank" ><img src="{{ url('public/frontend/assets/icons/instagram.png')}}" alt=""></a>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="foot-nav">
                    <h2>DISCOVER</h2>
                    <ul>
                        <li><a href="http://www.colourfrenzy.com.au/" target="_blank">Public Events</a></li>
                        <li><a href="{{ url('/programs')}}">School Events</a></li>
                        <li><a href="{{ url('/programs')}}">Club Events</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="foot-nav">
                    <h2>DONATE</h2>
                    <ul>
                        <li><a href="{{ url('donate') }}">Find A School</a></li>
                        <li><a href="{{ url('donate') }}">Find A Club</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-2">
                <div class="foot-nav">
                    <h2>LEARN</h2>
                    <ul>
                        <li><a href="{{ url('terms-condition') }}">Terms Of Use</a></li>
                        <li><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ url('faq') }}">FAQ's</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="foot-nav">
                    <h2>CONTACT US</h2>
                    <ul>
                        <li><a href="{{ url('event-enquiry')}}">Event Enquiry</a></li>
                        <li><a href="{{ url('user-enquiry')}}">User Support</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid foot-blue">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div class="blue-p">
                    <p>Created By <u>Fundraise For Schools & Clubs</u></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div class="blue-p">
                    <p>© 2025 Colour Blast. All Rights Reserved.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div class="blue-p">
                    <p>DIY Fundraising Pty Ltd. ABN 51641654471</p>
                </div>
            </div>
        </div>
    </div>
</footer>
 <!-- Slick Carousel JS -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.5.8/slick.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ url('public/frontend/assets/js/main.js')}}"></script> 
<script src="{{ url('public/svgavatars/js/tools/svg.min.js')}}"></script>
<script src="{{ url('public/svgavatars/js/tools/jquery.scrollbar.js')}}"></script>
<script src="{{ url('public/svgavatars/js/tools/spectrum.min.js')}}"></script>
<script src="{{ url('public/svgavatars/js/tools/rgbcolor.js')}}"></script>
<script src="{{ url('public/svgavatars/js/tools/StackBlur.js')}}"></script>
<script src="{{ url('public/svgavatars/js/tools/canvg.min.js')}}"></script>

<script src="{{ url('public/svgavatars/js/svgavatars.defaults.js')}}"></script>
<script src="{{ url('public/svgavatars/js/languages/svgavatars.en.js')}}"></script>
<script src="{{ url('public/svgavatars/js/svgavatars.core.min.js')}}"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.2.2/jquery.min.js"></script>

<script>
    // sidebar menu dropdown
    $(document).ready(function() {
        
        $('.sub-btn').click(function() {
            $(this).next('.sub-menu').slideToggle();
        });
    });
    document.getElementsByClassName("toggler-navbar-mobile")[0].addEventListener("click", toogleClass);

    function toogleClass() {
        document.getElementsByClassName("hamburger-menu")[0].classList.toggle('open')
        document.getElementsByClassName("sidebar-mobile")[0].classList.toggle('open')
    }
</script>
<script>
    window.addEventListener("scroll", function () {
        const colorfulLines = document.querySelector(".colorful-lines");
        const topButtons = document.querySelector(".top-btns .buttons");
        const navBack = document.querySelector(".nav-back");
        const navLinks = document.querySelectorAll(".nav-item a");
        const navbarCollapse = document.getElementById("navbarSupportedContent");
        const navLogo = document.querySelector(".nav-logo");
    
        const dropdownMenus = document.querySelectorAll(".dropdown-menu");
        const dropdownLinks = document.querySelectorAll(".nav-item .dropdown-menu li a");
    
        const sidebarMobile = document.querySelector(".sidebar-mobile");
        const hamburgerSpans = document.querySelectorAll(".hamburger-menu span");
    
        let customHoverStyle = document.getElementById("customDropdownHover");
    
        if (window.scrollY > 50) {
    
            /* ----------------- SIDEBAR FIXED ----------------- */
            if (sidebarMobile) {
                sidebarMobile.style.setProperty("top", "50px", "important");
            }
    
            /* ----------------- HAMBURGER COLOR ----------------- */
            hamburgerSpans.forEach(span => {
                span.style.setProperty("background", "#03aad6", "important");
            });
    
            /* ----------------- NAV FIX ----------------- */
            colorfulLines.style.position = "fixed";
            colorfulLines.style.top = "0";
            colorfulLines.style.left = "0";
            colorfulLines.style.right = "0";
            colorfulLines.style.zIndex = "999";
    
            topButtons.style.display = "none";
            if (navLogo) navLogo.style.display = "none";
    
            navBack.style.position = "fixed";
            navBack.style.top = colorfulLines.offsetHeight + "px";
            navBack.style.left = "0";
            navBack.style.right = "0";
            navBack.style.zIndex = "998";
            navBack.style.backgroundColor = "#ffffff";
            navBack.style.margin = "0";
            navBack.style.borderRadius = "0";
            navBack.style.border = "none";
            navBack.style.borderBottom = "1px solid #ccc";
            navBack.style.boxShadow = "0 2px 5px rgba(0,0,0,0.1)";
            navBack.style.width = "100%";
            navBack.style.justifyContent = "center";
    
            navLinks.forEach(link => {
                link.setAttribute("style", "color: #03aad6 !important;");
            });
    
            if (navbarCollapse) navbarCollapse.style.justifyContent = "center";
    
            dropdownMenus.forEach(menu => {
                menu.style.backgroundColor = "#ffffff";
            });
            dropdownLinks.forEach(link => {
                link.setAttribute("style", "color: #03aad6 !important;");
            });
    
            if (!customHoverStyle) {
                customHoverStyle = document.createElement("style");
                customHoverStyle.id = "customDropdownHover";
                customHoverStyle.innerHTML = `
                    .nav-item .dropdown-menu li:hover {
                      background-color: rgb(239, 239, 239) !important;
                    }
                `;
                document.head.appendChild(customHoverStyle);
            }
    
        } else {
    
            /* ----------------- SIDEBAR RESET ----------------- */
            if (sidebarMobile) {
                sidebarMobile.style.setProperty("top", "152px");
            }
    
            /* ----------------- HAMBURGER RESET ----------------- */
            hamburgerSpans.forEach(span => {
                span.style.setProperty("background", "white", "important");
            });
    
            /* ----------------- NAV RESET ----------------- */
            topButtons.style.display = "";
            if (navLogo) navLogo.style.display = "";
    
            colorfulLines.style.position = "";
            navBack.style = "";
    
            navLinks.forEach(link => {
                link.style.color = "";
            });
    
            if (navbarCollapse) navbarCollapse.style.justifyContent = "";
    
            dropdownMenus.forEach(menu => {
                menu.style.backgroundColor = "";
            });
            dropdownLinks.forEach(link => {
                link.style.color = "";
            });
    
            if (customHoverStyle) {
                customHoverStyle.remove();
            }
        }
    });
</script>