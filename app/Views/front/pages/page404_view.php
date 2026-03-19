<!DOCTYPE html>
<html lang="zxx">
<head>

<?php echo view('front/templates/head.php'); ?>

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

    <!-- content -->
    <div class="mil-content">
        <div id="swupMain" class="mil-main-transition">

            <!-- project -->
            <section class="mil-p-60-0">
                <div class="container mil-p-0-120" id="project">
                    <div class="mil-p-120-0">
                        <div class="row justify-content-between mil-p-120-120">
                            <div class="col-lg-12">
                                <h1 class="title-404">404</h1>
                                <h2 class="h1 text-light-red"><?php echo $current['hero_title']; ?></h2>
                                <div class="mt-lg-3 mt-4">
                                    <?php echo $current['content']; ?>
                                </div>
                                <div class="mt-lg-5 mb-lg-6 mt-4 mb-6"> <a class="btn btn-outline rounded-0" href="<?php echo base_url(); ?>">Naslovna</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- project end -->

            <?php echo view('front/templates/footer.php'); ?>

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