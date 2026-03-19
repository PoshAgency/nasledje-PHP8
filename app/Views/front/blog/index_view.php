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
<body class="resources-group-page">
<div class="wrapper">
    <?php echo view('front/templates/header.php'); ?>

    <section class="page-title page-title-layout3">
        <div class="bg-img"><img src="images/blog-group-hero-img.jpg" alt="background"></div>
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12">
                    <h1 class="pagetitle__heading mb-0">Vesti</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="page-title page-title-layout1 bg-dark">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 d-flex justify-content-between">
                    <h1 class="pagetitle__heading">Vesti</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Početna</a></li>
                            <li class="breadcrumb-item active" aria-current="page"> Vesti</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="blog-grid">
        <div class="container">
            <div class="row">
<?php
foreach($all_posts as $single){
?>
                <div class="col-sm-6 col-md-6 col-lg-4">
                    <a href="vesti/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>" class="post-item">
                        <div class="post-item__img">
                            <span>
                                <img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ''; ?>" alt="<?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>">
                            </span>
                        </div>
                        <div class="post-item__content">
                            <div class="post-item__meta">
                                <span class="post-item__meta__date"><?php echo (isset($single['published']) AND $single['published'] != '') ? date('F d, Y', strtotime($single['published'])) : ''; ?></span>
                            </div>
                            <h4 class="post-item__title">
                                <span><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></span>
                            </h4>
                            <div class="post-item__desc"><?php echo (isset($single['description']) AND $single['description'] != '') ? $single['description'] : ''; ?></div>
                            <span class="post-item__more"><i class="arrow-right"></i></span>
                        </div>
                    </a>
                </div>
<?php
}
?>
            </div><!-- /.row -->
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 text-center">
                    <nav class="pagination-area">
                        <ul class="pagination justify-content-center mt-20">
                            <li><a class="current" href="#">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#"><i class="icon-arrow-right"></i></a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>
</div>
<?php echo view('front/templates/footer.php'); ?>
<!-- custom -->
<script src="js/custom.js"></script>
</body>
</html>