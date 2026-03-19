<!DOCTYPE html>
<html lang="zxx">
<head>

<?php echo view('front/templates/head.php'); ?>
<style>
.cik-cak-rows:nth-child(2n+1) .col-lg-5 {
	order: 2;
}
.main-text p {
    margin-bottom: 30px;
    line-height: 1.5;
}
.main-text ul {
	padding-left: 20px;
}
</style>
</head>
<body>
<!-- wrapper -->
<div class="mil-wrapper" id="top">

    <!-- scrollbar progress -->
    <div class="mil-progress-track">
        <div class="mil-progress"></div>
    </div>
    <!-- scrollbar progress end -->

    <?php echo view('front/templates/header.php'); ?>

    <!-- curtain -->
    <div class="mil-curtain"></div>
    <!-- curtain end -->

    <!-- content -->
    <div class="mil-content">
        <div id="swupMain" class="mil-main-transition">

            <!-- banner -->
            <div class="mil-inner-banner">
                <div class="mil-banner-content mil-up">
                    <div class="container">
                        <ul class="mil-breadcrumbs mil-mb-60">
                            <li><a href="<?php echo base_url(); ?>">Насловна</a></li>
                            <li><a href="/digitalizovano_nasledje/kategorija/<?php echo (isset($category['slug']) AND $category['slug'] != '') ? $category['slug'] : ''; ?>"><?php echo $category['title']; ?></a></li>
                        </ul>
                        <h1 class="mil-mb-60"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h1>
                    </div>
                </div>
            </div>
            <!-- banner end -->

            <!-- project -->
            <section class="mil-p-120-0">
                <?php 
                // $path = ROOTPATH . 'public' . $current['image']; 
                // echo $path; 
                if(isset($current['image']) AND $current['image'] != ''){ 
                ?>
                <div class="mil-image-frame mil-fw mil-up">
                    <img src="<?php echo $current['image']; ?>" alt="image">                    
                </div>                        
                <?php } ?>
                <?php 
                if(isset($gallery) AND is_array($gallery) AND count($gallery) > 0){ 
                ?>
                <div class="container mil-p-0-120" id="project">
                    <!-- <div class="mil-info mil-up">
                        <div>Client: &nbsp;<span class="mil-dark">Envato Market</span></div>
                        <div>Date: &nbsp;<span class="mil-dark">April 2023</span></div>
                        <div>Author: &nbsp;<span class="mil-dark">Paul Trueman</span></div>
                    </div> -->
                    <div class="mil-p-120-0">
                        <div class="swiper-container mil-2-slider mil-up">
                            <div class="swiper-wrapper">
                                <?php foreach($gallery as $single){ ?>
                                <div class="swiper-slide">
                                    <div class="mil-image-frame mil-square mil-drag">
                                        <img src="<?php echo (isset($single['url']) AND $single['url'] != '') ? $single['url'] : ''; ?>" alt="image">
                                        <a data-fancybox="gallery" data-no-swup href="<?php echo (isset($single['url']) AND $single['url'] != '') ? $single['url'] : ''; ?>" class="mil-zoom-btn">
                                            <img src="img/icons/zoom.svg" alt="zoom">
                                        </a>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                        
                    </div>
                    <div class="mil-p-120-0">
                        <div class="row justify-content-between mil-p-0-120 cik-cak-rows">
                            <div class="col-lg-8 offset-2">
                                <div class="main-text"><?php echo (isset($current['content']) AND $current['content'] != '') ? $current['content'] : ''; ?></div>
                            </div>
                        </div>
                    </div>
                    <?php if(isset($current['mob_cover_image']) AND $current['mob_cover_image'] != ''){ ?>                    
                    <div class="mil-image-frame mil-horizontal mil-up mil-mb-120">
                        <!-- <img src="img/works/5/7.gif" alt="image"> -->
                        <video src="<?php echo (isset($current['mob_cover_image']) AND $current['mob_cover_image'] != '') ? $current['mob_cover_image'] : ''; ?>"></video>
                        <!-- <a data-fancybox="gallery2" data-no-swup href="img/works/5/7.gif" class="mil-zoom-btn">
                            <img src="img/icons/zoom.svg" alt="zoom">
                        </a> -->
                    </div>
                    <?php } ?>
                    <?php
                    $gallery = $current['sections'] != '' ? json_decode($current['sections'], TRUE) : [];
                    if($gallery != NULL){
                    ?>
                    <div class="mil-p-120-0">

                        <?php
                            foreach($gallery as $single){ 
                        ?>
                        <div class="row justify-content-between mil-p-120-120 cik-cak-rows">
                            <div class="col-lg-5">
                                <h3 class="mil-up mil-mb-60"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h3>
                            </div>
                            <div class="col-lg-6">
                                <p class="mil-up"><?php echo (isset($single['description']) AND $single['description'] != '') ? $single['description'] : ''; ?></p>
                            </div>
                        </div>
                        <?php 
                            }
                        ?>
                    </div>
                    <?php
                    }
                    ?>
                </div>
                <?php } ?>
            </section>
            <!-- project end -->

            <!-- footer -->
            <?php echo view('front/templates/footer.php'); ?>
            <!-- hidden elements end -->

        </div>
    </div>
    <!-- content -->
</div>
<!-- wrapper end -->

<!-- jQuery js -->
<script src="js/plugins/jquery.min.js"></script>
<!-- swup js -->
<script src="js/plugins/swup.min.js"></script>
<!-- swiper js -->
<script src="js/plugins/swiper.min.js"></script>
<!-- fancybox js -->
<script src="js/plugins/fancybox.min.js"></script>
<!-- gsap js -->
<script src="js/plugins/gsap.min.js"></script>
<!-- scroll smoother -->
<script src="js/plugins/smooth-scroll.js"></script>
<!-- scroll trigger js -->
<script src="js/plugins/ScrollTrigger.min.js"></script>
<!-- scroll to js -->
<script src="js/plugins/ScrollTo.min.js"></script>
<!-- ashley js -->
<script src="js/main.js"></script>
</body>
</html>