<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('admin/templates/head.php'); ?>
<style>
    .gal-img-wrap.has-image .image_preview {
        object-fit: cover !important;
    }
    .upload.set_thumbnail {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
    .single-selected-howto .handle,
    .single-selected-class .handle {
        position: absolute;
        top: 0;
        margin-top: 40px;
        left: -26px;
    }
    .handle:hover {
        cursor: pointer;
    }
    .ajax-class > * {
        flex: 1;
        display: flex;
    }
    .search-ajax-classes {
        display: flex;
        flex-direction: column;
    }
    .ajax-class .single-class-image {
        min-width: 120px;
        width: 120px;
        height: 70px;
        min-height: 70px;
        margin-right: auto;
        flex: 1;
        max-width: 120px;
    }
    .single-class-image + span {
        flex: 1;
        flex-direction: column;
        margin-left: 15px;
        max-width: calc(100% - 155px - 10px);
    }
    .btn.btn-xs.red-bg.white.f-1.add_button.ml-auto {
        flex: 1;
        max-width: 30px;
        margin-left: auto !important;
        align-self: center;
    }
    .upload-image.big-uplad-image {
        width: 290px;
        height: 150px;
    }
    #main_form h4,
    #main_form h3.h4 {
        font-size: 12px !important;
    }
    .ck.ck-editor__main > .ck-editor__editable {
        border-color: var(--ck-color-base-border);
        min-height: 400px;
    }
    .pages_sections .goals,
    .pages_sections .sections {
        border: 1px solid #f0f0f0;
        /* padding: 30px; */
        margin-bottom: 20px;
    }
    .remove_gallery_image {
        position: absolute;
        top: -5px;
        right: -5px;
        z-index: 1111;
    }
    .gal-img-wrap {
        position: relative;
    }
