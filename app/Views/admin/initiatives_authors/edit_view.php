<!DOCTYPE html>
<html lang="en">
<head>

<?php 
$uri = service('uri');
$menu2 = $uri->getSegment(2);

echo view('admin/templates/head.php'); 
?>

<link rel="stylesheet" href="admin_assets_new/css/jquery.simplecolorpicker.css">
<style>
.mb-2.second_desc {
    margin-top: 30px !important;
}
img[src*=".mp4"] {
    background: #fff url('/admin_assets_new/images/mp4-icon.jpg') no-repeat center center / 120px auto;
    border: 1px solid #dadada !important;
    width: 100%;
    height: 100%;
}
select.line-select {
    font-size: 16px;
}
.simple-popup textarea.line-input {
    padding: 15px;
}
.simple-popup .line-input {
    height: 40px;
}
.columns-title:hover {
    background: #f8f8f8;
}
.columns-title {
    font-size: 16px !important;
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px;
    cursor: pointer;
}
.image_placement.reverse-row .content_side {
    order: 1;
}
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
.sections,
.additional {
    border: 1px solid #dadada;
    /* padding: 30px; */
    margin-bottom: 20px;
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
    border: 1px solid #dadada;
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
.upload-image .image_preview.no-img.has_image {
    -o-object-fit: contain !important;
    object-fit: contain !important;
}
.gal-img-wrap.has-image .image_preview {
	object-fit: scale-down !important;
	background: #000;
}
</style>
</head>
<body class="homepage transparent">
<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content">
        <div class="container pt-5" style="max-width: 1400px;">
            <div class="flex aic jcsb">
                <h1 class="h3"><?php echo isset($current['id']) ? '' : 'New' ?> Author</h1>
                <div>
                    <a href="admin/initiatives_authors/edit" class="btn black-bg white mr-2" title="Upload Class">New Author</a>
                    <a href="admin/initiatives_authors" class="btn btn-border white-bg black" title="Cancel"><?php echo isset($current['id']) ? 'Back' : 'Cancel' ?></a>
                </div>
            </div>
            <hr class="my-4">
        </div>
        <form action="admin/initiatives_authors/save" method="post" enctype="multipart/form-data" class="default_submit container border-bottom" id="main_form">
            <!-- <p class="midGray mb-5">Select or upload a photo that is your main photo.</p> -->
            <div class="row mb-5">
                <div class="col-8">
                    <h4 class="mb-2 flex aic jcsb">
                        Page Title 
                        <div class="additional-markup flex aic jce">
                            <button type="button" class="btn white-bg px-1 f-10 py-05 ml-1 new_line" style="min-height: 20px !important;font-weight: 500 !important;" title="Add new line">NEW LINE</button>
                            <button type="button" class="btn yellow-bg px-1 f-10 py-05 ml-1 mark_it" style="min-height: 20px !important;font-weight: 500 !important;" title="Mark text with yellow">MARK</button>
                        </div>
                    </h4>
                    <div class="input-container mb-0" id="title_container">
                        <input type="text" name="title" maxlength="255" class="line-input f-2 medium red make_slug mark_title" data-slug_target="#slug" placeholder="Enter" value="<?php echo isset($current['title']) ? $current['title'] : '' ?>" />
                    </div>
                    <div class="input-container flex aic jcsb" id="title_container" style="<?php echo (isset($current['slug']) AND $current['slug'] == 'homepage') ? 'opacity: 0; pointer-events: none' : '' ?>">
                        <span style="color: #999;white-space: nowrap;font-size: 14px"><?php echo base_url(); ?>/</span>
                        <input type="text" name="slug" id="slug" class="line-input pl-0" value="<?php echo isset($current['slug']) ? $current['slug'] : '' ?>" style="border: none;padding-left: 3px;">
                        <a href="<?php echo base_url(); ?>/<?php echo isset($current['slug']) ? $current['slug'] : '' ?>" class="link link-black black f-12" target="_blank"  rel="noreferrer" title="">View page</a>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <h4 class="mb-2">Description</h4>
                            <div class="input-container" id="description_container">
                                <textarea type="text" name="description" class="line-input" style="min-height: 150px" id="descriptionription" placeholder="Enter Description"><?php echo isset($current['description']) ? $current['description'] : '' ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <h4 class="mb-2">Featured Photo or Video</h4>
                    <div class="upload_main_image">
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
                    </div>
                    <h4 class="mb-2 mt-5">Date published</h4>
                    <div class="input-container" id="date_container">
                        <input type="text" class="line-input datepicker" placeholder="Date"  name="created_at" value="<?php echo (isset($current['created_at']) AND $current['created_at'] != '') ? date('m/d/Y', strtotime($current['created_at'])) : date('m/d/Y'); ?>" />
                        <span class="calendar-icon"></span>
                    </div>
                </div>
            </div>

            <hr class="my-5">
            <div class="row" style="position: sticky;bottom: 0;z-index: 111;padding: 15px 0;background: #fff;">
                <div class="col-12 for_submit">
                    <input type="hidden" name="landing" value="<?php echo (isset($landing) AND $landing == 1) ? 1 : 0; ?>">
                    <input type="hidden" name="language" value="<?php echo (isset($current['language']) AND $current['language'] != '') ? $current['language'] : ($menu2 == 'en' ? "en" : 'rs') ?>">
                    <input type="hidden" name="sections" id="selected_sections">
                    <input type="hidden" name="additional" id="selected_additional">
                    <input type="hidden" name="image_removed" id="image_removed" value="0">
                    <input type="hidden" name="cover_image_removed" id="cover_image_removed" value="0">
                    <input type="hidden" name="mob_cover_image_removed" id="mob_cover_image_removed" value="0">
                    <input type="hidden" name="id" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                    <input type="hidden" name="status" id="status" value="<?php echo isset($current['status']) ? $current['status'] : 0 ?>">
                    <div class="default-buttons" <?php echo (isset($current['status']) AND $current['status'] == 2) ? 'style="display: none;"' : '';?>>
                        <button type="submit" class="btn btn-wide btn-tall red-bg white" onclick="save_status(0);$(this).addClass('btn--loading');event.preventDefault()"><?php echo isset($current['id']) ? 'SAVE CHANGES' : 'PUBLISH AUTHOR' ?></button>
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
<!-- <script src="admin_assets_new/js/pages.js?v=90"></script> -->
<script>
var counter = <?php echo (isset($current['sections']) AND $current['sections'] != '' > 0) ? count($sections) : 0; ?>;
var add_counter = <?php echo (isset($current['additional']) AND $current['additional'] != '') ? count($additional) : 0; ?>;

function image_placement(xx){
    var parent = xx.closest('.image_placement');

    if(xx.val() == 'right'){
        parent.removeClass('reverse-row');
    }else if(xx.val() == 'desc2'){
        parent.find('.no_desc2').hide();
        parent.find('.desc_2').show();
        parent.find('.content_side').removeClass('col-8').addClass('col-6');
        parent.find('.image_side').removeClass('col-4').addClass('col-6');
        // parent.addClass('reverse-row');
    }else{
        parent.addClass('reverse-row');
    }
}
$('.collapse_sections').on('click', function(){
    $('.image_placement').each(function(){
        $(this).slideUp();
    });
});
$(document).ready(function(){
    $('.colorpicker').simplecolorpicker();
    $('#template').trigger('change');
    check_for_cke();
});
$(document).on('click', '.remove_section', function(e){
    e.preventDefault();
    var t = confirm('Are you sure you want to delete this section?');
    if(t){
        $(this).closest('.sections').remove();
    };
    get_sections();
});
$(document).on('click', '.remove_additional', function(e){
    e.preventDefault();
    var t = confirm('Are you sure you want to delete this section?');
    if(t){
        $(this).closest('.additional').remove();
    };
    get_additional();
});
$('.add_additional').on('click', function(){
    var destination = $(this).data("destination");
    console.log(counter);
    console.log(destination);

    var template = $('#new_additional');
    if (typeof add_counter !== 'undefined'){
        add_counter++;
        var itemTpl = template.html().replace(/{add_counter}/g, add_counter);
        console.log($(itemTpl));
    }else{
        var itemTpl = template.html();
        console.log($(itemTpl));
    };
    var new_template = $('#new_additional');
    $('#' + destination).append($(itemTpl));
    $('html, body').animate({scrollTop: $('#' + destination + ' > .additional:last-child').offset().top - 80});
    check_for_cke();
    get_additional($('.additional:last-child'));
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
$(document).on('blur', '[class*="sections_item_"]', function(){
    get_sections();
});
$('[class*="sections_item_"]').on('blur', function(){
    get_sections();
});
$(document).on('blur', '[class*="additional_item_"]', function(){
    get_additional();
});
$('[class*="additional_item_"]').on('blur', function(){
    get_additional();
});

function save_status(xx){
    statuss = xx;
    console.log(xx);

    get_sections();
    get_additional();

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
// InlineEditor
//     .create(document.querySelector('#content'))
//     .then( newEditor => {
//         editor = newEditor;
//     })
//     .catch(error => {console.error(error);});

// document.querySelector('#submit').addEventListener('click', () => {
//     const editorData = editor.getData();
// });
const date = "<?php echo date('Y-m-d'); ?>";
//var gallery = 1;

// function gallery_fields() {
//     gallery++;
//     var objTo = document.getElementById('gallery_fields')
//     var divtest = document.createElement("div");
//     divtest.setAttribute("class", "col-3 mb-3 removeclass" + gallery);
//     var rdiv = 'removeclass' + gallery;
//     divtest.innerHTML ='<div class="gal-img-wrap"><button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image" type="button" onclick="remove_gallery_fields(' + gallery + ');" style="display: none;">×</button><img src="/admin_assets_new/images/big-no-image.png" id="image_preview_' + gallery + '" class="image_preview d-block position-relative w-100"  style="height:200px;object-fit: none;" /><input name="image_file[' + gallery + ']" type="file" id="image_preview_' + gallery + '_file" class="upload set_thumbnail"></div><div class="form-group"><input name="image_title[' + gallery + ']" type="text" class="line-input small f-14" placeholder="Image title"></div>';
 
//     objTo.append(divtest)
// }

function remove_gallery_fields(rid) {
    $('.removeclass' + rid).remove();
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
    $('.colorpicker').simplecolorpicker();
}
function get_additional(){
    for(var instanceName in CKEDITOR.instances)
        CKEDITOR.instances[instanceName].updateElement();

    var additional = [];
    $('.additional').each(function(i, e){
        var additional_item = {};
        additional_item['small_title'] = $(this).find('.additional_item_small_title').val();
        additional_item['title'] = $(this).find('.additional_item_title').val();
        additional_item['description'] = $(this).find('.additional_item_desc').val();
        additional_item['button_text'] = $(this).find('.additional_item_button_text').val();
        additional_item['button_url'] = $(this).find('.additional_item_button_url').val();
        additional_item['image'] = $(this).find('.additional_item_image').val();
        additional_item['side'] = $(this).find('.additional_item_side').val();

        additional.push(additional_item);
    });
    // console.log(JSON.stringify(additional));
    // console.log(additional);
    $('#selected_additional').val(JSON.stringify(additional));
}
function get_sections(){
    for(var instanceName in CKEDITOR.instances)
        CKEDITOR.instances[instanceName].updateElement();

    var sections = [];
    $('.sections').each(function(i, e){
        var sections_item = {};
        sections_item['title'] = $(this).find('.sections_item_title').val();
        sections_item['description'] = $(this).find('.sections_item_description').val();
        sections_item['description2'] = $(this).find('.sections_item_description2').val();
        sections_item['image'] = $(this).find('.sections_item_image').val();
        sections_item['side'] = $(this).find('.sections_item_side').val();
        sections_item['color'] = $(this).find('.sections_item_color').val();
        sections_item['button_text'] = $(this).find('.sections_item_button_text').val();
        sections_item['button_url'] = $(this).find('.sections_item_button_url').val();

        sections.push(sections_item);
    });
    // console.log(JSON.stringify(sections));
    // console.log(sections);
    $('#selected_sections').val(JSON.stringify(sections));
}
</script>
</body>
</html>