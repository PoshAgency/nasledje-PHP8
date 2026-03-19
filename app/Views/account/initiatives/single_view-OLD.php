<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

<?php echo view('front/templates/head.php'); ?>
<!-- custom css -->
<link href="css/custom.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
<style>
.swiper-button-next,
.swiper-button-prev {
    color: #fff !important;
    background: rgba(0, 0, 0, 0.4) !important;
    border-radius: 50% !important;
    width: 60px !important;
    height: 60px !important;
}

.fancybox__container {
    z-index: 105000000 !important;
}

.swiper-button-next::after,
.swiper-button-prev::after {
    font-size: 25px !important;
}

.swiper-slide img {
    height: 260px;
    width: 100%;
    object-fit: cover;
}

.gallery-container {
    margin: 20px 0 30px;
}

.mobile {
    display: none;
}

.desk {
    display: block;
}
.txt-editor-content p {
    margin-bottom: 1.5rem !important;
}
.single_image img {
    width: 100%;
    height: 650px;
    object-fit: cover;
}
@media(max-width: 767px) {
    .mobile {
        display: block;
    }

    .desk {
        display: none;
    }

}
</style>
</head>

<body class="blog-single-page">
<?php echo view('front/templates/header.php'); ?>

<article class="entry">
<div class="entry-content">
    <div class="container mt-lg-5">
        <div class="row">
            <div class="col-lg-8 offset-2"></div>
            <div class="col-12">
                <header class="entry-header">
                    <div class="text-center">
                        <h1 class="mb-4 entry-title font-weight-bold"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h1>
                        <div class="entry-meta-top">
                            <!-- <span class="entry-author"><i class="far fa-user"></i>Investment</span> -->
                            <span class="entry-meta-date"> <i class="far fa-clock"></i><?php echo srb_date($current['created_at']); ?></span>
                        </div>
                    </div>
                </header>
            </div>
        </div>
    </div>
    <!--featured image-->
    <div class="container mt-5 single_image">
        <img src="<?php echo (isset($current['image']) AND $current['image'] != '') ? $current['image'] : ''; ?>" alt="">
    </div>
    <div class="container mt-6">
        <div class="row justify-content-lg-center">
            <div class="col-lg-8 txt-editor-content">
                <?php echo (isset($current['content']) AND $current['content'] != '') ? $current['content'] : ''; ?>
                <?php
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
                <div class="entry-author-container pt-5 mt-5 border-top">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="author-image">
                                <?php if(isset($current['author_image']) AND $current['author_image'] != ''){ ?>
                                    <img class="rounded-circle avatar mb-3 avatar-200 photo" alt="Amjad Ali" src="<?php echo $current['author_image']; ?>" srcset="<?php echo $current['author_image']; ?> 2x" height="200" width="200">
                                <?php }else{ ?>
                                    <img class="rounded-circle avatar mb-3 avatar-200 photo" alt="Amjad Ali" src="./files/Untitled-1%20(3).jpg" srcset="./files/Untitled-1%20(3).jpg 2x" height="200" width="200">
                                <?php } ?>
                            </div>
                        </div>
                        <div class="col-md-8 offset-1">
                            <small class="caps">Иницијатор</small>
                            <?php if(isset($current['author_title']) AND $current['author_title'] != ''){ ?>
                            <h5 class="mb-2"><?php echo (isset($current['author_title']) AND $current['author_title'] != '') ? $current['author_title'] : ''; ?></h5>
                            <p><?php echo (isset($current['author_content']) AND $current['author_content'] != '') ? nl2br($current['author_content']) : ''; ?></p>
                            <?php }else if(isset($current['user_id']) AND $current['user_id'] != ''){ ?>
                            <h5 class="mb-2"><?php echo isset($single['firstname']) ? $single['firstname'] : '' ?> <?php echo isset($single['lastname']) ? $single['lastname'] : ''; ?></h5>
                            <p><?php echo (isset($current['author_content']) AND $current['author_content'] != '') ? nl2br($current['author_content']) : ''; ?></p>
                            <?php } ?>
                        </div>
                    </div>
              </div>
            </div>
        </div>
    </div>
</div>
</article>

<?php echo view('front/templates/footer.php'); ?>

<?php if (isset($gallery) and count($gallery) > 0) { ?>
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
<?php } ?>
</body>
</html>