<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>
<link href="css/slick.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/swiper.min.css">
<style>
.normal-text a {
    color: #208bcb
}
.normal-text a:hover {
    color: #208bcb;
    text-decoration: underline !important;
}
.fluid-width-video-wrapper {
    position: relative;
}
</style>

</head>
<body class="single-blog-page loading">

<?php echo view('front/templates/header.php'); ?>

<section class="blog-header-section">
    <div class="flex aic jcc">
        <div class="container m-0 mt-5">
            <div class="row">
                <div class="col-10 offset-1 text-left">
                    <div class="text-center">
                        <img src="<?php echo (isset($current['image']) AND $current['image'] != '') ? $current['image'] : ''; ?>" alt="" class="img-fluid popup-main-image innovation-home-image mb-4" style="border-radius: 10px !important" />
                    </div>
                    <p class="article-details"><b><?php echo (isset($current['category']) AND $current['category'] != '') ? $current['category'] : ''; ?></b>  |  <?php echo (isset($current['published']) AND $current['published'] != '') ? date("F d, Y", strtotime($current['published'])) : ''; ?> <span class="ml-5">Written by: <?php echo (isset($current['author']) AND $current['author'] != '') ? $current['author'] : 'website Media Team'; ?></span></p>
                    <h1 class="f-6 extrabold text-center my-5"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h1>
                    <p class="text-center mb-3">
                        <img src="images/black-line.png" alt="" class="img-fluid" />
                    </p>
                    <div class="lead blue"><?php echo (isset($current['short_desc']) AND $current['short_desc'] != '') ? $current['short_desc'] : ''; ?></div>
                    <div class="normal-text"><?php echo (isset($current['content']) AND $current['content'] != '') ? $current['content'] : ''; ?></div>
                    <div class="sharee">
                        <p class="bold h4 mb-2">Share:</p>
                        <div class="share-links">
                            <a data-tooltip="Share on LinkedIn" class="share-link" href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo current_url(); ?>&amp;title=<?php echo $current['title']; ?>&amp;summary=websiteaviationmanagement.com&amp;source=LinkedIn" onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;"><img src="images/in-icon.png"></a>
                            <a data-tooltip="Share on Twitter" href="https://twitter.com/share?url=<?php echo current_url(); ?>&amp;via=Aviationwebsite&amp;text=<?php echo $current['title']; ?>" onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=300,width=600');return false;" target="_blank" title="Share on Twitter"><img src="images/tw-icon.png"></a>
                            <a data-tooltip="Share via Email" href="mailto:?subject=<?php echo $current['title']; ?>&amp;body=<?php echo word_limiter(strip_tags($current['content']), 40); ?><br><br><a href='<?php echo current_url(); ?>'>View full article</a>" class="share-link" title="fb"><img src="images/email-icon.png" alt="" class="img-fluid" /></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="px-0 wow fadeInDown" data-wow-delay="0.2s">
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
                                                <h3><?php echo (isset($single['title']) AND $single['title'] != '') ? word_limiter($single['title'], 15) : ""; ?></h3>
                                                <?php echo (isset($single['short_desc']) AND $single['short_desc'] != '') ? word_limiter($single['short_desc'], 15) : ""; ?>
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
                            <a href="media" class="btn white-bg darkGray latest-button" title=""><span>See all</span> <img src="images/right-button-arrow.png" alt="" class="ml-1" /></a>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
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