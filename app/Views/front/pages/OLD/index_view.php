<!DOCTYPE html>
<html lang="en">

<head>
  <?php echo view('front/templates/head.php'); ?>
</head>

<body class="home-page">

  <?php echo view('front/templates/header.php'); ?>

<article class="entry">
    <div class="entry-content">
        <!-- head title-->
        <div class="container mt-lg-5 mb-lg-3">
            <div class="row">
                <div class="col-lg-6 col-md-8 pb-lg-4">
                    <h1 class="mt-3 mb-4 pink"><?php echo (isset($current['hero_title']) AND $current['hero_title'] != '') ? $current['hero_title'] : ''; ?></h1>
                    <p class="mb-4"><?php echo (isset($current['description']) AND $current['description'] != '') ? $current['description'] : ''; ?></p>
                </div>
            </div>
        </div>
        <!--portfolio-->
        <div class="container mt-3">
            <div class="row gx-5 portfolio-list">
<?php foreach($sections as $single){ ?>
                <div class="col-lg-6">
                    <article class="portfolio-item">
                        <div class="entry-media"><img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" alt="home"></div>
                        <div class="entry-content-wrapper">
                            <h2 class="entry-title"><a href="<?php echo (isset($single['button_url']) AND $single['button_url'] != '') ? $single['button_url'] : ''; ?>"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a></h2>
                        </div>
                    </article>
                </div>
<?php } ?>
            </div>
        </div>
        <!-- inicijative-->
        <div class="container mb-4">
            <h2 class="pink">Актуелне иницијативеeeeee</h2>
            <div class="row initiatives gx-5 mt-lg-5 mt-md-4 mt-3">
<?php
foreach($all_initiatives as $single){
?>
                <div class="col-lg-4">
                    <a href="/inicijative/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>">
                        <img class="initiative-img" src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" alt="services">
                        <h4 class="my-4"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h4>
                    </a>
                    <!-- <p>Aptent taciti sociosqu ad litora torquent per on ubia nos inceptos himenaeos. Pellentesqu eget scelerisque turpis. consequat enim.</p> -->
                </div>
<?php } ?>
            </div>
        </div>
        <div class="text-center mb-6"><a class="btn btn-underline" href="inicijative">Погледај све</a></div>

        <div class="container mt-lg-8 mt-md-7 mt-5">
            <h2>Медиа</h2>
        </div>
        <!-- blog-->
        <div class="container mt-5">
            <!-- Blog-->
            <div class="row gx-lg-5 gy-lg-5 gy-3 gx-3 blog-post card-post-style">
<?php foreach($all_posts as $single){ ?>
                <div class="col-lg-4">
                    <article>
                        <a href="/vesti/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>">
                            <figure class="entry-media">
                                <img class="lozad" src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" data-src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" alt="<?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>" />
                            </figure>
                        </a>
                        <div class="entry-content-wrapper">
                            <header class="entry-header">
                                <h2 class="entry-title"><a href="/vesti/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a></h2>
                                <div class="entry-meta-top"><span class="entry-meta-date"> <i class="far fa-clock"></i><?php echo srb_date($single['published']); ?></span>
                                </div>
                            </header>
                            <div class="entry-content">
                                <p><?php echo (isset($single['short_desc']) AND $single['short_desc'] != '') ? $single['short_desc'] : ''; ?></p>
                            </div>
                        </div>
                    </article>
                </div>
<?php } ?>
            </div>
        </div>
        <div class="text-center mb-lg-8 mb-md-7 mb-5"><a class="btn btn-underline" href="vesti">Читај све</a></div>

        <?php echo view('front/templates/newsletter.php'); ?>

    </div>
</article>

<?php echo view('front/templates/footer.php'); ?>

</body>
</html>