<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CIRS - Community Infrastructure Reporting System</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Laravel asset CSS -->
  <link rel="stylesheet" href="{{ asset('css/LandingPage.css') }}">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm py-3 sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
      <img src="{{ asset('images/cirslogo.png') }}" alt="CIRS Logo" width="80" height="80" class="me-2">
      <span>Community Infrastructure Reporting System</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto me-3">
        <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
      </ul>

      <div class="nav-buttons">
        <a class="btn btn-login" href="{{ url('/login') }}">Login</a>
        <a class="btn btn-register" href="{{ url('/register') }}">Register</a>
      </div>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="container-fluid hero-section px-4 px-md-5">
  <div class="row align-items-center">
    <div class="col-md-6">
      <img src="{{ asset('images/landing1pic.png') }}" alt="Community Hands" class="img-fluid rounded">
    </div>

    <div class="col-md-6 hero-text">
      <h2><span>Empower Your Community</span></h2>
      <p>Report and track infrastructure issues in real-time. Make your community better together.</p>

      <div class="hero-buttons mt-3">
        <a href="{{ url('/register') }}" class="btn btn-primary me-2">Get Started</a>
        <a href="{{ url('/about') }}" class="btn btn-outline-dark">Learn More</a>
      </div>
    </div>
  </div>
</div>

<!-- Why Section -->
<div class="container-fluid my-4 p-0">
  <div class="why-section text-center">
    <div class="container">
      <h3 class="section-title mb-0">Why Choose CIRS?</h3>
    </div>
  </div>
</div>

<!-- Features Grid -->
<div class="container pb-4">
  <div class="row text-center">
    <div class="col-12 col-md-3 mb-4">
      <h6 class="text-uppercase text-muted">Easy Reporting</h6>
      <p class="small text-muted mb-0">Submit reports with photos and location data in just a few clicks</p>
    </div>
    <div class="col-12 col-md-3 mb-4">
      <h6 class="text-uppercase text-muted">Real-time Tracking</h6>
      <p class="small text-muted mb-0">Monitor the status of your reports and get instant updates</p>
    </div>
    <div class="col-12 col-md-3 mb-4">
      <h6 class="text-uppercase text-muted">Efficient Management</h6>
      <p class="small text-muted mb-0">Streamlined workflow for administrators to handle reports effectively</p>
    </div>
    <div class="col-12 col-md-3 mb-4">
      <h6 class="text-uppercase text-muted">Data Analytics</h6>
      <p class="small text-muted mb-0">Comprehensive insights for better decision-making</p>
    </div>
  </div>
</div>

<!-- Stats Band -->
<div class="container-fluid" style="background-color: #efefef;">
  <div class="container py-5">
    <div class="row text-center">
      <div class="col-12 col-md-4 mb-4 mb-md-0">
        <div class="display-6" style="color: var(--cirs-primary);">10,000+</div>
        <div class="small text-muted">Reports Resolved</div>
      </div>
      <div class="col-12 col-md-4 mb-4 mb-md-0">
        <div class="display-6" style="color: var(--cirs-primary);">500+</div>
        <div class="small text-muted">Communities Served</div>
      </div>
      <div class="col-12 col-md-4">
        <div class="display-6" style="color: var(--cirs-primary);">98%</div>
        <div class="small text-muted">User Satisfaction</div>
      </div>
    </div>
  </div>
</div>

<!-- CTA Section -->
<div class="container-fluid" style="background-color: #1B1931;">
  <div class="container py-5 text-center text-white">
    <h4 class="mb-4">Ready to Improve Your Community?</h4>
    <a href="{{ url('/register') }}" class="btn btn-outline-light px-4">Register Now →</a>
  </div>
</div>

<!-- How CIRS Works -->
<div class="container-fluid works-section py-5">
  <div class="container">
    <h3 class="text-center mb-5">How CIRS Works</h3>
    <div class="row g-4">
      <div class="col-12 col-md-3">
        <div class="work-card text-center">
          <h6 class="mb-2">Report Issue</h6>
          <p class="small mb-0">Submit a report about infrastructure problems</p>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="work-card text-center">
          <h6 class="mb-2">Verify Report</h6>
          <p class="small mb-0">Our team verifies and categorizes issues</p>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="work-card text-center">
          <h6 class="mb-2">Track Progress</h6>
          <p class="small mb-0">Monitor the resolution timeline</p>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="work-card text-center">
          <h6 class="mb-2">Community Impact</h6>
          <p class="small mb-0">See the improvements in your community</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Divider -->
<div class="container-fluid">
  <div class="container"><hr class="my-0" style="opacity:.3"></div>
</div>

<!-- Footer -->
<footer class="site-footer pt-4">
  <div class="container pb-4">
    <div class="row gy-4">
      <div class="col-12 col-md-3">
        <h6 class="text-white">About CIRS</h6>
        <p class="small mb-0">Empowering communities to report and track issues effectively.</p>
      </div>

      <div class="col-12 col-md-3">
        <h6 class="text-white">Quick Links</h6>
        <ul class="list-unstyled small mb-0">
          <li><a href="{{ url('/') }}">Home</a></li>
          <li><a href="{{ url('/about') }}">About</a></li>
          <li><a href="{{ url('/contact') }}">Contact</a></li>
        </ul>
      </div>

      <div class="col-12 col-md-3">
        <h6 class="text-white">Contact Info</h6>
        <ul class="list-unstyled small mb-0">
          <li>Cebu City</li>
          <li>City, State 12345</li>
          <li>Contact@gmail.com</li>
          <li>(63) 966 315 9555</li>
        </ul>
      </div>

      <div class="col-12 col-md-3">
        <h6 class="text-white">Follow Us</h6>
        <ul class="list-unstyled small mb-0">
          <li><a href="#">Facebook</a></li>
          <li><a href="#">Twitter</a></li>
          <li><a href="#">LinkedIn</a></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="footer-bottom py-3">
    <div class="container text-center small">
      © 2025 Community Infrastructure Reporting System. All rights reserved.
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
