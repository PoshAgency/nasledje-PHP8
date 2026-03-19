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

<body class="search-results-page">
    <?php echo view('front/templates/header.php'); ?>
    <div id="luxy">
        <main>
            <section class="hero-section small-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="img-holder">
                        <img src="images/search-results-hero-img-new.jpg" alt="Privanova" class="img-fluid" />
                        </div>
                    </div>
                </div>
            </section>
            <section class="search-results-section">
                <div class="container">
                    <div class="row mb-100">
                        <div class="col-12">
                            <div class="heading-holder">
                                <h1>Search results: <?php echo $search_term; ?></h1>
                                <?php if(isset($msg)){ ?>
                                    <h3 style="text-align: center; margin: 100px auto 0;"><?php echo $msg; ?></h3>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <?php
                        // echo '<pre>';
                        // print_r($all_results);
                        // die();
                        ?>
                        <?php
                        if(isset($all_results) AND count($all_results) > 0){
                            foreach($all_results as $key => $single){
                        ?>
                        <a class="search-item-container col-6" href="resources/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>">
                            <div class="search-item-content">
                                <p class="date"><?php echo (isset($single['published']) AND $single['published'] != '') ? date('F d, Y', strtotime($single['published'])) : ''; ?></p>
                                <h3 class="title"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></h3>
                                <div class="desc"><?php echo (isset($single['description']) AND $single['description'] != '') ? $single['description'] : ''; ?></div>
                            </div>
                        </a>
                        <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </section>
            <section class="cta-section second-bg-color">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <h2>Join our network</h2>
                            <a class="white-bg border-btn" href="javascript:;">Download PDF</a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <?php echo view('front/templates/footer.php'); ?>
        <?php echo view('front/templates/popups.php'); ?>
    </div>
<!-- custom -->
<script src="js/custom.js"></script>
</body>
</html>