<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Dashboard - NiceAdmin Bootstrap Template</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- Custom CSS to keep sidebar always visible -->
  <style>
    
    /* Force sidebar to always be visible - matching original NiceAdmin layout */
    body {
      padding-left: 300px !important;
      padding-top: 60px !important; /* Account for header */
    }
    
    body.toggle-sidebar {
      padding-left: 300px !important;
      padding-top: 60px !important;
    }
    
    #sidebar {
      left: 0 !important;
      width: 300px !important;
      transform: translateX(0) !important;
      position: fixed !important;
      top: 0 !important;
      height: 100vh !important;
      z-index: 999 !important;
    }
    
    /* Keep toggle button visible but prevent it from hiding sidebar */
    .toggle-sidebar-btn {
      display: block !important;
      cursor: pointer !important;
    }
    
    /* Header alignment - fully aligned with sidebar */
    #header {
      left: 300px !important;
      right: 0 !important;
      width: calc(100% - 300px) !important;
      max-width: calc(100% - 300px) !important;
      padding-left: 0 !important;
      margin-left: 0 !important;
      margin-right: 0 !important;
      position: fixed !important;
      top: 0 !important;
      display: flex !important;
      align-items: center !important;
      gap: 20px !important;
      z-index: 1000 !important;
    }
    
    /* Align header toggle button container with sidebar nav links - match 15px left padding */
    #header > div:first-child {
      padding-left: 15px !important;
      margin-left: 0 !important;
      width: auto !important;
      flex-shrink: 0 !important;
      display: flex !important;
      align-items: center !important;
    }
    
    /* Center search bar in header - between logo and icons */
    #header .search-bar {
      display: flex !important;
      visibility: visible !important;
      position: absolute !important;
      left: 50% !important;
      transform: translateX(-50%) !important;
      justify-content: center !important;
      max-width: 400px !important;
      width: 400px !important;
    }
    
    /* Ensure header nav (right side icons) align properly */
    #header .header-nav {
      padding-right: 15px !important;
      margin-right: 0 !important;
      display: flex !important;
      flex-shrink: 0 !important;
      margin-left: auto !important;
    }
    
    body.toggle-sidebar #header {
      left: 300px !important;
      right: 0 !important;
      width: calc(100% - 300px) !important;
      max-width: calc(100% - 300px) !important;
    }
    
    /* Align header toggle button container with sidebar nav links - match 15px left padding */
    #header > div:first-child {
      padding-left: 15px !important;
      margin-left: 0 !important;
      width: auto !important;
      flex-shrink: 0 !important;
      display: flex !important;
      align-items: center !important;
    }
    
    /* Style sidebar logo at the top */
    #sidebar .logo {
      display: flex !important;
      align-items: center !important;
      justify-content: flex-start !important;
      text-decoration: none !important;
      color: #012970 !important;
      font-weight: 600 !important;
      font-size: 18px !important;
      position: fixed !important;
      left: 0 !important;
      width: 300px !important;
      border-bottom: 1px solid #e9ecef !important;
      padding: 20px 15px !important;
      top: 0 !important;
      background: #fff !important;
      z-index: 1001 !important;
      margin: 0 !important;
    }
    
    #sidebar .logo img {
      height: 40px !important;
      width: auto !important;
    }
    
    #sidebar .logo span {
      display: block !important;
    }
    
    /* Ensure sidebar nav starts below logo */
    #sidebar .sidebar-nav {
      margin-top: 80px !important; /* Space for fixed logo */
    }
    
    /* Ensure London, Paris, and Tokyo links are ALWAYS visible - highest priority */
    #sidebar .nav-item a[href*="london"],
    #sidebar .nav-item a[href*="paris"],
    #sidebar .nav-item a[href*="tokyo"],
    #sidebar .nav-item a[href*="london"] span,
    #sidebar .nav-item a[href*="paris"] span,
    #sidebar .nav-item a[href*="tokyo"] span,
    #sidebar .nav-item a[href*="london"] i,
    #sidebar .nav-item a[href*="paris"] i,
    #sidebar .nav-item a[href*="tokyo"] i {
      display: flex !important;
      visibility: visible !important;
      opacity: 1 !important;
      pointer-events: auto !important;
    }
    
    /* Ensure the nav-item containers for London, Paris, Tokyo are ALWAYS visible */
    #sidebar .nav-item:has(a[href*="london"]),
    #sidebar .nav-item:has(a[href*="paris"]),
    #sidebar .nav-item:has(a[href*="tokyo"]),
    li.nav-item:has(a[href*="london"]),
    li.nav-item:has(a[href*="paris"]),
    li.nav-item:has(a[href*="tokyo"]) {
      display: block !important;
      visibility: visible !important;
      opacity: 1 !important;
      height: auto !important;
      overflow: visible !important;
    }
    
    /* Override any collapse or hide classes for city links */
    #sidebar .nav-item a[href*="london"].collapsed,
    #sidebar .nav-item a[href*="paris"].collapsed,
    #sidebar .nav-item a[href*="tokyo"].collapsed {
      display: flex !important;
      visibility: visible !important;
      opacity: 1 !important;
    }
    
    /* Prevent any parent collapse from hiding city links */
    #sidebar:has(.nav-item a[href*="london"]) .nav-item a[href*="london"],
    #sidebar:has(.nav-item a[href*="paris"]) .nav-item a[href*="paris"],
    #sidebar:has(.nav-item a[href*="tokyo"]) .nav-item a[href*="tokyo"] {
      display: flex !important;
      visibility: visible !important;
      opacity: 1 !important;
    }
    
    /* Center search bar in header - between logo and icons */
    #header .search-bar {
      display: flex !important;
      visibility: visible !important;
      position: absolute !important;
      left: 50% !important;
      transform: translateX(-50%) !important;
      justify-content: center !important;
      padding-left: 0 !important;
      padding-right: 0 !important;
      max-width: 400px !important;
      width: 400px !important;
    }
    
    /* Ensure header nav (right side icons) align properly */
    #header .header-nav {
      padding-right: 15px !important;
      margin-right: 0 !important;
      display: flex !important;
      flex-shrink: 0 !important;
      margin-left: auto !important;
    }
    
    /* Ensure toggle button is visible and styled */
    .toggle-sidebar-btn {
      font-size: 32px !important;
      padding-left: 10px !important;
      cursor: pointer !important;
      color: #012970 !important;
      display: block !important;
    }
    
    /* Search form styling to match theme */
    #header .search-form {
      width: 100% !important;
      max-width: 400px !important;
    }
    
    #header .search-form input {
      border: 1px solid #ddd !important;
      border-radius: 4px !important;
      padding: 8px 12px !important;
      width: 100% !important;
    }
    
    #header .search-form button {
      background: transparent !important;
      border: none !important;
      padding: 8px 12px !important;
      color: #012970 !important;
    }
    
    /* Ensure sidebar nav links maintain consistent 15px left padding for alignment */
    #sidebar .sidebar-nav .nav-link {
      padding-left: 15px !important;
    }
    
    /* Ensure sidebar is scrollable and maintains position */
    #sidebar {
      top: 0 !important;
      height: 100vh !important;
      overflow-y: auto !important;
      overflow-x: hidden !important;
      display: block !important;
      visibility: visible !important;
    }
    
    /* Style sidebar logo at the top */
    #sidebar .logo {
      display: flex !important;
      align-items: center !important;
      justify-content: flex-start !important;
      text-decoration: none !important;
      color: #012970 !important;
      font-weight: 600 !important;
      font-size: 18px !important;
      position: fixed !important;
      left: 0 !important;
      width: 300px !important;
      border-bottom: 1px solid #e9ecef !important;
      padding: 20px 15px !important;
      top: 0 !important;
      background: #fff !important;
      z-index: 1001 !important;
      margin: 0 !important;
    }
    
    #sidebar .logo img {
      height: 40px !important;
      width: auto !important;
    }
    
    #sidebar .logo span {
      display: block !important;
    }
    
    /* Ensure sidebar nav starts below logo */
    #sidebar .sidebar-nav {
      margin-top: 80px !important; /* Space for fixed logo */
    }
    
    #sidebar .sidebar-nav {
      padding: 0 !important;
    }
    
    /* Prevent sidebar from hiding */
    body.toggle-sidebar #sidebar {
      left: 0 !important;
      display: block !important;
      visibility: visible !important;
    }
    
    /* Main content uses body padding - no extra margin needed */
    #main {
      margin-left: 0 !important;
      padding-left: 0 !important;
      padding-top: 0 !important;
      margin-top: 0 !important;
    }
    
    /* Footer uses body padding - no extra margin needed */
    #footer {
      margin-left: 0 !important;
    }
    
    /* Ensure sidebar doesn't collapse on mobile/tablet */
    @media (max-width: 1199px) {
      body {
        padding-left: 300px !important;
      }
      
      body.toggle-sidebar {
        padding-left: 300px !important;
      }
      
      #sidebar {
        left: 0 !important;
        width: 300px !important;
        transform: translateX(0) !important;
        top: 0 !important;
        height: 100vh !important;
        overflow-y: auto !important;
      }
      
      #header {
        top: 0 !important;
      }
      
      #header {
        left: 300px !important;
        right: 0 !important;
        width: calc(100% - 300px) !important;
        max-width: calc(100% - 300px) !important;
      }
    }
  </style>

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Updated: Nov 17 2023 with Bootstrap v5.3.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>


  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Toggle Button -->

    <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div><!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-bell"></i>
            <span class="badge bg-primary badge-number">4</span>
          </a><!-- End Notification Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
            <li class="dropdown-header">
              You have 4 new notifications
              <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-exclamation-circle text-warning"></i>
              <div>
                <h4>Lorem Ipsum</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>30 min. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-x-circle text-danger"></i>
              <div>
                <h4>Atque rerum nesciunt</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>1 hr. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-check-circle text-success"></i>
              <div>
                <h4>Sit rerum fuga</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>2 hrs. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-info-circle text-primary"></i>
              <div>
                <h4>Dicta reprehenderit</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>4 hrs. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>
            <li class="dropdown-footer">
              <a href="#">Show all notifications</a>
            </li>

          </ul><!-- End Notification Dropdown Items -->

        </li><!-- End Notification Nav -->

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-chat-left-text"></i>
            <span class="badge bg-success badge-number">3</span>
          </a><!-- End Messages Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
            <li class="dropdown-header">
              You have 3 new messages
              <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="message-item">
              <a href="#">
                <img src="assets/img/messages-1.jpg" alt="" class="rounded-circle">
                <div>
                  <h4>Maria Hudson</h4>
                  <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                  <p>4 hrs. ago</p>
                </div>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="message-item">
              <a href="#">
                <img src="assets/img/messages-2.jpg" alt="" class="rounded-circle">
                <div>
                  <h4>Anna Nelson</h4>
                  <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                  <p>6 hrs. ago</p>
                </div>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="message-item">
              <a href="#">
                <img src="assets/img/messages-3.jpg" alt="" class="rounded-circle">
                <div>
                  <h4>David Muldon</h4>
                  <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                  <p>8 hrs. ago</p>
                </div>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="dropdown-footer">
              <a href="#">Show all messages</a>
            </li>

          </ul><!-- End Messages Dropdown Items -->

        </li><!-- End Messages Nav -->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">K. Anderson</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>Kevin Anderson</h6>
              <span>Web Designer</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="#">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Nav -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <a href="index.php" class="logo d-flex align-items-center" style="padding: 20px 15px; border-bottom: 1px solid #e9ecef;">
      <img src="assets/img/logo.png" alt="">
      <span class="ms-2">NiceAdmin</span>
    </a><!-- End Logo -->

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="index.php?page=home">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Components</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="components-alerts.html">
              <i class="bi bi-circle"></i><span>Alerts</span>
            </a>
          </li>
          <li>
            <a href="components-accordion.html">
              <i class="bi bi-circle"></i><span>Accordion</span>
            </a>
          </li>
          <li>
            <a href="components-badges.html">
              <i class="bi bi-circle"></i><span>Badges</span>
            </a>
          </li>
          <li>
            <a href="components-breadcrumbs.html">
              <i class="bi bi-circle"></i><span>Breadcrumbs</span>
            </a>
          </li>
          <li>
            <a href="components-buttons.html">
              <i class="bi bi-circle"></i><span>Buttons</span>
            </a>
          </li>
          <li>
            <a href="components-cards.html">
              <i class="bi bi-circle"></i><span>Cards</span>
            </a>
          </li>
          <li>
            <a href="components-carousel.html">
              <i class="bi bi-circle"></i><span>Carousel</span>
            </a>
          </li>
          <li>
            <a href="components-list-group.html">
              <i class="bi bi-circle"></i><span>List group</span>
            </a>
          </li>
          <li>
            <a href="components-modal.html">
              <i class="bi bi-circle"></i><span>Modal</span>
            </a>
          </li>
          <li>
            <a href="components-tabs.html">
              <i class="bi bi-circle"></i><span>Tabs</span>
            </a>
          </li>
          <li>
            <a href="components-pagination.html">
              <i class="bi bi-circle"></i><span>Pagination</span>
            </a>
          </li>
          <li>
            <a href="components-progress.html">
              <i class="bi bi-circle"></i><span>Progress</span>
            </a>
          </li>
          <li>
            <a href="components-spinners.html">
              <i class="bi bi-circle"></i><span>Spinners</span>
            </a>
          </li>
          <li>
            <a href="components-tooltips.html">
              <i class="bi bi-circle"></i><span>Tooltips</span>
            </a>
          </li>
        </ul>
      </li><!-- End Components Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>Forms</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="forms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="forms-elements.html">
              <i class="bi bi-circle"></i><span>Form Elements</span>
            </a>
          </li>
          <li>
            <a href="forms-layouts.html">
              <i class="bi bi-circle"></i><span>Form Layouts</span>
            </a>
          </li>
          <li>
            <a href="forms-editors.html">
              <i class="bi bi-circle"></i><span>Form Editors</span>
            </a>
          </li>
          <li>
            <a href="forms-validation.html">
              <i class="bi bi-circle"></i><span>Form Validation</span>
            </a>
          </li>
        </ul>
      </li><!-- End Forms Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-layout-text-window-reverse"></i><span>Tables</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="tables-general.html">
              <i class="bi bi-circle"></i><span>General Tables</span>
            </a>
          </li>
          <li>
            <a href="tables-data.html">
              <i class="bi bi-circle"></i><span>Data Tables</span>
            </a>
          </li>
        </ul>
      </li><!-- End Tables Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#charts-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-bar-chart"></i><span>Charts</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="charts-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="charts-chartjs.html">
              <i class="bi bi-circle"></i><span>Chart.js</span>
            </a>
          </li>
          <li>
            <a href="charts-apexcharts.html">
              <i class="bi bi-circle"></i><span>ApexCharts</span>
            </a>
          </li>
          <li>
            <a href="charts-echarts.html">
              <i class="bi bi-circle"></i><span>ECharts</span>
            </a>
          </li>
        </ul>
      </li><!-- End Charts Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#icons-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-gem"></i><span>Icons</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="icons-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="icons-bootstrap.html">
              <i class="bi bi-circle"></i><span>Bootstrap Icons</span>
            </a>
          </li>
          <li>
            <a href="icons-remix.html">
              <i class="bi bi-circle"></i><span>Remix Icons</span>
            </a>
          </li>
          <li>
            <a href="icons-boxicons.html">
              <i class="bi bi-circle"></i><span>Boxicons</span>
            </a>
          </li>
        </ul>
      </li><!-- End Icons Nav -->

      <li class="nav-heading">Pages</li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="users-profile.html">
          <i class="bi bi-person"></i>
          <span>Profile</span>
        </a>
      </li><!-- End Profile Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-faq.html">
          <i class="bi bi-question-circle"></i>
          <span>F.A.Q</span>
        </a>
      </li><!-- End F.A.Q Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-contact.html">
          <i class="bi bi-envelope"></i>
          <span>Contact</span>
        </a>
      </li><!-- End Contact Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-register.html">
          <i class="bi bi-card-list"></i>
          <span>Register</span>
        </a>
      </li><!-- End Register Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-login.html">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Login</span>
        </a>
      </li><!-- End Login Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-error-404.html">
          <i class="bi bi-dash-circle"></i>
          <span>Error 404</span>
        </a>
      </li><!-- End Error 404 Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-blank.html">
          <i class="bi bi-file-earmark"></i>
          <span>Blank</span>
        </a>
      </li><!-- End Blank Page Nav -->

      <li class="nav-item">
        <a class="nav-link" href="index.php?page=london">
          <i class="bi bi-geo-alt"></i>
          <span>London</span>
        </a>
      </li><!-- End London Page Nav -->

      <li class="nav-item">
        <a class="nav-link" href="index.php?page=paris">
          <i class="bi bi-geo-alt"></i>
          <span>Paris</span>
        </a>
      </li><!-- End Paris Page Nav -->

      <li class="nav-item">
        <a class="nav-link" href="index.php?page=tokyo">
          <i class="bi bi-geo-alt"></i>
          <span>Tokyo</span>
        </a>
      </li><!-- End Tokyo Page Nav -->



    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <?php
    if (isset($_GET['page'])) {
        switch ($_GET['page']) {
            case 'london':
                include './pages/london.php';
                break;

            case 'paris':
                include './pages/paris.php';
                break;

            case 'tokyo':
                include './pages/tokyo.php';
                break;

            case 'home':
                include './pages/home.php';
                break;

            default:
                include './pages/home.php';
                break;
        }
    } else {
        include './pages/home.php';
    }
    ?>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>NiceAdmin</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      <!-- All the links in the footer should remain intact. -->
      <!-- You can delete the links only if you purchased the pro version. -->
      <!-- Licensing information: https://bootstrapmade.com/license/ -->
      <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

  <!-- Custom JavaScript to keep sidebar always visible and maintain scroll position -->
  <script>
    // Save and restore sidebar scroll position
    let sidebarScrollPosition = 0;
    
    // Save scroll position before navigation and ensure sidebar stays visible
    document.addEventListener('click', function(e) {
      const navLink = e.target.closest('#sidebar .sidebar-nav a');
      if (navLink) {
        // Prevent sidebar from disappearing when clicking any navigation link
        document.body.classList.remove('toggle-sidebar');
        const sidebar = document.getElementById('sidebar');
        if (sidebar) {
          sidebar.style.left = '0';
          sidebar.style.display = 'block';
          sidebar.style.visibility = 'visible';
          sidebar.style.opacity = '1';
        }
        
        // Save scroll position
        const sidebarNav = document.querySelector('#sidebar .sidebar-nav');
        if (sidebarNav) {
          sidebarScrollPosition = sidebarNav.scrollTop || sidebar.scrollTop || 0;
          sessionStorage.setItem('sidebarScrollPosition', sidebarScrollPosition);
        }
        
        // Ensure city links remain visible
        const cityLinks = document.querySelectorAll('#sidebar a[href*="london"], #sidebar a[href*="paris"], #sidebar a[href*="tokyo"]');
        cityLinks.forEach(function(link) {
          link.style.display = 'flex';
          link.style.visibility = 'visible';
          link.style.opacity = '1';
          const parent = link.closest('.nav-item');
          if (parent) {
            parent.style.display = 'block';
            parent.style.visibility = 'visible';
            parent.style.opacity = '1';
          }
        });
      }
    }, true);
    
    // Prevent sidebar from toggling and ensure it's always visible
    document.addEventListener('DOMContentLoaded', function() {
      const sidebar = document.getElementById('sidebar');
      const sidebarNav = document.querySelector('#sidebar .sidebar-nav');
      
      // Remove toggle-sidebar class if it exists - sidebar always visible
      document.body.classList.remove('toggle-sidebar');
      
      // Override the toggle button - prevent it from hiding sidebar
      const toggleBtn = document.querySelector('.toggle-sidebar-btn');
      if (toggleBtn) {
        // Remove existing event listeners by cloning
        const newToggleBtn = toggleBtn.cloneNode(true);
        toggleBtn.parentNode.replaceChild(newToggleBtn, toggleBtn);
        
        // Add new event listener that prevents hiding
        newToggleBtn.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          // Force sidebar to stay visible - do nothing on click
          document.body.classList.remove('toggle-sidebar');
          if (sidebar) {
            sidebar.style.left = '0';
            sidebar.style.display = 'block';
            sidebar.style.visibility = 'visible';
            sidebar.style.opacity = '1';
          }
        });
      }
      
      // Ensure sidebar is always visible on page load
      setTimeout(function() {
        document.body.classList.remove('toggle-sidebar');
        if (sidebar) {
          sidebar.style.left = '0';
          sidebar.style.width = '300px';
          sidebar.style.top = '60px';
          sidebar.style.height = 'calc(100vh - 60px)';
          sidebar.style.overflowY = 'auto';
          sidebar.style.display = 'block';
          sidebar.style.visibility = 'visible';
          sidebar.style.opacity = '1';
        }
        
        // Restore scroll position
        const savedPosition = sessionStorage.getItem('sidebarScrollPosition');
        if (savedPosition && sidebarNav) {
          setTimeout(function() {
            sidebarNav.scrollTop = parseInt(savedPosition);
            if (sidebar) {
              sidebar.scrollTop = parseInt(savedPosition);
            }
          }, 50);
        }
      }, 100);
      
      // Restore scroll position after page fully loads
      window.addEventListener('load', function() {
        const savedPosition = sessionStorage.getItem('sidebarScrollPosition');
        if (savedPosition && sidebarNav) {
          setTimeout(function() {
            sidebarNav.scrollTop = parseInt(savedPosition);
            if (sidebar) {
              sidebar.scrollTop = parseInt(savedPosition);
            }
          }, 50);
        }
      });
      
      // Function to ensure city links are always visible
      function ensureCityLinksVisible() {
        const cityLinks = document.querySelectorAll('#sidebar a[href*="london"], #sidebar a[href*="paris"], #sidebar a[href*="tokyo"]');
        cityLinks.forEach(function(link) {
          link.style.display = 'flex';
          link.style.visibility = 'visible';
          link.style.opacity = '1';
          link.style.pointerEvents = 'auto';
          link.classList.remove('collapsed');
          link.classList.remove('hide');
          const parent = link.closest('.nav-item');
          if (parent) {
            parent.style.display = 'block';
            parent.style.visibility = 'visible';
            parent.style.opacity = '1';
            parent.style.height = 'auto';
            parent.style.overflow = 'visible';
            parent.classList.remove('hide');
            parent.classList.remove('d-none');
          }
          // Ensure icon and span are visible
          const icon = link.querySelector('i');
          const span = link.querySelector('span');
          if (icon) {
            icon.style.display = 'inline-block';
            icon.style.visibility = 'visible';
            icon.style.opacity = '1';
          }
          if (span) {
            span.style.display = 'inline';
            span.style.visibility = 'visible';
            span.style.opacity = '1';
          }
        });
      }
      
      // Continuously ensure sidebar stays visible and city links remain visible (throttled)
      let lastCheck = 0;
      setInterval(function() {
        const now = Date.now();
        if (now - lastCheck < 1000) return; // Throttle to once per second
        lastCheck = now;
        
        document.body.classList.remove('toggle-sidebar');
        if (sidebar) {
          sidebar.style.left = '0';
          sidebar.style.display = 'block';
          sidebar.style.visibility = 'visible';
          sidebar.style.opacity = '1';
        }
        ensureCityLinksVisible();
      }, 1000);
      
      // Use MutationObserver with debouncing to prevent infinite loops
      let observerTimeout;
      const observer = new MutationObserver(function(mutations) {
        // Only react to mutations that might hide city links, not our own changes
        let shouldReact = false;
        mutations.forEach(function(mutation) {
          if (mutation.type === 'attributes') {
            const target = mutation.target;
            if (target && target.closest && !target.closest('a[href*="london"], a[href*="paris"], a[href*="tokyo"]')) {
              // Check if this mutation might affect city links
              if (mutation.attributeName === 'class' || mutation.attributeName === 'style') {
                shouldReact = true;
              }
            }
          }
        });
        
        if (shouldReact) {
          clearTimeout(observerTimeout);
          observerTimeout = setTimeout(function() {
            ensureCityLinksVisible();
          }, 100);
        }
      });
      
      // Observe the sidebar for any changes (with limited scope)
      if (sidebar) {
        observer.observe(sidebar, {
          childList: false, // Don't watch childList to reduce triggers
          subtree: false, // Don't watch subtree to reduce triggers
          attributes: true,
          attributeFilter: ['class'] // Only watch class changes, not style
        });
      }
      
      // Ensure city links are visible on page load
      setTimeout(function() {
        ensureCityLinksVisible();
      }, 100);
      
      // Ensure city links are visible after DOM is ready
      setTimeout(function() {
        ensureCityLinksVisible();
      }, 500);
    });
    
    // Global function to ensure city links are always visible (accessible from anywhere)
    function ensureCityLinksVisibleGlobal() {
      const cityLinks = document.querySelectorAll('#sidebar a[href*="london"], #sidebar a[href*="paris"], #sidebar a[href*="tokyo"]');
      cityLinks.forEach(function(link) {
        link.style.display = 'flex';
        link.style.visibility = 'visible';
        link.style.opacity = '1';
        link.style.pointerEvents = 'auto';
        link.classList.remove('collapsed');
        link.classList.remove('hide');
        const parent = link.closest('.nav-item');
        if (parent) {
          parent.style.display = 'block';
          parent.style.visibility = 'visible';
          parent.style.opacity = '1';
          parent.style.height = 'auto';
          parent.style.overflow = 'visible';
          parent.classList.remove('hide');
          parent.classList.remove('d-none');
        }
        const icon = link.querySelector('i');
        const span = link.querySelector('span');
        if (icon) {
          icon.style.display = 'inline-block';
          icon.style.visibility = 'visible';
          icon.style.opacity = '1';
        }
        if (span) {
          span.style.display = 'inline';
          span.style.visibility = 'visible';
          span.style.opacity = '1';
        }
      });
    }
    
    // Ensure sidebar and city links stay visible after page navigation
    window.addEventListener('load', function() {
      document.body.classList.remove('toggle-sidebar');
      const sidebar = document.getElementById('sidebar');
      if (sidebar) {
        sidebar.style.left = '0';
        sidebar.style.display = 'block';
        sidebar.style.visibility = 'visible';
        sidebar.style.opacity = '1';
      }
      
      ensureCityLinksVisibleGlobal();
      
      // Set up MutationObserver for page navigation with debouncing
      if (sidebar) {
        let navObserverTimeout;
        const navObserver = new MutationObserver(function(mutations) {
          // Debounce to prevent infinite loops
          clearTimeout(navObserverTimeout);
          navObserverTimeout = setTimeout(function() {
            ensureCityLinksVisibleGlobal();
          }, 200);
        });
        navObserver.observe(sidebar, {
          childList: false, // Don't watch childList
          subtree: false, // Don't watch subtree
          attributes: true,
          attributeFilter: ['class'] // Only watch class changes
        });
      }
      
      // Continuously check to ensure city links stay visible (throttled)
      let lastGlobalCheck = 0;
      setInterval(function() {
        const now = Date.now();
        if (now - lastGlobalCheck < 1000) return; // Throttle to once per second
        lastGlobalCheck = now;
        ensureCityLinksVisibleGlobal();
      }, 1000);
    });
  </script>

</body>

</html>