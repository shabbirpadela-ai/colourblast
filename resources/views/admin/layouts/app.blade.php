<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ config('app.name', 'Colour Blast') }} </title>
    <!-- plugins:css --> 
    <link rel="stylesheet" href="{{ url('public/backend/assets/vendors/feather/feather.css')}}">
    <link rel="stylesheet" href="{{ url('public/backend/assets/vendors/mdi/css/materialdesignicons.min.css')}}">
    <link rel="stylesheet" href="{{ url('public/backend/assets/vendors/ti-icons/css/themify-icons.css')}}">
    <link rel="stylesheet" href="{{ url('public/backend/assets/vendors/font-awesome/css/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{ url('public/backend/assets/vendors/typicons/typicons.css')}}">
    <link rel="stylesheet" href="{{ url('public/backend/assets/vendors/simple-line-icons/css/simple-line-icons.css')}}">
    <link rel="stylesheet" href="{{ url('public/backend/assets/vendors/css/vendor.bundle.base.css')}}">
    <link rel="stylesheet" href="{{ url('public/backend/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css')}}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{ url('public/backend/assets/vendors/datatables.net-bs4/dataTables.bootstrap4.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ url('public/backend/assets/js/select.dataTables.min.css')}}">
    <link rel="stylesheet" href="{{ url('public/backend/assets/vendors/select2/select2.min.css')}}">
    <link rel="stylesheet" href="{{ url('public/backend/assets/vendors/select2-bootstrap-theme/select2-bootstrap.min.css')}}">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="{{ url('public/backend/assets/css/style.css')}}">
    <!-- endinject -->
    <link rel="shortcut icon" href="{{ url('public/backend/assets/images/favicon.png')}}" /> 
    <!-- Font Awesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
     <style>
     
     :root{ --sidebar-width:240px; --header-height:60px; }

        .sidebar{
          position: fixed;
          left: 0; 
          top: 0;
          width: var(--sidebar-width);
          height: 100vh;
          overflow-y: auto;
          padding-top: 10px;
          box-shadow: 1px 0px 8px 1px #8181814a;
          padding-right: 8px;
          z-index: 99;
        }
        
        .main-panel{
          margin-left: var(--sidebar-width);
        }
        
        .navbar{
            margin-left: var(--sidebar-width);
            z-index: 10;
        }
     
        .navbar .navbar-brand-wrapper .navbar-brand img {
            max-width: 103%;
            height: 90px;
            margin: auto;
            vertical-align: middle;
        }
        
        .navbar-brand-wrapper{
            flex-direction: row-reverse;
            gap: 35px;
        }
        
        .sidebar .nav .nav-item .nav-link i.menu-icon {
            font-size: 18px;
            color: #5c5c5cd9;
        }

        .navbar{
            box-shadow: 0px 0px 8px 2px #74747478;
            background: #fff;
        }
        
        .navbar .navbar-brand-wrapper {
           background: transparent;
        }   
        
        .navbar .navbar-menu-wrapper{
            background: transparent;
        }
        
        .nav{
            padding-top: 30px;
        }
        
        body.sidebar-collapsed .main-panel{ 
            margin-left: 50px !important; 
        }
        
        body.sidebar-collapsed .navbar{ 
            margin-left: 35px !important; 
        }
        
         .card .card-title {
           font-size: 30px !important;
        }
        
        table thead tr th{
            font-size: 17px !important;
            background: #2db2e08a !important;
            color: #000000 !important;
        }
        
        table tbody tr td{
            font-size: 17px !important;
        }
        
        .table.table-striped > tbody > tr:nth-of-type(odd) > * {
            background: #ffffff !important;
        }
        
        .table.table-striped > tbody > tr:nth-of-type(even) > * {
            background: #b3e9fc5c !important;
        }
        
        table.dataTable.table-striped > tbody > tr.odd > * {
            box-shadow: unset !important;
        }
        
        table {
          width: 100%;
          border-collapse: collapse; 
        }
    
        table th,
        table td {
          border: 1px solid #afafaf; 
          padding: 8px 12px;
          text-align: center;
        }
        
        .dataTables_wrapper .dataTables_filter input{
            border: 0 !important;
            border-bottom: 1px solid #000 !important;
            border-radius: 0 !important;
        }
        
        button.dt-button {
            background: #ffffff;
            color: #363636;
            border-radius: 5px;
            padding: 4px 15px;
            font-size: 17px;
            box-shadow: 0px 1px 1px 1px #09060975;
            border: 1px solid #09060975;
            margin: 0 3px;
            transition: .3s ease;
        }
        
        .stretch-card > .card{
            box-shadow: 1px 2px 10px 0px #6464647a;
        }
        
        div.dataTables_wrapper div.dataTables_filter input {
            position: relative;
            top: -8px;
        }
        
        div.dataTables_wrapper div.dataTables_filter label {
            font-weight: normal;
            white-space: nowrap;
            text-align: left;
            background: #ffffff;
            padding: 10px 15px 5px;
            border-radius: 30px;
            position: relative;
            top: -5px;
            box-shadow: 0px 1px 3px 1px #7f7f7f87;
            margin-right: 5px;
        }
        
        .sidebar .navbar-brand-wrapper .navbar-brand {
            color: #27367f;
            font-size: 1.5rem;
            margin-right: 0;
            padding: 0;
            line-height: 1;
        }
                
        .sidebar .navbar-brand-wrapper .navbar-brand img {
            max-width: 103%;
            height: 90px;
            margin: auto;
            vertical-align: middle;
            padding-top: 10px;
        }
        
        .sidebar .navbar-brand-wrapper .navbar-brand.brand-logo-mini {
            display: none;
        }
        
        .sidebar .navbar-brand-wrapper .navbar-brand img {
            max-width: 103%;
            height: 90px;
            margin: auto;
            vertical-align: middle;
            padding-top: 10px;
        }

   </style>
   
  </head>
  <body class="with-welcome-text">
    <!-- <div class="container-scroller">
      <div class="row p-0 m-0 proBanner" id="proBanner">
        <div class="col-md-12 p-0 m-0">
          <div class="card-body card-body-padding px-3 d-flex align-items-center justify-content-between">
            <div class="ps-lg-3">
              <div class="d-flex align-items-center justify-content-between">
                <p class="mb-0 fw-medium me-3 buy-now-text">Free 24/7 customer support, updates, and more with this template!</p>
                <a href="https://www.bootstrapdash.com/product/star-admin-pro/" target="_blank" class="btn me-2 buy-now-btn border-0">Buy Now</a>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
              <a href="https://www.bootstrapdash.com/product/star-admin-pro/"><i class="ti-home me-3 text-white"></i></a>
              <button id="bannerClose" class="btn border-0 p-0">
                <i class="ti-close text-white"></i>
              </button>
            </div>
          </div>
        </div>
      </div> -->
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row">
        <!--<div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">-->
        <!--  <div class="me-3">-->
        <!--    <button id="toggleBtn" class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">-->
        <!--      <span class="icon-menu"></span>-->
        <!--    </button>-->
        <!--  </div>-->
        <!--  <div>-->
        <!--    <a class="navbar-brand brand-logo" href="index.html">-->
        <!--      <img src="{{ url('public/frontend/assets/images/logo/Logo.png')}}" alt="logo" />-->
        <!--    </a>-->
        <!--    <a class="navbar-brand brand-logo-mini" href="index.html">-->
        <!--      <img src="{{ url('public/frontend/assets/images/logo/Logo.png')}}" alt="logo" />-->
        <!--    </a>-->
        <!--  </div>-->
        <!--</div>-->
        <div class="navbar-menu-wrapper d-flex align-items-top">
          <ul class="navbar-nav">
            <li class="nav-item fw-semibold d-none d-lg-block ms-0">
              <h1 class="welcome-text">Good Morning, </h1>
              <h3 class="welcome-sub-text">Your performance summary this week </h3>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <!-- <li class="nav-item dropdown d-none d-lg-block">
              <a class="nav-link dropdown-bordered dropdown-toggle dropdown-toggle-split" id="messageDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false"> Select Category </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0" aria-labelledby="messageDropdown">
                <a class="dropdown-item py-3">
                  <p class="mb-0 fw-medium float-start">Select category</p>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item preview-item">
                  <div class="preview-item-content flex-grow py-2">
                    <p class="preview-subject ellipsis fw-medium text-dark">Bootstrap Bundle </p>
                    <p class="fw-light small-text mb-0">This is a Bundle featuring 16 unique dashboards</p>
                  </div>
                </a>
                <a class="dropdown-item preview-item">
                  <div class="preview-item-content flex-grow py-2">
                    <p class="preview-subject ellipsis fw-medium text-dark">Angular Bundle</p>
                    <p class="fw-light small-text mb-0">Everything you’ll ever need for your Angular projects</p>
                  </div>
                </a>
                <a class="dropdown-item preview-item">
                  <div class="preview-item-content flex-grow py-2">
                    <p class="preview-subject ellipsis fw-medium text-dark">VUE Bundle</p>
                    <p class="fw-light small-text mb-0">Bundle of 6 Premium Vue Admin Dashboard</p>
                  </div>
                </a>
                <a class="dropdown-item preview-item">
                  <div class="preview-item-content flex-grow py-2">
                    <p class="preview-subject ellipsis fw-medium text-dark">React Bundle</p>
                    <p class="fw-light small-text mb-0">Bundle of 8 Premium React Admin Dashboard</p>
                  </div>
                </a>
              </div>
            </li>
            <li class="nav-item d-none d-lg-block">
              <div id="datepicker-popup" class="input-group date datepicker navbar-date-picker">
                <span class="input-group-addon input-group-prepend border-right">
                  <span class="icon-calendar input-group-text calendar-icon"></span>
                </span>
                <input type="text" class="form-control">
              </div>
            </li> -->
            <li class="nav-item">
              <form class="search-form" action="#">
                <i class="icon-search"></i>
                <input type="search" class="form-control" placeholder="Search Here" title="Search here">
              </form>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link count-indicator" id="notificationDropdown" href="#" data-bs-toggle="dropdown">
                <i class="icon-bell"></i>
                <span class="count"></span>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0" aria-labelledby="notificationDropdown">
                <a class="dropdown-item py-3 border-bottom">
                  <p class="mb-0 fw-medium float-start">You have 4 new notifications </p>
                  <span class="badge badge-pill badge-primary float-end">View all</span>
                </a>
                <a class="dropdown-item preview-item py-3">
                  <div class="preview-thumbnail">
                    <i class="mdi mdi-alert m-auto text-primary"></i>
                  </div>
                  <div class="preview-item-content">
                    <h6 class="preview-subject fw-normal text-dark mb-1">Application Error</h6>
                    <p class="fw-light small-text mb-0"> Just now </p>
                  </div>
                </a>
                <a class="dropdown-item preview-item py-3">
                  <div class="preview-thumbnail">
                    <i class="mdi mdi-lock-outline m-auto text-primary"></i>
                  </div>
                  <div class="preview-item-content">
                    <h6 class="preview-subject fw-normal text-dark mb-1">Settings</h6>
                    <p class="fw-light small-text mb-0"> Private message </p>
                  </div>
                </a>
                <a class="dropdown-item preview-item py-3">
                  <div class="preview-thumbnail">
                    <i class="mdi mdi-airballoon m-auto text-primary"></i>
                  </div>
                  <div class="preview-item-content">
                    <h6 class="preview-subject fw-normal text-dark mb-1">New user registration</h6>
                    <p class="fw-light small-text mb-0"> 2 days ago </p>
                  </div>
                </a>
              </div>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link count-indicator" id="countDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="icon-mail icon-lg"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0" aria-labelledby="countDropdown">
                <a class="dropdown-item py-3">
                  <p class="mb-0 fw-medium float-start">You have 7 unread mails </p>
                  <span class="badge badge-pill badge-primary float-end">View all</span>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <img src="{{ url('public/backend/assets/images/faces/face10.jpg')}}" alt="image" class="img-sm profile-pic">
                  </div>
                  <div class="preview-item-content flex-grow py-2">
                    <p class="preview-subject ellipsis fw-medium text-dark">Marian Garner </p>
                    <p class="fw-light small-text mb-0"> The meeting is cancelled </p>
                  </div>
                </a>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <img src="{{ url('public/backend/assets/images/faces/face12.jpg')}}" alt="image" class="img-sm profile-pic">
                  </div>
                  <div class="preview-item-content flex-grow py-2">
                    <p class="preview-subject ellipsis fw-medium text-dark">David Grey </p>
                    <p class="fw-light small-text mb-0"> The meeting is cancelled </p>
                  </div>
                </a>
                <a class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <img src="{{ url('public/backend/assets/images/faces/face1.jpg')}}" alt="image" class="img-sm profile-pic">
                  </div>
                  <div class="preview-item-content flex-grow py-2">
                    <p class="preview-subject ellipsis fw-medium text-dark">Travis Jenkins </p>
                    <p class="fw-light small-text mb-0"> The meeting is cancelled </p>
                  </div>
                </a>
              </div>
            </li>
            <li class="nav-item dropdown d-none d-lg-block user-dropdown">
              <a class="nav-link" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <img class="img-xs rounded-circle" src="{{ url('public/backend/assets/images/faces/face8.jpg')}}" alt="Profile image"> </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                <div class="dropdown-header text-center">
                  <img class="img-md rounded-circle" src="{{ url('public/backend/assets/images/faces/face8.jpg')}}" alt="Profile image">
                  <p class="mb-1 mt-3 fw-semibold">{{ auth('admin')->check() ? auth('admin')->user()->name : "" }}</p>
                  <p class="fw-light text-muted mb-0">{{ auth('admin')->check() ? auth('admin')->user()->email : "" }}</p>
                </div>
                <!-- <a class="dropdown-item"><i class="dropdown-item-icon mdi mdi-account-outline text-primary me-2"></i> My Profile <span class="badge badge-pill badge-danger">1</span></a> -->
                <!-- <a class="dropdown-item"><i class="dropdown-item-icon mdi mdi-message-text-outline text-primary me-2"></i> Messages</a>
                <a class="dropdown-item"><i class="dropdown-item-icon mdi mdi-calendar-check-outline text-primary me-2"></i> Activity</a>
                <a class="dropdown-item"><i class="dropdown-item-icon mdi mdi-help-circle-outline text-primary me-2"></i> FAQ</a> -->
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" >
                    @csrf
                    <button type="submit" class="btn btn-danger" style="margin-left: 17px;"><i class="mdi mdi-power"></i> {{ __('Sign Out') }}</button>
                </form>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-bs-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
      </nav>
        <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
                <div class="me-3">
                  <button id="toggleBtn" class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
                    <span class="icon-menu"></span>
                  </button>
                </div>
                <div>
                  <a class="navbar-brand brand-logo" href="index.html">
                    <img src="{{ url('public/frontend/assets/images/logo/Logo.png')}}" alt="logo" />
                  </a>
                  <a class="navbar-brand brand-logo-mini" href="index.html">
                    <img src="{{ url('public/frontend/assets/images/logo/Logo.png')}}" alt="logo" />
                  </a>
                </div>
            </div>
          <div class="for-side">
             <ul class="nav">
            <li class="nav-item">
              <a class="nav-link" href="{{ url('/admin/dashboard') }}">
                <i class="menu-icon fa-solid fa-gauge"></i>
                <span class="menu-title">Dashboard</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ url('/') }}">
                <i class="menu-icon fa-solid fa-globe"></i>
                <span class="menu-title">Visit Website</span>
              </a>
            </li>
            <li class="nav-item nav-category">Features</li>
            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-Schools" aria-expanded="false" aria-controls="ui-Schools">
                <i class="menu-icon fa-solid fa-school"></i>
                <span class="menu-title">All Schools</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-Schools">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/school/list') }}">Schools List</a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/school/create') }}">Add School</a></li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-contact" aria-expanded="false" aria-controls="ui-contact">
                <i class="menu-icon fa-solid fa-file-signature"></i>
                <span class="menu-title">Enquiry Forms</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-contact">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/school/enquiry') }}">School Enquiry</a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/contact/general') }}">General Enquiry</a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/contact/event') }}">Event Enquiry</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/contact/user') }}">User Enquiry</a></li> 
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-Parents" aria-expanded="false" aria-controls="ui-Parents">
                <i class="menu-icon fa-solid fa-user-group"></i>
                <span class="menu-title">All Parents</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-Parents">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/parents/list') }}">Parents List</a></li>
                  <li class="nav-item"> <a class="nav-link" href="#">Add Parent</a></li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-Students" aria-expanded="false" aria-controls="ui-Students">
                <i class="menu-icon fa-solid fa-user-graduate"></i>
                <span class="menu-title">All Students</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-Students">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/students/list') }}">Students List</a></li>
                  <li class="nav-item"> <a class="nav-link" href="#">Add Student</a></li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-Events" aria-expanded="false" aria-controls="ui-Events">
                <i class="menu-icon fa-solid fa-calendar-days"></i>
                <span class="menu-title">All Events</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-Events">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/events/list') }}">Events List</a></li> 
                </ul>
              </div>
            </li>
            
            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-Products" aria-expanded="false" aria-controls="ui-Products">
                <i class="menu-icon fa-solid fa-users"></i>
                <!--<i class="menu-icon  mdi-floor-plan"></i>-->
                <span class="menu-title">All Users</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-Products">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/users/list') }}">User List</a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/users/create') }}">Add User</a></li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-Orders" aria-expanded="false" aria-controls="ui-Orders">
                <i class="menu-icon fa-solid fa-cart-shopping"></i>
                <span class="menu-title">All Orders</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-Orders">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="pages/ui-features/buttons.html">Orders List</a></li>
                  <li class="nav-item"> <a class="nav-link" href="pages/ui-features/dropdowns.html">Add Order</a></li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-Orders" aria-expanded="false" aria-controls="ui-Orders">
                <i class="menu-icon fa-solid fa-chart-line"></i>
                <span class="menu-title">Reports</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-Orders">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/profile') }}">Profile Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/registration') }}">Registration Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/donation') }}">Donation Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/packing') }}">Packing Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/class') }}">Class Group Fundraising Ranking Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/student') }}">Fundraiser Ranking Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/sponsor') }}">Sponsored Participant Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/activefund') }}">Active Fundraiser Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/incentive') }}">Incentive Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/merchandise') }}">Merchandise Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/product-sale') }}">Product Sales Report</a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/school-registration') }}">School Registration Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/DIY-order') }}">DIY Order Report</a></li> 
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-Orders" aria-expanded="false" aria-controls="ui-Orders">
                <i class="menu-icon fa-solid fa-box-archive"></i>
                <span class="menu-title">Archived Reports</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-Orders">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/profile') }}">Profile Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/registration') }}">Registration Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/donation') }}">Donation Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/incentive') }}">Incentive Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/merchandise') }}">Merchandise Report</a></li> 
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/product-sale') }}">Product Sales Report</a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ url('admin/reporitng/school-registration') }}">School Registration Report</a></li> 
                </ul>
              </div>
            </li>
          </ul>
          </div>
        </nav>

        <!-- partial -->
        <div class="main-panel">

        @yield('content') 
        

       <!-- partial:partials/_footer.html -->
          <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              
                <span class="float-none float-sm-end d-block mt-1 mt-sm-0 text-center">Copyright © 2025. All rights reserved.</span>
            </div>
          </footer>
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> 
     <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" />
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script> 
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>


    <script src="{{ url('public/backend/assets/vendors/js/vendor.bundle.base.js')}}"></script>
    <script src="{{ url('public/backend/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="{{ url('public/backend/assets/vendors/chart.js/chart.umd.js')}}"></script>
    <script src="{{ url('public/backend/assets/vendors/progressbar.js/progressbar.min.js')}}"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ url('public/backend/assets/js/off-canvas.js')}}"></script>
    <script src="{{ url('public/backend/assets/js/template.js')}}"></script>
    <script src="{{ url('public/backend/assets/js/settings.js')}}"></script>
    <script src="{{ url('public/backend/assets/js/hoverable-collapse.js')}}"></script>
    <script src="{{ url('public/backend/assets/js/todolist.js')}}"></script>
    <!-- endinject -->
    <!-- Custom js for this page-->
    <script src="{{ url('public/backend/assets/js/jquery.cookie.js')}}" type="text/javascript"></script>
    <script src="{{ url('public/backend/assets/js/dashboard.js')}}"></script>
    <!-- Plugin js for this page -->
    <script src="{{ url('public/backend/assets/vendors/typeahead.js/typeahead.bundle.min.js')}}"></script>
    <script src="{{ url('public/backend/assets/vendors/select2/select2.min.js')}}"></script>
    <!-- End plugin js for this page -->
     
    <!-- Custom js for this page-->
    <script src="{{ url('public/backend/assets/js/file-upload.js')}}"></script>
    <script src="{{ url('public/backend/assets/js/typeahead.js')}}"></script>
    <script src="{{ url('public/backend/assets/js/select2.js')}}"></script>
    <!-- End custom js for this page-->
    <script>
        document.getElementById('toggleBtn').addEventListener('click', ()=> document.body.classList.toggle('sidebar-collapsed'));
    </script>
  </body>
</html>




