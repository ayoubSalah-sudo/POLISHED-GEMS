<?php
// Ensure helpers are loaded
if (!function_exists('base_path')) {
    require_once __DIR__ . '/../helpers.php';
}

// Trigger language switch if param exists
if (isset($_GET['lang'])) {
    __('dashboard'); // This call will set the session
}

// Get pending reclamations count for notifications
$pendingCount = 0;
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    require_once __DIR__ . '/../../models/BaseModel.php';
    require_once __DIR__ . '/../../models/Reclamation.php';
    $reclamationModel = new Reclamation();
    $pendingReclamations = $reclamationModel->findAll(['status' => 'open']);
    $pendingCount = count($pendingReclamations);
}
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?? 'en' ?>">
<head>
  <meta charset="utf-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <meta name="description" content=""/>
  <meta name="author" content=""/>
  <title>Polished Gems</title>

  <!--favicon-->
  <link rel="icon" href="<?= asset('admin/images/favicon.ico') ?>" type="image/x-icon">
  <!-- Vector CSS -->
  <link href="<?= asset('admin/plugins/vectormap/jquery-jvectormap-2.0.2.css') ?>" rel="stylesheet"/>
  <!-- simplebar CSS-->
  <link href="<?= asset('admin/plugins/simplebar/css/simplebar.css') ?>" rel="stylesheet"/>
  <!-- Bootstrap core CSS-->
  <link href="<?= asset('admin/css/bootstrap.min.css') ?>" rel="stylesheet"/>
  <!-- animate CSS-->
  <link href="<?= asset('admin/css/animate.css') ?>" rel="stylesheet" type="text/css"/>
  <!-- Icons CSS-->
  <link href="<?= asset('admin/css/icons.css') ?>" rel="stylesheet" type="text/css"/>
  <!-- Sidebar CSS-->
  <link href="<?= asset('admin/css/sidebar-menu.css') ?>" rel="stylesheet"/>
  <!-- Custom Style-->
  <link href="<?= asset('admin/css/app-style.css') ?>" rel="stylesheet"/>
  <!-- Modern Enhancements -->
  <link href="<?= asset('css/enhancements.css') ?>" rel="stylesheet"/>
  
  <style>
    /* Force high contrast for form controls in admin */
    .form-control {
        background-color: rgba(255, 255, 255, 0.1) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
    }
    .form-control:focus {
        background-color: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
    }
    select.form-control option {
        background-color: #000000 !important;
        color: #ffffff !important;
    }
    ::placeholder {
        color: rgba(255, 255, 255, 0.6) !important;
    }
    
    /* Enhanced search bar styling */
    .search-bar {
        position: relative;
        width: 100%;
        max-width: 400px;
    }
    .search-bar input.form-control {
        padding-right: 45px;
        border-radius: 25px !important;
        background-color: rgba(255, 255, 255, 0.15) !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        transition: all 0.3s ease;
    }
    .search-bar input.form-control:focus {
        background-color: rgba(255, 255, 255, 0.25) !important;
        border-color: rgba(255, 255, 255, 0.4) !important;
        box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.15) !important;
    }
    .search-bar button {
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px 12px;
        color: rgba(255, 255, 255, 0.7);
        transition: color 0.3s ease;
    }
    .search-bar button:hover {
        color: #ffffff;
    }
    .search-bar button i {
        font-size: 16px;
    }
  </style>
</head>

<body class="bg-theme bg-theme1">
 
