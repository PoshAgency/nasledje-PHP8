<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

<?php echo view('front/templates/head.php'); ?>

<!-- custom css -->
<link href="css/custom.css" rel="stylesheet">

</head>

<body class="news-full-page">

<?php echo view('front/templates/header.php'); ?>

<div id="luxy">
    <div style="position: relative;">
        <section class="hero-section p-190-80-120-180">
            <div class="container-fluid hero-container">
                <div class="row hero-content">
                    <div class="col-12 hero-item">
                        <div class="heding-holder mb-100 first-anim">
                            <h4 class="second-color">Insights/<?php echo $current['cat']; ?></h4>
                            <h1 class="main-color mw-750 second-anim mb-"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h1>
                            <div class="date-container">
                                <p>Date:</p>
                                <p><?php echo (isset($current['updated_at']) AND $current['updated_at'] != '') ? date('d.m.Y', strtotime($current['updated_at'])) : ''; ?></p>
                            </div>
                        </div>
                        <div class="img-holder shape-holder third-anim">
                            <span class="shape-img jarallax"></span>
                            <img src="<?php echo (isset($current['image']) AND $current['image'] != '') ? $current['image'] : ''; ?>" alt="<?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?>" class="img-fluid" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="txt-section position-relative p-0-80-120-180">
            <div class="container-fluid txt-container">
                <div class="row txt-content">
                    <div class="col-12 txt-item">
                        <div class="txt-editor-content mw-1060">
                            <?php echo (isset($current['content']) AND $current['content'] != '') ? $current['content'] : ''; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <section style="padding-top: 0 !important">
        <section class="txt-section main-bg-color py-180 ml--180-mr--80 position-relative">
            <span class="shape-img3 parallax-next"></span>
            <div class="container" style="position: relative;z-index: 111;">
                <div class="row">
                    <div class="col-12">
                        <div class="heading-content pl-200 mw-750">
                            <h4 class="white-color">Next Article</h4>
                            <h2 class="big-title white-color"><?php echo $prev_next['next']['title']; ?></h2>
                        </div>
                        <div class="next-article-container">
                            <a href="/insights/<?php echo $prev_next['next']['slug']; ?>" class="next-btn button--fenrir">
                                <svg aria-hidden="true" class="progress" width="70" height="70" viewBox="0 0 70 70">
                                    <path class="progress__circle" d="m35,2.5c17.955803,0 32.5,14.544199 32.5,32.5c0,17.955803 -14.544197,32.5 -32.5,32.5c-17.955803,0 -32.5,-14.544197 -32.5,-32.5c0,-17.955801 14.544197,-32.5 32.5,-32.5z"></path>
                                    <path class="progress__path" d="m35,2.5c17.955803,0 32.5,14.544199 32.5,32.5c0,17.955803 -14.544197,32.5 -32.5,32.5c-17.955803,0 -32.5,-14.544197 -32.5,-32.5c0,-17.955801 14.544197,-32.5 32.5,-32.5z" pathLength="1"></path>
                                </svg>
                                <img src="images/arrow-right.svg" alt="Next" class="img-fluid" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>
    <?php echo view('front/templates/footer.php'); ?>
</div>

<?php if(isset($gallery) AND count($gallery) > 0){ ?>
<div id="gallery-template" style="display: none;">
    <div class="gallery-container">
        <div class="gallery-content">
            <div class="swiper txt-editor-slider">
                <div class="swiper-wrapper">
<?php foreach($gallery as $single){ ?>
                    <a href="<?php echo (isset($single['url']) AND $single['url'] != '') ? $single['url'] : ''; ?>" data-fancybox="gallery1" class="swiper-slide">
                        <img src="<?php echo (isset($single['url']) AND $single['url'] != '') ? $single['url'] : ''; ?>" alt="Privanova" class="img-fluid" />
                    </a>
<?php } ?>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
        <a href="javascipt:;" data-fancybox-trigger="gallery1" class="gallery-trigger">
            <span>Gallery</span>
            <img src="images/gallery-icon.svg" alt="Open gallery" class="img-fluid">
        </a>
    </div>
</div>
<?php } ?>

<?php echo view('front/templates/popups.php'); ?>

<!-- custom -->
<script src="js/custom.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lax.js" ></script>
<script>
$(window).on('resize load', function(){
    $('.black-parallax').height($('.video-section').height());
});
window.onload = function () {
    lax.init()
    lax.addDriver('scrollY', function () {
      return window.scrollY
    })

    lax.addElements('.black-parallax', {
        scrollY: {
            opacity: [
                ['elInY', 'elOutY-200'],
                [1, 0]
            ]
        }
    })
    lax.addElements('.parallax-next', {
        scrollY: {
            opacity: [
                ['elInY', 'elCenterY-200'],
                [1, 0]
            ]
        }
    })
}

<?php if(isset($gallery) AND count($gallery) > 0){ ?>
    var content = $('.txt-editor-content').html();
    var gallery = $('#gallery-template').html();
    var new_content = content.replace('{gallery}', gallery);
    $('.txt-editor-content').html(new_content);

    // gallery
    var swiper = new Swiper(".txt-editor-slider", {
        slidesPerView: 1,
        spaceBetween: 0,
        grabCursor: true,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
<?php } ?>
</script>
</body>
</html>