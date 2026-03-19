<!DOCTYPE html>
<html lang="en">

<head>
  <?php echo view('front/templates/head.php'); ?>
</head>

<body class="initiative-group-page">
  
<?php echo view('front/templates/header.php'); ?>

<div class="seventy-five-percent mb-5"> 
    <div class="container py-lg-5 pt-md-7 pb-md-5 pt-5 pb-4">
        <div class="row">
            <div class="col-lg-6">
                <h1 class="my-4 text-white"><?php echo (isset($current['hero_title']) AND $current['hero_title'] != '') ? $current['hero_title'] : ''; ?></h1>
                <p class="pb-4"><?php echo (isset($current['description']) AND $current['description'] != '') ? $current['description'] : ''; ?></p>
            </div>
        </div>
    </div>
</div>

<article class="entry">
    <div class="entry-content">
        <!-- portfolio-->
        <div class="container mt-lg-3 mb-5">
            <div class="row gx-5 portfolio-list">
<?php
foreach($posts as $single){
?>
                <div class="col-lg-6">
                    <article class="portfolio-item">
                        <div class="entry-media"><img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" alt="home"></div>
                        <div class="entry-content-wrapper">
                            <h2 class="entry-title"><a href="/inicijative/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a></h2>
                        </div>
                    </article>
                </div>
<?php } ?>
                <div class="col-12 text-center">
                    <div class="basic-pagination basic-pagination-2 text-center mb-40">
                        <?php echo $pagination->links() ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</article>
  <?php echo view('front/templates/newsletter.php'); ?>
  <?php echo view('front/templates/footer.php'); ?>

</body>
</html>