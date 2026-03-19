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
                <h1 class="h3">Отворени конкурси</h1>
            </div>
        </div>
        <div class="container pb-6">
            <div class="row big-gap">
                <div class="col-12 mb-2">
                    <div class="table sortable-konkursi">
<?php
$c=0;
foreach($all_konkursi as $single){
$c++;
$classes = (isset($single['selected_classes']) AND $single['selected_classes'] != '') ? json_decode($single['selected_classes']) : FALSE;
?>
                        <div class="table-row" data-rowid="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic p-2 bottom-border white-bg">
                                <div class="flex flex-column">
                                    <a href="account/konkurs_pregled/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="most-title f-14 bold mb-0">
                                        <?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>
                                        <br>
                                    </a>
                                    <span class="midGray mb-1 f-1">
                                        Конкурс траје до <?php echo date('d.m.Y', strtotime($single['first_round'])); ?>
                                        <?php if(isset($single['second_round']) AND $single['second_round'] != ''){ ?>
                                            <?php echo ', други круг до ' .  date('d.m.Y', strtotime($single['second_round'])); ?>
                                        <?php } ?>
                                    </span>
                                </div>
                                <div class="flex aic jcr ml-auto pr-0 table-options">
                                    <?php if(isset($single['is_closed']) AND $single['is_closed'] == 1){ ?>
                                    <span class="white darkRed-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3 mr-2">
                                        Завршен
                                    </span>
                                    <?php } ?>        
                                    <?php if(isset($single['konkurs_status']) AND $single['konkurs_status'] == 0){ ?>
                                    <span class="white orange-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3" style="white-space: nowrap;">
                                        У процесу пријаве
                                    </span>
                                    <?php } ?>                                                                
                                    <?php if(isset($single['konkurs_status']) AND $single['konkurs_status'] == 1){ ?>
                                    <span class="white darkRed-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3" style="white-space: nowrap;">
                                        Одбијен
                                    </span>
                                    <?php } ?>                                                                
                                    <?php if(isset($single['konkurs_status']) AND $single['konkurs_status'] == 2){ ?>
                                    <span class="white green-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3" style="white-space: nowrap;">
                                        Активан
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
    </div>
</main>

<?php echo view('front/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="assets/js/global.js"></script>
</body>
</html>