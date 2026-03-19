<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('admin/templates/head.php'); ?>
<style>
    img[src*=".mp4"] {
        background: #fff url('/admin_assets_new/images/mp4-icon.jpg') no-repeat center center / 120px auto;
        border: 1px solid #dadada !important;
        width: 100%;
        height: 100%;
    }
    .flag-selected::before {
        content: "";
        position: absolute;
        top: 25px;
        right: 15px;
        border: 6px solid rgba(0,0,0,0);
        border-top: 7px solid #000;
    }
    .flag-selected {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 14px;
        padding: 10px;
        position: relative;
        height: 60px;
        cursor: pointer;
    }
    .flag-selected img {
        height: 25px;
    }
    .flags-selectbox {
        width: 100%;
        border: 1px solid #f0f0f0;
        height: 60px;
        position: relative;
    }
    .search-countries {
        position: sticky;
        top: 0;
        display: block;
        width: 100%;
        padding: 12px;
        border-bottom: 1px solid #f0f0f0;
        background: #fff;
        margin-bottom: 5px;
    }
    .search_country {
        width: 100%;
        height: 30px;
        border: 1px solid #ccc;
        padding: 0 10px;
    }
    .flags {
        position: absolute;
        top: 100%;
        padding: 0;
        border: 1px solid #f0f0f0;
        width: 100%;
        max-height: 300px;
        background: #fff;
        z-index: 11;
        overflow-y: auto;
        display: none;
    }
    .flags li:hover {
        background: #f0f0f0;
    }
    .flags li {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 5px 10px;
        font-size: 14px;
        cursor: pointer;
    }
    .flags li img {
        width: 28px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .remove_tag {
        position: absolute;
        top: 4px;
        right: 10px;
        font-size: 18px;
        z-index: 1;
        width: 20px;
        text-align: center;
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
                <h1 class="h3"><?php echo isset($current['id']) ? '' : 'New' ?> location</h1>
                <div>
                    <a href="admin/locations/edit" class="btn black-bg white mr-2" title="New location">New location</a>
                    <a href="admin/locations" class="btn btn-border white-bg black" title="Cancel"><?php echo isset($current['id']) ? 'Back' : 'Cancel' ?></a>
                </div>
            </div>
            <hr class="mt-80 mb-4">
        </div>
        <form action="admin/locations/save" method="post" enctype="multipart/form-data" class="default_submit container border-bottom" id="main_form">
            <!-- <p class="midGray mb-5">Select or upload a photo that is your main photo.</p> -->
            <div class="row mb-5">
                <div class="col-8">
                    <h4 class="mb-2">Title</h4>
                    <div class="input-container mb-0" id="title_container">
                        <input type="text" name="title" maxlength="255" class="line-input f-3 bold black red make_slug" data-slug_target="#slug" placeholder="Enter" value="<?php echo isset($current['title']) ? $current['title'] : '' ?>" />
                    </div>
                    <div class="input-container flex aic jcl" id="title_container" style="<?php echo (isset($current['slug']) AND $current['slug'] == 'homepage') ? 'opacity: 0; pointer-events: none' : '' ?>">
                        <!-- <span style="color: #999;white-space: nowrap"><?php echo base_url(); ?>/locations/</span> -->
                        <input type="hidden" name="slug" id="slug" class="line-input" value="<?php echo isset($current['slug']) ? $current['slug'] : '' ?>" style="border: none">
                    </div>
                    <h4 class="mb-2">Address</h4>
                    <div class="input-container" id="address_container">
                        <input type="text" name="address" maxlength="255" class="line-input f-3 red" placeholder="Enter" value="<?php echo (isset($current['address']) AND $current['address'] != '') ? $current['address'] : '' ?>" />
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <h4 class="mb-2">Phone</h4>
                            <div class="input-container" id="phone_container">
                                <input type="text" name="phone" class="line-input" placeholder="Enter" value="<?php echo isset($current['phone']) ? $current['phone'] : '' ?>" />
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="mb-2">Google maps URL</h4>
                            <div class="input-container" id="maps_url_container">
                                <input type="text" name="maps_url" class="line-input" placeholder="Enter" value="<?php echo isset($current['maps_url']) ? $current['maps_url'] : '' ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <h4 class="mb-2">Currencies</h4>
                    <div class="input-container" id="maps_url_container">
                        <input type="text" name="currencies" class="line-input" placeholder="Enter" value="<?php echo isset($current['currencies']) ? $current['currencies'] : '' ?>" />
                    </div>
                    <h4 class="mb-2">Date published</h4>
                    <div class="input-container" id="date_container">
                        <input type="text" class="line-input datepicker" placeholder="Date"  name="created_at" value="<?php echo (isset($current['created_at']) AND $current['created_at'] != '') ? date('m/d/Y', strtotime($current['created_at'])) : ''; ?>" />
                        <span class="calendar-icon"></span>
                    </div>
                    <h4 class="mb-2">Usluge</h4>
                    <div class="input-container mt-2 flex flex-column">
                        <div class="checkbox mb-3 mr-3">
                            <input type="checkbox"  id="slanje_novca_check" <?php echo (isset($current['slanje_novca']) AND $current['slanje_novca'] == 1) ? 'checked' : '' ?> onchange="$(this).is(':checked') ? $('#slanje_novca').val(1) : $('#slanje_novca').val(0)">
                            <label for="slanje_novca_check" class="f-14 pl-3">Slanje novca</label>
                            <input type="hidden" name="slanje_novca" id="slanje_novca" value="<?php echo isset($current['slanje_novca']) ? $current['slanje_novca'] : 0; ?>">
                        </div>
                        <div class="checkbox mb-3">
                            <input type="checkbox"  id="intra_check" <?php echo (isset($current['intra']) AND $current['intra'] == 1) ? 'checked' : '' ?> onchange="$(this).is(':checked') ? $('#intra').val(1) : $('#intra').val(0)">
                            <label for="intra_check" class="f-14 pl-3">Intra</label>
                            <input type="hidden" name="intra" id="intra" value="<?php echo isset($current['intra']) ? $current['intra'] : 0; ?>">
                        </div>
                        <div class="checkbox mb-3">
                            <input type="checkbox"  id="platni_promet_check" <?php echo (isset($current['platni_promet']) AND $current['platni_promet'] == 1) ? 'checked' : '' ?> onchange="$(this).is(':checked') ? $('#platni_promet').val(1) : $('#platni_promet').val(0)">
                            <label for="platni_promet_check" class="f-14 pl-3">Prijem novca</label>
                            <input type="hidden" name="platni_promet" id="platni_promet" value="<?php echo isset($current['platni_promet']) ? $current['platni_promet'] : 0; ?>">
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-5">
            <div class="row" style="position: sticky;bottom: 0;z-index: 111;padding: 15px 0;background: #fff;">
                <div class="col-12 for_submit">
                    <input type="hidden" name="id" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                    <input type="hidden" name="status" id="status" value="<?php echo isset($current['status']) ? $current['status'] : 0 ?>">
                    <div class="default-buttons" <?php echo (isset($current['status']) AND $current['status'] == 2) ? 'style="display: none;"' : '';?>>
                        <button type="submit" class="btn btn-wide btn-tall red-bg white" onclick="save_status(0);$(this).addClass('btn--loading');event.preventDefault()"><?php echo isset($current['id']) ? 'SAVE CHANGES' : 'PUBLISH PAGE' ?></button>
                        <!-- <button type="submit" class="btn btn-wide btn-tall btn-border white-bg black ml-2" onclick="save_status(1);$(this).addClass('btn--loading');event.preventDefault()">SAVE AS DRAFT</button> -->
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
<script src="admin_assets_new/js/app.js?v=91"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<!-- <script src="admin_assets_new/js/pages.js?v=90"></script> -->
<script>
$(document).ready(function(){
    $('#template').trigger('change');
    check_for_cke();
    check_selected($('.custom-selectbox li:first-child'));
    // get_flags();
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
var gallery = <?php echo (isset($gallery) AND $gallery != '' AND count($gallery) > 0) ? count($gallery) : 0; ?>;
$(document).on('click', '.remove_section', function(e){
    e.preventDefault();
    var t = confirm('Are you sure you want to delete this?');
    if(t){
        $(this).closest('.sections').remove();
    };
    store_flags();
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
    get_flags($('.sections:last-child'));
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
$('#tags-form').on('submit', function(e){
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
                $('.blog_categories_list').append('<li data-val="' + data.id + '">'+
                                                '<span class="category_name">' + data.title + '</span>'+
                                                '<span class="remove_tag darkRed" onclick="event.stopPropagation();confirm(\'Remove ' + data.title + '?\') ? (remove_tag(' + data.id + '),$(this).parent().css({\'opacity\': 0.3})) : console.log(\'NE BRISI\');">×</span>'+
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
                "model": 'WorkSectionsModel',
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
            // store_flags();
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
</script>
</body>
</html>