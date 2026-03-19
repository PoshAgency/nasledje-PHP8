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

<body class="news-group-page">

<?php echo view('front/templates/header.php'); ?>

<div id="luxy">
    <div style="position: relative;">
        <section class="hero-section p-190-80-120-180">
            <div class="container-fluid hero-container">
                <div class="row hero-content">
                    <div class="col-12 hero-item">
                        <div class="heding-holder first-anim">
                            <h4 class="second-color">News</h4>
                            <h1 class="main-color mw-750 second-anim">The Insights</h1>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="news-section third-anim p-0-80-120-180">
            <div class="container-fluid">
                <div class="row mb-50">
                     <div class="col-12">
                        <a class="news-category-item wow fadeIn" data-wow-delay="3s" href="javascript:;">Insights /</a>
                        <a class="news-category-item <?php echo $current['slug'] == 'ALL' ? 'active' : ''; ?> wow fadeIn" data-wow-delay="3.2s" href="/insights">All</a>
<?php foreach($all_categories as $single){ ?>
                    <a href="/insights/category/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>" class="news-category-item <?php echo $single['slug'] == $current['slug'] ? 'active' : ''; ?> wow fadeIn" data-wow-delay="3.4s"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a>
<?php } ?>
                    </div>
                </div>
                <?php
$c=0;
foreach($all_posts as $single){
    $c++;
    if($c == 1){
        ?>
        <a class="row last-news-container" href="/insights/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>">
                    <div  class="col-6 news-group-item">
                        <div class="img-holder shape-holder third-anim">
                            <span class="shape-img jarallax"></span>
                            <img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" alt="<?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>" class="img-fluid" />
                            <div class="img-mask"></div>
                        </div>
                        
                    </div>
                    <div class="col-6 news-group-item">
                        <div class="txt-holder">
                            <h2><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h2>
                            <div class="desc">
                                <p><?php echo (isset($single['description']) AND $single['description'] != '') ? $single['description'] : ''; ?></p>
                            </div>
                            <span class="icon-btn">Read article<img src="images/arrow-right-icon.svg" alt="Read article" class="img-fluid"></span>
                        </div>
                    </div>
        </a>
<?php
    }
}
?>
            </div>
        </section>
        <section class="insights-section third-bg-color">
            <div class="container-fluid">
                <div class="row for_load insights-content">
<?php
$c=0;
foreach($all_posts as $single){
$c++;
    if($c > 1){
?>
                    <div class="col-6 insights-item">
                        <a href="/insights/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>" class="insights-item-content">
                            <h5><?php echo $single['category_title']; ?></h5>
                            <h3><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h3>
                            <div class="date">
                                <span><?php echo (isset($single['updated_at']) AND $single['updated_at'] != '') ? date('d.m.Y', strtotime($single['updated_at'])) : ''; ?></span>
                            </div>
                            <p><?php echo (isset($single['description']) AND $single['description'] != '') ? $single['description'] : word_limiter($single['content'], 50); ?></p>
                            <div class="hover-content">
                                <span class="next-btn button--fenrir">
                                    <svg aria-hidden="true" class="progress" width="70" height="70" viewBox="0 0 70 70">
                                        <path class="progress__circle" d="m35,2.5c17.955803,0 32.5,14.544199 32.5,32.5c0,17.955803 -14.544197,32.5 -32.5,32.5c-17.955803,0 -32.5,-14.544197 -32.5,-32.5c0,-17.955801 14.544197,-32.5 32.5,-32.5z"></path>
                                        <path class="progress__path" d="m35,2.5c17.955803,0 32.5,14.544199 32.5,32.5c0,17.955803 -14.544197,32.5 -32.5,32.5c-17.955803,0 -32.5,-14.544197 -32.5,-32.5c0,-17.955801 14.544197,-32.5 32.5,-32.5z" pathLength="1"></path>
                                    </svg>
                                    <img src="images/arrow-right-second-color.svg" alt="Next" class="img-fluid">
                                </span>
                            </div>
                        </a>
                    </div>
<?php
    }
}
?>
                </div>
                <?php if(count($all_posts) == 8){?>
                <div class="row">
                    <div class="col-12">
                        <div class="btn-holder">
                            <a href="javascript:;" class="load-more-icon load_more" title="">
                                <span>Load more</span>
                                <svg height="512" viewBox="0 0 512 512" width="512" xmlns="http://www.w3.org/2000/svg"><g id="chevron-circle-down-Bold"><path id="chevron-circle-down-Bold-2" d="m256 42.667c-117.625 0-213.333 95.708-213.333 213.333s95.708 213.333 213.333 213.333 213.333-95.708 213.333-213.333-95.708-213.333-213.333-213.333zm0 384c-94.1 0-170.667-76.567-170.667-170.667s76.567-170.667 170.667-170.667 170.667 76.567 170.667 170.667-76.567 170.667-170.667 170.667zm79.083-207.084a21.325 21.325 0 0 1 0 30.167l-64 64a21.325 21.325 0 0 1 -30.166 0l-64-64a21.331 21.331 0 1 1 30.166-30.167l48.917 48.917 48.917-48.917a21.325 21.325 0 0 1 30.166 0z" data-name="chevron-circle-down-Bold"/></g></svg>
                            </a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </section>
    </div>
</div>

<?php echo view('front/templates/footer.php'); ?>

<!-- jquery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- wow -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
<script>
if ($(window).width() <= 991){
	$(".wow").removeClass("wow");
}
</script>
<script>
wow = new WOW({
	boxClass: 'wow',
	animateClass: 'animated',
	offset: 200,
	delay: '25',
	mobile: false,
	live: true
})
wow.init();
</script>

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
var category = '<?php echo $current['slug']; ?>';
var start_from = 8;
$(document).ready(function(){
    $('.load_more').click(function(){
        $(this).addClass('btn--loading');
        $.ajax({
            type: 'POST',
            url: '/insights/load_more',
            data: {
                start: start_from,
                cat_slug: category
            },
            dataType: 'json',
            success: function (data) {
                // alert('Success');
                console.log(data.show_more);
                console.log("SUCCESS");
                start_from = start_from + 8;
                setTimeout(function(){
                    $('.load_more').removeClass('btn--loading');
                    data.show_more < 8 ? $('.load_more').hide() : '';
                },600);
                setTimeout(function(){
                    $('.for_load').append(data.html)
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