<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Board of Trade & Technical Education Islamabad</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link rel="icon" href="{{asset('images/favicon.png')}}" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('cs/home.css') }}" />
  </head>
  <body>
    <!-- Header -->
    <header>
      <div class="header-content container">
        <img src="images/i.png" alt="Logo" />
        <span>:info@btte.com.pk</span>
      </div>
    </header>

    <!-- Hero Section -->
    <section
      class="hero-section container my-4 d-flex flex-column flex-md-row align-items-center justify-content-center gap-3"
    >
      <img
        src="images/header.jpg"
        alt="Hostel Image"
        class="img-fluid col-md-8 col-10"
      />
     <a href="{{route('varification')}}" class="hero-btn btn col-md-1 col-12 mt-3 mt-md-4">Verification</a>
    </section>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
      <div class="container">
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="{{route('home')}}">HOME</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('trades')}}">TRADES</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('partners')}}">PARTNER INSTITUTE</a></li>
            <li class="nav-item">
              <a class="nav-link" href="{{route('contact')}}">CONTACT US</a>
            </li>
          </ul>
          <div class="d-flex align-items-center gap-2">
            <select class="form-select form-select-sm">
              <option>Select Language</option>
              <option>English</option>
              <option>Urdu</option>
            </select>
            <span class="powered">
              Powered by &nbsp;
              <span class="google-logo">
                <span style="color: #4285f4">G</span>
                <span style="color: #ea4335">o</span>
                <span style="color: #fbbc05">o</span>
                <span style="color: #4285f4">g</span>
                <span style="color: #34a853">l</span>
                <span style="color: #ea4335">e</span>
              </span>
              <a href="https://translate.google.com/?sl=auto&tl=en&op=translate" target="_blank" style=" color: white; text-decoration: none;">
           &nbsp; TRANSLATE
        </a>
            </span>
          </div>
        </div>
      </div>
    </nav>
    <!-- vedio -->
    <div class="video-container">
      <video autoplay muted loop class="full-video">
        <source
          src="{{asset('images/5551779-uhd_3840_2160_30fps.mp4')}}"
          type="video/mp4"
        />
      </video>
    </div>