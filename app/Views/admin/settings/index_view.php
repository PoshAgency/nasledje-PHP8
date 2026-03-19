<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('admin/templates/head.php'); ?>
<style>
textarea + .input-label {
	top: -20px;
}
#main_form h3.mb-3 {
	font-size: 16px !important;
}
textarea.line-input {
	font-size: 14px;
}
</style>
</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content pb-0">
        <div class="container pt-100">
            <div class="flex aic jcsb">
                <h1 class="h3">Settings</h1>
            </div>
            <hr class="mt-80 mb-4">
            <div class="row" style="flex-wrap: nowrap">
                <div class="col pr-5 max230">
                    <?php echo view('admin/templates/settings-menu.php'); ?>
                </div>
                <div class="col pl-5" style="width: 100% !important">
                    <form action="admin/settings/save" method="post" enctype="multipart/form-data" class="default_submit container border-bottom" id="main_form">
                        <div id="general" class="row mb-5 big-gap settings-tabs" style="display: none;">
                            <div class="col-12">
                                <div class="row mb-0 big-gap">
                                    <div class="col-6">
                                        <h3 class="mb-3">Main info</h3>
                                        <div class="input-container mb-5" id="site_name_container">
                                            <input type="text" class="line-input" placeholder="Site name" name="site_name" value="<?php echo (isset($current['site_name']) AND $current['site_name'] != '') ? $current['site_name'] : ''; ?>" />
                                            <span class="input-label">Site name</span>
                                        </div>
                                        <div class="input-container mb-5" id="main_name_container">
                                            <input type="text" class="line-input" placeholder="Global name for email" name="main_name" value="<?php echo (isset($current['main_name']) AND $current['main_name'] != '') ? $current['main_name'] : ''; ?>" />
                                            <span class="input-label">Global name for email</span>
                                        </div>
                                        <div class="input-container mb-5" id="main_email_container">
                                            <input type="text" class="line-input" placeholder="Global email address" name="main_email" value="<?php echo (isset($current['main_email']) AND $current['main_email'] != '') ? $current['main_email'] : ''; ?>" />
                                            <span class="input-label">Global email address</span>
                                        </div>
                                        <div class="input-container mb-5" id="main_phone_container">
                                            <input type="text" class="line-input" placeholder="Global phone number" name="main_phone" value="<?php echo (isset($current['main_phone']) AND $current['main_phone'] != '') ? $current['main_phone'] : ''; ?>" />
                                            <span class="input-label">Global phone number</span>
                                        </div>
                                        <div class="input-container mb-5" id="main_address_container">
                                            <input type="text" class="line-input" placeholder="Global address" name="main_address" value="<?php echo (isset($current['main_address']) AND $current['main_address'] != '') ? $current['main_address'] : ''; ?>" />
                                            <span class="input-label">Global address</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <h3 class="mb-3">Website Logo</h3>
                                        <div class="flex aic">
                                            <div class="upload-image profile-photo" id="image_container">
                                                <input type="file" name="logo" id="image">
                                                <img src="<?php echo empty($current['logo']) ? 'admin_assets_new/images/upload-icon.svg' : $current['logo']; ?>" alt="" class="image_preview <?php echo empty($current['logo']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['logo']) ? 0.3 : 1; ?>;width: 160px !important;height: 38px !important;object-fit: contain !important;">
                                            </div>
                                            <div class="flex flex-column midGray f-14">
                                                <div class="flex flex-column mb-2 image_options <?php echo empty($current['logo']) ? 'hide' : ''; ?>">
                                                    <a href="javascript:;" class="link link-black black text-underline replace_image">Replace Current</a>
                                                    <a href="javascript:;" class="link link-midGray midGray text-underline remove_image">Remove</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="input-container mb-0" id="main_phone_container">
                                            <div class="mb-1"><label class="f-14">Footer text</label></div>
                                            <textarea class="line-input cke_insert" placeholder="Footer text" id="footer_text" name="footer_text"><?php echo (isset($current['footer_text']) AND $current['footer_text'] != '') ? $current['footer_text'] : ''; ?></textarea>
                                            <!-- <span class="input-label">Footer text</span> -->
                                        </div>
                                    </div>
                                </div>
                                <hr class="my-80">
                                <div class="row mb-0">
                                    <div class="col-12">
                                        <h3 class="mb-3">Social Networks</h3>
                                        <div class="input-container mb-5" id="facebook_container">
                                            <input type="text" class="line-input" placeholder="Facebook URL" name="facebook" value="<?php echo (isset($current['facebook']) AND $current['facebook'] != '') ? $current['facebook'] : ''; ?>" />
                                            <span class="input-label">Facebook URL</span>
                                        </div>
                                        <div class="input-container mb-5" id="instagram_container">
                                            <input type="text" class="line-input" placeholder="Instagram URL" name="instagram" value="<?php echo (isset($current['instagram']) AND $current['instagram'] != '') ? $current['instagram'] : ''; ?>" />
                                            <span class="input-label">Instagram URL</span>
                                        </div>
                                        <div class="input-container mb-5" id="linkedin_container">
                                            <input type="text" class="line-input" placeholder="Linkedin URL" name="linkedin" value="<?php echo (isset($current['linkedin']) AND $current['linkedin'] != '') ? $current['linkedin'] : ''; ?>" />
                                            <span class="input-label">Linkedin URL</span>
                                        </div>
                                        <div class="input-container mb-5" id="twitter_container">
                                            <input type="text" class="line-input" placeholder="Twitter URL" name="twitter" value="<?php echo (isset($current['twitter']) AND $current['twitter'] != '') ? $current['twitter'] : ''; ?>" />
                                            <span class="input-label">Twitter URL</span>
                                        </div>
                                        <div class="input-container mb-5" id="tiktok_container">
                                            <input type="text" class="line-input" placeholder="Tiktok URL" name="tiktok" value="<?php echo (isset($current['tiktok']) AND $current['tiktok'] != '') ? $current['tiktok'] : ''; ?>" />
                                            <span class="input-label">Tiktok URL</span>
                                        </div>
                                        <div class="input-container mb-0" id="youtube_container">
                                            <input type="text" class="line-input" placeholder="Youtube URL" name="youtube" value="<?php echo (isset($current['youtube']) AND $current['youtube'] != '') ? $current['youtube'] : ''; ?>" />
                                            <span class="input-label">Youtube URL</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="scripts" class="settings-tabs" style="display: none;">
                            <!-- <hr class="my-80"> -->
                            <div class="row pt-0">
                                <div class="col-12">
                                    <h3 class="mb-3">Google analytics code</h3>
                                    <div class="input-container" id="google_analytics_container">
                                        <textarea type="text" name="google_analytics" class="line-input f-14" placeholder="Describe Your Collection"><?php echo (isset($current['google_analytics']) AND $current['google_analytics'] != '') ? $current['google_analytics'] : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <h3 class="mb-3">Header additional javascript code</h3>
                                    <div class="input-container" id="header_js_container">
                                        <textarea type="text" name="header_js" class="line-input" placeholder="Enter code here. Start with <script>..."><?php echo (isset($current['header_js']) AND $current['header_js'] != '') ? $current['header_js'] : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <h3 class="mb-3">Footer additional javascript code</h3>
                                    <div class="input-container mb-0" id="footer_js_container">
                                        <textarea type="text" name="footer_js" class="line-input" placeholder="Enter code here. Start with <script>..."><?php echo (isset($current['footer_js']) AND $current['footer_js'] != '') ? $current['footer_js'] : ''; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="announcement" class="settings-tabs" style="display: none;">
                            <!-- <hr class="my-80"> -->
                            <div class="row mb-5 pt-0">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-8">
                                            <h3 class="mb-3">ANNOUNCEMENT MESSAGE</h3>
                                            <div class="input-container mt-5 mb-5">
                                                <textarea class="line-input" placeholder="Message" name="announcement_bar" style="min-height: 120px;"><?php echo (isset($current['announcement_bar']) AND $current['announcement_bar'] != '') ? $current['announcement_bar'] : ''; ?></textarea>
                                                <span class="input-label">Message</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="input-container mb-5" id="announcement_url">
                                                <input type="text" class="line-input" placeholder="Announcement URL" name="announcement_url" value="<?php echo (isset($current['announcement_url']) AND $current['announcement_url'] != '') ? $current['announcement_url'] : ''; ?>" />
                                                <span class="input-label">Announcement URL</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-8">
                                            <h3 class="mb-3">ANNOUNCEMENT MESSAGE (EN)</h3>
                                            <div class="input-container mt-5 mb-5">
                                                <textarea class="line-input" placeholder="Message" name="announcement_bar_en" style="min-height: 120px;"><?php echo (isset($current['announcement_bar_en']) AND $current['announcement_bar_en'] != '') ? $current['announcement_bar_en'] : ''; ?></textarea>
                                                <span class="input-label">Message</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="input-container mb-5" id="announcement_url">
                                                <input type="text" class="line-input" placeholder="Announcement URL" name="announcement_url_en" value="<?php echo (isset($current['announcement_url_en']) AND $current['announcement_url_en'] != '') ? $current['announcement_url_en'] : ''; ?>" />
                                                <span class="input-label">Announcement URL</span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="row">
                                        <div class="col-6">
                                            <div class="input-container mb-5" id="announcement_cookie">
                                                <input type="text" class="line-input" placeholder="Announcement Cookie" name="announcement_cookie" value="<?php // echo (isset($current['announcement_cookie']) AND $current['announcement_cookie'] != '') ? $current['announcement_cookie'] : ''; ?>" />
                                                <span class="input-label">Announcement Cookie</span>
                                            </div>
                                        </div>
                                    </div> -->
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="checkbox mb-2">
                                                <input type="checkbox"  id="announcement_showw" <?php echo $current['announcement_show'] == 1 ? 'checked' : '' ?> onchange="$(this).is(':checked') ? $('#announcement_show').val(1) : $('#announcement_show').val(0)">
                                                <label for="announcement_showw" class="f-14">Show Announcement Bar?</label>
                                                <input type="hidden" name="announcement_show" id="announcement_show" value="<?php echo $current['announcement_show']; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="popup" class="settings-tabs" style="display: none;">
                            <!-- <hr class="my-5"> -->
                            <div class="row mb-5 pt-0">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-6">
                                            <h3 class="mb-3">Popup</h3>
                                            <div class="flex aic mb-5">
                                                <div class="upload-image popup_image_container" id="popup_image_container">
                                                    <input type="file" name="popup_image" id="popup_image">
                                                    <img src="<?php echo empty($current['popup_image']) ? 'admin_assets_new/images/upload-icon.svg' : $current['popup_image']; ?>" alt="" class="image_preview <?php echo empty($current['popup_image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['popup_image']) ? 0.3 : 1; ?>;width: 160px;height: 38px;object-fit: contain;">
                                                </div>
                                                <div class="flex flex-column midGray f-14">
                                                    <div class="flex flex-column mb-2 image_options <?php echo empty($current['popup_image']) ? 'hide' : ''; ?>">
                                                        <a href="javascript:;" class="link link-black black text-underline replace_popup_image">Replace Current</a>
                                                        <a href="javascript:;" class="link link-midGray midGray text-underline remove_popup_image">Remove</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-container mb-5" id="cookie_container">
                                                <input type="text" class="line-input" placeholder="Cookie name" name="cookie_name" value="<?php echo (isset($current['cookie_name']) AND $current['cookie_name'] != '') ? $current['cookie_name'] : ''; ?>" onkeyup="slugify(this)" />
                                                <span class="input-label">Cookie name</span>
                                            </div>
                                            <div class="input-container mb-5">
                                                <input type="text" class="line-input" placeholder="Title" name="popup_title" value="<?php echo (isset($current['popup_title']) AND $current['popup_title'] != '') ? $current['popup_title'] : ''; ?>" />
                                                <span class="input-label">Title</span>
                                            </div>
                                        </div>
                                        <div class="col-8">
                                            <div class="input-container mb-5">
                                                <textarea class="line-input" placeholder="Description" name="popup_description" style="min-height: 160px;"><?php echo (isset($current['popup_description']) AND $current['popup_description'] != '') ? $current['popup_description'] : ''; ?></textarea>
                                                <span class="input-label">Description</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <h5 class="mb-3">Button (logged users)</h5>
                                            <div class="input-container mb-3">
                                                <input type="text" class="line-input" placeholder="Button label" name="popup_button_label_logged" value="<?php echo (isset($current['popup_button_label_logged']) AND $current['popup_button_label_logged'] != '') ? $current['popup_button_label_logged'] : ''; ?>" />
                                                <span class="input-label">Button label</span>
                                            </div>
                                            <div class="input-container mb-5">
                                                <input type="text" class="line-input" placeholder="Link" name="popup_link_logged" value="<?php echo (isset($current['popup_link_logged']) AND $current['popup_link_logged'] != '') ? $current['popup_link_logged'] : ''; ?>" />
                                                <span class="input-label">Link</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <h5 class="mb-3">Button (non logged users)</h5>
                                            <div class="input-container mb-3">
                                                <input type="text" class="line-input" placeholder="Button label" name="popup_button_label" value="<?php echo (isset($current['popup_button_label']) AND $current['popup_button_label'] != '') ? $current['popup_button_label'] : ''; ?>" />
                                                <span class="input-label">Button label</span>
                                            </div>
                                            <div class="input-container mb-5">
                                                <input type="text" class="line-input" placeholder="Link" name="popup_link" value="<?php echo (isset($current['popup_link']) AND $current['popup_link'] != '') ? $current['popup_link'] : ''; ?>" />
                                                <span class="input-label">Link</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <h3 class="mb-3">Show popup?</h3>
                                            <div class="checkbox mb-2">
                                                <input type="checkbox"  id="show_popup_check" <?php echo $current['show_popup'] == 1 ? 'checked' : '' ?> onchange="$(this).is(':checked') ? $('#show_popup').val(1) : $('#show_popup').val(0)">
                                                <label for="show_popup_check" class="f-14">Yes</label>
                                                <input type="hidden" name="show_popup" id="show_popup" value="<?php echo $current['show_popup']; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="fuel" class="settings-tabs" style="display: none;">
                            <!-- <hr class="my-5"> -->
                            <div class="row mb-5 pt-0">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-12">
                                            <h3 class="mb-3">Fuel</h3>
                                        </div>
                                        <div class="col-6">
                                            <div class="input-container mb-5" id="newDateOfModification_container">
                                                <input type="text" class="line-input" placeholder="Date Of Modification" name="newDateOfModification" value="<?php echo (isset($current['newDateOfModification']) AND $current['newDateOfModification'] != '') ? $current['newDateOfModification'] : ''; ?>" />
                                                <span class="input-label">Date Of Modification</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="input-container mb-5" id="aircraftLightPrice_container">
                                                <input type="text" class="line-input" placeholder="Aircraft Light Price" name="aircraftLightPrice" value="<?php echo (isset($current['aircraftLightPrice']) AND $current['aircraftLightPrice'] != '') ? $current['aircraftLightPrice'] : ''; ?>" />
                                                <span class="input-label">Aircraft Light Price</span>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <h3 class="mb-3">Fuel Adjustment Program</h3>
                                        </div>
                                        <div class="col-4">
                                            <div class="input-container mb-5" id="fromDateValue_container">
                                                <input type="text" class="line-input" placeholder="From Date" name="fromDateValue" value="<?php echo (isset($current['fromDateValue']) AND $current['fromDateValue'] != '') ? $current['fromDateValue'] : ''; ?>" />
                                                <span class="input-label">From Date</span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="input-container mb-5" id="toDateValue_container">
                                                <input type="text" class="line-input" placeholder="To Date" name="toDateValue" value="<?php echo (isset($current['toDateValue']) AND $current['toDateValue'] != '') ? $current['toDateValue'] : ''; ?>" />
                                                <span class="input-label">To Date</span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="input-container mb-5" id="postedFuelPriceValue_container">
                                                <input type="text" class="line-input" placeholder="Posted Fuel Price" name="postedFuelPriceValue" value="<?php echo (isset($current['postedFuelPriceValue']) AND $current['postedFuelPriceValue'] != '') ? $current['postedFuelPriceValue'] : ''; ?>" />
                                                <span class="input-label">Posted Fuel Price</span>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="input-container mb-5" id="lightValue_container">
                                                <input type="text" class="line-input" placeholder="Light" name="lightValue" value="<?php echo (isset($current['lightValue']) AND $current['lightValue'] != '') ? $current['lightValue'] : ''; ?>" />
                                                <span class="input-label">Light</span>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="input-container mb-5" id="midValue_container">
                                                <input type="text" class="line-input" placeholder="Mid" name="midValue" value="<?php echo (isset($current['midValue']) AND $current['midValue'] != '') ? $current['midValue'] : ''; ?>" />
                                                <span class="input-label">Mid</span>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="input-container mb-5" id="superMidValue_container">
                                                <input type="text" class="line-input" placeholder="Super" name="superMidValue" value="<?php echo (isset($current['superMidValue']) AND $current['superMidValue'] != '') ? $current['superMidValue'] : ''; ?>" />
                                                <span class="input-label">Super</span>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="input-container mb-5" id="heavyValue_container">
                                                <input type="text" class="line-input" placeholder="Heavy" name="heavyValue" value="<?php echo (isset($current['heavyValue']) AND $current['heavyValue'] != '') ? $current['heavyValue'] : ''; ?>" />
                                                <span class="input-label">Heavy</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="input-container mb-5">
                                                <textarea class="line-input" placeholder="Revenue Chart Values" name="revenueChartData" style="min-height: 300px;"><?php echo (isset($current['revenueChartData']) AND $current['revenueChartData'] != '') ? $current['revenueChartData'] : ''; ?></textarea>
                                                <span class="input-label">Revenue Chart Values</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="input-container mb-5">
                                                <textarea class="line-input" placeholder="Revenue Chart Dates" name="revenueChartCategories" style="min-height: 300px;"><?php echo (isset($current['revenueChartCategories']) AND $current['revenueChartCategories'] != '') ? $current['revenueChartCategories'] : ''; ?></textarea>
                                                <span class="input-label">Revenue Chart Dates</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <div id="spisak_zastupnika" class="row">
                            <div class="col-6">
                                <h3 class="mb-3">Spisak zastupnika PDF</h3>
                                <div class="flex aic">
                                    <div class="cover_image_container flex aic">
                                        <div class="upload-image big-uplad-image cover_image_size" id="image_container">
                                            <input type="file" name="cover_image" id="cover_image">
                                            <img src="<?php echo empty($current['cover_image']) ? 'admin_assets_new/images/upload-icon.svg' : 'admin_assets_new/images/pdf.png'; ?>" alt="" class="image_preview <?php echo empty($current['cover_image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['cover_image']) ? 1 : 1; ?>; width: 80% !important; height: 80% !important; -o-object-fit: contain !important; object-fit: contain !important;">
                                        </div>
                                        <div class="midGray f-12">
                                        <span>Max. file size is 5mb. Supported formats: PNG/JPG.<br>Desirable size: 1920px x 600px.</span>
                                            <div class="flex flex-column mt-1 pt-05 image_options <?php echo empty($current['cover_image']) ? 'hide' : ''; ?>">
                                                <a href="javascript:;" class="link link-black black text-underline replace_cover_image">Replace Current</a>
                                                <a href="javascript:;" class="link link-midGray midGray text-underline remove_cover_image">Remove</a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <hr class="my-5">
                        <div class="row" style="position: sticky;z-index: 1111;bottom: 0px;background: rgba(255,255,255,0.85);">
                            <div class="col-12">
                                <div class="for_submit" style="border-top: 1px solid #f0f0f0;padding-top: 20px;padding-bottom: 20px;">
                                    <input type="hidden" name="popup_image_removed" id="popup_image_removed" value="0">
                                    <input type="hidden" name="cover_image_removed" id="cover_image_removed" value="0">
                                    <input type="hidden" name="id" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                                    <button type="submit" class="btn btn-wide btn-tall red-bg white" onclick="save_status(0);$(this).addClass('btn--loading');event.preventDefault()">Save Settings</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/vendor/ckeditor/ckeditor.js"></script>
