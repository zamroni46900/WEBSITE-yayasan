<?php

require 'functions.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Yayasan Griya Nurul Quran</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <style>
    /* body {
        background: linear-gradient(135deg, #a8e063, #56ab2f);
    } */


    .footer {
        background-color: #343a40;
        color: #ffffff;
        padding: 40px 0;
    }

    .footer .logo {
        font-size: 24px;
        font-weight: bold;
    }

    .footer a {
        color: #ffffff;
        text-decoration: none;
    }

    .footer a:hover {
        text-decoration: underline;
    }

    .footer .social-icons a {
        margin: 0 10px;
        color: #ffffff;
    }

    .footer .social-icons a:hover {
        color: #17a2b8;
    }
    </style>
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0">

        <a href="index.html" class="navbar-brand d-flex align-items-center border-end px-4 px-lg-5">
            <img src="img/android-chrome-192x192.png" alt="Logo" width="50">
            <a href="#"></a>
            <h2 class="m-0"><i class="text-primary me-2"></i>YAYASAN GRIYA NURUL QUR'AN</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-2">
                <a href="?page=landingpage" class="nav-item nav-link">Beranda | <i
                        class="bi bi-house-door-fill"></i></a>
                <!-- <div class="nav-item dropdown"> -->
                <a href="?page=daftar" class=" nav-link">Pendaftaran | <i class="bi bi-file-earmark-ppt-fill"></i></a>
                <!-- <a href="admin/index.php" class=" nav-link" data-bs-toggle="dropdown">Admin</a> -->
                <!-- <a href="Admin_2/index.php" class=" nav-link">Admin2</a> -->
                <!-- <div class="dropdown-menu bg-light m-0"> -->
                <!-- <a href="feature.html" class="dropdown-item">Features</a> -->
                <!-- <a href="admin/index.php" class="dropdown-item">Pondok pesantren</a>
                        <a href="?page=tpq" class="dropdown-item">Madrasah Diniyah</a>
                        <a href="?page=tpq" class="dropdown-item">Taman Pendidikan Al-Qur'an</a>
                        <a href="?page=tpq" class="dropdown-item">Tahsinul Qur'an</a> -->
                <!-- <a href="appointment.html" class="dropdown-item">Appointment</a>
                        <a href="team.html" class="dropdown-item">Our Team</a>
                        <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                        <a href="404.html" class="dropdown-item">404 Page</a> -->
                <!-- </div> -->
                <!-- </div> -->
                <a href="?page=contact" class="nav-item nav-link">Hubungi Kami | <i
                        class="bi bi-telephone-fill"></i></a>
            </div>
            <!-- <a href="" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Get Started<i class="fa fa-arrow-right ms-3"></i></a> -->
        </div>
    </nav>
    <!-- Navbar End -->



    <!-- Content Start -->

    <?php
    error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
    echo $variable;
    if ($_GET['page'] == "landingpage") {
        include "landing_page.php";
    } else if ($_GET['page'] == "galeri") {
        include "galeri.php";
    } else if ($_GET['page'] == "daftar") {
        include "pendaftaran_tpq.php";
    } else if ($_GET['page'] == "about") {
        include "about.php";
    } else if ($_GET['page'] == "contact") {
        include "contact.php";
    } else {
        include 'landing_page.php';
    };
    ?>
    <!-- Content End -->

    <!-- Footer Start -->
    <footer class="footer text-center text-lg-start">
        <div class="container">
            <div class="row">
                <!-- Logo and About -->
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="logo mb-2"><img src="img/android-chrome-192x192.png" alt="logo"></div>
                    <p>YAYASAN GRIYA NURUL QUR'AN</p>
                </div>

                <!-- Navigation Links -->
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3 text-light" style="border-bottom: 1px solid black; border-radius: 12px;">Info</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home">Madrasah Diniyah</a></li>
                        <li><a href="#about">Tahsinul Qur'an</a></li>
                        <li><a href="#services">Pondok Pesantren</a></li>
                        <li><a href="#contact">TPQ</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3 text-light" style="border-bottom: 1px solid black; border-radius: 12px;">Contact Us
                    </h5>
                    <p><i class="bi bi-geo-alt"></i> 123 Street, City, Country</p>
                    <p><i class="bi bi-telephone"></i> +123 456 7890</p>
                    <p><i class="bi bi-envelope"></i> email@example.com</p>
                    <div class="social-icons mt-2">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <p>&copy; 2024 Your Company. All rights reserved.</p>
        </div>
    </footer>
    <!-- Footer End -->


    <!-- Copyright Start -->

    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>