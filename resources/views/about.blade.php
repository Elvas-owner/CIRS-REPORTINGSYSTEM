<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About - CIRS</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/About.css') }}">
  <link rel="stylesheet" href="{{ asset('css/LandingPage.css') }}">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg shadow-sm py-3 sticky-top" style="background-color: var(--cirs-primary);">
  <div class="container">

    <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
      <img src="{{ asset('images/cirslogo.png') }}" width="56" height="56" class="me-2">
      <span style="color:white;">Community Infrastructure Reporting System</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto me-3">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ url('/about') }}">About</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
      </ul>

      <div class="nav-buttons">
        <a href="{{ url('/login') }}" class="btn btn-login">Login</a>
        <a href="{{ url('/register') }}" class="btn btn-register">Register</a>
      </div>
    </div>
  </div>
</nav>

<!-- ABOUT SECTION -->
<div class="container">
  <div class="about-header">
    <h2>About CIRS</h2>
    <p>
      The <strong>Community Infrastructure Reporting System (CIRS)</strong> enables residents
      to report infrastructure issues for faster and transparent response.
    </p>
  </div>

  <!-- DEVELOPERS -->
  <div class="developers-section">
    <h3>Meet the Developers</h3>

    <div class="row g-4">

      @foreach ([1,2,3,4] as $dev)
      <div class="col-12 col-md-3">
        <div class="dev-card">
          <img src="{{ asset('images/dev'.$dev.'.jpg') }}" alt="Developer {{ $dev }}">
          <h5>Developer Name {{ $dev }}</h5>
          <p>{{ ['Project Manager','Front-End Developer','Back-End Developer','UI/UX Designer'][$dev-1] }}</p>
        </div>
      </div>
      @endforeach

    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="site-footer pt-4">
  <div class="container pb-4">
    <div class="row gy-4">

      <div class="col-md-3">
        <h6 class="text-white">About CIRS</h6>
        <p class="small mb-0">Empowering communities through reporting.</p>
      </div>

      <div class="col-md-3">
        <h6 class="text-white">Quick Links</h6>
        <ul class="list-unstyled small">
          <li><a href="/HTML/LandingPage.html">Home</a></li>
          <li><a href="/HTML/About.html">About</a></li>
          <li><a href="/HTML/Contact.html">Contact</a></li>
        </ul>
      </div>

      <div class="col-md-3">
        <h6 class="text-white">Contact Info</h6>
        <ul class="list-unstyled small">
          <li>Cebu City</li>
          <li>contact@gmail.com</li>
          <li>(63) 966 315 9555</li>
        </ul>
      </div>

      <div class="col-md-3">
        <h6 class="text-white">Follow Us</h6>
        <ul class="list-unstyled small">
          <li><a href="#">Facebook</a></li>
          <li><a href="#">Twitter</a></li>
          <li><a href="#">LinkedIn</a></li>
        </ul>
      </div>

    </div>
  </div>

  <div class="footer-bottom py-3">
    <div class="text-center small">© 2025 Community Infrastructure Reporting System. All rights reserved.</div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>