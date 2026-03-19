<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>
<style>
body .btn--loading {
	color: rgba(0,0,0,0) !important;
	background: #0083d1 !important;
	font-size: 0 !important;
	transition: all 0.25s ease-in-out;
}
</style>
</head>
<body class="blog-page loading">

<?php echo view('front/templates/header.php'); ?>

<section class="inner-header-section">
<?php if(isset($blog_pinned)){ ?>
    <div class="container-fluid pinned-blog">
        <div class="row">
            <div class="col-10 offset-1">
                <div class="row">
                    <div class="col-7">
                        <a href="media/<?php echo (isset($blog_pinned['slug']) AND $blog_pinned['slug'] != '') ? $blog_pinned['slug'] : ''; ?>"><img src="<?php echo (isset($blog_pinned['image']) AND $blog_pinned['image'] != '') ? $blog_pinned['image'] : ''; ?>" alt="" class="img-fluid img-round-shadow blog-pinned-home-image" /></a>
                    </div>
                    <div class="col-5 pl-4 flex aic">
                        <div>
                            <h4 class="mb-4"><b><?php echo (isset($blog_pinned['category']) AND $blog_pinned['category'] != '') ? $blog_pinned['category'] : ''; ?></b>  |  <?php echo (isset($blog_pinned['published']) AND $blog_pinned['published'] != '') ? date("F d, Y", strtotime($blog_pinned['published'])) : ''; ?></h4>
                            <a href="media/<?php echo (isset($blog_pinned['slug']) AND $blog_pinned['slug'] != '') ? $blog_pinned['slug'] : ''; ?>"><h2 class="f-5 extrabold mb-4"><?php echo (isset($blog_pinned['title']) AND $blog_pinned['title'] != '') ? $blog_pinned['title'] : ''; ?></h2></a>
                            <h3 class="media-descc"><?php echo (isset($blog_pinned['short_desc']) AND $blog_pinned['short_desc'] != '') ? word_limiter($blog_pinned['short_desc'], 40) : ''; ?></h3>
                            <a href="media/<?php echo (isset($blog_pinned['slug']) AND $blog_pinned['slug'] != '') ? $blog_pinned['slug'] : ''; ?>" class="btn white-bg darkGray mt-4 float-right" title=""><span>Read more</span> <img src="images/right-button-arrow.png" alt="" class="ml-1" /></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php }else{ ?>
    <h1 class="text-center f-6 extrabold text-uppercase">Media</h2>
<?php } ?>
</section>
<section class="py-3">
    <div class="container-fluid">
        <div class="row latest-slider" style="padding-bottom: 0 !important">
            <div class="col-12 mb-5">
                <a href="javascript:;" class="btn white-bg darkGray mt-4 filter-innovation mobile" data-popup="filter-innovation-popup" title=""><span>FILTER BY CATEGORY</span></a>
                <div class="filter-innovation desk">
                    <span class="filter-title">FILTER BY CATEGORY/ </span>
                    <a href="media/" class="filter-item <?php echo $blog_categories_current == "All" ? "active" : ""; ?>" title="All">All</a>
<?php foreach($blog_categories as $single){ ?>
                    <a href="media/category/<?php echo $single['slug']; ?>" class="filter-item <?php echo $blog_categories_current == $single['slug'] ? "active" : ""; ?>" title="<?php echo $single['title']; ?>"><?php echo $single['title']; ?></a>
<?php } ?>
                </div>
            </div>
<?php
$c=0;
foreach($posts as $single){
$c++;
?>
            <div class="col-6">
                <a class="swiper-slide img-round-shadow mb-3 wow fadeInDown" data-wow-delay="0.<?php echo $c; ?>s" href="media/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>">
                    <div class="row">
                        <div class="col-6 pl-0"><img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" alt="" class="img-fluid slide-img" /></div>
                        <div class="col-6 flex flex-column pl-0">
                            <div class="slider-content">
                                <div class="slider-single-content">
                                    <h5 class="mb-0 f-1 blue"><?php echo (isset($single['published']) AND $single['published'] != '') ? date("F d, Y", strtotime($single['published'])) : ''; ?></h5>
                                    <h3 class="mb-2"><?php echo (isset($single['title']) AND $single['title'] != '') ? word_limiter($single['title'], 10) : ''; ?></h3>
                                    <p><?php echo word_limiter(strip_tags($single['short_desc']), 20); ?></p>
                                </div>
                            </div>
                            <div class="slider-bottom">
                                <p class="slider-category"><?php echo (isset($single['category']) AND $single['category'] != '') ? $single['category'] : ''; ?></p>
                                <span class="slider-type-icon"><img src="images/<?php echo (isset($single['video']) AND $single['video'] == 1) ? 'play' : 'right-button-arrow'; ?>.png" alt="" class="img-fluid" /></span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
<?php } ?>
        </div>
        <div class="row latest-slider for_load" style="padding-top: 0 !important"></div>
        <div class="row">
            <div class="col-12 text-center">
                <a href="javascript:;" class="btn white-bg darkGray mt-4 px-5 load_more" title=""><span>Load more</span></a>
            </div>
        </div>
    </div>
</section>

<!-- filter innovation popup -->
<div class="popup-wrap filter-innovation-popup">
    <div class="popup-wrap-content p-0 pb-5">
        <span class="close_page">×</span>
        <div class="filter-innovation-content">
            <div class="filter-innovation">
                <div class="normal-text px-2 mb-5">
                    <h3 class="filter-title">FILTER BY CATEGORY</h3>
                    <a href="media/" class="filter-item <?php echo $blog_categories_current == "All" ? "active" : ""; ?>" title="All">All</a>
<?php foreach($blog_categories as $single){ ?>
                    <a href="media/category/<?php echo $single['slug']; ?>" class="filter-item <?php echo $blog_categories_current == $single['slug'] ? "active" : ""; ?>" title="<?php echo $single['title']; ?>"><?php echo $single['title']; ?></a>
<?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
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
<script src="js/wow.js"></script>
<script>
wow = new WOW({
    animateClass: 'animated',
    offset: 100
});
wow.init();
</script>

<script>
$(document).ready(function(){
    var start_from = 8;
    $('.load_more').click(function(){
        $(this).addClass('btn--loading');
        $.ajax({
            type: 'POST',
            url: 'media/load_more/' + start_from,
            dataType: 'json',
            success: function (data) {
                // alert('Success');
                console.log(data.show_more);
                console.log("SUCCESS");
                start_from = start_from + 8;
                setTimeout(function(){
                    $('.load_more').removeClass('btn--loading');
                    data.show_more == 0 ? $('.load_more').hide() : '';
                },600);
                setTimeout(function(){
                    $('.for_load').append(data.list_items)
                },800);
            },
            error: function (request, status, error) {
                alert('Error');
            }
        });
    });
});
</script>
</body>
</html>