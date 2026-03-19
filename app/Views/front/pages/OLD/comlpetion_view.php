<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>
<link href="css/slick.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/swiper.min.css">
<style>
.journey-slider .journey-single-content {
    width: 100%;
	height: 17vh;
}
</style>
</head>
<body class="completion-management-page loading">

<?php echo view('front/templates/header.php'); ?>

<section class="header-section"  style="background: url(<?php echo (isset($current['image']) AND $current['image'] != '') ? $current['image'] : "images/completion-management.jpg"; ?>) no-repeat center 0 / cover">
    <div class="flex aic jcc h100vh">
        <div class="container m-0 mt-5">
            <div class="row">
                <div class="col-10 offset-1 text-center">
                    <h1 class="f-6 white bold text-uppercase text-shadow"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h1>
                </div>
            </div>
        </div>
    </div>
    <span class="scroll-down"><img src="images/scroll-down.png" alt="" class="img-fluid" /></span>
	<span class="with-bottom-curve"></span>
</section>
<section class="pb-3">
    <div class="container">
        <div class="row">
            <div class="col-10 offset-1 text-center">
                <h3 class="main-color"><?php echo (isset($current['hero_desc']) AND $current['hero_desc'] != '') ? $current['hero_desc'] : ''; ?></h3>
            </div>
            <div class="col-10 offset-1 mt-4">
                <div class="normal-text">
                    <?php echo (isset($current['content']) AND $current['content'] != '') ? $current['content'] : ''; ?>
                    <div style="background: #2778bd;" class="bottom-cta mb-4 text-center">
                        <h3 class="mb-1 white">Design Your Corporate Aircraft Now</h3>
                        <p class="white">With our guidance, you are entering the world of possibilities to transform your vision into a perfect corporate aircraft that will give you enormous satisfaction and a sense of pride</p>
                        <a href="mailto:solutions@example.com" title="" style="text-decoration: none !important;" class="btn white-bg black px-5"><span class="black">Realise Your Vision</span> <img src="images/right-button-arrow.png" alt="" class="ml-1" style="/*! filter: invert(1) */"></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="px-0">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h2 class="f-5 text-center extrabold text-uppercase mb-5"><?php echo (isset($current['sections_heading']) AND $current['sections_heading'] != '') ? $current['sections_heading'] : ''; ?></h2>
                <div class="journey-slider-container">
                    <div class="swiper-container journey-slider">
                        <div class="swiper-wrapper">
<?php foreach($sections as $single){ ?>

                            <a class="swiper-slide" data-popup="services-popup" data-id="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" href="javascript:;" style="background: url(<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>) no-repeat center center / cover">
                                <div class="journey-shadow-content">
                                    <div class="journey-single-content">
                                        <h3><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h3>
                                        <!-- <div><?php echo (isset($single['description']) AND $single['description'] != '') ? word_limiter(strip_tags($single['description']), 30) : ''; ?></div> -->
                                    </div>
                                    <span class="innovation-plus">+</span>
                                </div>
                            </a>
<?php } ?>
                        </div>
                        <div class="drag-to-explore-container">
                            <img src="images/drag-slider.png" class="img-fluid" alt="Drag to explore" title="Drag to explore" />
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="testimonials" style="background: #fff;">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="testimonial-desc bold"><p>"Great Completions require Excellence, but achieving Excellence demands Experience."</p></h2>
                <p class="my-3"><img src="images/black-line.png" alt="" class="img-fluid"></p>
                <div class="testimonial-meta">
                <b>Tom Chatfield</b><br>
                CEO Of website Aviation Management</div>
            </div>
        </div>
    </div>
</section>

<section class="newsletter">
    <div class="container text-center">
        <div class="row">
            <div class="col-12">
                <h2 class="extrabold">OUR INSIGHTS TO YOUR INBOX</h2>
                <h4 class="gray bold mt-4 h3">website Newsletter</h4>
                <form action="register/validate_newsletter" method="post" class="newsletter_form" id="newsletter_form">
                    <input type="text" class="custom-input" name="email" placeholder="Enter your email address"/>
                    <button class="custom-submit"><img src="images/right-button-arrow.png" alt="" class="img-fluid" /></button>
                </form>
                <p id="newsletter_response"></p>
            </div>
        </div>
    </div>
</section>

<?php echo view('front/templates/footer.php'); ?>

<script src="js/swiper.min.js"></script>
<script>
var swiper = new Swiper('.journey-slider', {
	slidesPerView: 3.5,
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
<script>
<?php if($this->uri->segment(4)){ ?>
    $('body').addClass('show-popup');
    $('.services-popup').addClass('show');

    var id = <?php echo $this->uri->segment(4) ?>;
    $('.services-content').addClass('bg--loading');
    $.ajax({
        type: 'POST',
        url: '<?php echo base_url(); ?>ajax/get_from_table/services_sections/' + id,
        dataType: 'json',
        success: function (data) {
            console.log('SUCCESS');
            console.log(data);
            if(data.success){
                setTimeout(function(){
                    $('.services-content').removeClass('bg--loading');
                    document.title = data.current_post.title + " | website Aviation";
                },800);
                $('.services_title').html(data.current_post.title);
                $('.services_image').attr('src', data.current_post.image);
                $('.services_content').html(data.current_post.description);
            }else{
                console.log('NO SUCCESS');
                app_msg("Something went wrong!");
            }
        },
        error: function (request, status, error) {
            console.log('Error with php');
            app_msg("Server rrror");
        }
    });
<?php } ?>
</script>

</body>
</html>