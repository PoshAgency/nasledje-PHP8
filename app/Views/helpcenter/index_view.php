<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>

</head>
<body class="help-center-page logged">

<?php echo view('front/templates/header.php'); ?>

<main id="site-root">
    <section>
        <div class="container">
            <div class="row">
                <div class="col-6">
                    <h1 class="light h2">Help Center</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="pt-0">
        <div class="container">
            <div class="row ail nowrap">
                <div class="col pr-150 sticky">
                    <ul class="side-links">
                        <li><a href="help-center" class="side-link active" title="My Account">General</a></li>
                        <li><a href="help-center/account" class="side-link" title="Account">Account</a></li>
                        <li><a href="help-center/subscription" class="side-link" title="Connect">Subscription</a></li>
                        <li><a href="help-center/watching" class="side-link" title="Watching">Watching</a></li>
                    </ul>
                </div>
                <div class="col">
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">What is LagreeOD?</h3>
                        <p class="f-16 light">LagreeOD is a new, unique video on demand platform created by Lagree Fitness including with live events powered by “The Lagree Method” and certified teachers.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Can I become a teacher?</h3>
                        <p class="f-16 light">Yes! Click here to learn more about our teacher & earning program.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">How much does the subscription cost?</h3>
                        <p class="f-16 light">LagreeOD offers three subscription options! Weekly option for <strong class="medium">$3.99 USD</strong>, Monthly <strong class="medium">$9.99 USD</strong>. We also offer an annual subscription option for <strong class="medium">$99.99</strong>.
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Can I watch the LagreeOD classes from any device?</h3>
                        <p class="f-16 light">Yes! You can watch them on computer, mobile device or tablet that you access the site through and you can also stream it to any TV through AirPlay or Chromecast!</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Are the teachers certified?</h3>
                        <p class="f-16 light">All LagreeOD teachers are certified by Lagree Fitness.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Can I create a playlist?</h3>
                        <p class="f-16 light">Playlist feature will be available end of January 2022.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Can I do this workout if I am pregnant?</h3>
                        <p class="f-16 light">As always, consult with your physician before beginning any new workout regimen. With that said, Lagree is an excellent choice for pregnancy as it is low impact and gentle on your body. These are the Lagree moves that we advise you stay away from:
                        <br><br>
                        · Supercrunch<br>
                        · Kneeling Ab Crunch<br>
                        · Tailbone Angel<br>
                        · Swimmer<br>
                        · Any oblique move that is not using neutral spine<br>
                        · Any move on the back of the Micro
                        <br><br>
                        Some great alternatives to these moves are:<br>
                        Kneeling plank holds, side planks, bear, scrambled egg, and upper body moves.<br>
                        *Additionally, adding an extra light spring for light moves in the front will offer more support and is highly recommended.</p>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="light">Still Have Questions? No Problems, <a href="contact-us" class="link link-red red text-underline">Contact Our Support</a>.</h3>
                </div>
            </div>
        </div>
    </section>
</main>

<?php echo view('front/templates/footer.php'); ?>
<?php echo view('front/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="js/app.js?v=48"></script>
<!-- <script src="js/fb_register.js"></script>
<script src="js/fb_login.js"></script>
<script src="js/google_login.js"></script> -->
</body>
</html>