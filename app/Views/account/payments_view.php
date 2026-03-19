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
                <div class="col-12 py-100 bottom-border">
                    <h2 class="h3 flex aic jcsb">
                        ACCOUNT
                        <span class="btn btn-border btn-badge mobile-flex mobile-menu-button"><img src="images/arrow-down.svg" alt="" class="img-fluid" /></span>
                    </h2>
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
    <!-- <pre>
        <?php // print_r($subscription);die(); ?>
        <?php // var_dump($subscription["subscription"]['cancel_at_period_end']) ?>
    </pre> -->
    <section class="pt-100">
        <div class="container">
            <div class="row ail nowrap">
                <div class="col pr-150 sticky desktop">
                    <?php echo view('front/templates/account-left-menu.php'); ?>
                </div>
                <div class="col left-border pl-75">
                    <h3 class="mb-5 f-16 bold text-uppercase line-height-small">Subscription <?php echo ((isset($subscription["subscription"]) AND $subscription["subscription"]['cancel_at_period_end'] != false) OR (isset($subscription["subscription"]) AND $subscription["subscription"]['status'] == 'canceled')) ? '(Canceled)' : ''; ?></h3>
					<?php if(empty($logged_user['stripe_subscription']) OR NULL === session('subscription')){ ?>
                    <div class="container640 px-0">
                        <form id="create_subscribe" action="account/create_subscribe" method="post" class="subscribe-form" autocomplete="off">
                            <div class="row mb-5">
                                <div class="col-12">
                                    <p class="light">To start your LagreeOD journey or to change subscription model, please fill out the payment form below.</p>
                                    <hr class="my-1">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="input-container">
                                        <input type="text" name="card[name]" class="line-input px-2" id="name" placeholder="Name on Card">
                                        <span class="input-label">Name on Card</span>
                                        <span id="Name_error" class="input-error"></span>
                                    </div>
                                </div>
                                <div class="col-12 flex">
                                    <div class="input-container credit-card-inputs">
                                        <input type="text" name="card[number]" class="line-input px-2" id="card-number" placeholder="Card number" onkeypress="return onlyNumberKey(event)">
                                        <span class="input-label">Card number</span>
                                        <span id="card-number_error" class="input-error"></span>
                                    </div>
                                    <div style="width: 50px;" class="input-container ml-auto">
                                        <input type="text" name="card[exp_month]" class="line-input credit-card-date card_month" id="card-month-year" placeholder="MM" onkeypress="return onlyNumberKey(event)">
                                        <span class="input-label">MM</span>
                                        <span id="card-number_error" class="input-error"></span>
                                    </div>
                                    <div style="width: 50px;" class="input-container ml-auto">
                                        <input type="text" name="card[exp_year]" class="line-input credit-card-date card_year" id="card-month-year" placeholder="YY" onkeypress="return onlyNumberKey(event)">
                                        <span class="input-label">YY</span>
                                        <span id="card-number_error" class="input-error"></span>
                                    </div>
                                    <div style="width: 60px" class="input-container ml-auto">
                                        <input type="text" name="card[cvc]" class="line-input text-center" id="card-cvc" placeholder="CVC" onkeypress="return onlyNumberKey(event)">
                                        <span class="input-label">CVC</span>
                                        <span id="card-number_error" class="input-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-5">
                                <div class="col-12">
                                    <div class="panel mb-2 subscription-option p-0 <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Weekly Subscription') ? 'selected' : ''; ?> border">
                                        <div class="radio-button f-16 rtl w100">
                                            <input type="radio" <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Weekly Subscription') ? 'checked' : ''; ?> name="subscription_type" id="subscribe3" data-plan="Weekly" data-price="3.99" data-unit="" value="Weekly Subscription">
                                            <label for="subscribe3" class="flex aic py-4 px-3 mr-3"><b>WEEKLY</b> - $3.99</label>
                                        </div>
                                    </div>
                                    <div class="panel mb-2 subscription-option p-0 <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Monthly Subscription') ? 'selected' : ''; ?> border">
                                        <div class="radio-button f-16 rtl w100">
                                            <input type="radio" <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Monthly Subscription') ? 'checked' : ''; ?> name="subscription_type" id="subscribe1" data-plan="Monthly" data-price="9.99" data-unit="/mo" value="Monthly Subscription">
                                            <label for="subscribe1" class="flex aic py-4 px-3 px-mob-1 mr-3 mr-mob-1"><b>MONTHLY</b> - $9.99<sup>/mo</sup></label>
                                        </div>
                                    </div>
                                    <div class="panel mb-2 subscription-option p-0 <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Annual Subscription') ? 'selected' : ''; ?> border">
                                        <div class="radio-button f-16 rtl w100">
                                            <input type="radio" <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Annual Subscription') ? 'checked' : ''; ?> name="subscription_type" id="subscribe2" data-plan="Annual" data-price="99.99" data-unit="" value="Annual Subscription">
                                            <label for="subscribe2" class="flex aic py-4 px-3 px-mob-1 mr-3 mr-mob-1"><b>ANNUAL</b> - $99.99 <span class="btn btn-sm red-bg white f-10 ml-auto mr-5">BEST VALUE <span class="desktop-inline">-</span> $8.33/mo</span></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-5 mb-3 mt-mob-2 coupon-form">
                                <div class="col-12">
                                    <h4 class="f-14 flex aic jcsb line-height-small mb-6">
                                        <span class="mr-05 line-height-small">Have a coupon?</span>
                                    </h4>
                                    <div class="code-container">
                                        <div class="f-18 flex aic jcsb">
                                            <input type="text" name="coupon" class="line-input subscribe-code" placeholder="Enter code">
                                            <a href="javascript:;" class="btn btn-xs red-bg white check-code">Apply</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-left w100 f-12" style="margin-top: -20px;">
                                <span style="display: none;" class="valid_coupon">Applied Coupon: <span class="coupon_message semibold"></span> <a href="javascript:;" class="link link-black black text-underline remove_coupon" title="Remove">Remove</a></span>
                                <span style="display: none;" class="not_valid_coupon">Coupon is invalid!</span>
                            </div>
                            <button type="submit" class="btn darkGray-bg white mt-5">Update</button>
                        </form>
                    </div>
                    <hr class="my-80">
					<?php }else if(session('subscription') == 'canceled'){ ?>
                    <div class="container640 px-0">
                        <form id="resubscribe" action="account/resubscribe" method="post" class="subscribe-form" autocomplete="off">
                            <div class="row mb-5">
                                <div class="col-12">
                                    <p class="light">To start your LagreeOD journey or to change subscription model, please fill out the payment form below.</p>
                                    <hr class="my-1">
                                </div>
                            </div>
                            <div class="row mb-5">
                                <div class="col-12">
                                    <div class="panel mb-2 subscription-option p-0 <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Weekly Subscription') ? 'selected' : ''; ?> border">
                                        <div class="radio-button f-16 rtl w100">
                                            <input type="radio" <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Weekly Subscription') ? 'checked' : ''; ?> name="subscription_type" id="subscribe3" data-plan="Weekly" data-price="3.99" data-unit="" value="Weekly Subscription">
                                            <label for="subscribe3" class="flex aic py-4 px-3 mr-3"><b>WEEKLY</b> - $3.99</label>
                                        </div>
                                    </div>
                                    <div class="panel mb-2 subscription-option p-0 <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Monthly Subscription') ? 'selected' : ''; ?> border">
                                        <div class="radio-button f-16 rtl w100">
                                            <input type="radio" <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Monthly Subscription') ? 'checked' : ''; ?> name="subscription_type" id="subscribe1" data-plan="Monthly" data-price="9.99" data-unit="/mo" value="Monthly Subscription">
                                            <label for="subscribe1" class="flex aic py-4 px-3 px-mob-1 mr-3 mr-mob-1"><b>MONTHLY</b> - $9.99<sup>/mo</sup></label>
                                        </div>
                                    </div>
                                    <div class="panel mb-2 subscription-option p-0 <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Annual Subscription') ? 'selected' : ''; ?> border">
                                        <div class="radio-button f-16 rtl w100">
                                            <input type="radio" <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Annual Subscription') ? 'checked' : ''; ?> name="subscription_type" id="subscribe2" data-plan="Annual" data-price="99.99" data-unit="" value="Annual Subscription">
                                            <label for="subscribe2" class="flex aic py-4 px-3 px-mob-1 mr-3 mr-mob-1"><b>ANNUAL</b> - $99.99 <span class="btn btn-sm red-bg white f-10 ml-auto mr-5">BEST VALUE <span class="desktop-inline">-</span> $8.33/mo</span></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-5 mb-3 mt-mob-2 coupon-form">
                                <div class="col-12">
                                    <h4 class="f-14 flex aic jcsb line-height-small mb-6">
                                        <span class="mr-05 line-height-small">Have a coupon?</span>
                                    </h4>
                                    <div class="code-container">
                                        <div class="f-18 flex aic jcsb">
                                            <input type="text" name="coupon" class="line-input subscribe-code" placeholder="Enter code">
                                            <a href="javascript:;" class="btn btn-xs red-bg white check-code">Apply</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-left w100 f-12" style="margin-top: -20px;">
                                <span style="display: none;" class="valid_coupon">Applied Coupon: <span class="coupon_message semibold"></span> <a href="javascript:;" class="link link-black black text-underline remove_coupon" title="Remove">Remove</a></span>
                                <span style="display: none;" class="not_valid_coupon">Coupon is invalid!</span>
                            </div>
                            <button type="submit" class="btn darkGray-bg white mt-5">Resubscribe</button>
                        </form>
                    </div>
                    <hr class="my-80">
					<?php }else{ ?>
                        <!-- <pre>
                            <?php // print_r($subscription["subscription"]); ?>
                        </pre> -->
                        <?php if(isset($subscription["subscription"])){ ?>
                            <?php if($subscription["subscription"]['status'] == 'active'){ ?>
                                <p class="light">Your current subscription plan is: <?php echo $logged_user['subscription_type']; ?> (<?php echo '$' . ($subscription["subscription"]["items"]["data"][0]["plan"]["amount"] / 100); ?>/mo)</p>
                                <p class="red light">Next payment will be made on: <?php echo isset($subscription['subscription']['current_period_end']) ? date('m/d/Y', $subscription['subscription']['current_period_end']) : 'ERROR'; ?></p>
                            <?php } ?>
                            <?php if($subscription["subscription"]['cancel_at_period_end']){ ?>
                                <p class="light">Your current subscription plan is: <?php echo $logged_user['subscription_type']; ?> (<?php echo '$' . ($subscription["subscription"]["items"]["data"][0]["plan"]["amount"] / 100); ?>/mo)</p>
                                <p class="red light">Your subscription will end at <?php echo isset($subscription['subscription']['cancel_at_period_end']) ? date('m/d/Y', $subscription['subscription']['cancel_at_period_end']) : 'ERROR'; ?></p>
                            <?php } ?>
                            <!-- <?php if($subscription["subscription"]['status'] == 'canceled'){ ?>
                                <p class="light">Your current subscription plan is: <?php echo $logged_user['subscription_type']; ?> (<?php echo '$' . ($subscription["subscription"]["items"]["data"][0]["plan"]["amount"] / 100); ?>/mo)</p>
                                <p class="red light"><?php echo !$subscription["subscription"]['cancel_at_period_end'] ? "Next payment will be made on:" : "Your subscription will end at"; ?> <?php echo isset($subscription['subscription']['current_period_end']) ? date('m/d/Y', $subscription['subscription']['current_period_end']) : ''; ?></p>
                            <?php } ?> -->
                        <?php } ?>
                        <hr class="my-80">
                        <div class="container640 px-0">
                            <form id="change_subscription" action="account/change_subscription" method="post" class="subscribe-form">
                                <?php if(isset($subscription["subscription"]) AND $subscription["subscription"]['cancel_at_period_end'] != false){ ?>
                                <h3 class="mb-5 f-16 bold text-uppercase line-height-small">Change subscription: <?php // echo $logged_user['subscription_type']; ?></h3>
                                <?php } ?>
                                <div class="row" style="<?php echo (isset($subscription["subscription"]) AND $subscription["subscription"]['cancel_at_period_end'] != false) ? 'display: none' : '' ?>">
                                    <div class="col-12">
                                        <?php if($logged_user['subscription_type'] != 'Monthly Subscription' OR $logged_user['subscription_type'] != 'Annual Subscription'){ ?>
                                            <?php // if(session('subscription') != 'active'){ ?>
                                            <div class="panel mb-2 subscription-option p-0 <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Weekly Subscription') ? 'selected' : ''; ?> border">
                                                <div class="radio-button f-16 rtl w100">
                                                    <input type="radio" <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Weekly Subscription') ? 'checked' : ''; ?> name="subscription_type" id="subscribe3" data-plan="Weekly" data-price="3.99" data-unit="" value="Weekly Subscription">
                                                    <label for="subscribe3" class="flex aic py-4 px-3 mr-3"><b>WEEKLY</b> - $3.99</label>
                                                </div>
                                            </div>
                                            <?php // } ?>
                                        <?php } ?>
                                        <?php if($logged_user['subscription_type'] != 'Annual Subscription'){ ?>
                                            <?php // if(session('subscription') != 'active'){ ?>
                                            <div class="panel mb-2 subscription-option p-0 <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Monthly Subscription') ? 'selected' : ''; ?> border">
                                                <div class="radio-button f-16 rtl w100">
                                                    <input type="radio" <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Monthly Subscription') ? 'checked' : ''; ?> name="subscription_type" id="subscribe1" data-plan="Monthly" data-price="9.99" data-unit="/mo" value="Monthly Subscription">
                                                    <label for="subscribe1" class="flex aic py-4 px-3 px-mob-1 mr-3 mr-mob-1"><b>MONTHLY</b> - $9.99<sup>/mo</sup></label>
                                                </div>
                                            </div>
                                            <?php // } ?>
                                        <?php } ?>
                                        <div class="panel mb-2 subscription-option p-0 <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Annual Subscription') ? 'selected' : ''; ?> border">
                                            <div class="radio-button f-16 rtl w100">
                                                <input type="radio" <?php echo (isset($logged_user) AND $logged_user['subscription_type'] == 'Annual Subscription') ? 'checked' : ''; ?> name="subscription_type" id="subscribe2" data-plan="Annual" data-price="99.99" data-unit="" value="Annual Subscription">
                                                <label for="subscribe2" class="flex aic py-4 px-3 px-mob-1 mr-3 mr-mob-1"><b>ANNUAL</b> - $99.99 <span class="btn btn-sm red-bg white f-10 ml-auto mr-5">BEST VALUE <span class="desktop-inline">-</span> $8.33/mo</span></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn darkGray-bg white <?php echo ((isset($subscription["subscription"]) AND $subscription["subscription"]['cancel_at_period_end'] != false) OR (isset($subscription["subscription"]) AND $subscription["subscription"]['status'] != 'active')) ? '' : 'disabled' ?> change_subscription_submit <?php echo (isset($subscription["subscription"]) AND $subscription["subscription"]['cancel_at_period_end'] != false) ? '' : 'mt-5' ?>" <?php echo (isset($subscription["subscription"]) AND $subscription["subscription"]['cancel_at_period_end'] != false) ? '' : 'disabled' ?>><?php echo ((isset($subscription["subscription"]) AND $subscription["subscription"]['cancel_at_period_end'] != false) ) ? "Resubscribe" : (session('subscription') == 'active' ? "Change" : "Resubscribe"); ?></button>
                            </form>
                        </div>

					<?php } ?>

					<hr class="my-80">
                    <div class="container640 px-0">
                        <h3 class="flex aic mb-5">
                            <span class="pr-2"><span class="f-16 bold text-uppercase line-height-small">Credit cards</span><br><small class="midGray f-14">Default card will be used for next payment</small></span>
                            <a href="javascript:;" class="btn btn-sm red-bg white f-1 ml-auto" data-popup="add-credit-card" title="">Add card</a>
                        </h3>
