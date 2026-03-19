<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>
<link href="css/slick.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/swiper.min.css">
<link rel="stylesheet" href="css/jClocksGMT.css">
<style>
.big-titleee p,
.big-titleee {
    line-height: 1 !important;
}
.jcgmt-container .jcgmt-lbl {
	display: none;
}
.jcgmt-container {
	float: none;
	padding: 3px;
	margin: auto;
}
.or_divider {
	font-weight: 500 !important;
	font-size: 16px;
	color: #999;
	border: 1px solid #999;
	width: 40px;
	display: inline-flex;
	height: 40px;
	align-items: center;
	justify-content: center;
	border-radius: 50%;
	text-transform: uppercase;
	position: relative;
}
.or_divider::before {
    content: "";
    background: #999;
    position: absolute;
    height: 10px;
    width: 1px;
    bottom: calc(100% + 10px);
    left: 50%;
}
.or_divider::after {
    content: "";
    background: #999;
    position: absolute;
    height: 10px;
    width: 1px;
    top: calc(100% + 10px);
    left: 50%;
}
.yellow-bg {
	background: #fed700;
}
#contactForm input, #contactForm textarea {
	margin-bottom: 20px;
}
#contactForm textarea {
	height: 150px !important;
}
.custom-input {
	height: 55px;
	padding: 5px 15px;
}
.inner-header-section {
	padding-top: 170px;
	padding-bottom: 50px;
}
@media(max-width: 767px){
.flex.ais.jcsb.mt-1 {
	display: block !important;
	margin-top: 30px !important;
}
}
</style>
</head>
<body class="contact-us-page loading">

<?php echo view('front/templates/header.php'); ?>

<section class="inner-header-section">
    <div class="container">
        <div class="row">
            <div class="col-6 offset-3 text-center">
                <h1 class="f-6 bold mb-1 text-uppercase"><?php echo $current['title']; ?></h1>
            </div>
        </div>
    </div>
</section>

<section class="contact-us-section" style="padding-top: 0px;">
	<div class="container-fluid">
        <div class="row">
            <div class="col-5 txt-content">
                <div class="heading-content" style="height: 100%;display: flex;align-items: center;justify-content: flex-end">
                    <h2 class="text-right big-titleee"><?php echo $current['hero_desc']; ?></h2>
                </div>
            </div>
            <div class="col-7">
                <form class="row contact-form" action="register/send_form" method="post" enctype="multipart/form-data" id="contactForm">
                    <input name="name" readonly type="text" style="opacity: 0; top: 0; left: 0; position: absolute; width: 0; height: 0; overflow: hidden;"/>
                    <div class="col-6"><p><input name="fullname" readonly required="" value="" id="name" autocomplete="chrome-off" size="40" placeholder="*Name" class="custom-input" type="text"></p></div>
                    <div class="col-6"><p><input name="email" readonly required="" value="" id="email" autocomplete="chrome-off" placeholder="*Email" class="custom-input" type="email"></p></div>
                    <div class="col-6"><p><input name="phone" readonly required="" value="" id="phone" autocomplete="chrome-off" placeholder="*Phone" class="custom-input" type="text"></p></div>
                    <div class="col-6"><p><input name="company" readonly value="" id="company" autocomplete="chrome-off" placeholder="Company" class="custom-input" type="text"></p></div>
                    <div class="col-12">
                        <p><textarea name="message" required="" id="message" cols="40" rows="4" class="custom-input" placeholder="*Message" style=""></textarea></p>
                        <div class="text-right mb-1">
                            <p class="required">*Required field</p>
                        </div>
                        <div class="flex ais jcsb mt-1">
                            <div class="custom-checkbox">
                                <input type="checkbox" id="newsletter_contact" name="newsletter_checkbox" />
                                <label for="newsletter_contact">I would like to subscribe to the newsletter, and I agree to receive information from website Aviation Management</label>
                            </div>
                            <button type="submit" title="" class="btn blue-bg white px-5" onclick="$('.contact-form input').attr('readonly', false);"><span class="white">Send</span> <img src="images/right-button-arrow.png" alt="" class="ml-1" style="filter: invert(1)" /></button>
                        </div>
                    </div>
                </form>
                <div class="row">
                    <div class="col-12 text-center">
                        <span class="d-block my-1" style="margin-bottom: 35px !important;"><b class="or_divider">or</b></span>
                        <!-- <span class="d-block mb-5">if you prefer an old fashion way</span> -->
                        <a class="btn yellow-bg white no-link direct_email" href="mailto:solutions@example.com" style="color: #fff;text-decoration: none !important;" tabindex="-1" title="Learn more"><span style="text-decoration: none !important;">Send as a direct email</span> <img alt="" class="ml-1" src="images/right-button-arrow.png"></a>
                    </div>
                </div>
            </div>
		</div>
	</div>
