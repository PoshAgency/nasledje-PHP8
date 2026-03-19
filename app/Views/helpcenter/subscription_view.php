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
                        <li><a href="help-center/account" class="side-link" title="Account">Account</a></li>
                        <li><a href="help-center/subscription" class="side-link active" title="Connect">Subscription</a></li>
                        <li><a href="help-center/watching" class="side-link" title="Watching">Watching</a></li>
                    </ul>
                </div>
                <div class="col">
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">I want to switch on annual subscription plan, how do do that?</h3>
                        <p class="f-16 light">You’ll save 20% with our annual subscription option. So, instead of managing 12 monthly payments with our monthly option, you can pay once a year, save 20% per month, and still get unlimited access to everything on LagreeOD with our annual membership!
                        <br><br>
                        Go to your <a href="account/payments" <?php echo (!isset($logged_user)) ? ' data-popup="login-popup" data-return_url="' . (base_url() . "/account/payments") . '"' : '' ?> class="link link-red red text-underline">Payment settings</a> page and change your subscription to “annual.” Your first annual payment will process as soon as your last billing cycle is complete. You will not be charged for any more monthly payments after this point!</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">When is my next date billing date?</h3>
                        <p class="f-16 light">You can check your next billing date by going to your account settings and selecting the <a href="account/payments" <?php echo (!isset($logged_user)) ? ' data-popup="login-popup" data-return_url="' . (base_url() . "/account/payments") . '"' : '' ?> class="link link-red red text-underline">Payment tab</a>. </p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Can I get a copy of an invoice?</h3>
                        <p class="f-16 light">A printable version of your billing history is always available in the <a href="account/payments" <?php echo (!isset($logged_user)) ? ' data-popup="login-popup" data-return_url="' . (base_url() . "/account/payments") . '"' : '' ?> class="link link-red red text-underline">Payment tab</a> of your account settings. You’ll find a link that says, “Click here to view or print your payment history,” toward the bottom of the page.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">What types of payment do you accept?</h3>
                        <p class="f-16 light">We accept credit cards and debit cards issued by Visa, MasterCard, American Express, and Discover. Unfortunately, we aren’t able to accept payment through PayPal.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">My payment failed, what do I do?</h3>
                        <p class="f-16 light">There may be a few things occurring if you receive a failed payment notice from LagreeOD. The two most common reasons payment fail are due to <span class="text-underline">insufficient funds</span>, or banks may be the blocking payments due to a <span class="text-underline">number of different reasons</span>.
                        <br><br>
                        If you know that your credit card is up-to-date with sufficient funds in the account, this is most likely an issue to take up with your bank. LagreeOD has no ability to approve payments that your bank has blocked or marked as “high risk”.
                        <br><br>
                        The most common reasons a bank may block a payment is because they don’t recognize these charges and disable the payments from going though. Another common reason revolves around international purchases, which your local bank may not recognize and block for security reasons.
                        <br><br>
                        If either of these issues occur, a quick call to your local bank can clear up any issues around these payments!</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">How do I cancel my LagreeOD membership?</h3>
                        <p class="f-16 light">You can cancel your subscription at any time, and your credit card will not be charged for the upcoming monthly fee.
                        <br><br>
                        Go to <a href="account/payments" <?php echo (!isset($logged_user)) ? ' data-popup="login-popup" data-return_url="' . (base_url() . "/account/payments") . '"' : '' ?> class="link link-red red text-underline">Payment settings</a> page, scroll to the bottom of the page and then click on “Cancel subscription” button.
                        <br><br>
                        After cancelling your account, you will be able to access LagreeOD until the last day of your billing cycle, and will not receive a refund for the current month. For example, if your billing was on the 22nd of every month, and you chose to cancel your subscription on the 12th, you will have access to LagreeOD through the 21st of the following month.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Will I have access to my account after I cancel?</h3>
                        <p class="f-16 light">Yes! If you cancel your subscription in the middle of a billing cycle, you will continue to have full access to LagreeOD through your next billing date. You can find your next billing date in your account settings under the <a href="account/payments" <?php echo (!isset($logged_user)) ? ' data-popup="login-popup" data-return_url="' . (base_url() . "/account/payments") . '"' : '' ?> class="link link-red red text-underline">Payment tab</a>.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Do you offer refunds?</h3>
                        <p class="f-16 light">We do not offer refunds.</p>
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