</style>
</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content pb-5">
        <div class="container pt-100">
            <div class="flex aic jcsb">
                <h1 class="h3"><?php echo isset($current['id']) ? '' : 'New' ?> Service</h1>
                <div>
                    <a href="admin/services/edit" class="btn black-bg white mr-2" title="Upload Class">New Service</a>
                    <a href="admin/services" class="btn btn-border white-bg black" title="Cancel"><?php echo isset($current['id']) ? 'Back' : 'Cancel' ?></a>
                </div>
            </div>
            <hr class="mt-80 mb-4">
        </div>
        <form action="admin/services/save" method="post" enctype="multipart/form-data" class="default_submit container border-bottom" id="main_form">
            <!-- <p class="midGray mb-5">Select or upload a photo that is your main photo.</p> -->
            <div class="row mb-5">
                <div class="col-8">
                    <h4 class="mb-2">Service Title</h4>
                    <div class="input-container mb-0" id="title_container">
                        <input type="text" name="title" maxlength="255" class="line-input f-3 bold black red make_slug" data-slug_target="#slug" placeholder="Enter" value="<?php echo isset($current['title']) ? $current['title'] : '' ?>" />
                    </div>
                    <div class="input-container mb-0 flex aic jcl" id="title_container" style="<?php echo (isset($current['slug']) AND $current['slug'] == 'homepage') ? 'opacity: 0; pointer-events: none' : '' ?>">
                        <span style="color: #999;white-space: nowrap"><?php echo base_url(); ?>/services/</span>
                        <input type="text" name="slug" id="slug" class="line-input" value="<?php echo isset($current['slug']) ? $current['slug'] : '' ?>" style="border: none">
                    </div>
                    <h4 class="mb-2">Hero Title</h4>
                    <div class="input-container" id="title_container">
                        <input type="text" name="hero_title" maxlength="255" class="line-input f-3 bold black red" placeholder="Enter" value="<?php echo isset($current['hero_title']) ? $current['hero_title'] : '' ?>" />
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <h4 class="mb-2">Description</h4>
                            <div class="input-container" id="content_container">
                                <textarea type="text" name="description" class="line-input" style="min-height: 150px" id="descriptionription" placeholder="Enter Description"><?php echo isset($current['description']) ? $current['description'] : '' ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <h4 class="mb-2">Featured Photo</h4>
                    <div class="image_container add_image flex aic">
                        <div class="upload-image big-uplad-image mr-0" id="image_container" style="width: 100%;height: 165px;">
                            <img src="<?php echo empty($current['image']) ? 'admin_assets_new/images/upload-icon.svg' : $current['image']; ?>" alt="" class="image_preview <?php echo empty($current['image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['image']) ? 0.3 : 1; ?>">
                            <input type="hidden" name="image" id="image" value="<?php echo empty($current['image']) ? '' : $current['image']; ?>">
                        </div>
                    </div>
                    <input type="text" class="line-input" placeholder="Image alt"  name="image_alt" value="<?php echo (isset($current['image_alt']) AND $current['image_alt'] != '') ? $current['image_alt'] : ''; ?>" />
                    <div class="midGray f-14 pt-1">
                        <div class="flex jcsb image_options">
                            <!-- <a href="javascript:;" class="link link-black f-12 black text-underline replace_image">Replace Current</a> -->
                            <p class="f-10 midGray pr-2"><span>Max. file size is 300kb. Supported formats: JPG.<br>Desirable size: 1920px x 650px.</span></p>
                            <a href="javascript:;" class="link link-midGray f-12 darkRed text-underline remove_image">Remove</a>
                        </div>
                    </div>

                    <h4 class="mb-2 mt-5">Date published</h4>
                    <div class="input-container" id="date_container">
                        <input type="text" class="line-input datepicker" placeholder="Date"  name="created_at" value="<?php echo (isset($current['created_at']) AND $current['created_at'] != '') ? date('m/d/Y', strtotime($current['created_at'])) : ''; ?>" />
                        <span class="calendar-icon"></span>
                    </div>
                    <input type="hidden" name="template" value="single" />
                    <h4 class="mb-2 mt-5">Template</h4>
                    <div class="input-container" id="template_container" style="text-transform: capitalize">
                        <select name="template" id="template" class="line-select" style="text-transform: capitalize">
                            <option value="" style="text-transform: capitalize">Select template</option>
                            <?php
                                $dir = 'app/Views/front/services';
                                $files1 = scandir($dir);
                                foreach($files1 as $single){
                                    if($single != '.' AND $single != '..' AND $single != 'single_view.php' AND $single != 'index_view.php' AND $single != 'old'){
                            ?>
                                <option value="<?php echo substr($single, 0, -9); ?>" <?php echo (isset($current['template']) AND $current['template'] == substr($single, 0, -9)) ? "SELECTED " : ""; ?>style="text-transform: capitalize"><?php echo ($single == 'index_view.php') ? 'Homepage' : str_replace('-', ' ', str_replace('_', ' ', substr(ucfirst($single), 0, -9))); ?></option>
                            <?php
                                    }
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <hr class="my-5 page_content">
            <div class="row page_content">
                <div class="col-12">
                    <h4 class="mb-2">Service Content <small class="f-10 midGray light ml-1">(up to 240 characters)</small></h4>
                    <div class="input-container" id="content_container">
                        <textarea type="text" name="content" class="line-input cke_insert main_text" style="min-height: 150px" id="content" placeholder="Describe Your Service"><?php echo isset($current['content']) ? $current['content'] : '' ?></textarea>
                    </div>
                </div>
            </div>

            <hr class="mt-5 mb-3 page_gallery hide" style="display: none !importnat;">
            <div class="row page_gallery hide" style="display: none !importnat;">
                <div class="col-12">
                    <h3 class="flex aic jcsb w100 mb-0 pt-2 pb-2 f-16" style="background: #fff;position: sticky;top: 0;z-index: 111;">
                        Gallery
                        <a href="javascript:;" class="btn btn-xs black-bg white f-10" onclick="gallery_fields();" title="ADD IMAGE">ADD IMAGE</a>
                    </h3>
                </div>
                <div class="col-12">
                    <div class="row" id="gallery_fields">
                    <?php
                    foreach($gallery as $key => $value)
                    {
                    ?>
                        <div class="col-3 mb-3 removeclass<?php echo $key + 1 ?>">
                            <div class="gal-img-wrap has-image">
                                <button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image" type="button" onclick="remove_gallery_fields(<?php echo $key + 1 ?>);">×</button>
                                <img src="<?php echo $value['url'] ?>" class="image_preview d-block position-relative w-100" style="height:200px;object-fit: cover; width: 100%;" />
                                <input name="image_url[<?php echo $key + 1 ?>]" type="hidden" value="<?php echo $value['url'] ?>">
                                <div class="form-group">
                                    <input name="image_file[<?php echo $key + 1 ?>]" type="file" class="upload set_thumbnail">
                                </div>
                            </div>
                            <div class="form-group">
                                <input name="image_title[<?php echo $key + 1 ?>]" type="text" class="line-input small f-14" placeholder="Image title <?php echo $key + 1 ?>" value="<?php echo $value['title'] ?>">
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                        <div class="col-3 mb-3 removeclass0">
                            <div class="gal-img-wrap">
                                <button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image" type="button" onclick="remove_gallery_fields(0);" style="display: none;">×</button>
                                <img src="/admin_assets_new/images/big-no-image.png" class="image_preview d-block position-relative w-100"  style="height:200px;object-fit: none;" />
                                <input name="image_url[0]" type="hidden">
                                <div class="form-group">
                                    <input name="image_file[0]" type="file" class="upload set_thumbnail">
                                </div>
                            </div>
                            <div class="form-group">
                                <input name="image_title[0]" type="text" class="line-input small f-14" placeholder="Image title">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="mt-5 mb-3 page_sections">
            <div class="row page_sections">
                <h3 class="flex aic jcsb w100 mb-0 pt-2 pb-2 f-16" style="background: #fff;position: sticky;top: 0;z-index: 111;padding-left: 15px;padding-right: 15px;">
                    Service additional sections
                    <div>
                        <a href="javascript:;" class="btn btn-xs black-bg white f-10 collapse_sections">COLLAPSE SECTIONS</a>
                        <a href="javascript:;" class="btn btn-xs black-bg white f-10 add_section" data-destination="pages_sections" title="ADD SECTION">ADD SECTION</a>
                    </div>
                </h3>
                <div class="col-12">
                    <div class="pages_sections" id="pages_sections">
<?php
if(count($sections) > 0){
    $c=0;
    foreach($sections as $single){
    $c++;
?>
                        <div class="row sections section_<?php echo $c; ?> mx-0" data-rowid="<?php echo $single['id'] ?>">
                            <input type="hidden" class="section_id" name="sections[<?php echo $c; ?>][id]" value="<?php echo $single['id'] ?>">
                            <div class="col-12 lightGray-bg black p-2 bold text-uppercase f-14 flex aic jcsb" onclick="$(this).next().slideToggle()">
                                <span class="flex aic">
                                    <span class="reorder"><img src="admin_assets_new/images/hamburger.svg" alt="" class="img-fluid mr-2 handle ui-sortable-handle"></span>
                                    Info <?php echo $c; ?>
                                </span>
                                <a href="javascript:;" class="btn btn-xs darkRed-bg white f-10 remove_section" data-id="<?php echo $single['id'] ?>" title="">DELETE SECTION</a>
                            </div>
                            <div class="col-12 image_placement">
                                <div class="row">
                                    <div class="col-9 content_side">
                                        <div class="p-3">
                                            <h4 class="mb-2">Title</h4>
                                            <div class="input-container mb-3" id="section_title_container">
                                                <input type="text" name="sections[<?php echo $c; ?>][title]" maxlength="255" class="line-input" placeholder="Enter" value="<?php echo isset($single['title']) ? $single['title'] : '' ?>" />
                                            </div>
                                            <h4 class="mb-2">Description</h4>
                                            <div class="input-container" id="description_container">
                                                <textarea type="text" name="sections[<?php echo $c; ?>][description]" class="line-input cke_insert" id="description<?php echo $c; ?>" placeholder="Description"><?php echo isset($single['description']) ? $single['description'] : '' ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3 image_side">
                                        <h4 class="mb-2 mt-3">Image</h4>
                                        <div class="image_container add_image flex aic">
                                            <div class="upload-image big-uplad-image mr-0" id="image_container" style="width: 100%;height: 200px;">
                                                <img src="<?php echo empty($single['image']) ? 'admin_assets_new/images/upload-icon.svg' : $single['image']; ?>" alt="" class="image_preview <?php echo empty($single['image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($single['image']) ? 0.3 : 1; ?>">
                                                <input type="hidden" name="sections[<?php echo $c; ?>][image]" id="sect_image<?php echo $c; ?>" value="<?php echo empty($single['image']) ? '' : $single['image']; ?>">
                                            </div>
                                        </div>
                                        <div class="midGray f-14 pt-1">
                                            <div class="image_options">
                                                <!-- <a href="javascript:;" class="link link-black f-12 black text-underline replace_image">Replace Current</a> -->
                                                <p class="f-10 midGray pr-2"><span>Max. file size is 300kb. Supported formats: JPG.<br>Desirable size: 1920px x 650px.</span></p>
                                                <a href="javascript:;" class="link link-midGray f-12 darkRed text-underline remove_image" onclick="$(this).closest('.col-3').find('#sect_image<?php echo $c; ?>').val('')">Remove</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
<?php
    }
}
?>
                    </div>
                </div>
            </div>
            <hr class="mt-3 mb-5">
            <div class="row mx-0" style="border: 1px solid #f0f0f0;">
                <div class="col-12 lightGray-bg black p-2 bold text-uppercase f-14 flex aic jcsb">
                    SEO
                </div>
                <div class="col-8">
                    <div class="p-3">
                        <h4 class="mb-2">SEO Title</h4>
                        <div class="input-container mb-3" id="section_title_container">
                            <input type="text" name="seo_title" maxlength="255" class="line-input" placeholder="Enter" value="<?php echo isset($current['seo_title']) ? $current['seo_title'] : '' ?>" />
                        </div>
                        <h4 class="mb-2">SEO Description</h4>
                        <div class="input-container" id="description_container">
                            <textarea type="text" name="seo_description" class="line-input" maxlength="160" style="min-height: 150px" id="seo_description" placeholder="Max 160 characters"><?php echo isset($current['seo_description']) ? $current['seo_description'] : '' ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-5">
            <div class="row" style="position: sticky;bottom: 0;z-index: 111;padding: 15px 0;background: #fff;">
                <div class="col-12 for_submit">
                    <input type="hidden" name="image_removed" id="image_removed" value="0">
                    <input type="hidden" name="id" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                    <input type="hidden" name="status" id="status" value="<?php echo isset($current['status']) ? $current['status'] : 0 ?>">
                    <div class="default-buttons" <?php echo (isset($current['status']) AND $current['status'] == 2) ? 'style="display: none;"' : '';?>>
                        <button type="submit" class="btn btn-wide btn-tall red-bg white" onclick="save_status(0);$(this).addClass('btn--loading');event.preventDefault()"><?php echo isset($current['id']) ? 'SAVE CHANGES' : 'PUBLISH PAGE' ?></button>
                        <button type="submit" class="btn btn-wide btn-tall btn-border white-bg black ml-2" onclick="save_status(1);$(this).addClass('btn--loading');event.preventDefault()">SAVE AS DRAFT</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

<template id="new_section">
    <div class="row sections section_{counter} mx-0" data-rowid="0">
        <input type="hidden" class="section_id" name="sections[{counter}][id]" value="0">
        <div class="col-12 lightGray-bg black p-2 bold text-uppercase f-14 flex aic jcsb" onclick="$(this).next().slideToggle()">
            Info {counter}
            <a href="javascript:;" class="btn btn-xs darkRed-bg white f-10 remove_section" data-id="0" title="">REMOVE INFO</a>
        </div>
        <div class="col-12 image_placement reverse-row">
            <div class="row">
                <div class="col-9 content_side">
                    <div class="p-3">
                        <h4 class="mb-2">Title</h4>
                        <div class="input-container mb-3" id="section_{counter}_title_container">
                            <input type="text" name="sections[{counter}][title]" maxlength="255" class="line-input" placeholder="Enter" value="" />
                        </div>
                        <h4 class="mb-2">Description</h4>
                        <div class="input-container" id="section_{counter}_description_container">
                            <textarea type="text" name="sections[{counter}][description]" class="line-input" style="min-height: 150px" id="description{counter}" placeholder="Description"></textarea>
                        </div>
                    </div>
                </div>
                <div class="col-3 image_side">
                    <h4 class="mb-2 mt-3">Image</h4>
                    <div class="image_container add_image flex aic">
                        <div class="upload-image big-uplad-image mr-0" id="image_container" style="width: 100%;height: 165px;">
                            <img src="admin_assets_new/images/upload-icon.svg" alt="" class="image_preview no-img" style="opacity: 0.3">
                            <input type="hidden" name="sections[{counter}][image]" id="sect_image{counter}" value="">
                        </div>
                    </div>
                    <div class="midGray f-14 pt-1">
                        <div class="flex jcsb image_options">
                            <!-- <a href="javascript:;" class="link link-black f-12 black text-underline replace_image">Replace Current</a> -->
                            <p class="f-10 midGray pr-2"><span>Max. file size is 300kb. Supported formats: JPG.<br>Desirable size: 1920px x 650px.</span></p>
                            <a href="javascript:;" class="link link-midGray f-12 darkRed text-underline remove_image" onclick="$(this).closest('.col-3').find('#sect_image{counter}').val('')">Remove</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/vendor/ckeditor/ckeditor.js"></script>
<script src="admin_assets_new/js/vendor/ckfinder/ckfinder.js"></script>
<script src="admin_assets_new/js/flatpickr.js"></script>
<script src="admin_assets_new/js/app.js?v=91"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<!-- <script src="admin_assets_new/js/pages.js?v=90"></script> -->
<script>
$(document).ready(function(){
    $('#template').trigger('change');
    check_for_cke();
});
$('.collapse_sections').on('click', function(){
    $('.image_placement').each(function(){
        $(this).slideUp();
    });
});

$('body').on('change', '#template', function () {
	console.log('change #template');
    console.log($(this).val());

    switch ($(this).val()) {
        case 'itinerary':
            $('.page_gallery').hide();
            $('.page_content').hide();
            break;

        default:
            break;
    }
});
var gallery = <?php echo count($gallery); ?>;
var counter = <?php echo (count($sections) > 0) ? count($sections) : 0; ?>;
var counter_goals = <?php echo (count($goals) > 0) ? count($goals) : 0; ?>;
$(document).on('click', '.remove_section', function(e){
    e.preventDefault();
    var id = $(this).data("id");
    $(this).closest('.sections').remove();
    var form = $(this);
    var url = form.attr("action");

    if(id != 0){
        $.ajax({
            type: 'POST',
            url: 'admin/projects/remove_section/' + id,
            dataType: 'json',
            success: function (data) {
                console.log(data);
                app_msg('Success');
                $(window).unbind('beforeunload');
                window.location.reload();
            },
            error: function (request, status, error) {
                app_msg('Error');
            }
        });
    }
});
$('.remove_goal').on('click', function(){
    var id = $(this).data("id");
    $(this).closest('.goals').remove();
    var form = $(this);
    var url = form.attr("action");

    $.ajax({
        type: 'POST',
        url: 'admin/services/remove_goal/' + id,
        dataType: 'json',
        success: function (data) {
            console.log(data);
            app_msg('Success');
        },
        error: function (request, status, error) {
            app_msg('Error');
        }
    });
});
$('.add_section').on('click', function(){
    var destination = $(this).data("destination");
    console.log(counter);
    console.log(destination);

    var template = $('#new_section');
    if (typeof counter !== 'undefined'){
        counter++;
        var itemTpl = template.html().replace(/{counter}/g, counter);
        console.log($(itemTpl));
    }else{
        var itemTpl = template.html();
        console.log($(itemTpl));
    };
    var new_template = $('#new_section');
    $('#' + destination).append($(itemTpl));
    $('html, body').animate({scrollTop: $('#' + destination + ' > .sections:last-child').offset().top - 80});
    check_for_cke();
});
$('.add_goal').on('click', function(){
    var destination = $(this).data("destination");
    console.log(counter_goals);
    console.log(destination);

    var template = $('#new_goal');
    if (typeof counter_goals !== 'undefined'){
        counter_goals++;
        var itemTpl = template.html().replace(/{counter_goals}/g, counter_goals);
        console.log($(itemTpl));
    }else{
        var itemTpl = template.html();
        console.log($(itemTpl));
    };
    var new_template = $('#new_goal');
    $('#' + destination).append($(itemTpl));
    $('html, body').animate({scrollTop: $('#' + destination + ' > .goals:last-child').offset().top - 80});
    check_for_cke();
});

function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            console.log(input);
            $(input).parent().parent().find('.image_preview').attr('src', e.target.result).removeClass('no-img').css({'opacity':"1"});
            $(input).parent().parent().find('.image_popup').attr('href', e.target.result);
            /*
            $('.image_preview').attr('src', e.target.result);
            $('.image_popup').attr('href', e.target.result);
            */
        }
        reader.readAsDataURL(input.files[0]);
    }
}
//$(".set_thumbnail").change(function(){
$('body').on('change','.set_thumbnail', function(){
    readURL(this);
    $('#main_form button[type=submit]').attr('disabled', false);
    $(this).closest('.gal-img-wrap').toggleClass('has-image');
    $(this).closest('.gal-img-wrap').find('.remove_gallery_image').show();
});
$('body').on('change','[id*=sect_image]', function(){
    readURL(this);
    $('#main_form button[type=submit]').attr('disabled', false);
});

