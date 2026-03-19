<!DOCTYPE html>
<html lang="en">

<head>
  <?php echo view('front/templates/head.php'); ?>
</head>

<body class="about-page">

  <?php echo view('front/templates/header.php'); ?>

<article class="entry">
    <div class="entry-content">
        <!--about us top-->
        <div class="mt-lg-7 mb-lg-5 mt-md-6 mb-md-5 my-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <!-- <p class="text-light-red font-weight-bold mb-3">Based in Serbia, working internationally</p> -->
                        <h1 class="mb-3"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h1>
                    </div>
                </div>
            </div>
        </div>
        <!-- featured image-->
        <div class="container"><img src="<?php echo (isset($current['image']) AND $current['image'] != '') ? $current['image'] : ''; ?>" style="width: 100%;object-fit: cover;height: 400px;" alt="about-us">
            <div class="row gx-5 mt-lg-6 mb-lg-7 my-md-6 my-5">
                <div class="col-lg-8">
                    <p class="lead"><?php echo (isset($current['description']) AND $current['description'] != '') ? $current['description'] : ''; ?></p>
                </div>
            </div>
        </div>
        <!-- image design-->
        <div class="seventy-percent-bg-gray">
            <div class="container">
                <div class="py-lg-8 py-md-7 py-6">
                    <div class="row gx-5">
                        <div class="col-lg-6 mb-lg-0 mb-md-5 mb-5 order-lg-1"><img src="<?php echo (isset($current['mob_cover_image']) AND $current['mob_cover_image'] != '') ? $current['mob_cover_image'] : ''; ?>" alt="about-us"></div>
                        <div class="col-lg-6 my-auto">
                            <?php echo (isset($current['content']) AND $current['content'] != '') ? $current['content'] : ''; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</article>

<?php echo view('front/templates/footer.php'); ?>

</body>
</html>