<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>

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
                <div class="col left-border pl-75">
                    <div class="row">
                        <div class="col-8">
                            <h3 class="mb-5 f-16 bold text-uppercase line-height-small">Have a quick question?</h3>
                            <div class="row mb-5">
                                <div class="col-12 px-mob-2">
                                    <p class="light">Find answers to your frequently asked questions in our <a href="/help-center" class="link link-black black text-underline">Help Center</a>.</p>
                                </div>
                            </div>
                            <hr class="my-80">
                            <h3 class="mb-5 f-16 bold text-uppercase line-height-small">Contact Us</h3>
                            <p class="light mb-5">Need some inspiration, encouragement or assistance? We’ve got you. Let us know how we can help, or just drop us a note to say hello.</p>
                        </div>
                    </div>
                    <form action="account/support_form" id="support_form" method="post" class="row mb-5">
                        <div class="col-8 mb-3">
                            <div class="input-container">
                                <input type="text" name="subject" class="line-input" id="subject" required placeholder="Subject">
                                <span class="input-label">Subject</span>
                            </div>
                        </div>
                        <div class="col-8 mb-3">
                            <div class="input-container">
                                <textarea class="line-input" name="message" id="message" required placeholder="Tell us more..."></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <input type="hidden" name="email" value="<?php echo $logged_user['email']; ?>">
                            <input type="hidden" name="fullname" value="<?php echo $logged_user['firstname'] . ' ' . $logged_user['lastname']; ?>">
                            <div class="input-container">
                                <button type="submit" class="btn black-bg white">Send</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php echo view('front/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="js/app.js?v=48"></script>
<script src="js/playlists.js?v=48"></script>
</body>
</html>