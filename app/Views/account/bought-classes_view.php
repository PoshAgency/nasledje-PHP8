<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>
<!-- <link id="theme-css" href="css/swiper-bundle.min.css" rel="stylesheet" type="text/css" /> -->

</head>
<body class="favs-page logged">

<?php echo view('front/templates/header.php'); ?>

<main id="site-root">
    <section class="px-100">
        <div class="container-fluid">
            <div class="row">
                <div class="col-6">
                    <h2 class="light mb-3 h2">My Bought Classes</h2>
                    <h3 class="light f-18"><span class="num_favs"><?php echo count($all_bought); ?></span> videos</h3>
                </div>
            </div>
        </div>
    </section>
    <section class="pt-0 pb-2 px-100">
        <div class="container-fluid">
            <div class="row big-big-gap">
<?php
foreach($all_bought as $single){
    $data['single'] = $single;
    echo view('front/classes/single_class_grid.php', $data);
}
?>
            </div>
        </div>
    </section>
</main>

<?php // echo view('front/templates/footer.php'); ?>
<?php echo view('front/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<!-- <script src="js/swiper-bundle.min.js"></script> -->
<script src="js/app.js?v=48"></script>
<script src="js/playlists.js?v=48"></script>
</body>
</html>