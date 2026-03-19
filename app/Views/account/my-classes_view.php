<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('front/templates/head.php'); ?>
<!-- <link id="theme-css" href="css/swiper-bundle.min.css" rel="stylesheet" type="text/css" /> -->

</head>
<body class="account-page logged">

<?php echo view('front/templates/header.php'); ?>

<main id="site-root">
    <section class="py-0">
        <div class="container">
            <div class="row">
                <div class="col-12 py-100 bottom-border flex aic jcsb mob-wrap">
                    <h2 class="h3 flex aic jcsb mob-w100">
                        ACCOUNT
                        <span class="btn btn-border btn-badge mobile-flex mobile-menu-button"><img src="images/arrow-down.svg" alt="" class="img-fluid" /></span>
                    </h2>
                    <a href="account/class" class="btn black-bg white mt-mob-2">UPLOAD CLASS</a>
                </div>
            </div>
            <div class="acc-menu mobile">
                <div class="acc-menu-container" style="display: none;">
                    <p class="mb-100"></p>
                    <?php echo view('front/templates/account-left-menu.php'); ?>
                </div>
            </div>
        </div>
    </section>
    <section class="pt-100">
        <div class="container">
            <div class="row ail nowrap">
                <div class="col pr-150 sticky desktop">
                    <?php echo view('front/templates/account-left-menu.php'); ?>
                </div>
                <div class="col left-border pl-75" style="width: 100%">
                    <h3 class="mb-6 f-16 bold text-uppercase line-height-small">MY CLASSES</h3>
                    <p class="f-14 bottom-border top-border text-uppercase py-4 line-height-small"><?php echo count($active_classes); ?> Active Classes</p>
                    <div class="table my-6">
