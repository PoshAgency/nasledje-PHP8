<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>
<link href="css/slick.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/swiper.min.css">

</head>
<body class="cabin-refurbrishment-page loading">

<?php echo view('front/templates/header.php'); ?>

<!-- <section class="header-section" style="background: url(<?php echo (isset($current['image']) AND $current['image'] != '') ? $current['image'] : ''; ?>) no-repeat center center / cover"> -->
<?php if(isset($current['image']) AND $current['image'] != ''){ ?>
	<section class="header-section"  style="background: url(<?php echo (isset($current['image']) AND $current['image'] != '') ? $current['image'] : "images/completion-management.jpg"; ?>) no-repeat center 0 / cover">
        <div class="flex aic jcc h100vh">
            <div class="container m-0 mt-5">
                <div class="row">
                    <div class="col-6 offset-3 text-center">
                        <h1 class="f-6 white bold text-uppercase text-shadow"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h1>
                    </div>
                </div>
            </div>
        </div>
        <span class="scroll-down"><img src="images/scroll-down.png" alt="" class="img-fluid"></span>
		<span class="with-bottom-curve"></span>
    </section>
<?php }else{ ?>
    <section class="inner-header-section">
        <div class="flex aic jcc">
            <h1 class="bold text-uppercase"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h1>
        </div>
    </section>
<?php } ?>

<section class="pb-3 pt-0">
    <div class="container">
        <div class="row">
            <?php if(isset($current['hero_desc']) AND $current['hero_desc'] != ''){ ?>
            <div class="col-10 offset-1 text-center mt-5">
                <h3 class="main-color fs-25"><?php echo (isset($current['hero_desc']) AND $current['hero_desc'] != '') ? $current['hero_desc'] : ''; ?></h3>
            </div>
            <?php } ?>
            <div class="col-10 offset-1 mt-4">
                <div class="normal-text">
                    <?php echo (isset($current['content']) AND $current['content'] != '') ? $current['content'] : ''; ?>
                    <?php if($current['slug'] == 'cabin-refurbishment-management'){ ?>
                        <div style="background: #2778bd;" class="bottom-cta mb-4 text-center">
                            <h3 class="mb-1 white">Redesign Your Jet from Worn to Lustrous</h3>
                            <p class="white">We can develop your jet refurbishment program down to the last detail, transforming it into a pristine up-to-date aircraft.</p>
                            <a href="mailto:solutions@example.com" title="" style="text-decoration: none !important;" class="btn white-bg black px-5"><span class="black">Modernise Your Corporate Jet</span> <img src="images/right-button-arrow.png" alt="" class="ml-1" style="/*! filter: invert(1) */"></a>
                        </div>
                    <?php } ?>
                    <?php if($current['slug'] == 'aircraft-reactivation-services'){ ?>
                        <div style="background: #2778bd;" class="bottom-cta mb-4 text-center">
                            <h3 class="mb-1 white">Get (Your) Jet Propelled</h3>
                            <p class="white">A cold dark hangar is no place for an amazing asset like your corporate jet. Wondering how to re-launch so you can enjoy the value of your investment? Let us help.</p>
                            <a href="mailto:solutions@example.com" title="" style="text-decoration: none !important;" class="btn white-bg black px-5"><span class="black">Enlist to learn more</span> <img src="images/right-button-arrow.png" alt="" class="ml-1" style="/*! filter: invert(1) */"></a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if($current['slug'] == 'aircraft-reactivation-services' OR $current['slug'] == 'cabin-refurbishment-management'){ ?>
<section class="newsletter">
    <div class="container text-center">
        <div class="row">
            <div class="col-12">
                <h2 class="extrabold">OUR INSIGHTS TO YOUR INBOX</h2>
                <h4 class="gray bold mt-4 h3">example Newsletter</h4>
                <form action="register/validate_newsletter" method="post" class="newsletter_form" id="newsletter_form">
                    <input type="text" class="custom-input" name="email" placeholder="Enter your email address"/>
                    <button class="custom-submit"><img src="images/right-button-arrow.png" alt="" class="img-fluid" /></button>
                </form>
                <p id="newsletter_response"></p>
            </div>
        </div>
    </div>
</section>
<?php } ?>

<?php echo view('front/templates/footer.php'); ?>

</body>
</html>