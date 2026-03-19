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

<body class="blog-group-page">

    <?php echo view('front/templates/header.php'); ?>

    <main class="pt-280">
        <section class="template-section">
            <div class="breadcrumbs-container wow fadeIn">
                <ul>
                    <li>
                        <a href="javascript:;">Media Center / </a>
                    </li>
<?php foreach($all_categories as $single){ ?>
                    <li>
                        <a href="/media-center/category/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a>
                    </li>
<?php } ?>
                </ul>
            </div>
            <div class="container w-1480 media-container">
                <div class="row row-cols-3 media-content">
<?php
$c=0;
foreach($all_posts as $single){
$c++;
?>

                    <div class="col wow fadeIn">
                        <a href="/media-center/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>" class="media-item">
                            <div class="img-container hover-zoom-img lazy-loaded-container overflow-hidden wow position-relative">
                                <div class="full-bg gray-bg"></div>
                                <img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" alt="<?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>" class="img-fluid" />
                            </div>
                            <div class="txt-holder">
                                <h3><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h3>
                                <p class="date"><?php echo (isset($single['published']) AND $single['published'] != '') ? date('F d, Y', strtotime($single['published'])) : ''; ?></p>
                            </div>
                        </a>
                        <div class="category-container">
                            <a href="blog-group.php">Media Center |</a>
                            <a href="media-center/category/<?php echo $single['category_slug']; ?>"><?php echo $single['category_title']; ?></a>
                        </div>
                    </div>
<?php } ?>
                </div>
            </div>
            <div class="blog-btn-container wow fadeIn">
                <a href="javascript:;" class="btn full-color-btn">Load more</a>
            </div>
        </section>
    </main>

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
<!-- fancybox -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
<!-- swiper -->
<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<!-- custom -->
<script src="js/custom.js"></script>
<script>
var category = '<?php echo $current['slug']; ?>';
var start_from = 8;
$(document).ready(function(){
    $('.load_more').click(function(){
        $(this).addClass('btn--loading');
        $.ajax({
            type: 'POST',
            url: '/media-center/load_more',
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