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
                    <h2 class="light h2">Help Center</h2>
                </div>
            </div>
        </div>
    </section>
    <section class="pt-0">
        <div class="container">
            <div class="row ail nowrap">
                <div class="col pr-150 sticky">
                    <ul class="side-links">
                        <li><a href="help-center" class="side-link" title="My Account">General</a></li>
                        <li><a href="help-center/account" class="side-link active" title="Account">Account</a></li>
                        <li><a href="help-center/subscription" class="side-link" title="Connect">Subscription</a></li>
                        <li><a href="help-center/watching" class="side-link" title="Watching">Watching</a></li>
                    </ul>
                </div>
                <div class="col">
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Do I need a different LagreeOD account for all my devices?</h3>
                        <p class="f-18 light">You do not need separate accounts for each device! If you want to access LagreeOD on your computer, mobile device or tablet for example, you can.
                        <br><br>
                        To sign in to LagreeOD across devices using the same account, use your email and password to sign into LagreeOD. If you connected your account to Apple (Sign in with Apple) or Google, you will select this option on the login page.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Can I connect my Facebook account to my LagreeOD account?</h3>
                        <p class="f-18 light">You can connect your Facebook account (Facebook ID) to your LagreeOD account to have the option to Sign in with Facebook. To connect to Facebook, you may do so on the website under <a href="account/connect" <?php echo (!isset($logged_user)) ? ' data-popup="login-popup" data-return_url="' . (base_url() . "/account/connect") . '"' : '' ?> class="link link-red red text-underline">Connect</a> in your Account Settings.</p>
                    </div>
                    <!-- <div class="single-help-item">
                        <h3 class="f-18 semibold">Can I connect my Google account to my LagreeOD account?</h3>
                        <p class="f-18 light">You can connect your Google account to your LagreeOD account to have the option to Sign in with Google. To connect to Google, you may do so on the website under <a href="account/connect" <?php echo (!isset($logged_user)) ? ' data-popup="login-popup" data-return_url="' . (base_url() . "/account/connect") . '"' : '' ?> class="link link-red red text-underline">Connect</a> in your Account Settings.</p>
                    </div> -->
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Trying to change your email and password?</h3>
                        <p class="f-18 light">You can update your email address or password at any time from the <a href="account" <?php echo (!isset($logged_user)) ? ' data-popup="login-popup" data-return_url="' . (base_url() . "/account") . '"' : '' ?> class="link link-red red text-underline">My Account</a> tab on your Account Settings. Just click “edit” next to your current email address, add your new one, then click “save”. For your password, just click “edit,” enter your old and new passwords and click “save”.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Forgot password?</h3>
                        <p class="f-18 light">If you have forgotten your password and cannot log in, click “Forgot Password?” under the login button. Enter the email address associated with your account and we’ll send you a link that will allow you to reset your password. If the email does not arrive in 15 minutes you can reach out to the Customer Experience team at <a href="mailto:support@lagreeod.com" class="link link-red red text-underline">support@lagreeod.com</a>.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">How do I unsubscribe from emails?</h3>
                        <p class="f-18 light">You can change your email preferences at any time. At the bottom of our emails, we provide the option to unsubscribe. You can also update your preferences through the <a href="account/notifications" <?php echo (!isset($logged_user)) ? ' data-popup="login-popup" data-return_url="' . (base_url() . "/account/notifications") . '"' : '' ?> class="link link-red red text-underline">Notifications</a> tab of your Account settings.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">How do I log out of LagreeOD?</h3>
                        <p class="f-18 light">Navigate to <a href="account/notifications" <?php echo (!isset($logged_user)) ? ' data-popup="login-popup" data-return_url="' . (base_url() . "/account/notifications") . '"' : '' ?> class="link link-red red text-underline">Account settings</a> and select “logout”.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">How do I delete my LagreeOD account?</h3>
                        <p class="f-18 light">If you wish to delete your account, please ensure your subscription has been canceled. You can then contact the LagreeOD team at <a href="mailto:support@lagreeod.com" class="link link-red red text-underline">support@lagreeod.com</a>. Please let us know that you consent to the removal of your account and all associated information and that you understand you will no longer have access to that information after the account is removed.
                        <br><br>
                        Just to note - deleting your account will permanently remove all of your account information from LagreeOD. If you just cancel your account, we’ll hang on to your account settings, collections, saved and completed classes. You can access your account again by simply logging in and entering your billing information.</p>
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