<?php
if(count($active_classes) > 0){
    foreach($active_classes as $single){
?>
                        <div class="table-row" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic mb-5">
                                <a href="classes/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>" class="light mr-3" target="_blank"><img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ((isset($single['video_thumb']) AND $single['video_thumb'] != '') ? $single['video_thumb'] : ''); ?>" alt="" class="img-fluid class-item-img" style="max-width: 160px;max-height: 90px;width: 160px;height: 90px;object-fit: cover;<?php echo($single['status'] == 1) ? 'opacity: 0.3 !important' : ''; ?>" /></s>
                                <div class="flex flex-column">
                                    <a href="classes/<?php echo (isset($single['slug']) AND $single['slug'] != '') ? $single['slug'] : ''; ?>" class="most-title f-16 medium mb-1 line-height-small" target="_blank"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></a>
                                    <span class="midGray mb-1 f-14 line-height-small">Upload Date: <?php echo (isset($single['created_at']) AND $single['created_at'] != '') ? date('m/d/Y', strtotime($single['created_at'])) : ''; ?></span>
                                    <div class="row-actions f-1 midGray line-height-small">
                                        <a href="account/class/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-red red mr-1">Edit</a>
                                    </div>
                                </div>
                                <div class="flex flex-column ml-auto text-right f-14 pr-2">
                                    <?php if($single['status'] == 1){ ?>
                                        <span class="btn btn-xs red-bg white f-1">Draft</span>
                                    <?php }else{ ?>
                                        <span class="most-title earn-title">Earnings: <br class="mobile">$<?php echo $single['classEarned']; ?></span>
                                        <span class="red f-14"><?php echo (isset($single['classRate']) AND $single['classRate'] != '') ? number_format($single['classRate'], 1) : ''; ?> <i class="icon-star" style="position: relative;top: 2px;"></i></span>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
<?php
    }
}
?>
                    </div>
<?php
if(count($pending_classes) > 0){
?>
                    <p class="f-14 bottom-border top-border text-uppercase py-4 line-height-small">AWAITING APPROVAL/REVISION</p>
                    <div class="table my-6">
<?php
    foreach($pending_classes as $single){
?>
                        <div class="table-row" data-row-id="row_<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>">
                            <div class="class-item flex aic mb-5">
                                <span class="light mr-3" style="opacity: 0.3"><img src="<?php echo (isset($single['image']) AND $single['image'] != '') ? $single['image'] : ((isset($single['video_thumb']) AND $single['video_thumb'] != '') ? $single['video_thumb'] : ''); ?>" alt="" class="img-fluid class-item-img" style="max-width: 160px;max-height: 90px;width: 160px;height: 90px;object-fit: cover;<?php echo($single['status'] == 1) ? 'opacity: 0.3 !important' : ''; ?>" /></span>
                                <div class="flex flex-column">
                                    <p class="most-title f-16 medium mb-1 line-height-small"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></p>
                                    <span class="midGray mb-1 f-14 line-height-small">Upload Date: <?php echo (isset($single['created_at']) AND $single['created_at'] != '') ? date('m/d/Y', strtotime($single['created_at'])) : ''; ?></span>
                                    <div class="row-actions f-1 midGray line-height-small">
                                        <a href="account/class/<?php echo (isset($single['id']) AND $single['id'] != '') ? $single['id'] : ''; ?>" class="link link-red red mr-1">Edit</a>
                                    </div>
                                </div>
                                <div class="flex flex-column ml-auto text-right f-14 pr-2">
                                    <?php if($single['status'] == 2){ ?>
                                        <span class="btn yellow-bg white f-12" style="text-transform: none !important;min-height: 22px;padding: 0 7px;font-size: 12px !important;line-height: 1.2 !important;font-weight: 600 !important;">Pending <br class="mobile">Approval</span>
                                    <?php }else if($single['status'] == 3){ ?>
                                        <div>
                                            <span class="btn darkRed-bg white f-12 mr-1" style="text-transform: none !important;min-height: 22px;padding: 0 7px;font-size: 12px !important;line-height: 1.2 !important;font-weight: 600 !important;">Rejected</span>
                                            <span class="btn btn-badge btn-border btn-round" style="width: 40px !important;height: 40px !important;min-height: 40px !important;cursor: pointer;" data-popup="reason-popup" data-title="<?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?>" data-reason="<?php echo (isset($single['reason']) AND $single['reason'] != '') ? $single['reason'] : ''; ?>"><img src="images/reason-icon.svg" alt="" class="img-fluid" /></span>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
<?php
    }
?>
                    </div>
<?php
}
?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php echo view('front/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<!-- <script src="js/swiper-bundle.min.js"></script> -->
<script src="js/app.js?v=48"></script>
<script src="js/playlists.js?v=48"></script>
<!--<script src="js/credit-card-input.js"></script>-->
<script src="js/payments_view.js?v=48"></script>
<script>
$('.check-code').on('click', function(){
    var code = $('.subscribe-code').val();
    var button = $(this);
    button.addClass('btn--loading');
    if(code == ''){
        app_msg('Please enter coupon code!');
    }else{
        $.ajax({
            type: 'POST',
            url: 'register/check_coupon/' + code,
            dataType: 'json',
            success: function (data) {
                console.log(data);
                if(data.success){
                    if(data.valid.valid){
                        $('.coupon-form').addClass('disabled');
                        $('.valid_coupon').show().find('.coupon_message').text(data.valid.name);
                        $('.not_valid_coupon').hide();
                        button.removeClass('btn--loading');
                    }else{
                        setTimeout(function(){
                            $('.subscribe-code').val('');
                            button.removeClass('btn--loading');
                        },2000);
                        $('.coupon-form').removeClass('disabled');
                        $('.valid_coupon').hide();
                        $('.not_valid_coupon').show();
                    }
                    button.removeClass('btn--loading');
                }else{
                    console.log(data.message);
                    $('.not_valid_coupon').show();
                    $('.valid_coupon').hide();
                    setTimeout(function(){
                        $('.subscribe-code').val('');
                        button.removeClass('btn--loading');
                    },2000);
                }
            },
            error: function (request, status, error) {
                alert('Error');
                button.removeClass('btn--loading');
            }
        });
    }
});
$('.remove_coupon').on('click', function(){
    $('.subscribe-code').val('');
    $('.coupon-form').removeClass('disabled');
    $('.valid_coupon').hide();
    $('.not_valid_coupon').hide();
});
$('.subscription-option').on('click', function(){
    $('.subscription-option').removeClass('selected');
    $(this).addClass('selected');
});</script>
</body>
</html>