<script src="admin_assets_new/js/vendor/ckfinder/ckfinder.js"></script>
<script src="admin_assets_new/js/app.js?v=92"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
$('[name="popup_image"]').on('change click', function(){
   $(this).closest('form').find('[type="submit"]').attr('disabled', false);
   $(this).closest('form').find('[type="submit"]').prop('disabled', false);
});
function save_status(xx){
    for(var instanceName in CKEDITOR.instances)
        CKEDITOR.instances[instanceName].updateElement();

    setTimeout(function(){
        $('#main_form').submit();
    }, 200);
}

function custom_select_dropdown(xx){
    console.log('radi drop');
    xx.closest('.dropdown').find('.dropdown-value').html(xx.text())
    xx.closest('.dropdown').find('.announcement_color_val').val(xx.data('val'));
}
$(document).ready(function(){
    check_for_cke();
    var hash = window.location.hash;
    if(hash != ""){
        $('.settings-tabs').hide();
        $(hash).show();
    }else{
        $('.settings-tabs').hide();
        $('#general').show();
    }
});
function check_for_cke() {
	console.log('check_for_cke');
	if ($('.cke_insert').length) {
		$.each($('.cke_insert'), function (index, value) {
			var place_for_cke = $(value).attr('id');
			console.log(place_for_cke);
			var editor = CKEDITOR.replace( place_for_cke, {
                customConfig: 'config_news.js',
                filebrowserBrowseUrl: 'admin_assets_new/js/vendor/ckfinder/ckfinder.html',
                filebrowserUploadUrl: 'admin_assets_new/js/vendor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
                height: $(this).hasClass('main_text') ? 500 : 200
			});
            CKFinder.setupCKEditor( editor );
			$('#' + place_for_cke).removeClass('cke_insert');
        });
	}
}

</script>
</body>
</html>