<!-- Start wrapper-->
 <div id="wrapper">
 
  <!--Start sidebar-wrapper-->
   <div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
     <div class="brand-logo">
      <a href="<?= url('reclamations') ?>">
       <img src="<?= asset('admin/images/logo-icon.png') ?>" class="logo-icon" alt="logo icon">
       <h5 class="logo-text">Polished-Gems</h5>
     </a>
   </div>
   <ul class="sidebar-menu do-nicescrol">
      <li class="sidebar-header"><?= __('main_navigation') ?></li>


      <li>
        <a href="<?= url('reclamations') ?>">
          <i class="zmdi zmdi-format-list-bulleted"></i> <span><?= __('reclamations') ?></span>
        </a>
      </li>

      <li class="sidebar-header"><?= __('filters') ?></li>
       <li>
        <a href="<?= url('reclamations'); ?>?status=open">
          <i class="zmdi zmdi-alert-circle text-danger"></i> <span><?= __('pending') ?></span>
        </a>
      </li>
      <li>
        <a href="<?= url('reclamations'); ?>?status=in_progress">
          <i class="zmdi zmdi-time-restore text-warning"></i> <span><?= __('in_progress') ?></span>
        </a>
      </li>
      <li>
        <a href="<?= url('reclamations'); ?>?status=resolved">
          <i class="zmdi zmdi-check-circle text-success"></i> <span><?= __('resolved') ?></span>
        </a>
      </li>

      <li>
        <a href="<?= url('admin/banned-users') ?>">
          <i class="zmdi zmdi-block text-danger"></i> <span>Banned Users</span>
        </a>
      </li>

    </ul>
   
   </div>
   <!--End sidebar-wrapper-->

<!--Start topbar header-->
<header class="topbar-nav">
 <nav class="navbar navbar-expand fixed-top">
  <ul class="navbar-nav mr-auto align-items-center">
    <li class="nav-item">
      <a class="nav-link toggle-menu" href="javascript:void();">
       <i class="icon-menu menu-icon"></i>
     </a>
    </li>
    <li class="nav-item" style="width: 400px;">
      <form class="search-bar" method="get" action="<?= url('reclamations') ?>">
        <input type="text" class="form-control" name="search" placeholder="<?= __('search_placeholder') ?>" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        <button type="submit"><i class="icon-magnifier"></i></button>
      </form>
    </li>
  </ul>
     
  <ul class="navbar-nav align-items-center right-nav-link">
    <li class="nav-item dropdown-lg">
      <a class="nav-link dropdown-toggle dropdown-toggle-nocaret waves-effect" data-toggle="dropdown" href="javascript:void();">
      <i class="fa fa-envelope-open-o"></i></a>
    </li>
    <li class="nav-item dropdown-lg">
      <a class="nav-link waves-effect" href="<?= url('reclamations?status=open') ?>" title="<?= __('pending') ?> Reclamations">
      <i class="fa fa-bell-o"></i><?php if ($pendingCount > 0): ?><span class="badge badge-danger badge-up"><?= $pendingCount ?></span><?php endif; ?></a>
    </li>
    <li class="nav-item language">
      <a class="nav-link dropdown-toggle dropdown-toggle-nocaret waves-effect" data-toggle="dropdown" href="javascript:void();"><i class="fa fa-flag"></i></a>
      <ul class="dropdown-menu dropdown-menu-right">
          <li class="dropdown-item"> <a href="?lang=en" class="d-flex align-items-center" style="text-decoration:none;"><i class="flag-icon flag-icon-gb mr-2"></i> <?= __('english') ?></a></li>
          <li class="dropdown-item"> <a href="?lang=fr" class="d-flex align-items-center" style="text-decoration:none;"><i class="flag-icon flag-icon-fr mr-2"></i> <?= __('french') ?></a></li>
        </ul>
    </li>
    <li class="nav-item">
      <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" data-toggle="dropdown" href="#">
        <span class="user-profile"><img src="<?= asset('admin/images/user-avatar.avif') ?>" class="img-circle" alt="user avatar"></span>
      </a>
      <ul class="dropdown-menu dropdown-menu-right">
       <li class="dropdown-item user-details">
        <a href="javaScript:void();">
           <div class="media">
             <div class="avatar"><img class="align-self-start mr-3" src="<?= asset('admin/images/user-avatar.avif') ?>" alt="user avatar"></div>
            <div class="media-body">
            <h6 class="mt-2 user-title"><?= htmlspecialchars($_SESSION['name'] ?? 'Admin') ?></h6>
            <p class="user-subtitle"><?= htmlspecialchars($_SESSION['email'] ?? 'admin@example.com') ?></p>
            </div>
           </div>
          </a>
        </li>
        <li class="dropdown-divider"></li>
        <li class="dropdown-item">
          <a href="<?= url('reclamations') ?>" style="text-decoration:none;color:inherit;">
            <i class="icon-envelope mr-2"></i> <?= __('inbox') ?>
            <?php if ($pendingCount > 0): ?>
              <span class="badge badge-danger float-right"><?= $pendingCount ?></span>
            <?php endif; ?>
          </a>
        </li>
        <li class="dropdown-divider"></li>
        <li class="dropdown-item">
          <a href="<?= url('profile') ?>" style="text-decoration:none;color:inherit;">
            <i class="icon-user mr-2"></i> <?= __('account') ?>
          </a>
        </li>
        <li class="dropdown-divider"></li>
        <li class="dropdown-item">
          <a href="<?= url('settings') ?>" style="text-decoration:none;color:inherit;">
            <i class="icon-settings mr-2"></i> <?= __('settings') ?>
          </a>
        </li>
        <li class="dropdown-divider"></li>
        <li class="dropdown-item">
          <a href="<?= url('logout') ?>" style="text-decoration:none;color:inherit;">
            <i class="icon-power mr-2"></i> <?= __('logout') ?>
          </a>
        </li>
      </ul>
    </li>
  </ul>
