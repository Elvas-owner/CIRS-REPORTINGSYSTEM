<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact - CIRS</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/LandingPage.css') }}">
  <link rel="stylesheet" href="{{ asset('css/Contact.css') }}">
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
        <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ url('/contact') }}">Contact</a></li>
      </ul>

      <div class="nav-buttons">
        <a href="{{ url('/login') }}" class="btn btn-login">Login</a>
        <a href="{{ url('/register') }}" class="btn btn-register">Register</a>
      </div>
    </div>
  </div>
</nav>

<!-- CONTACT HEADER -->
<div class="container">
  <div class="contact-header">
    <h2>Contact Us</h2>
    <p>Have questions or feedback? Send us a message.</p>
  </div>

  <!-- CONTACT FORM -->
  <div class="contact-form">
    <form>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label>Full Name</label>
          <input type="text" class="form-control" required>
        </div>

        <div class="col-md-6 mb-3">
          <label>Email</label>
          <input type="email" class="form-control" required>
        </div>
      </div>

      <div class="mb-3">
        <label>Subject</label>
        <input type="text" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Message</label>
        <textarea class="form-control" rows="4" required></textarea>
      </div>

      <button type="submit" class="contact-btn">Send Message</button>
    </form>
  </div>
</div>

<!-- FOOTER -->
<footer class="site-footer pt-4 mt-5">
  <div class="container pb-4">
    <div class="row gy-4">

      <div class="col-md-3">
        <h6 class="text-white">About CIRS</h6>
        <p class="small mb-0">Empowering communities through digital reporting.</p>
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
    <div class="text-center small">
      © 2025 Community Infrastructure Reporting System. All rights reserved.
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>