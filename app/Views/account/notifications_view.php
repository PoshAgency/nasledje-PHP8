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
                    <div class="row">
                        <div class="col-8">
                            <h3 class="mb-5 f-16 bold text-uppercase line-height-small">LagreeOD Updates</h3>
                            <div class="row mb-5">
                                <div class="col-12">
                                    <div class="checkbox notifications-checkbox">
                                        <input type="checkbox" name="email_features" class="" id="updates1" data-user-id="<?php echo $logged_user['id']; ?>" <?php echo $logged_user['email_features'] == 1 ? 'checked' : ''; ?>>
                                        <label for="updates1">I would like to receive emails about new features, tips, special offers, promotions, special announcements</label>
                                    </div>
                                </div>
                            </div>
                            <hr class="my-80">
                            <h3 class="mb-5">Program Emails</h3>
                            <div class="row mb-5">
                                <div class="col-12 mb-5">
                                    <div class="checkbox notifications-checkbox">
                                        <input type="checkbox" name="email_new_class" class="" id="emails1" data-user-id="<?php echo $logged_user['id']; ?>" <?php echo $logged_user['email_new_class'] == 1 ? 'checked' : ''; ?>>
                                        <label for="emails1">I would like to receive a reminder when a new class is uploaded</label>
                                    </div>
                                </div>
                                <div class="col-12 mb-5">
                                    <div class="checkbox notifications-checkbox">
                                        <input type="checkbox" name="email_new_collection" class="" id="emails2" data-user-id="<?php echo $logged_user['id']; ?>" <?php echo $logged_user['email_new_collection'] == 1 ? 'checked' : ''; ?>>
                                        <label for="emails2">I would like to receive a reminder when a new collection is uploaded</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="checkbox notifications-checkbox">
                                        <input type="checkbox" name="email_new_live" class="" id="emails3" data-user-id="<?php echo $logged_user['id']; ?>" <?php echo $logged_user['email_new_live'] == 1 ? 'checked' : ''; ?>>
                                        <label for="emails3">I would like to receive a reminder when a new live event is published</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
</body>
</html>