<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('account/templates/head.php'); ?>
<!-- <link id="theme-css" href="css/swiper-bundle.min.css" rel="stylesheet" type="text/css" /> -->

</head>
<body class="transparent logged">

<main id="site-root">
    <?php echo view('account/templates/left-menu.php'); ?>
    <div class="main-content pb-6">
        <div class="container py-6">
            <div class="flex aic jcsb">
                <h1 class="h3">Moji aktivni projekti</h1>
            </div>
        </div>
        <div class="container pb-6">
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table sortable-konkursi">
                        <?php
                            if(isset($all_konkursi) AND is_array($all_konkursi) AND count($all_konkursi) > 0){
                                foreach($all_konkursi as $single){
                        ?>
                        <div class="table-row" data-rowid="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic p-2 bottom-border white-bg">
                                <div class="flex flex-column pr-2">
                                    <a href="account/konkurs_pregled/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="most-title f-14 bold mb-0">
                                        <?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>
                                        <br>
                                    </a>
                                    <span class="midGray mb-1 f-1">
                                        Konkurs traje do 
                                        <?php if(isset($single['second_round']) AND $single['second_round'] != ''){ ?>
                                            <?php echo date('d.m.Y', strtotime($single['second_round'])); ?>
                                        <?php }else{ ?>
                                            <?php echo date('d.m.Y', strtotime($single['first_round'])); ?>
                                        <?php } ?>
                                    </span>
                                </div>
                                <div class="flex aic jcr ml-auto pr-0 table-options">
                                    <?php if(isset($single['is_closed']) AND $single['is_closed'] == 1){ ?>
                                    <span class="white darkRed-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3" style="white-space: nowrap;">
                                        Završen
                                    </span>
                                    <?php } ?>                                    
                                    <?php if(isset($single['konkurs_status']) AND $single['konkurs_status'] == 0){ ?>
                                    <span class="white orange-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3" style="white-space: nowrap;">
                                        U procesu prijave
                                    </span>
                                    <?php } ?>
                                    <?php if(isset($single['konkurs_status']) AND $single['konkurs_status'] == 1){ ?>
                                    <span class="white darkRed-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3" style="white-space: nowrap;">
                                        Odbijen
                                    </span>
                                    <?php } ?>                                                                
                                    <?php if(isset($single['konkurs_status']) AND $single['konkurs_status'] == 2){ ?>
                                    <span class="white green-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3" style="white-space: nowrap;">
                                        Aktivan
                                    </span>
                                    <?php } ?>                                                                
                                </div>
                            </div>
                        </div>
                        <?php
                        }
                            }else{
                        ?>
                        <div class="table-row">
                            <p class="flex flex-column">
                                <span class="most-title f-14 bold mb-0 midGray">
                                    Нема активних пројеката
                                </span>
                            </p>
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if(isset($all_konkursi_closed) AND is_array($all_konkursi_closed) AND count($all_konkursi_closed) > 0){ ?>
        <div class="container py-4">
            <div class="flex aic jcsb">
                <h1 class="h4 f-16">Moji projekti - istorija</h1>
            </div>
        </div>
        <div class="container pb-6">
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table sortable-konkursi">
                        <?php
                            foreach($all_konkursi_closed as $single){
                        ?>
                        <div class="table-row" data-rowid="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic p-2 bottom-border white-bg">
                                <div class="flex flex-column">
                                    <a href="account/konkurs_pregled/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="most-title f-14 bold mb-0">
                                        <?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>
                                        <br>
                                    </a>
                                    <span class="midGray mb-1 f-1">
                                        Rok za prijavu do  
                                        <?php if(isset($single['second_round']) AND $single['second_round'] != ''){ ?>
                                            <?php echo date('d.m.Y', strtotime($single['second_round'])); ?>
                                        <?php }else{ ?>
                                            <?php echo date('d.m.Y', strtotime($single['first_round'])); ?>
                                        <?php } ?>
                                    </span>
                                </div>
                                <div class="flex aic jcr ml-auto pr-0 table-options">
                                    <?php if(isset($single['is_closed']) AND $single['is_closed'] == 1){ ?>
                                    <span class="white darkRed-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3 mr-0">
                                        Završen
                                    </span>
                                    <?php } ?>                                    
                                </div>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</main>

<?php echo view('front/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<!-- <script src="js/swiper-bundle.min.js"></script> -->
<!-- <script src="js/app.js?v=48"></script> -->
</body>
</html>