<!DOCTYPE html>
<html lang="en">
<head>

<?php 
$uri = service('uri');
$menu2 = $uri->getSegment(2);

echo view('admin/templates/head.php'); 
?>

<style>
.custom-selectbox .select_val {
	background-color: #fff !important;
}
    .remove_category {
        position: absolute;
        top: 4px;
        right: 10px;
        font-size: 18px;
        z-index: 1;
        width: 20px;
        text-align: center;
    }
    .gal-img-wrap upload-image.has-image .image_preview {
        object-fit: cover !important;
    }
    .upload.set_thumbnail3,
    .upload.set_thumbnail2,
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
    .pages_goals .goals,
    .pages_sections .sections {
        border: 1px solid #f0f0f0;
        margin-bottom: 20px;
    }
    .remove_gallery_image3,
    .remove_gallery_image2,
    .remove_gallery_image {
        position: absolute;
        top: -5px;
        right: -5px;
        z-index: 1111;
    }
    .gal-img-wrap upload-image {
        position: relative;
    }
    .image_preview:not(.no-img) {
        opacity: 1 !important;
        object-fit: cover !important;
        width: 100%;
        height: 100%;
    }
    .pages_list {
        max-height: 330px;
        overflow: auto;
    }
    .upload-image.big-uplad-image.mob_cover_image_size {
        width: 205px;
        height: 275px;
        min-width: 180px;
    }
