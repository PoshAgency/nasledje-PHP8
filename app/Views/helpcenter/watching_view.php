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
                        <li><a href="help-center/subscription" class="side-link" title="Connect">Subscription</a></li>
                        <li><a href="help-center/watching" class="side-link active" title="Watching">Watching</a></li>
                    </ul>
                </div>
                <div class="col">
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">On what devices can I access LagreeOD?</h3>
                        <p class="f-16 light"><span class="text-underline">Website</span>: You can access LagreeOD via our website on any computer, mobile device, or tablet via a web browser. We recommend Google Chrome as the most compatible web browser with LagreeOD, but you can still access LagreeOD via Safari, Firefox, Microsoft Edge, etc.
                        <br><br>
                        <span class="text-underline">Google Chromecast</span>: You can access LagreeOD via Google Chromecast (*Requires Google Chromecast device/Built-in Chromecast TV). Use Google Chromecast on the Chrome browser on Android or Desktop, or via the iOS app.
                        <br><br>
                        <span class="text-underline">AirPlay/AirPlay 2</span>: We are AirPlay and AirPlay 2 compatible! You can mirror LagreeOD to your Apple or non-Apple TV from your Apple device.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Why won’t my classes stream properly?</h3>
                        <p class="f-16 light">This could be for a variety of reasons! But most of the time, this is due to drops in internet connection, which happen from time to time. We recommend a minimum download speed of 10. Check your speeds here: <a href="https://www.speedtest.net/" target="_blank" class="link link-red red text-underline">https://www.speedtest.net/</a>.
                        <br><br>
                        If your speeds are on the slower side, you may need to check in with your internet service provider to see if there is any way they can optimize your connection.
                        <br><br>
                        For the best streaming experience, we recommend using <a href="https://www.google.com/chrome/" target="_blank" class="link link-red red text-underline">Google Chrome</a>. If you’re already using Chrome, please clear your cache and cookies, then open a new window. You should also make sure you are using the <a href="https://www.google.com/chrome/" target="_blank" class="link link-red red text-underline">latest version of Chrome</a>. If the trouble persists, you can also try a different browser and see if that helps.
                        <br><br>
                        Also, you can adjust the video quality to see if that helps. Start playing the class and you’ll see a gear icon in the bottom-right corner of the player. Click on the icon and the streaming options will appear. The lower the number, the lower the video quality—meaning the class will play more smoothly with a slow connection.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Why am I getting error messages when trying to play a class?</h3>
                        <p class="f-16 light">Did you try to play a class and get an error message like “Ooops, something went wrong on our end” or “We’re having issues connecting to our servers” or something similar? We can help but we need your help too!
                        <br><br>
                        1. What device and/or browser are you using?<br>
                        2. Do you have any available updates on your device, web browser, or app? Please update, if so.<br>
                        3. Do you encounter this issue for all classes or specific ones?<br>
                        4. Do you encounter this issue on multiple devices? If not, are you connected to the same internet across all devices?<br>
                        5. Are you using a VPN? If so, momentarily, can you turn it off? This sometimes does the trick!<br>
                        6. If you are on wifi, try turning wifi off and using data to see if this allows the video to play. If the video plays, this is most likely due to an issue with your internet service provider.</p>
                    </div>
                    <div class="single-help-item">
                        <h3 class="f-18 semibold">Why won’t livestream work?</h3>
                        <p class="f-16 light">Apologies in advance if this is the case! We value your time and personal schedules and commitment. But we can help! So let’s take a deep breathe together and make this work! We upload all of our live steam classes for on-demand viewing, so in case you miss it entirely, you can still take the class.
                        <br><br>
                        If the livestream class buffers and skips around buffering, <span class="text-underline">please ensure that you are connected to a reliable internet connection</span>. The livestream will adjust to your current internet connection and speed, which may result in buffering and delays.
                        <br><br>
                        If you are on the website, taking a livestream class, and you experience a lot of buffering, <span class="text-underline">please refresh your browser</span>.</p>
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