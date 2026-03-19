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
.title-404 {
	color: #000000;
	font-size: 50px;
	font-weight: 600;
	line-height: 1;
}
</style>
</head>
<body class="message-page loading">

<?php echo view('front/templates/header.php'); ?>

<article class="entry">
    <div class="entry-content">
      <div class="main-bg pt-5 pt-lg-8 pb-lg-7 text-center">
        <div class="container">
          <div class="row">
            <div class="col-lg-8 offset-lg-2 white-color">
              <h1 class="title-404"><?php echo $current['title']; ?></h1>
              <div class="mt-lg-3 mt-4">
                <!-- <p class="pl-4"><?php echo $current['content']; ?></p> -->
              </div>
              <div class="mt-lg-5 mb-lg-6 mt-4 mb-6"> <a class="btn btn-outline-white rounded-0" href="<?php echo base_url(); ?>">Почетна страница</a></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </article>





<?php echo view('front/templates/footer.php'); ?>

</body>
</html>