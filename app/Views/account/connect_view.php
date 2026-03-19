<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>
<!-- <link id="theme-css" href="css/swiper-bundle.min.css" rel="stylesheet" type="text/css" /> -->

</head>
<body class="account-page logged">

<?php echo view('front/templates/header.php'); ?>

<main id="site-root">
    <section class="py-0">
        <div class="container">
            <div class="row">
                <div class="col-12 py-100 bottom-border">
                    <h2 class="h3 flex aic jcsb">
                        ACCOUNT
                        <span class="btn btn-border btn-badge mobile-flex mobile-menu-button"><img src="images/arrow-down.svg" alt="" class="img-fluid" /></span>
                    </h2>
                </div>
            </div>
            <div class="acc-menu mobile">
                <div class="acc-menu-container" style="display: none;">
                    <p class="mb-100"></p>
                    <?php echo view('front/templates/account-left-menu.php'); ?>
                </div>
            </div>
        </div>
    </section>
    <section class="pt-100">
        <div class="container">
            <div class="row ail nowrap">
                <div class="col pr-150 sticky desktop">
                    <?php echo view('front/templates/account-left-menu.php'); ?>
                </div>
                <div class="col left-border pl-75" style="width: 100%">
                    <h3 class="mb-5 f-16 bold text-uppercase line-height-small">Facebook</h3>
                    <div class="row mb-5">
                        <div class="col-12">
                            <p class="medium">Connect your Facebook account</p>
                            <p class="light">This will allow you to log in via Facebook and use your Facebook avatar.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <a id="fb_register" href="javascript:;" class="btn fb-bg-color white" title="Connect">Connect</a>
                        </div>
                    </div>
                    <hr class="my-80">
                    <h3 class="mb-5 f-16 bold text-uppercase line-height-small">Google</h3>
                    <div class="row mb-5">
                        <div class="col-12">
                            <p class="medium">Connect your Google account</p>
                            <p class="light">This will allow you to log in with Google.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <a id="google_signin" href="javascript:;" class="btn btn-border white-bg black" title="Connect">Connect</a>
                        </div>
                    </div>
                    <!-- <hr class="my-80">
                    <h3 class="mb-5">Apple</h3>
                    <div class="row mb-5">
                        <div class="col-12">
                            <p class="medium">Connect your Apple account</p>
                            <p>This will allow you to log in with Apple.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <a href="javascript:;" class="btn btn-border white-bg black" title="Connect">Connect</a>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
</main>

<?php echo view('front/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<!-- <script src="js/swiper-bundle.min.js"></script> -->
<script src="js/app.js?v=48"></script>
<script src="js/playlists.js?v=48"></script>
<!-- <script src="js/fb_register.js"></script>
<script src="js/fb_login.js"></script>
<script src="js/google_register.js"></script> -->
</body>
</html>