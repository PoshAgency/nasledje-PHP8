<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>

<link href="css/slick.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/swiper.min.css">

</head>
<body class="index-page loading">

<?php echo view('front/templates/header.php'); ?>

<section class="newsletter" style="height: 100vh;display: flex;align-items: center;justify-content: center;">
    <div class="container text-center">
        <div class="row">
            <div class="col-12">
                <img src="images/contact-bg.png" alt="" class="img-fluid" />
                <h2 class="extrabold">OUR INSIGHTS TO YOUR INBOX</h2>
                <h4 class="gray bold mt-4 h3">example Newsletter</h4>
                <form action="register/validate_newsletter" method="post" class="newsletter_form" id="newsletter_form">
                    <input name="name" type="text" class="form-control newsletter-form-input" placeholder="Your name" style="position: absolute !important; top: -999px; left: -999px; visibility: hidden; opacity: 0;width: 0;height: 0 !important;padding: 0 !important;margin: 0 !important;">
                    <input type="text" class="custom-input" name="email" placeholder="Enter your email address"/>
                    <button class="custom-submit"><img src="images/right-button-arrow.png" alt="" class="img-fluid" /></button>
                </form>
                <p id="newsletter_response"></p>
            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="js/app.js"></script>
</body>
</html>