</style>
</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content">
        <div class="container pt-5">
            <div class="flex aic jcsb">
                <h1 class="h3"><?php echo isset($current['id']) ? '' : 'New' ?> Blog Post</h1>
                <a href="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>blog" class="btn btn-border white-bg black" title="Cancel"><?php echo isset($current['id']) ? 'Back' : 'Cancel' ?></a>
            </div>
            <hr class="my-4">
        </div>
        <form action="admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>blog/save" method="post" enctype="multipart/form-data" class="default_submit container border-bottom" id="main_form">
            <!-- <p class="midGray mb-5">Select or upload a photo that is your main photo.</p> -->
            <div class="row mb-5">
                <div class="col-8 pr-5">
                    <h4 class="mb-2">Post Title</h4>
                    <div class="input-container mb-0" id="title_container">
                        <input type="text" name="title" maxlength="255" class="line-input f-2 bold black red make_slug" data-slug_target="#slug" placeholder="Enter" value="<?php echo isset($current['title']) ? $current['title'] : '' ?>" />
                    </div>
                    <div class="input-container flex aic jcl" id="title_container" style="<?php echo (isset($current['slug']) AND $current['slug'] == 'homepage') ? 'opacity: 0; pointer-events: none' : '' ?>">
                        <span style="color: #999;white-space: nowrap; font-size: 14px;"><?php echo base_url(); ?>blog/</span>
                        <input type="text" name="slug" id="slug" class="line-input" value="<?php echo isset($current['slug']) ? $current['slug'] : '' ?>" style="border: none;padding-left: 0">
                    </div>
                    <h4 class="mb-2">Hero Title</h4>
                    <div class="input-container mb-0" id="hero_title_container">
                        <input type="text" name="hero_title" maxlength="255" class="line-input bold black red" placeholder="Enter" value="<?php echo isset($current['hero_title']) ? $current['hero_title'] : '' ?>" />
                    </div>
                    <div class="row mt-5">
                        <div class="col-12">
                            <h4 class="mb-2">Description</h4>
                            <div class="input-container" id="content_container">
                                <textarea type="text" name="description" class="line-input" style="min-height: 150px" id="description" placeholder="Enter Description"><?php echo isset($current['description']) ? $current['description'] : '' ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4 pl-5">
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
                            <a href="javascript:;" class="link link-midGray f-12 darkRed text-underline remove_image" <?php echo !empty($current['image']) ? '' : 'style="display: none;"'; ?>>Remove</a>
                        </div>
                    </div>
                    <hr class="my-5">
                    <h4 class="mb-2 text-center">Featured Photo (mobile)</h4>
                    <div class="mob_cover_image_container add_image flex aic jcc">
                        <div class="upload-image big-uplad-image mob_cover_image_size mr-0" id="image_container">
                            <img src="<?php echo empty($current['mob_cover_image']) ? 'admin_assets_new/images/upload-icon.svg' : $current['mob_cover_image']; ?>" alt="" class="image_preview <?php echo empty($current['mob_cover_image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['mob_cover_image']) ? 0.3 : 1; ?>">
                            <input type="hidden" name="mob_cover_image" id="mob_cover_image" value="<?php echo empty($current['mob_cover_image']) ? '' : $current['mob_cover_image']; ?>">
                        </div>
                    </div>
                    <div class="midGray f-14 mt-1">
                        <div class="image_options <?php echo !empty($current['mob_cover_image']) ? 'text-center' : ''; ?>">
                            <p class="f-10 midGray <?php echo !empty($current['mob_cover_image']) ? 'hide' : ''; ?> <?php echo !empty($current['mob_cover_image']) ? '' : 'text-center'; ?> <?php echo !empty($current['mob_cover_image']) ? 'pr-2' : ''; ?>"><span>Max. file size is 300kb. Supported formats: JPG.<br>Desirable size: 640px x 600px.</span></p>
                            <a href="javascript:;" class="link link-midGray f-12 darkRed text-underline remove_mob_cover_image <?php echo !empty($current['mob_cover_image']) ? '' : 'hide'; ?>">Remove</a>
                        </div>
                    </div>
                    <hr class="my-5">
                    <h4 class="mb-2 mt-5 flex aic jcsb">
                        Blog Tag
                        <a href="javascript:;" class="link link-black black text-underline f-10" data-popup="blog-category-popup" title="ADD CATEGORY">ADD Tag</a>
                    </h4>
                    <div class="input-container" id="category_container" style="text-transform: capitalize">
                        <div class="custom-select">
                            <div class="custom-selectbox-holder">
                                <div class="custom-selectbox">
                                    <span class="select_val">
                                    <?php
                                        $title = NULL;
                                        if(isset($current['category'])){
                                            foreach($categories as $single){
                                                if($single['id'] == $current['category']){
                                                    $title =  $single['title'];
                                                }
                                            }
                                        }
                                        if($title){
                                            echo $title;
                                        }else{
                                            echo "Select Tag";
                                        }
                                    ?>
                                    </span>
                                    <ul class="blog_categories_list">
                                    <?php
                                        if(isset($current['category']) AND $current['category'] != '' AND strpos($current['category'], '[') !== false){
                                            $current_category = json_decode($current['category'], TRUE);
                                        }else{
                                            if(isset($current['category'])){
                                                $current_category = array($current['category']);
                                            }else{
                                                $current_category = [];
                                            }
                                        }
                                        foreach($categories as $single){
                                    ?>
                                        <li class="<?php echo (in_array($single['id'], $current_category)) ? 'checked' : ''; ?>" data-val="<?php echo $single['id']; ?>" style="padding: 5px 0px 0px 35px !important" onclick="event.stopPropagation();custom_selectbox($(this))">
                                            <span class="category_name"><?php echo $single['title']; ?></span>
                                            <span class="remove_category darkRed" onclick="event.stopPropagation();confirm('Are you sure?') ? (remove_category(<?php echo $single['id']; ?>),$(this).parent().css({'opacity': 0.3})) : console.log('NE BRISI')">×</span>
                                        </li>
                                    <?php } ?>
                                    </ul>
                                    <input type="hidden" name="category" class="select-machines" value="<?php echo (isset($current['category']) AND $current['category'] != '')  ? $current['category'] : ''; ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="input-container" id="category_container" style="text-transform: capitalize">
                        <select name="category" id="category" class="line-select" style="text-transform: capitalize">
                            <option value="" style="text-transform: capitalize">Select category</option>
                            <?php foreach($categories as $single){ ?>
                                <option value="<?php echo $single['id']; ?>" <?php echo (isset($current['category']) AND $current['category'] == $single['id']) ? "SELECTED " : ""; ?> style="text-transform: capitalize"><?php echo $single['title']; ?></option>
                            <?php } ?>
                        </select>
                    </div> -->

                    <h4 class="mb-2 mt-5">Date published</h4>
                    <div class="input-container" id="date_container">
                        <input type="text" class="line-input datepicker" placeholder="Date"  name="created_at" value="<?php echo (isset($current['created_at']) AND $current['created_at'] != '') ? date('m/d/Y', strtotime($current['created_at'])) : date('m/d/Y'); ?>" />
                        <span class="calendar-icon"></span>
                    </div>
                    <!-- <h4 class="mb-2 mt-5 flex aic jcsb">
                        Tags 
                        <a href="javascript:;" class="link link-black black text-underline f-10" title="KONKURS" onclick="$('#tags').val(',konkurs')">KONKURS</a>
                    </h4>
                    <div class="input-container" id="date_container">
                        <input type="text" class="line-input" placeholder="Tags" name="tags" id="tags" value="<?php // echo (isset($current['created_at']) AND $current['tags'] != '') ? $current['tags'] : ''; ?>" />
                    </div> -->
                </div>
            </div>
            <hr class="my-5 page_content">
            <div class="row page_content">
                <div class="col-12">
                    <h4 class="mb-2">Page Content</h4>
                    <div class="input-container" id="content_container">
                        <textarea type="text" name="content" class="line-input cke_insert main_text" style="min-height: 150px" id="content" placeholder="Describe Your Page"><?php echo isset($current['content']) ? $current['content'] : '' ?></textarea>
                    </div>
                </div>
            </div>
            <hr class="mt-5 mb-3 page_gallery">
            <div class="row page_gallery">
                <div class="col-12">
                    <h3 class="flex aic jcsb w100 mb-0 pt-2 pb-2 f-16 px-2" style="background: #fff;position: sticky;top: 0;z-index: 1111;">
                        Gallery
                        <a href="javascript:;" class="btn btn-xs black-bg white f-10" onclick="gallery_fields();" title="ADD IMAGE">ADD IMAGE</a>
                    </h3>
                </div>
                <div class="col-12 mt-3">
                    <div class="row" id="gallery_fields">
                    <?php
                    foreach($gallery as $key => $value)
                    {
                    ?>
                        <div class="col-3 mb-3 removeclass<?php echo $key + 1 ?>">
                            <div class="gal-img-wrap upload-image has-image" style="width: 100% !important;">
                                <button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image" type="button" onclick="remove_gallery_fields(<?php echo $key + 1 ?>);">×</button>
                                <img src="<?php echo $value['url'] ?>" class="image_preview d-block position-relative w-100" style="height:200px;object-fit: cover; width: 100%;" />
                                <input name="image_url[<?php echo $key + 1 ?>]" type="hidden" value="<?php echo $value['url'] ?>">
                                <div class="form-group">
                                    <input name="image_file[<?php echo $key + 1 ?>]" type="file" class="upload set_thumbnail">
                                </div>
                            </div>
                            <div class="form-group">
                                <input name="image_title[<?php echo $key + 1 ?>]" type="text" class="line-input small f-14" placeholder="Image title <?php echo $key + 1 ?>" value="<?php echo isset($value['title']) ? $value['title'] : '' ?>">
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                        <div class="col-3 mb-3 removeclass0">
                            <div class="gal-img-wrap upload-image" style="width: 100% !important;">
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

            <hr class="mt-5 mb-3">
            <div class="row mx-0 white-bg" style="border: 1px solid #f0f0f0;">
                <div class="col-12 white-bg black p-2 bold text-uppercase f-14 flex aic jcsb">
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
                            <textarea type="text" name="seo_description" class="line-input" maxlength="160" style="min-height: 150px" id="description" placeholder="Max 160 characters"><?php echo isset($current['seo_description']) ? $current['seo_description'] : '' ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-5">
            <div class="row" style="position: sticky;bottom: 0;z-index: 111;padding: 15px 0;background: #fff;">
                <div class="col-12 for_submit">
                    <input type="hidden" name="image_removed" id="image_removed" value="0">
                    <input type="hidden" name="mob_cover_image_removed" id="mob_cover_image_removed" value="0">
                    <input type="hidden" name="id" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                    <input type="hidden" name="language" id="language" value="<?php echo isset($current['language']) ? $current['language'] : ($menu2 == 'en' ? "en" : '') ?>">
                    <input type="hidden" name="status" id="status" value="<?php echo isset($current['status']) ? $current['status'] : 0 ?>">
                    <div class="default-buttons">
                        <button type="submit" class="btn btn-wide btn-tall red-bg white" onclick="save_status(0);$(this).addClass('btn--loading');event.preventDefault()"><?php echo isset($current['id']) ? 'SAVE CHANGES' : 'PUBLISH PAGE' ?></button>
                        <!-- <button type="submit" <?php echo (isset($current['status']) AND $current['status'] == -1) ? 'style="display: none;"' : '';?> class="btn btn-wide btn-tall btn-border white-bg black ml-2" onclick="save_status(1);$(this).addClass('btn--loading');event.preventDefault()">SAVE AS DRAFT</button> -->
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/vendor/ckeditor/ckeditor.js"></script>
<script src="admin_assets_new/js/vendor/ckfinder/ckfinder.js"></script>
<script src="admin_assets_new/js/flatpickr.js"></script>
<script src="admin_assets_new/js/app.js?v=90"></script>
<!-- <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> -->
<!-- <script src="admin_assets_new/js/blog.js?v=90"></script> -->
<script>
$(document).ready(function(){
    // $('#template').trigger('change');
    check_selected($('.custom-selectbox li.checked:eq(0)'));
    check_for_cke();
});
// $('body').on('change', '#template', function () {
// 	console.log('change #template');
//     console.log($(this).val());

//     switch ($(this).val()) {
//         case 'itinerary':
//             $('.page_gallery').hide();
//             $('.page_content').hide();
//             break;

//         default:
//             break;
//     }
// });
var gallery = <?php echo count($gallery); ?>;
// var gallery2 = <?php // echo count($gallery2); ?>;
// var gallery3 = <?php // echo count($gallery3); ?>;

//$(".set_thumbnail").change(function(){
$('body').on('change','.set_thumbnail', function(){
    readURL(this);
    $('#main_form button[type=submit]').attr('disabled', false);
    $(this).closest('.gal-img-wrap upload-image').toggleClass('has-image');
    $(this).closest('.gal-img-wrap upload-image').find('.remove_gallery_image').show();
});

$('body').on('change','.set_thumbnail2', function(){
    readURL(this);
    $('#main_form button[type=submit]').attr('disabled', false);
    $(this).closest('.gal-img-wrap upload-image').toggleClass('has-image');
    $(this).closest('.gal-img-wrap upload-image').find('.remove_gallery_image2').show();
});

$('body').on('change','.set_thumbnail3', function(){
    readURL(this);
    $('#main_form button[type=submit]').attr('disabled', false);
    $(this).closest('.gal-img-wrap upload-image').toggleClass('has-image');
    $(this).closest('.gal-img-wrap upload-image').find('.remove_gallery_image3').show();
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

const date = "<?php echo date('Y-m-d'); ?>";

if($('.sortable').length){
    var fixHelper = function(e, ui) {
        ui.children().each(function() {
            $(this).width($(this).width());
        });
        return ui;
    };
    $(".sortable").sortable({
        helper: fixHelper,
        handle: ".handle",
        stop: function(event, ui) {
            var post_data = {
                "sorting": []
            };
            $(this).children().each(function(i) {
                var section_id = $(this).data("rowid");
                var type = $(this).data("type");
                var pom = {
                    id: section_id,
                    type: type,
                    sort: i + 1
                };
                post_data.sorting.push(pom);
            });
            console.log(post_data);
            $.ajax({
                type: "POST",
                url: "admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>blog/sort_classes_table",
                data: post_data,
                dataType: "json",
                success: function (data) {
                    console.log(data);
                    if (data.success) {
                        console.log('SUCCESS');
                        app_msg('Saved');
                    } else {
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
//var gallery = 1;

function gallery_fields() {
    gallery++;
    var objTo = document.getElementById('gallery_fields')
    var divtest = document.createElement("div");
    divtest.setAttribute("class", "col-3 mb-3 removeclass" + gallery);
    var rdiv = 'removeclass' + gallery;
    divtest.innerHTML ='<div class="gal-img-wrap upload-image" style="width: 100%;"><button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image" type="button" onclick="remove_gallery_fields(' + gallery + ');" style="display: none;">×</button><img src="/admin_assets_new/images/big-no-image.png" class="image_preview d-block position-relative w-100"  style="height:200px;object-fit: none;" /><div class="form-group"><input name="image_file[' + gallery + ']" type="file" class="upload set_thumbnail"></div></div><div class="form-group"><input name="image_title[' + gallery + ']" type="text" class="line-input small f-14" placeholder="Image title"></div>';

    objTo.append(divtest)
}
function gallery_fields2() {
    gallery2++;
    var objTo2 = document.getElementById('gallery_fields2')
    var divtest2 = document.createElement("div");
    divtest2.setAttribute("class", "col-3 mb-3 removeclass2" + gallery2);
    var rdiv2 = 'removeclass2' + gallery2;
    divtest2.innerHTML ='<div class="gal-img-wrap upload-image" style="width: 100%;"><button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image2" type="button" onclick="remove_gallery_fields2(' + gallery2 + ');" style="display: none;">×</button><img src="/admin_assets_new/images/big-no-image.png" class="image_preview d-block position-relative w-100"  style="height:200px;object-fit: none;" /><div class="form-group"><input name="image_file2[' + gallery2 + ']" type="file" class="upload set_thumbnail2"></div></div><div class="form-group"><input name="image_title2[' + gallery2 + ']" type="text" class="line-input small f-14" placeholder="Image title"></div>';

    objTo2.append(divtest2)
}
function gallery_fields3() {
    gallery3++;
    var objTo3 = document.getElementById('gallery_fields3')
    var divtest3 = document.createElement("div");
    divtest3.setAttribute("class", "col-3 mb-3 removeclass3" + gallery3);
    var rdiv3 = 'removeclass3' + gallery3;
    divtest3.innerHTML ='<div class="gal-img-wrap upload-image" style="width: 100%;"><button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image3" type="button" onclick="remove_gallery_fields3(' + gallery3 + ');" style="display: none;">×</button><img src="/admin_assets_new/images/big-no-image.png" class="image_preview d-block position-relative w-100"  style="height:200px;object-fit: none;" /><div class="form-group"><input name="image_file3[' + gallery3 + ']" type="file" class="upload set_thumbnail3"></div></div><div class="form-group"><input name="image_title3[' + gallery3 + ']" type="text" class="line-input small f-14" placeholder="Image title"></div>';

    objTo3.append(divtest3)
}

function remove_gallery_fields(rid) {
    $('.removeclass' + rid).remove();
}
function remove_gallery_fields2(rid) {
    $('.removeclass2' + rid).remove();
}
function remove_gallery_fields3(rid) {
    $('.removeclass3' + rid).remove();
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
$('#category-form').on('submit', function(e){
    e.preventDefault();
    var form = $(this);
    var url = form.attr("action");
    var button = form.find('[type=submit]');
    button.addClass('btn--loading');

    $.ajax({
        type: 'POST',
        url: url,
        data: form.serialize(),
        dataType: 'json',
        success: function (data) {
            console.log(data);
            if(data.success){
                console.log('SUCCESS');
                button.removeClass('btn--loading');
                $('.blog_categories_list').append('<li data-val="' + data.id + '" onclick="event.stopPropagation();custom_selectbox($(this))">'+
                                                '<span class="category_name">' + data.title + '</span>'+
                                                '<span class="remove_category darkRed" onclick="event.stopPropagation();confirm(\'Remove ' + data.title + '?\') ? (remove_category(' + data.id + '),$(this).parent().css({\'opacity\': 0.3})) : console.log(\'NE BRISI\');">×</span>'+
                                                '</li>');
                form.trigger('reset');
                close_all();
            }else{
                if(data.json){
                    $.each(data.json, function(el){
                        $('#category_' + el).addClass('error');
                    });
                }
                console.log('NO SUCCESS');
                button.removeClass('btn--loading');
            }
        },
        error: function (request, status, error) {
            console.log('PHP Error');
            button.removeClass('btn--loading');
        }
    });
});
</script>
</body>
</html>