<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>
<link href="css/slick.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/swiper.min.css">
<style>
.page-404-container {
	padding: 150px 0;
	text-align: center;
}
</style>

</head>
<body class="message-page loading">

<?php echo view('front/templates/header.php'); ?>

<article class="entry">
    <div class="entry-content">
        <!-- head page 404-->
        <div class="bg-solitaire pt-5 pt-lg-8 pb-lg-7 text-center">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 offset-lg-3">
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
    </div>
</article>

<?php echo view('front/templates/footer.php'); ?>

</body>
</html>