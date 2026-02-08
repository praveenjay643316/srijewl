<!doctype html>

  
<html lang="en" class=" layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-skin="default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-bs-theme="light">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="robots" content="noindex">
    
      <title>Sri Jwellery | Admin</title>
    

    
      <!-- Canonical SEO -->
      <meta name="description" content="Sri Jwellery | Admin">
      
        <meta name="keywords" content="Sri Jwellery | Admin">
        <meta property="og:title" content="Sri Jwellery | Admin">
        <meta property="og:type" content="product">
        <meta property="og:url" content="">
        <meta property="og:image" content="">
        <meta property="og:description" content="">
        <meta property="og:site_name" content="">
        <link rel="canonical" href="">
      
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../images/sri-logo.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="../../../css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

    @include('layouts.partials.css')
    
  </head>

  <body>

    
    <!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar  ">
  <div class="layout-container">
    
    




<!-- Menu -->

<aside id="layout-menu" class="layout-menu menu-vertical menu">
  
  <div class="app-brand demo ">
    <a href="index.html" class="app-brand-link">
      
      <span class="app-brand-text demo menu-text fw-bold ms-2"><img style="width:40%" src="{{ asset('images/sri-logo.png') }}">
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="icon-base bx bx-chevron-left"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  
  
   @include('layouts.partials.sidebar')
    
  
</aside>

<div class="menu-mobile-toggler d-xl-none rounded-1">
  <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
    <i class="bx bx-menu icon-base"></i>
    <i class="bx bx-chevron-right icon-base"></i>
  </a>
</div>
<!-- / Menu -->

    

    <!-- Layout container -->
    <div class="layout-page">
      
      



<!-- Navbar -->

@include('layouts.partials.navbar')

<!-- / Navbar -->
      

      <!-- Content wrapper -->
      <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
          
 @yield('content')

        </div>
        <!-- / Content -->

        
        

<!-- Footer -->
<footer class="content-footer footer bg-footer-theme">
  <div class="container-xxl">
    <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
      <div class="mb-2 mb-md-0">
        ©
        <script>
          document.write(new Date().getFullYear());
        </script>
        , made with ❤️ by <a href="" target="_blank" class="footer-link">Tech Park Info Solutions</a>
      </div>
      
    </div>
  </div>
</footer>
<!-- / Footer -->

        
        <div class="content-backdrop fade"></div>
      </div>
      <!-- Content wrapper -->
    </div>
    <!-- / Layout page -->
  </div>

  
  
  <!-- Overlay -->
  <div class="layout-overlay layout-menu-toggle"></div>
  
  
  <!-- Drag Target Area To SlideIn Menu On Small Screens -->
  <div class="drag-target"></div>
  
</div>
<!-- / Layout wrapper -->
    

    

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/theme.js  -->
    
    
   @include('layouts.partials.javascript')
   @stack('scripts')
    
  </body>
</html>

  <!-- beautify ignore:end -->