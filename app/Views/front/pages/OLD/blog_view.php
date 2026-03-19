<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>
<style>
.py-100 {
    padding: 100px 0 !important;
}
</style>
</head>

<body class="blog-group-page">
  
<?php echo view('front/templates/header.php'); ?>

<div class="seventy-five-percent mb-5"> 
    <div class="container py-lg-5 pt-md-7 pb-md-5 pt-5 pb-4">
        <div class="row">
            <div class="col-lg-6">
                <h1 class="my-4 text-white"><?php echo (isset($current['hero_title']) AND $current['hero_title'] != '') ? $current['hero_title'] : ''; ?></h1>
                <!-- <p class="pb-4">Подршка иницијативама других грађана је од суштинске важности за јачање заједништва, разноликости идеја и међусобне подршке. Кроз солидарност и отвореност према идејама других, стварамо простор за отворену размену мишљења и остварење заједничких циљева, што резултира позитивним променама и одрживим напретком наше заједнице.</p> -->
            </div>
        </div>
    </div>
</div>
<!-- End Navbar-->
<article class="entry">
    <div class="entry-content">
        <!-- blog-->
        <div class="container mt-lg-3">
            <!-- Blog-->
            <div class="row gx-lg-5 gy-lg-5 gy-3 gx-3 blog-post card-post-style">
<?php 
if(isset($posts) AND is_array($posts) AND count($posts) > 0){
    foreach($posts as $single){ 
?>
                <div class="col-lg-4">
                    <article>
                        <a href="vesti/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>">
                            <figure class="entry-media">
                                <img class="lozad" src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : 'assets/images/default-img.jpg'; ?>" data-src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : 'assets/images/default-img.jpg'; ?>" alt="Мењамо Заједно" />
                            </figure>
                        </a>
                        <div class="entry-content-wrapper">
                            <header class="entry-header">
                                <h2 class="entry-title"><a href="vesti/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a></h2>
                                <div class="entry-meta-top"><span class="entry-meta-date"> <i class="far fa-clock"></i><?php echo srb_date($single['created_at']); ?></span>
                                </div>
                            </header>
                            <div class="entry-content">
                                <p><?php echo (isset($single['description']) AND $single['description'] != '') ? word_limiter(strip_tags($single['description']), 20) : ''; ?></p>
                            </div>
                        </div>
                    </article>
                </div>
<?php 
    }
}else{
    echo '<div class="col-12 text-center py-100">Nema članaka u ovoj kategoriji</div>';
}
?>
                <div class="col-12 text-center">
                    <div class="basic-pagination basic-pagination-2 text-center mb-40">
                        <?php // echo $pagination->links() ?>
                    </div>
                </div>
            </div>
            
            <!-- End Blog-->
        </div>
        <!-- subscription form-->
        <?php echo view('front/templates/newsletter.php'); ?>
    </div>
</article>

  <?php echo view('front/templates/footer.php'); ?>

</body>
</html>