<!DOCTYPE html>
<html lang="en">
<head>

<?php 
echo view('admin/templates/head.php'); 
?>

<link rel="stylesheet" href="admin_assets_new/css/jquery.simplecolorpicker.css">
<style>
img[src*=".mp4"] {
    background: #fff url('/admin_assets_new/images/mp4-icon.jpg') no-repeat center center / 120px auto;
    border: 1px solid #dadada !important;
    width: 100%;
    height: 100%;
}
select.line-select {
    font-size: 16px;
}
#main_form h4,
#main_form h3.h4 {
    font-size: 12px !important;
}

.image_preview.has_image {
	width: 100%;
	height: 100%;
	object-fit: contain;
}
.upload-image .image_preview.no-img.has_image {
	opacity: 1 !important;
	width: 100% !important;
	height: 100% !important;
	-o-object-fit: contain !important;
	object-fit: contain !important;
}
</style>
</head>
<body class="homepage transparent">
<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content">
        <div class="container pt-5" style="max-width: 1400px;">
            <div class="flex aic jcsb">
                <h1 class="h3"><?php echo isset($current['id']) ? '' : 'New' ?> Resource</h1>
                <div>
                    <a href="admin/resources/edit" class="btn black-bg white mr-2" title="Upload Class">New Resource</a>
                    <a href="admin/resources" class="btn btn-border white-bg black" title="Cancel"><?php echo isset($current['id']) ? 'Back' : 'Cancel' ?></a>
                </div>
            </div>
            <hr class="my-4">
        </div>
        <form action="admin/resources/save" method="post" enctype="multipart/form-data" class="default_submit container border-bottom refresh_form" id="main_form">
            <!-- <p class="midGray mb-5">Select or upload a photo that is your main photo.</p> -->
            <div class="row mb-5">
                <div class="col-8">
                    <h4 class="mb-2 flex aic jcsb">
                        File name 
                    </h4>
                    <div class="input-container mb-0" id="title_container">
                        <input type="text" name="title" maxlength="255" class="line-input f-2 medium red make_slug mark_title" data-slug_target="#slug" placeholder="Enter" value="<?php echo isset($current['title']) ? $current['title'] : '' ?>" />
                    </div>
                </div>
                <div class="col-4">
                    <h4 class="mb-2">File</h4>
                    <div class="upload_main_image">
                        <div class="image_container add_image flex aic">
                            <div class="upload-image big-uplad-image mr-0" id="image_container" style="width: 100%;height: 165px;padding: 30px;">
                                <?php
                                if(!empty($current['image'])) {
                                    $extension = pathinfo($current['image'], PATHINFO_EXTENSION);
                                    switch ($extension) {
                                        case 'pdf':
                                            $icon = '/admin_assets_new/images/pdf.png';
                                            break;
                                        case 'doc':
                                            $icon = '/admin_assets_new/images/doc.png';
                                            break;
                                        case 'docx':
                                            $icon = '/admin_assets_new/images/doc.png';
                                            break;
                                        case 'zip':
                                            $icon = '/admin_assets_new/images/file.png';
                                            break;
                                        default:
                                            $icon = $current['image'];
                                            break;
                                    }                                
                                }else{
                                    $icon = '/admin_assets_new/images/upload-icon.svg';
                                }
                                ?>
                                <img src="<?php echo $icon; ?>" alt="" class="image_preview <?php echo empty($current['image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['image']) ? 0.3 : 1; ?>">
                                <input type="hidden" name="image" id="image" value="<?php echo empty($current['image']) ? '' : $current['image']; ?>">
                            </div>
                        </div>
                        <input type="text" class="line-input" placeholder="Image alt"  name="image_alt" value="<?php echo (isset($current['image_alt']) AND $current['image_alt'] != '') ? $current['image_alt'] : ''; ?>" />
                        <div class="midGray f-14 pt-1">
                            <div class="flex jcsb image_options">
                                <!-- <a href="javascript:;" class="link link-black f-12 black text-underline replace_image">Replace Current</a> -->
                                <p class="f-10 midGray pr-2"><span>Max. file size is 300kb. Supported formats: JPG.<br>Desirable size: 1920px x 650px.</span></p>
                                <a href="javascript:;" class="link link-midGray f-12 darkRed text-underline remove_image" <?php echo !empty($current['image']) ? '' : 'style="display: none;"'; ?>>Remove</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-5">
            <div class="row" style="position: sticky;bottom: 0;z-index: 111;padding: 15px 0;background: #fff;">
                <div class="col-12 for_submit">
                    <input type="hidden" name="image_removed" id="image_removed" value="0">
                    <input type="hidden" name="return_url" id="return_url" value="<?php echo current_url(); ?>">
                    <input type="hidden" name="id" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                    <div class="default-buttons" <?php echo (isset($current['status']) AND $current['status'] == 2) ? 'style="display: none;"' : '';?>>
                        <button type="submit" class="btn btn-wide btn-tall red-bg white" onclick="save_status(0);$(this).addClass('btn--loading');event.preventDefault()"><?php echo isset($current['id']) ? 'SAVE CHANGES' : 'PUBLISH PAGE' ?></button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/vendor/ckeditor/ckeditor.js"></script>
<script src="admin_assets_new/js/vendor/ckfinder/ckfinder.js?v=91"></script>
<script src="admin_assets_new/js/flatpickr.js"></script>
<script src="admin_assets_new/js/jquery.simplecolorpicker.js"></script>
<script src="admin_assets_new/js/app.js?v=91"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<!-- <script src="admin_assets_new/js/resources.js?v=90"></script> -->
<script>

function save_status(xx){
    statuss = xx;
    console.log(xx);

    xx == 1 ? $('#draft').show() : $('#draft').hide();
    $('#status').val(xx);
    if(xx != 3){
        setTimeout(function(){
            $('#main_form').submit();
        }, 200);
    }
}
</script>
</body>
</html>