function save_status(xx){
    statuss = xx;
    console.log(xx);

    for(var instanceName in CKEDITOR.instances)
        CKEDITOR.instances[instanceName].updateElement();

    xx == 1 ? $('#draft').show() : $('#draft').hide();
    $('#status').val(xx);
    if(xx != 3){
        setTimeout(function(){
            $('#main_form').submit();
        }, 200);
    }
}


let editor;
const date = "<?php echo date('Y-m-d'); ?>";
//var gallery = 1;

function gallery_fields() {
    gallery++;
    var objTo = document.getElementById('gallery_fields')
    var divtest = document.createElement("div");
    divtest.setAttribute("class", "col-3 mb-3 removeclass" + gallery);
    var rdiv = 'removeclass' + gallery;
    divtest.innerHTML ='<div class="gal-img-wrap"><button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image" type="button" onclick="remove_gallery_fields(' + gallery + ');" style="display: none;">×</button><img src="/admin_assets_new/images/big-no-image.png" class="image_preview d-block position-relative w-100"  style="height:200px;object-fit: none;" /><div class="form-group"><input name="image_file[' + gallery + ']" type="file" class="upload set_thumbnail"></div></div><div class="form-group"><input name="image_title[' + gallery + ']" type="text" class="line-input small f-14" placeholder="Image title"></div>';

    objTo.append(divtest)
}