</section>

<section class="" style="background: url(images/squamish.jpg) no-repeat center center / cover;min-height: 40vh;padding-bottom: 50px;display: flex;align-items: flex-end;text-align: center;">
    <h1 class="h2 white" style="text-align: center;width: 100%;">We are located in beautiful Squamish, British Columbia, Canada.</h1>
</section>

<!--
<section class="px-0">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h4 class="blue bold pl-5 m-4 h2">LATEST MEDIA ARTICLES</h4>
                <div class="latest-slider-container">
                    <div class="swiper-container latest-slider">
                        <div class="swiper-wrapper">
<?php foreach($four_blog_posts as $single){ ?>
                            <a class="swiper-slide" href="media/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ""; ?>">
                                <div class="row">
                                    <div class="col-6"><img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : "images/blog-index1.jpg"; ?>" alt="" class="img-fluid slide-img" /></div>
                                    <div class="col-6 flex flex-column pl-0">
                                        <div class="slider-content">
                                            <div class="slider-single-content">
                                                <h3><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ""; ?></h3>
                                                <?php echo (isset($single['short_desc']) AND $single['short_desc'] != '') ? word_limiter($single['short_desc'], 30) : ""; ?>
                                            </div>
                                        </div>
                                        <div class="slider-bottom">
                                            <p class="slider-category"><?php echo (isset($single['category']) AND $single['category'] != '') ? $single['category'] : ""; ?></p>
                                            <span class="slider-type-icon"><img src="images/right-button-arrow.png" alt="" class="img-fluid" /></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
<?php } ?>
                        </div>
                        <div class="drag-to-explore-container">
                            <img src="images/drag-slider.png" class="img-fluid" alt="Drag to explore" title="Drag to explore" />
                            <a href="javascript:;" class="btn white-bg darkGray latest-button" title=""><span>See all</span> <img src="images/right-button-arrow.png" alt="" class="ml-1" /></a>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
-->

<?php echo view('front/templates/footer.php'); ?>

<script src="js/slick.js"></script>
<!-- <script src="js/swiper.min.js"></script> -->
<!-- <script src="js/jClocksGMT.js"></script> -->
<!-- <script src="js/jquery.rotate.js"></script> -->

<script>
$(document).ready(function(){
    // $('#clock_squamish').jClocksGMT({
    //     title: 'Squamish, British Columbia, Canada',
    //     offset: '-8',
    //     dst: true
    // });
    $('.contact-form input').on('click focus', function(){
        $(this).attr('readonly', false);
    });
    $('.contact-form input').on('blur', function(){
        $(this).attr('readonly', true);
    });
});
$('.direct_email').on('click', function(){
    $(this).addClass('btn--loading');
    setTimeout(function(){
        $('.direct_email').removeClass('btn--loading');
    },800);
});
</script>
<script>
$(".slider").slick({
    infinite: true,
    arrows: false,
    dots: false,
    autoplay: false,
    speed: 700,
    slidesToShow: 1,
    slidesToScroll: 1
});
var swiper = new Swiper('.latest-slider', {
	slidesPerView: 2.5,
	spaceBetween: 30,
	grabCursor: true,
	pagination: {
		el: '.swiper-pagination',
		clickable: true,
	},
    breakpoints: {
        480: {
          slidesPerView: 1,
          spaceBetween: 0,
        },
        768: {
          slidesPerView: 1,
          spaceBetween: 0,
        },
        1024: {
          slidesPerView: 2,
          spaceBetween: 50,
        },
    }
});
</script>
</body>
</html>