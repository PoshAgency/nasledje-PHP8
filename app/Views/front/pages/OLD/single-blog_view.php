<!DOCTYPE html>
<html lang="en">
<head>
<?php echo view('front/templates/head.php'); ?>
<!-- fancy box -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
<!-- swiper slider -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<style>
.gallery-slider .swiper-slide img {
	max-width: 1200px;
	width: 100%;
	height: 500px;
	object-fit: cover;
}
.swiper-button-next, .swiper-button-prev {
	color: #be1f53 !important;
}
</style>
</head>

<body class="blog-full-page">
  <?php echo view('front/templates/header.php'); ?>
  <article class="entry">
      <div class="entry-content">
        <div class="main-bg pt-6 pt-lg-8 pb-4 pb-lg-5">
          <div class="container">
            <div class="row">
              <div class="col-lg-8 offset-lg-2">
                <header class="entry-header text-center white-color">
                  <h2 class="entry-title display-4 font-weight-bold"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h2>
                  <div class="entry-meta-top">
                    <!-- <span class="entry-author"><i class="far fa-user"></i>News</span> -->
                    <span class="entry-meta-date"> <i class="far fa-clock"></i><?php echo (isset($current['published']) AND $current['published'] != '') ? srb_date($current['published']) : ''; ?></span>
                  </div>
                </header>
              </div>
            </div>
          </div>
        </div>
        <!--featured image-->
        <div class="bg-half-main-color">
          <div class="container">
            <div class="single-post-featured-img" style="background-image: url(<?php echo (isset($current['image']) AND $current['image'] != '') ? $current['image'] : ''; ?>)"></div>
          </div>
        </div>
        <div class="container mt-6">
          <div class="row justify-content-lg-center">
            <div class="col-lg-8">
              <p class="lead"><?php echo (isset($current['short_desc']) AND $current['short_desc'] != '') ? $current['short_desc'] : ''; ?></p>
              <?php echo (isset($current['content']) AND $current['content'] != '') ? $current['content'] : ''; ?>
              <?php
                            $gallery = (isset($current['gallery']) AND $current['gallery'] != '') ? json_decode($current['gallery'], TRUE) : FALSE;
                            if($gallery){
                            ?>
                            <div class="swiper gallery-slider">
                                <div class="swiper-wrapper wow fadeIn" data-wow-delay=".25s">
                                    <?php
                                    foreach($gallery as $single){
                                    ?>
                                    <a class="swiper-slide" href="<?php echo (isset($single['url']) AND $single['url'] != '') ? $single['url'] : ''; ?>" data-fancybox="gallery" data-caption="ProTok 21">
                                        <img width="600" height="400" src="<?php echo (isset($single['url']) AND $single['url'] != '') ? $single['url'] : ''; ?>" />
                                    </a>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <div class="gallery-slider-navigation">
                                    <div class="gallery-slider-navigation-content">
                                        <div class="custom-slider-navigation swiper-button-prev"></div>
                                        <div class="custom-slider-navigation swiper-button-next"></div>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </article>
  <?php echo view('front/templates/newsletter.php'); ?>
  <?php echo view('front/templates/footer.php'); ?>
  <!-- <?php echo view('front/templates/popups.php'); ?> -->
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
var swiper2 = new Swiper(".gallery-slider", {
    grabCursor: true,
    navigation: {
        nextEl: ".custom-slider-navigation.swiper-button-next",
        prevEl: ".custom-slider-navigation.swiper-button-prev",
    },
});
</script>
<!-- fancy box -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
<script>
$(document).ready(function() {
    $('[data-fancybox="gallery"]').fancybox({
        mobile: {
            clickSlide : 'close',
            clickOutside : 'close',
        }
    });
});
</script>
</body>
</html>