function remove_gallery_fields(rid) {
    $('.removeclass' + rid).remove();
}
function selectFileWithCKFinder( elementId ) {
    CKFinder.popup( {
        chooseFiles: true,
        width: $(window).width() * 0.8,
        height: $(window).height() * 0.8,
        onInit: function( finder ) {
            finder.on('files:choose', function(evt){
                var file = evt.data.files.first();
                var output = document.getElementById(elementId);
                output.value = '.' + file.getUrl();
                image_place.attr('src', '.' + file.getUrl());
                image_place.prop('src', '.' + file.getUrl());
                console.log('src', file.getUrl());
                console.log('elementId', elementId);
            });

            finder.on( 'file:choose:resizedImage', function( evt ) {
                var output = document.getElementById( elementId );
                output.value = '.' + evt.data.resizedUrl;
                image_place.attr('src', '.' + evt.data.resizedUrl);
            } );
        }
    } );
}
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
if($('.pages_sections').length){
    var fixHelper = function(e, ui) {
        ui.children().each(function() {
            $(this).width($(this).width());
        });
        return ui;
    };
    $(".pages_sections").sortable({
        helper: fixHelper,
        handle: ".handle",
        stop: function(event, ui) {
            var post_data = {
                "model": 'ServicesSectionsModel',
                "sorting": []
            };
            $(this).children().each(function(i) {
                var section_id = $(this).data("rowid");
                var pom = {
                    id: section_id,
                    sort: i + 1
                };
                $(".pages_sections [data-rowid=" + section_id + "]").find('[name*="[sort]"]').val(i+1);
                post_data.sorting.push(pom);
            });
            console.log(post_data);
            $.ajax({
                type: "POST",
                url: "admin/pages/sort_table",
                data: post_data,
                dataType: "json",
                success: function (data) {
                    console.log(data);
                    if (data.success) {
                        console.log('SUCCESS');
                        app_msg('Saved');
                    } else {
                        app_msg('Error');
                        console.log('NO SUCCESS');
                    }
                },
                error: function (result) {
                    console.log('ERROR WITH PHP');
                }
            });
        }
    }).disableSelection();
}
function save_sorting(){
    $(".pages_sections").each(function(){
        var post_data = {
            "model": 'ServicesSectionsModel',
            "sorting": []
        };
        $(this).children().each(function(i) {
            var section_id = $(this).data("rowid");
            var pom = {
                id: section_id,
                sort: i + 1
            };
            post_data.sorting.push(pom);
        });
        console.log(post_data);
        $.ajax({
            type: "POST",
            url: "admin/pages/sort_table",
            data: post_data,
            dataType: "json",
            success: function (data) {
                console.log(data);
                if (data.success) {
                    console.log('SUCCESS');
                    app_msg('Saved');
                } else {
                    app_msg('Error');
                    console.log('NO SUCCESS');
                }
            },
            error: function (result) {
                console.log('ERROR WITH PHP');
            }
        });
    });
}

</script>
</body>
</html>