</nav>
</header>
<!--End topbar header-->

<div class="clearfix"></div>
	
  <div class="content-wrapper">
    <div class="container-fluid">

  <!--Start Dashboard Content-->
    <?= $content ?? '' ?>
  <!--End Dashboard Content-->
	  
	<!--start overlay-->
		  <div class="overlay toggle-menu"></div>
		<!--end overlay-->
		
    </div>
    <!-- End container-fluid-->
    
    </div><!--End content-wrapper-->
   <!--Start Back To Top Button-->
    <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
    <!--End Back To Top Button-->
	
	<!--Start footer-->
	<footer class="footer">
      <div class="container">
        <div class="text-center">
          Copyright © 2018 Dashtreme Admin
        </div>
      </div>
    </footer>
	<!--End footer-->
	
  <!--start color switcher-->
   <div class="right-sidebar">
    <div class="switcher-icon">
      <i class="zmdi zmdi-settings zmdi-hc-spin"></i>
    </div>
    <div class="right-sidebar-content">

      <p class="mb-0">Gaussion Texture</p>
      <hr>
      
      <ul class="switcher">
        <li id="theme1"></li>
        <li id="theme2"></li>
        <li id="theme3"></li>
        <li id="theme4"></li>
        <li id="theme5"></li>
        <li id="theme6"></li>
      </ul>

      <p class="mb-0">Gradient Background</p>
      <hr>
      
      <ul class="switcher">
        <li id="theme7"></li>
        <li id="theme8"></li>
        <li id="theme9"></li>
        <li id="theme10"></li>
        <li id="theme11"></li>
        <li id="theme12"></li>
		<li id="theme13"></li>
        <li id="theme14"></li>
        <li id="theme15"></li>
      </ul>
      
     </div>
   </div>
  <!--end color switcher-->
   
  </div><!--End wrapper-->

  <!-- Bootstrap core JavaScript-->
  <script src="<?= asset('admin/js/jquery.min.js') ?>"></script>
  <script src="<?= asset('admin/js/popper.min.js') ?>"></script>
  <script src="<?= asset('admin/js/bootstrap.min.js') ?>"></script>
	
 <!-- simplebar js -->
  <script src="<?= asset('admin/plugins/simplebar/js/simplebar.js') ?>"></script>
  <!-- sidebar-menu js -->
  <script src="<?= asset('admin/js/sidebar-menu.js') ?>"></script>

  <!-- Custom scripts -->
  <script src="<?= asset('admin/js/app-script.js') ?>"></script>
  <!-- Chart js -->
  
  <script src="<?= asset('admin/plugins/Chart.js/Chart.min.js') ?>"></script>
 
  <!-- Index js -->
  <script src="<?= asset('admin/js/index.js') ?>"></script>

  
</body>
</html>
