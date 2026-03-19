<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('account/templates/head.php'); ?>

</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('account/templates/left-menu.php'); ?>
    <div class="main-content">
        <div class="container py-6">
            <div class="flex aic jcsb">
                <h1 class="h3">Dobrodošli, <?php echo $logged_user['firstname']; ?>!</h1>
                <div class="ml-auto">
                    <!-- <a href="admin/classes/edit" class="btn black-bg white" title="Upload Class">Upload Class</a>
                    <a href="admin/classes/multi" class="btn btn-border white-bg black ml-2" title="Bulk Upload">Bulk Upload</a> -->
                </div>
            </div>
        </div>
        <div class="container pb-5">
            <div class="row big-gap">
                <div class="col-12">
                    <?php
                    if($logged_user['status'] != 2){
                        switch($logged_user['status']){
                            case 0:
                                $msg = 'Ваш налог није верификован. Погледајте емаил који смо вам послали након регистрације.';
                                $color = 'lightRed-bg';
                                break;
                            case 1:
                                $msg = 'Ваш налог је у процесу провере. Биће активиран након ручне верификације од стране тима Nasleđe.rs.';
                                $color = 'lightYellow-bg';
                                break;
                            // case 2:
                            //     $msg = 'Ваш налог је верификован.';
                            //     $color = 'lightGreen-bg';
                            //     break;
                        }
                    ?>
                    <div class="<?php echo $color; ?> p-2 rounded-1 mb-4 f-14">
                        <?php echo $msg; ?>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="row">
                <div class="col-3 mb-4">
                    <a href="account/konkursi" class="dashboard-widget">
                        <h1 class="big-title"><?php echo $otvoreni_konkursi; ?></h1>
                        <h3 class="dashboard-widget-title mb-0 f-14">Актуелни конкурси</h3>
                    </a>
                </div>
                <div class="col-3 mb-4">
                    <a href="account/konkursi_istorija" class="dashboard-widget">
                        <h1 class="big-title"><?php echo $moji_konkursi; ?></h1>
                        <h3 class="dashboard-widget-title mb-0 f-14">Активни пројекти</h3>
                    </a>
                </div>
                <div class="col-3 mb-4">
                    <a href="account/izvestaji_rokovi" class="dashboard-widget">
                        <h1 class="big-title"><?php echo isset($predati_izvestaji) ? count($predati_izvestaji) : 0; ?></h1>
                        <h3 class="dashboard-widget-title mb-0 f-14">Предати извештаји</h3>
                    </a>
                </div>
                <div class="col-3 mb-4">
                    <a href="account/moje_inicijative" class="dashboard-widget">
                        <h1 class="big-title"><?php echo $moje_inicijative['total']; ?></h1>
                        <h3 class="dashboard-widget-title mb-0 f-14">Покренуте иницијативе</h3>
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-2">
                    <h4 class="mb-2">Конкурси без послате документације</h4>
                    <div class="table sortable-konkursi">
<?php
if(isset($my_konkursi_active) AND count($my_konkursi_active) > 0){
    foreach($my_konkursi_active as $single){
?>
                        <div class="table-row" data-rowid="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <a href="account/konkurs_pregled/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="class-item flex aic p-2 bottom-border white-bg opacity-hover" title="">
                                <p class="flex flex-column">
                                    <span class="most-title f-14 bold mb-0">
                                        <?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>
                                        <br>
                                    </span>
                                    <span class="midGray mb-1 f-1">
                                        Извештаји: <?php echo date('d.m.Y', strtotime($single['first_round'])); ?>
                                        <?php if(isset($single['second_round']) AND $single['second_round'] != ''){ ?>
                                            <?php echo ', други круг до ' .  date('d.m.Y', strtotime($single['second_round'])); ?>
                                        <?php } ?>
                                    </span>
                                </p>
                            </a>
                        </div>
<?php
    }
}else{
?>
                        <div class="table-row">
                            <p class="flex flex-column">
                                <span class="most-title f-14 bold mb-0 midGray">
                                    Нема активних конкурса
                                </span>
                            </p>
                        </div>
<?php
}
?>
                    </div>
                </div>                
            </div>
            <div class="row mt-5">
                <div class="col-12 mb-2">
                    <h4 class="mb-2">Извештаји на чекању</h4>
                    <div class="table sortable-konkursi">
<?php
if(isset($my_konkursi_active) AND count($my_konkursi_active) > 0){
    foreach($my_konkursi_active as $single){
        if(is_granted($single, session('user_id'))){
            foreach($single['izvestaji'] as $single2){
?>
                        <div class="table-row" data-rowid="<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <a href="account/izvestaji_rokovi" class="class-item flex aic p-2 bottom-border white-bg opacity-hover" title="">
                                <p class="flex flex-column">
                                    <span class="most-title f-14 bold mb-0">
                                        <?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?> - <?php echo (isset($single2['title']) AND $single2['title'] != '') ? $single2['title'] : ''; ?>
                                        <br>
                                    </span>
                                    <span class="midGray mb-1 f-1">
                                        Рок за слање: <?php echo date('d.m.Y', strtotime($single2['date_to'])); ?>
                                    </span>
                                </p>
                            </a>
                        </div>
                        </div>
<?php
        }
    }
?>
<?php
    }
}else{
?>
                        <div class="table-row">
                            <p class="flex flex-column">
                                <span class="most-title f-14 bold mb-0 midGray">
                                    Нема извештаја на чекању
                                </span>
                            </p>
                        </div>
<?
}
?>
                    </div>
                </div>                
            </div>
        </div>
    </div>
</main>
<?php echo view('account/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="assets/js/global.js"></script>
</body>
</html>