<?php if(!empty($sources['sources']) AND isset($sources['sources']['data'])){ ?>
                        <div class="row mb-5">
<?php foreach ($sources['sources']['data'] as $source) { ?>
                            <div class="col-12">
                                <div class="panel mb-2 p-2 flex-row border">
                                    <?php if($source['brand'] == 'Visa'){ ?>
                                        <img src="images/visa.svg" alt="" class="img-fluid credit-card-icon" />
                                    <?php }else if($source['brand'] == 'MasterCard'){ ?>
                                        <img src="images/mastercard.svg" alt="" class="img-fluid credit-card-icon" />
                                    <?php }else if($source['brand'] == 'Maestro'){ ?>
                                        <img src="images/maestro.svg" alt="" class="img-fluid credit-card-icon" />
                                    <?php }else if($source['brand'] == 'AmericanExpress'){ ?>
                                        <img src="images/american.svg" alt="" class="img-fluid credit-card-icon" />
                                    <?php } ?>
                                    <span class="desktop-inline"><?php // echo $source['name']; ?></span>
                                    <span class="midGray mx-2 desktop-inline">(<?php echo $source['exp_month']; ?>/<?php echo substr($source['exp_year'], -2); ?>)</span>
                                    <?php echo '•••• •••• •••• ' . $source['last4']; ?>
<?php if($customer['customer']['default_source'] == $source['id']){ ?>
                                    <span class="btn btn-xs btn-border white-bg black ml-auto no-hover text-capitalize">Default</span>
<?php }else{ ?>
                                    <form action="account/set_new_default_method" method="post" class="subscribe-form set_new_default_method ml-auto">
                                        <input type="hidden" name="default_source" value="<?php echo $source['id']; ?>">
                                        <button type="submit" class="btn btn-xs red-bg white">Set as <br class="mobile">default</button>
                                    </form>

<?php } ?>
                                </div>
                            </div>
<?php } ?>
                        </div>
<?php } ?>

                    </div>

                    <?php if(isset($subscription["subscription"])){ ?>
					<hr class="my-80">
                    <div class="container640 px-0">
                        <h3 class="flex mb-5 f-16 bold text-uppercase line-height-small">History</h3>
                        <p class="light"><a href="account/payments_history" class="link link-black black text-underline light">Click here</a> to view or print your payment history</p>
                    </div>
                    <?php } ?>
					<?php if(isset($subscription["subscription"]) AND $subscription["subscription"]['cancel_at_period_end'] == FALSE){ ?>
                    <hr class="my-80">
                    <a href="javascript:;" class="btn btn-border white-bg black" title="Cancel Subscription" data-popup="cancel-subscribtion-popup">Cancel Subscription</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php echo view('front/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<!-- <script src="js/swiper-bundle.min.js"></script> -->
<script src="js/app.js?v=48"></script>
<!--<script src="js/credit-card-input.js"></script>-->
<script src="js/payments_view.js?v=48"></script>
<script src="js/playlists.js?v=48"></script>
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