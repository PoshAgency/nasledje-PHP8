<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>

</head>
<body class="contact-us-page loading">

<?php echo view('front/templates/header.php'); ?>

<section class="inner-header-section">
    <div class="container">
        <div class="row">
            <div class="col-6 offset-3 text-center">
                <h1 class="f-6 bold mb-4 text-uppercase">Search: <span style="color: #208bcb"><?php echo $keyword; ?></span></h1>
            </div>
        </div>
    </div>
</section>


<section class="search-results-section pt-1">
    <div class="container">
        <div class="row">
<?php
foreach ($search_results as $result) {
?>
            <div class="col-10 offset-1">
                <a href="<?php echo $result['link']; ?>" class="search-item">
                    <div class="search-title"><?php echo $result['title']; ?></div>
                    <div class="search-category"><?php echo $result['tip']; ?></div>
                    <div class="search-desc"><?php echo word_limiter(strip_tags($result['content']), 20); ?></div>
                    <span class="slider-type-icon" style="top: auto;bottom: 0;"><img src="images/right-button-arrow.png" alt="" class="img-fluid" /></span>
                </a>
            </div>
<?php
}
?>
        </div>
    </div>
</section>

<?php echo view('front/templates/footer.php'); ?>

</body>
</html>