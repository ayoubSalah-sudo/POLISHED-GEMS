<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?? 'en' ?>">
<head>
  <!-- Basic Page Needs -->
  <meta charset="utf-8">
  <title>Polished Gems</title>

  <!-- Mobile Specific Metas -->
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Student Portal for University Management">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="author" content="Polished Gems">

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="<?= asset('front/images/favicon.png') ?>" />

  <!-- CSS -->
  <!-- Themefisher Icon font -->
  <link rel="stylesheet" href="<?= asset('front/plugins/themefisher-font/style.css') ?>">
  <!-- bootstrap.min css -->
  <link rel="stylesheet" href="<?= asset('front/plugins/bootstrap/bootstrap.min.css') ?>">
  <!-- Lightbox.min css -->
  <link rel="stylesheet" href="<?= asset('front/plugins/lightbox2/css/lightbox.min.css') ?>">
  <!-- animation css -->
  <link rel="stylesheet" href="<?= asset('front/plugins/animate/animate.css') ?>">
  <!-- Slick Carousel -->
  <link rel="stylesheet" href="<?= asset('front/plugins/slick/slick.css') ?>">
  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="<?= asset('front/css/style.css') ?>">
  <!-- Modern Enhancements -->
  <link rel="stylesheet" href="<?= asset('css/enhancements.css') ?>">
  <!-- Chatbot -->
  <link rel="stylesheet" href="<?= asset('css/chatbot.css') ?>">
</head>

<body id="body">

  <!-- Preloader -->
  <div id="preloader">
    <div class='preloader'>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>

  <!-- Fixed Navigation -->
  <header class="navigation fixed-top">
    <div class="container">
      <!-- main nav -->
      <nav class="navbar navbar-expand-lg navbar-light px-0">
        <!-- logo -->
        <a class="navbar-brand logo" href="<?= url('/') ?>">
          <img loading="lazy" class="logo-default" src="<?= asset('front/images/logo.png') ?>" alt="logo" />
          <img loading="lazy" class="logo-white" src="<?= asset('front/images/logo-white.png') ?>" alt="logo" />
        </a>
        <!-- /logo -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation"
          aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navigation">
          <ul class="navbar-nav ml-auto text-center">
            <?php if (isset($_SESSION['user_id'])): ?>
              <!-- Logged in menu -->
              <li class="nav-item">
                <a class="nav-link" href="<?= url('/reclamations') ?>">My Reclamations</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?= url('/reclamations/create') ?>">New Reclamation</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#!" role="button" data-toggle="dropdown"
                  aria-haspopup="true" aria-expanded="false">
                  <?= htmlspecialchars($_SESSION['name'] ?? 'User') ?> <i class="tf-ion-chevron-down"></i>
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="<?= url('/profile') ?>">My Profile</a></li>
                  <li><a class="dropdown-item" href="<?= url('/settings') ?>">Settings</a></li>
                  <li><a class="dropdown-item" href="<?= url('/logout') ?>">Logout</a></li>
                </ul>
              </li>
            <?php else: ?>
              <!-- Guest menu -->
              <li class="nav-item">
                <a class="nav-link" href="<?= url('/login') ?>">Login</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?= url('/register') ?>">Register</a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </nav>
      <!-- /main nav -->
    </div>
  </header>

  <!-- Main Content Area -->
  <?= $content ?>

  <!-- Footer -->
  <footer id="footer" class="bg-one">
    <div class="top-footer">
      <div class="container">
        <div class="row justify-content-around">
          <div class="col-lg-4 col-md-6 mb-5 mb-lg-0">
            <h3>About Polished Gems</h3>
            <p>Your trusted student portal for managing reclamations, tracking progress, and staying connected with university services.</p>
          </div>

          <div class="col-lg-3 col-md-6 mb-5 mb-lg-0">
            <ul>
              <li>
                <h3>Quick Links</h3>
              </li>
              <li><a href="<?= url('/reclamations') ?>">Reclamations</a></li>
              <li><a href="<?= url('/profile') ?>">My Profile</a></li>
              <li><a href="<?= url('/settings') ?>">Settings</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-md-6 mb-5 mb-md-0">
            <ul>
              <li>
                <h3>Support</h3>
              </li>
              <li><a href="<?= url('/reclamations/create') ?>">Submit Reclamation</a></li>
              <li><a href="<?= url('/login') ?>">Login</a></li>
              <li><a href="<?= url('/register') ?>">Register</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6">
            <ul>
              <li>
                <h3>Connect with us</h3>
              </li>
              <li><a href="#">Facebook</a></li>
              <li><a href="#">Twitter</a></li>
              <li><a href="#">Instagram</a></li>
            </ul>
          </div>

        </div>
      </div> <!-- end container -->
    </div>
    <div class="footer-bottom">
      <h5>&copy; Copyright <?= date('Y') ?>. All rights reserved.</h5>
      <h6>Polished Gems - Student Portal</h6>
    </div>
  </footer> <!-- end footer -->

  <!-- Essential Scripts -->
  <!-- Main jQuery -->
  <script src="<?= asset('front/plugins/jquery/jquery.min.js') ?>"></script>

  <!-- Bootstrap4 -->
  <script src="<?= asset('front/plugins/bootstrap/bootstrap.min.js') ?>"></script>
  <!-- Parallax -->
  <script src="<?= asset('front/plugins/parallax/jquery.parallax-1.1.3.js') ?>"></script>
  <!-- lightbox -->
  <script src="<?= asset('front/plugins/lightbox2/js/lightbox.min.js') ?>"></script>
  <!-- Slick Carousel -->
  <script src="<?= asset('front/plugins/slick/slick.min.js') ?>"></script>
  <!-- filter -->
  <script src="<?= asset('front/plugins/filterizr/jquery.filterizr.min.js') ?>"></script>
  <!-- Smooth Scroll js -->
  <script src="<?= asset('front/plugins/smooth-scroll/smooth-scroll.min.js') ?>"></script>

  <!-- Custom js -->
  <script src="<?= asset('front/js/script.js') ?>"></script>
  <!-- Chatbot -->
  <script src="<?= asset('js/chatbot.js') ?>"></script>

</body>

</html>
