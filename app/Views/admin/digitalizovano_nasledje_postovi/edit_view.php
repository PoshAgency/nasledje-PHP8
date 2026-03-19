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
.digitalizovano_nasledje_sections .goals,
.digitalizovano_nasledje_sections .sections {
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
                <h1 class="h3"><?php echo isset($current['id']) ? '' : 'New' ?> Digitalizovano nasledje</h1>
                <div>
                    <a href="admin/digitalizovano_nasledje_postovi/edit" class="btn black-bg white mr-2" title="Upload Class">Add New</a>
                    <a href="admin/digitalizovano_nasledje_postovi" class="btn btn-border white-bg black" title="Cancel"><?php echo isset($current['id']) ? 'Back' : 'Cancel' ?></a>
                </div>
            </div>
            <hr class="my-4">
        </div>
        <form action="admin/digitalizovano_nasledje_postovi/save" method="post" enctype="multipart/form-data" class="default_submit container border-bottom" id="main_form">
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
                        <span style="color: #999;white-space: nowrap;font-size: 14px"><?php echo base_url(); ?>/digitalizovano_nasledje/</span>
                        <input type="text" name="slug" id="slug" class="line-input pl-0" value="<?php echo isset($current['slug']) ? $current['slug'] : '' ?>" style="border: none;padding-left: 3px;">
                        <a href="<?php echo base_url(); ?>/<?php echo isset($current['slug']) ? $current['slug'] : '' ?>" class="link link-black black f-12" target="_blank"  rel="noreferrer" title="">View page</a>
                    </div>
                    <!-- <h4 class="mb-2">Small Title</h4>
                    <div class="input-container" id="title_container">
                        <input type="text" name="small_title" maxlength="255" class="line-input f-2 medium red" placeholder="Enter" value="<?php // echo isset($current['small_title']) ? $current['small_title'] : '' ?>" />
                    </div> -->
                    <h4 class="mb-2 flex aic jcsb">
                        Hero Title 
                        <div class="additional-markup flex aic jce">
                            <button type="button" class="btn white-bg px-1 f-10 py-05 ml-1 new_line" style="min-height: 20px !important;font-weight: 500 !important;" title="Add new line">NEW LINE</button>
                            <button type="button" class="btn yellow-bg px-1 f-10 py-05 ml-1 mark_it" style="min-height: 20px !important;font-weight: 500 !important;" title="Mark text with yellow">MARK</button>
                        </div>
                    </h4>
                    <div class="input-container" id="title_container">
                        <input type="text" name="hero_title" maxlength="255" class="line-input f-2 medium red mark_title" placeholder="Enter" value="<?php echo isset($current['hero_title']) ? $current['hero_title'] : '' ?>" />
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <h4 class="mb-2">Description</h4>
                            <div class="input-container" id="description_container">
                                <textarea type="text" name="description" class="line-input" style="min-height: 150px" id="description" placeholder="Enter Description"><?php echo isset($current['description']) ? $current['description'] : '' ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <h4 class="mb-2 mt-3">Kategorija</h4>
                            <div class="input-container" id="category_container" style="text-transform: capitalize">
                                <select name="category" id="category" class="line-select" style="text-transform: capitalize">
                                    <option value="" style="text-transform: capitalize">Select category</option>
                                    <?php foreach($categories as $single){ ?>
                                        <option value="<?php echo $single['id']; ?>" <?php echo (isset($current['category']) AND $current['category'] == $single['id']) ? "SELECTED " : ""; ?> style="text-transform: capitalize"><?php echo $single['title']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <!-- <div class="col-6">
                            <h4 class="mb-2 mt-3">Korisnik</h4>
                            <div class="input-container" id="user_id_container" style="text-transform: capitalize">
                                <select name="user_id" id="user_id" class="line-select" style="text-transform: capitalize">
                                    <option value="" style="text-transform: capitalize">Select user</option>
                                    <?php // foreach($users as $single){ ?>
                                        <option value="<?php // echo $single['id']; ?>" <?php // echo (isset($current['user_id']) AND $current['user_id'] == $single['id']) ? "SELECTED " : ""; ?> style="text-transform: capitalize"><?php // echo isset($single['firstname']) ? $single['firstname'] : '' ?> <?php // echo isset($single['lastname']) ? $single['lastname'] : ''; ?></option>
                                    <?php // } ?>
                                </select>
                            </div>
                        </div> -->
                        <div class="col-6">
                            <h4 class="mb-2 mt-3">Date published</h4>
                            <div class="input-container" id="date_container">
                                <input type="text" class="line-input datepicker" placeholder="Date"  name="created_at" value="<?php echo (isset($current['created_at']) AND $current['created_at'] != '') ? date('m/d/Y', strtotime($current['created_at'])) : date('m/d/Y'); ?>" />
                                <span class="calendar-icon"></span>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="mb-2 mt-3">Status</h4>
                            <div class="input-container" id="author_container">
                                <select name="status" id="status" class="line-select">
                                    <option value="0" <?php echo (isset($current['status']) AND $current['status'] == 0) ? "SELECTED " : ""; ?>>Active</option>
                                    <option value="1" <?php echo (isset($current['status']) AND $current['status'] == 1) ? "SELECTED " : ""; ?>>Rejected</option>
                                    <option value="2" <?php echo (isset($current['status']) AND $current['status'] == 2) ? "SELECTED " : ""; ?>>Applied</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <h4 class="mb-2">Featured Photo or Video</h4>
                    <div class="upload_main_image">
                        <div class="image_container add_image flex aic">
                            <div class="upload-image big-uplad-image mr-0" id="image_container" style="width: 100%;height: 165px;">
                                <?php if(empty($current['image'])){
                                    $image = 'admin_assets_new/images/upload-icon.svg';
                                }else{
                                    $image = $current['image']; 
                                };
                                ?>
                                <img src="<?php echo $image; ?>" alt="" class="image_preview <?php echo empty($current['image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['image']) ? 0.3 : 1; ?>">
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
                    <hr class="my-5">
                    <h4 class="mb-2 text-center">Video under gallery section</h4>
                    <div class="upload_main_image">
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
                    </div>
                </div>
            </div>
            <hr class="my-5 page_content">
            <div class="row page_content">
                <div class="col-12">
                    <h4 class="mb-2">Page Content <small class="f-10 midGray light ml-1">(up to 240 characters)</small></h4>
                    <div class="input-container" id="content_container">
                        <textarea type="text" name="content" class="line-input cke_insert main_text" style="min-height: 150px" id="content" placeholder="Describe Your Page"><?php echo isset($current['content']) ? $current['content'] : '' ?></textarea>
                    </div>
                </div>
            </div>

            <hr class="mt-5 mb-3 page_gallery">
            <div class="row page_gallery">
                <div class="col-12">
                    <h3 class="flex aic jcsb w100 mb-0 pt-2 pb-2 f-16 px-2" style="background: #fff;position: sticky;top: 0;z-index: 111;">
                        Gallery
                        <a href="javascript:;" class="btn btn-xs black-bg white f-10" onclick="gallery_fields();" title="ADD IMAGE">ADD IMAGE</a>
                    </h3>
                </div>
                <div class="col-12 mt-3 w100">
                    <div class="row" id="gallery_fields">
                    <?php
                    $key=0;
                    foreach($gallery as $key => $value)
                    {
                    ?>
                        <div class="col-3 mb-3 sort-gallery removeclass<?php echo $key ?> add_image" data-rowid="<?php echo $key ?>">
                            <div class="gal-img-wrap has-image">

                                <button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image" type="button" onclick="remove_gallery_fields(<?php echo $key ?>);">×</button>
                                <img src="<?php echo $value['url'] ?>" class="image_preview d-block position-relative w-100" style="height:200px;object-fit: cover; width: 100%;" />
                                <input name="image_url[<?php echo $key ?>]" type="hidden" value="<?php echo $value['url'] ?>" id="image_preview_<?php echo $key ?>_file">
                                <input name="image_file[<?php echo $key ?>]" type="file" class="upload set_thumbnail">
                                <input name="image_sort[<?php echo $key ?>]" type="hidden" class="sort_gallery" value="<?php echo $value['sort'] ?>">
                            </div>
                            <div class="form-group">
                                <input name="image_title[<?php echo $key ?>]" id="image_preview_<?php echo $key ?>_title" type="text" class="line-input small f-14 image_title" placeholder="Image title " value="<?php echo $value['title'] ?>">
                            </div>
                        </div>
                    <?php
                    $key++;
                    }
                    ?>
                        <div class="col-3 mb-3 sort-gallery removeclass<?php echo (isset($gallery) AND count($gallery) > 0) ? count($gallery) + 1 : 0 ?> add_image" data-rowid="<?php echo (isset($gallery) AND count($gallery) > 0) ? count($gallery) + 1 : 0 ?>">
                            <div class="gal-img-wrap">
                                <button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image" type="button" onclick="remove_gallery_fields(<?php echo (isset($gallery) AND count($gallery) > 0) ? count($gallery) + 1 : 0 ?>);" style="display: none;">×</button>
                                <img src="/admin_assets_new/images/big-no-image.png" id="image_preview_<?php echo (isset($gallery) AND count($gallery) > 0) ? count($gallery) + 1 : 0 ?>" class="image_preview d-block position-relative w-100"  style="height: 200px; object-fit: none; opacity: 1;height: 200px;object-fit: none;opacity: 1;width: 100%;background: #000;" />
                                <input name="image_url[<?php echo (isset($gallery) AND count($gallery) > 0) ? count($gallery) + 1 : 0 ?>]" type="hidden" id="image_preview_<?php echo (isset($gallery) AND count($gallery) > 0) ? count($gallery) + 1 : 0 ?>_file">
                                <input name="image_file[<?php echo (isset($gallery) AND count($gallery) > 0) ? count($gallery) + 1 : 0 ?>]" type="file" class="upload set_thumbnail">
                                <input name="image_sort[<?php echo (isset($gallery) AND count($gallery) > 0) ? count($gallery) + 1 : 0 ?>]" type="hidden" class="sort_gallery" value="<?php echo (isset($gallery) AND count($gallery) > 0) ? count($gallery) + 1 : 0 ?>">
                            </div>
                            <div class="form-group">
                                <input name="image_title[<?php echo (isset($gallery) AND count($gallery) > 0) ? count($gallery) + 1 : 0 ?>]" type="text" class="line-input small f-14" placeholder="Image title">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="mt-5 mb-3 page_sections">
            <div class="row page_sections">
                <h3 class="flex aic jcsb w100 mb-0 pt-2 pb-2 f-16" style="background: #fff;position: sticky;top: 0;z-index: 111;padding-left: 15px;padding-right: 15px;">
                    Sections
                    <div>
                        <a href="javascript:;" class="btn btn-xs midGray-bg white f-10 collapse_sections">COLLAPSE <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "FAQ" : "SECTION"; ?></a>
                        <a href="javascript:;" class="btn btn-xs black-bg white f-10 add_section" data-destination="digitalizovano_nasledje_sections" title="ADD SECTION">ADD SECTION</a>
                    </div>
                </h3>
                <div class="col-12">
                    <div class="digitalizovano_nasledje_sections mt-3" id="digitalizovano_nasledje_sections">
                    <?php
                    $sections = (isset($current['sections']) AND $current['sections'] != '') ? json_decode($current['sections'], TRUE) : [];

                    if(isset($sections) AND count($sections) > 0){
                        $c=0;
                        foreach($sections as $single){
                        $c++;
                    ?>
                        <div class="row sections section_<?php echo $c; ?> mx-0">
                            <div class="col-12 lightGray-bg black p-2 bold text-uppercase f-18 flex aic jcsb" onclick="$(this).next().slideToggle()">
                                <span class="flex aic">
                                    <span class="reorder"><img src="admin_assets_new/images/hamburger.svg" alt="" class="img-fluid mr-2 handle ui-sortable-handle"></span>
                                    <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "Faq" : "Section"; ?> <?php echo $c; ?>
                                </span>

                                <a href="javascript:;" class="btn btn-xs darkRed-bg white f-10 remove_section" data-id="<?php echo $c ?>" title="">DELETE <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "FAQ" : "SECTION"; ?></a>
                            </div>
                            <div class="col-12 image_placement <?php echo (isset($single['side']) AND $single['side'] == 'left') ? 'reverse-row' : ''; ?>">
                                <div class="row">
                                    <div class="<?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "col-12" : ((isset($single['description2']) AND $single['side'] == 'desc2') ? 'col-6"' : 'col-8') ?> content_side">
                                        <div class="py-3">
                                            <h4 class="mb-2 flex aic jcsb">
                                                Title
                                                <div class="additional-markup flex aic jce">
                                                    <button type="button" class="btn white-bg px-1 f-10 py-05 ml-1 new_line" style="min-height: 20px !important;font-weight: 500 !important;" title="Add new line">NEW LINE</button>
                                                    <button type="button" class="btn yellow-bg px-1 f-10 py-05 ml-1 mark_it" style="min-height: 20px !important;font-weight: 500 !important;" title="Mark text with yellow">MARK</button>
                                                </div>
                                            </h4>
                                            <div class="input-container mb-3" id="section_title_container">
                                                <input type="text" name="sections[<?php echo $c; ?>][title]" maxlength="255" class="line-input sections_item_title mark_title" placeholder="Enter" value="<?php echo isset($single['title']) ? $single['title'] : '' ?>" />
                                            </div>
                                            <!-- <h4 class="mb-2">Lead</h4>
                                            <div class="input-container" id="lead_container">
                                                <textarea type="text" name="sections[<?php echo $c; ?>][lead]" class="line-input" style="min-height: 100px" id="lead<?php echo $c; ?>" placeholder="Enter"><?php echo isset($single['lead']) ? $single['lead'] : '' ?></textarea>
                                            </div> -->
                                            <h4 class="mb-2">Description</h4>
                                            <div class="input-container" id="description_container">
                                                <textarea type="text" name="sections[<?php echo $c; ?>][description]" class="line-input cke_insert sections_item_description" style="min-height: 150px" id="description<?php echo $c; ?>" placeholder="Description"><?php echo isset($single['description']) ? $single['description'] : '' ?></textarea>
                                            </div>
                                            <h4 class="mb-2 <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "hide" : ""; ?>">Button text</h4>
                                            <div class="input-container mb-3 <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "hide" : ""; ?>" id="section_title_container">
                                                <input type="text" name="sections[<?php echo $c; ?>][button_text]" maxlength="255" class="line-input sections_item_button_text" placeholder="Enter" value="<?php echo isset($single['button_text']) ? $single['button_text'] : '' ?>" />
                                            </div>
                                            <h4 class="mb-2 <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "hide" : ""; ?>">Button url</h4>
                                            <div class="input-container mb-3 <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "hide" : ""; ?>" id="section_title_container">
                                                <input type="text" name="sections[<?php echo $c; ?>][button_url]" maxlength="255" class="line-input sections_item_button_url" placeholder="Enter" value="<?php echo isset($single['button_url']) ? $single['button_url'] : '' ?>" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="<?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "hide" : ((isset($single['description2']) AND $single['side'] == 'desc2') ? 'col-6"' : 'col-4') ?> image_side">
                                        <div class="no_desc2" <?php echo (isset($single['description2']) AND $single['side'] == 'desc2') ? 'style="display: none;"' : '' ?>>
                                            <h4 class="mb-2 mt-3">Featured Photo</h4>
                                            <div class="image_container add_image flex aic">
                                                <div class="upload-image big-uplad-image mr-0" id="image_container" style="width: 100%;height: 165px;">
                                                    <img src="<?php echo empty($single['image']) ? 'admin_assets_new/images/upload-icon.svg' : $single['image']; ?>" alt="" class="image_preview <?php echo empty($single['image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($single['image']) ? 0.3 : 1; ?>">
                                                    <input type="hidden" name="sections[<?php echo $c; ?>][image]" id="sect_image<?php echo $c; ?>" value="<?php echo empty($single['image']) ? '' : $single['image']; ?>" class="sections_item_image">
                                                </div>
                                            </div>
                                            <div class="midGray f-14 pt-1">
                                                <div class="flex jcsb image_options">
                                                    <!-- <a href="javascript:;" class="link link-black f-12 black text-underline replace_image">Replace Current</a> -->
                                                    <p class="f-10 midGray pr-2"><span>Max. file size is 300kb. Supported formats: JPG.<br>Desirable size: 1920px x 650px.</span></p>
                                                    <a href="javascript:;" class="link link-midGray f-12 darkRed text-underline" onclick="remove_image($(this))">Remove</a>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="mt-5 mb-3">
                                        <h4 class="mb-2 second_desc">Image side</h4>
                                        <div class="input-container mb-3" id="section_title_container">
                                            <select name="sections[<?php echo $c; ?>][side]" id="side" class="line-select sections_item_side" onchange="image_placement($(this))">
                                                <option value="left" <?php echo (!isset($single['side']) OR  $single['side'] != 'left') ? 'SELECTED' : '' ?>" />Left</option>
                                                <option value="right" <?php echo (isset($single['side']) AND $single['side'] == 'right') ? 'SELECTED' : '' ?>>Right</option>
                                                <option value="full" <?php echo  (isset($single['side']) AND $single['side'] == 'full') ? 'SELECTED' : '' ?>>Full width row</option>
                                                <option value="desc2" <?php echo  (isset($single['side']) AND $single['side'] == 'desc2') ? 'SELECTED' : '' ?>>No image, second text</option>
                                            </select>
                                            <p class="f-1">In case you select a Full width row and you do upload image, image will be placed as a background image of this row.</p>
                                        </div>
                                        <div class="desc_2" <?php echo (isset($single['description2']) AND $single['side'] != 'desc2') ? 'style="display: none;"' : '' ?>>
                                            <h4 class="mb-2">Description</h4>
                                            <div class="input-container" id="description2_container">
                                                <textarea type="text" name="sections[<?php echo $c; ?>][description2]" class="line-input cke_insert sections_item_description2" style="min-height: 150px" id="description2<?php echo $c; ?>" placeholder="Description"><?php echo isset($single['description2']) ? $single['description2'] : '' ?></textarea>
                                            </div>
                                        </div>
                                        <hr class="mt-5 mb-3">
                                        <h4 class="mb-2">Background color</h4>
                                        <div class="input-container mb-3" id="section_title_container" class="">
                                            <select class="colorpicker sections_item_color" name="sections[<?php echo $c; ?>][color]">
                                                <option value="#ffffff" <?php echo (isset($single['color']) AND $single['color'] != '') == '#ffffff' ? 'SELECTED' : ''; ?>>White</option>
                                                <option value="#f8f8f8" <?php echo (isset($single['color']) AND $single['color'] != '') == '#f8f8f8' ? 'SELECTED' : ''; ?>>Light Gray 1</option>
                                                <option value="#e8e8e8" <?php echo (isset($single['color']) AND $single['color'] != '') == '#e8e8e8' ? 'SELECTED' : ''; ?>>Light Gray 2</option>
                                                <option value="#dddddd" <?php echo (isset($single['color']) AND $single['color'] != '') == '#dddddd' ? 'SELECTED' : ''; ?>>Light Gray 3</option>
                                                <option value="#d0d0d0" <?php echo (isset($single['color']) AND $single['color'] != '') == '#d0d0d0' ? 'SELECTED' : ''; ?>>Light Gray 4</option>
                                                <option value="#333333" <?php echo (isset($single['color']) AND $single['color'] != '') == '#333333' ? 'SELECTED' : ''; ?>>Dark Gray</option>
                                                <option value="#000000" <?php echo (isset($single['color']) AND $single['color'] != '') == '#000000' ? 'SELECTED' : ''; ?>>Black</option>
                                                <option value="#edf7fd" <?php echo (isset($single['color']) AND $single['color'] != '') == '#edf7fd' ? 'SELECTED' : ''; ?>>Light Blue</option>
                                                <option value="#d2eaf9" <?php echo (isset($single['color']) AND $single['color'] != '') == '#d2eaf9' ? 'SELECTED' : ''; ?>>Digitalizovano Nasledje Blue</option>
                                            </select>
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
            <hr class="mt-5 mb-3 page_additional" style="display: none !important;">
            <div class="row page_additional" style="display: none !important;">
                <h3 class="flex aic jcsb w100 mb-0 pt-2 pb-2 f-16" style="background: #fff;position: sticky;top: 0;z-index: 111;padding-left: 15px;padding-right: 15px;">
                    Additional initiative sections
                    <div>
                        <a href="javascript:;" class="btn btn-xs midGray-bg white f-10 collapse_additional">COLLAPSE ALL</a>
                        <a href="javascript:;" class="btn btn-xs black-bg white f-10 add_additional" data-destination="digitalizovano_nasledje_additional" title="ADD ROLES & PROCESS">ADD SECTION</a>
                    </div>
                </h3>
                <div class="col-12">
                    <div class="digitalizovano_nasledje_additional mt-3" id="digitalizovano_nasledje_additional">
                    <?php
                    $additional = (isset($current['additional']) AND $current['additional'] != '') ? json_decode($current['additional'], TRUE) : [];
                    if(isset($current['additional']) AND $current['additional'] != ''){
                        if(count($additional) > 0){
                            $c=0;
                            foreach($additional as $key => $single){
                            $c++;

                    ?>
                        <div class="row additional additional_<?php echo $c; ?> mx-0">
                            <div class="col-12 lightGray-bg black p-2 bold text-uppercase f-14 flex aic jcsb" onclick="$(this).next().slideToggle()">
                                <span class="flex aic">
                                    <span class="reorder"><img src="admin_assets_new/images/hamburger.svg" alt="" class="img-fluid mr-2 handle"></span>
                                    <?php echo (isset($current['template']) AND $current['template'] == 'index') ? 'CASE STUDIES' : 'Additional sections' ?> <?php echo $c; ?>
                                </span>
                                <a href="javascript:;" class="btn btn-xs darkRed-bg white f-10 remove_additional" data-id="<?php echo $c ?>" title="">DELETE CASE STUDY</a>
                            </div>
                            <div class="col-12 image_placement">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="py-3">
                                            <h4 class="mb-2">Small Title</h4>
                                            <div class="input-container mb-3" id="additional_<?php echo $c; ?>_small_title_container">
                                                <input type="text" maxlength="255" class="line-input additional_item_small_title" placeholder="Enter" value="<?php echo isset($single['small_title']) ? $single['small_title'] : '' ?>" />
                                            </div>
                                            <h4 class="mb-2">Title</h4>
                                            <div class="input-container mb-3" id="additional_<?php echo $c; ?>_title_container">
                                                <input type="text" maxlength="255" class="line-input additional_item_title" placeholder="Enter" value="<?php echo isset($single['title']) ? $single['title'] : '' ?>" />
                                            </div>
                                            <h4 class="mb-2">Description</h4>
                                            <div class="input-container" id="description_container">
                                                <textarea type="text" class="line-input cke_insert additional_item_desc" style="min-height: 150px" id="additional_description_<?php echo $c; ?>" placeholder="Enter"><?php echo isset($single['description']) ? $single['description'] : '' ?></textarea>
                                            </div>
                                            <h4 class="mb-2">Button text</h4>
                                            <div class="input-container mb-3" id="additional_<?php echo $c; ?>_button_text_container">
                                                <input type="text" maxlength="255" class="line-input additional_item_button_text" placeholder="Enter" value="<?php echo isset($single['button_text']) ? $single['button_text'] : '' ?>" />
                                            </div>
                                            <h4 class="mb-2">Button url</h4>
                                            <div class="input-container mb-3" id="additional_<?php echo $c; ?>_button_url_container">
                                                <input type="text" maxlength="255" class="line-input additional_item_button_url" placeholder="Enter" value="<?php echo isset($single['button_url']) ? $single['button_url'] : '' ?>" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <h4 class="mb-2 mt-3">Featured Photo</h4>
                                        <div class="image_container add_image flex aic">
                                            <div class="upload-image big-uplad-image mr-0" id="image_container" style="width: 100%;height: 165px;">
                                                <img src="<?php echo empty($single['image']) ? 'admin_assets_new/images/upload-icon.svg' : $single['image']; ?>" alt="" class="image_preview <?php echo empty($single['image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($single['image']) ? 0.3 : 1; ?>">
                                                <input type="hidden" id="add_image<?php echo $c; ?>" value="<?php echo empty($single['image']) ? '' : $single['image']; ?>" class="additional_item_image">
                                            </div>
                                        </div>
                                        <h4 class="mb-2 second_desc">Image side</h4>
                                        <div class="input-container mb-3" id="additional_title_container">
                                            <select name="additional[<?php echo $c; ?>][side]" id="side" class="line-select additional_item_side" onchange="image_placement($(this))">
                                                <option value="left" <?php echo (!isset($single['side']) OR  $single['side'] != 'left') ? 'SELECTED' : '' ?>" />Left</option>
                                                <option value="right" <?php echo (isset($single['side']) AND $single['side'] == 'right') ? 'SELECTED' : '' ?>>Right</option>
                                                <option value="full" <?php echo  (isset($single['side']) AND $single['side'] == 'full') ? 'SELECTED' : '' ?>>Full width row</option>
                                                <option value="desc2" <?php echo  (isset($single['side']) AND $single['side'] == 'desc2') ? 'SELECTED' : '' ?>>No image, second text</option>
                                            </select>
                                            <p class="f-1">In case you select a Full width row and you do upload image, image will be placed as a background image of this row.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                            }
                        }
                    }
                    ?>
                    </div>
                </div>
            </div>

            <hr class="mt-3 mb-5">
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
                            <textarea type="text" name="seo_description" class="line-input" maxlength="160" style="min-height: 150px" id="seo_description" placeholder="Max 160 characters"><?php echo isset($current['seo_description']) ? $current['seo_description'] : '' ?></textarea>
                        </div>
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
                    <div class="default-buttons" <?php echo (isset($current['status']) AND $current['status'] == 2) ? 'style="display: none;"' : '';?>>
                        <button type="submit" class="btn btn-wide btn-tall red-bg white" onclick="save_status(0);$(this).addClass('btn--loading');event.preventDefault()"><?php echo isset($current['id']) ? 'SAVE CHANGES' : 'PUBLISH PAGE' ?></button>
                        <?php if(isset($current['template']) AND $current['template'] != 'index' AND $current['template'] != 'homepage' AND $current['template'] != '404'){ ?>
                            <button type="submit" class="btn btn-wide btn-tall btn-border white-bg black ml-2" onclick="save_status(1);$(this).addClass('btn--loading');event.preventDefault()">SAVE AS DRAFT</button>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

<template id="new_section">
    <div class="row sections section_{counter} mx-0" data-rowid="0">
        <input type="hidden" class="section_id" name="sections[{counter}][id]" value="0">
        <div class="col-12 lightGray-bg black p-2 bold text-uppercase f-18 flex aic jcsb" onclick="$(this).next().slideToggle()">
            <span class="flex aic">
                <span class="reorder"><img src="admin_assets_new/images/hamburger.svg" alt="" class="img-fluid mr-2 handle"></span>
                <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "Faq" : "Section"; ?> {counter}
            </span>
            <a href="javascript:;" class="btn btn-xs darkRed-bg white f-10 remove_section" data-id="0" title="">REMOVE <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "FAQ" : "SECTION"; ?></a>
        </div>
        <div class="col-12 image_placement reverse-row">
            <div class="row">
                <div class="<?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "col-12" : 'col-8' ?>  content_side">
                    <div class="py-3">
                        <h4 class="mb-2 flex aic jcsb">
                            Title
                            <div class="additional-markup flex aic jce">
                                <button type="button" class="btn white-bg px-1 f-10 py-05 ml-1 new_line" style="min-height: 20px !important;font-weight: 500 !important;" title="Add new line">NEW LINE</button>
                                <button type="button" class="btn yellow-bg px-1 f-10 py-05 ml-1 mark_it" style="min-height: 20px !important;font-weight: 500 !important;" title="Mark text with yellow">MARK</button>
                            </div>
                        </h4>
                        <div class="input-container mb-3" id="section_{counter}_title_container">
                            <input type="text" name="sections[{counter}][title]" maxlength="255" class="line-input sections_item_title" placeholder="Enter" value="" />
                        </div>
                        <!-- <h4 class="mb-2">Lead</h4>
                        <div class="input-container" id="section_{counter}_lead_container">
                            <textarea type="text" name="sections[{counter}][lead]" class="line-input" style="min-height: 100px" id="lead{counter}" placeholder="Description"></textarea>
                        </div> -->
                        <h4 class="mb-2">Description</h4>
                        <div class="input-container" id="section_{counter}_description_container">
                            <textarea type="text" name="sections[{counter}][description]" class="line-input cke_insert sections_item_description" style="min-height: 150px" id="description{counter}" placeholder="Description"></textarea>
                        </div>
                        <h4 class="mb-2 <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "hide" : ""; ?>">Button text</h4>
                        <div class="input-container mb-3 <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "hide" : ""; ?>" id="section_{counter}_button_text_container">
                            <input type="text" name="sections[{counter}][button_text]" maxlength="255" class="line-input sections_item_button_text" placeholder="Enter" value="" />
                        </div>
                        <h4 class="mb-2 <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "hide" : ""; ?>">Button url</h4>
                        <div class="input-container mb-3 <?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "hide" : ""; ?>" id="section_{counter}_button_url_container">
                            <input type="text" name="sections[{counter}][button_url]" maxlength="255" class="line-input sections_item_button_url" placeholder="Enter" value="" />
                        </div>
                    </div>
                </div>
                <div class="<?php echo (isset($current['template']) AND $current['template'] == 'faq') ? "hide" : ""; ?> col-4 image_side">
                    <div class="no_desc2">
                        <h4 class="mb-2 mt-3">Image</h4>
                        <div class="image_container add_image flex aic">
                            <div class="upload-image big-uplad-image mr-0" id="image_container" style="width: 100%;height: 165px;">
                                <img src="admin_assets_new/images/upload-icon.svg" alt="" class="image_preview no-img" style="opacity: 0.3">
                                <input type="hidden" name="sections[{counter}][image]" id="sect_image{counter}" value="" class="sections_item_image">
                            </div>
                        </div>
                        <div class="midGray f-14 pt-1">
                            <div class="flex jcsb image_options">
                                <!-- <a href="javascript:;" class="link link-black f-12 black text-underline replace_image">Replace Current</a> -->
                                <p class="f-10 midGray pr-2"><span>Max. file size is 300kb. Supported formats: JPG.<br>Desirable size: 1920px x 650px.</span></p>
                                <a href="javascript:;" class="link link-midGray f-12 darkRed text-underline remove_image">Remove</a>
                            </div>
                        </div>
                    </div>
                    <hr class="mt-5 mb-3">
                    <h4 class="mb-2 second_desc">Image side</h4>
                    <div class="input-container mb-3" id="section_title_container">
                        <select name="sections[{counter}][side]" id="side" class="line-select sections_item_side" onchange="image_placement($(this))">
                            <option value="left" SELECTED>Left</option>
                            <option value="right">Right</option>
                            <option value="full">Full width row</option>
                            <option value="desc2">No image, second text</option>
                        </select>
                    </div>
                    <div class="desc_2" style="display: none;">
                        <h4 class="mb-2">Description</h4>
                        <div class="input-container" id="description2_container">
                            <textarea type="text" name="sections[{counter}][description2]" class="line-input cke_insert sections_item_description2" style="min-height: 150px" id="description2{counter}" placeholder="Description"></textarea>
                        </div>
                    </div>
                    <hr class="mt-5 mb-3">
                    <h4 class="mb-2">Background color</h4>
                    <div class="input-container mb-3" id="section_title_container" class="">
                        <select class="colorpicker sections_item_color" name="sections[1][color]">
                            <option value="#ffffff" selected>White</option>
                            <option value="#f8f8f8">Light Gray 1</option>
                            <option value="#e8e8e8">Light Gray 2</option>
                            <option value="#dddddd">Light Gray 3</option>
                            <option value="#d0d0d0">Light Gray 4</option>
                            <option value="#333333">Dark Gray</option>
                            <option value="#000000">Black</option>
                            <option value="#edf7fd">Light Blue</option>
                            <option value="#d2eaf9">Digitalizovano Nasledje Blue</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<template id="new_additional">
    <div class="row additional additional_{add_counter} mx-0" data-rowid="0">
        <input type="hidden" class="additional_id" name="additional[{add_counter}][id]" value="0">
        <div class="col-12 lightGray-bg black p-2 bold text-uppercase f-14 flex aic jcsb" onclick="$(this).next().slideToggle()">
            <span class="flex aic">
                <span class="reorder"><img src="admin_assets_new/images/hamburger.svg" alt="" class="img-fluid mr-2 handle"></span>
                <?php echo (isset($current['template']) AND $current['template'] == 'index') ? 'SLIDER SECTION' : 'ADDITIONAL SECTIONS' ?> {add_counter}
            </span>
            <a href="javascript:;" class="btn btn-xs darkRed-bg white f-10 remove_additional" data-id="0" title="">REMOVE SECTION</a>
        </div>
        <div class="col-12 image_placement">
            <div class="row">
                <div class="col-8">
                    <h4 class="mb-2">Small Title</h4>
                    <div class="input-container mb-3" id="additional_{add_counter}_small_title_container">
                        <input type="text" maxlength="255" class="line-input additional_item_small_title" placeholder="Enter" value="" />
                    </div>
                    <h4 class="mb-2">Title</h4>
                    <div class="input-container mb-3" id="additional_{add_counter}_title_container">
                        <input type="text" maxlength="255" class="line-input additional_item_title" placeholder="Enter" value="" />
                    </div>
                    <h4 class="mb-2">Description</h4>
                    <div class="input-container" id="description_container">
                        <textarea type="text" class="line-input cke_insert additional_item_desc" style="min-height: 150px" id="additional_description_{add_counter}" placeholder="Enter"></textarea>
                    </div>
                    <h4 class="mb-2">Button text</h4>
                    <div class="input-container mb-3" id="additional_{counter}_button_text_container">
                        <input type="text" maxlength="255" class="line-input additional_item_button_text" placeholder="Enter" value="" />
                    </div>
                    <h4 class="mb-2">Button url</h4>
                    <div class="input-container mb-3" id="additional_{counter}_button_url_container">
                        <input type="text" maxlength="255" class="line-input additional_item_button_url" placeholder="Enter" value="" />
                    </div>
                </div>
                <div class="col-4">
                    <h4 class="mb-2 mt-3">Image</h4>
                    <div class="image_container add_image flex aic">
                        <div class="upload-image big-uplad-image mr-0" id="additional_{counter}_image_container" style="width: 100%;height: 165px;">
                            <img src="admin_assets_new/images/upload-icon.svg" alt="" class="image_preview no-img" style="opacity: 0.3">
                            <input type="hidden" id="add_image{counter}" value="" class="additional_item_image">
                        </div>
                    </div>
                    <h4 class="mb-2 second_desc">Image side</h4>
                    <div class="input-container mb-3" id="section_title_container">
                        <select class="line-select additional_item_side">
                            <option value="left" SELECTED>Left</option>
                            <option value="right">Right</option>
                            <option value="full">Full width row</option>
                            <option value="desc2">No image, second text</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/vendor/ckeditor/ckeditor.js"></script>
<script src="admin_assets_new/js/vendor/ckfinder/ckfinder.js?v=91"></script>
<script src="admin_assets_new/js/flatpickr.js"></script>
<script src="admin_assets_new/js/jquery.simplecolorpicker.js"></script>
<script src="admin_assets_new/js/app.js?v=91"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<!-- <script src="admin_assets_new/js/digitalizovano_nasledje.js?v=90"></script> -->
<script>
var gallery = <?php echo (isset($gallery) AND count($gallery) > 0) ? count($gallery) + 1 : 0; ?>;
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
// Custom readURL for gallery images
function readURL(input) {
    var parent = $(input).closest('.add_image');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            console.log('Image loaded:', e.target.result.substring(0, 50) + '...');
            // Update the image preview
            parent.find('.image_preview').attr('src', e.target.result).addClass('has_image').removeClass('no-img').css({'opacity':"1"});
            // IMPORTANT: Update the hidden image_url field with the data URL
            parent.find('input[name*="image_url"]').val(e.target.result);
            parent.find('.image_options a').show();
        }
        reader.readAsDataURL(input.files[0]);
    }
}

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
// var gallery = 1;

function gallery_fields() {
    gallery++;
    var objTo = document.getElementById('gallery_fields')
    var divtest = document.createElement("div");
    divtest.setAttribute("class", "col-3 mb-3 add_image sort-gallery removeclass" + gallery);
    divtest.setAttribute("data-rowid", gallery);
    var rdiv = 'removeclass' + gallery;
    divtest.innerHTML ='<div class="gal-img-wrap">'+
                            '<button class="btn btn-xs darkRed-bg white btn-round remove_gallery_image" type="button" onclick="remove_gallery_fields(' + gallery + ');" style="display: none;">×</button>'+
                            '<img src="/admin_assets_new/images/big-no-image.png" id="image_preview_' + gallery + '" class="image_preview d-block position-relative w-100"  style="height:200px;object-fit: none;" />'+
                            '<input name="image_url[' + gallery + ']" type="hidden" value="" id="image_preview_' + gallery + '_file">'+
                            '<input name="image_file[' + gallery + ']" type="file" class="upload set_thumbnail">'+
                            '<input name="image_sort[' + gallery + ']" type="hidden" class="sort_gallery" value="' + gallery + '">'+
                        '</div>'+
                        '<div class="form-group">'+
                            '<input name="image_title[' + gallery + ']" type="text" class="line-input small f-14" placeholder="Image title">'+
                        '</div>';

    objTo.append(divtest)
}

function remove_gallery_fields(rid) {
    event.stopPropagation();
    event.currentTarget.closest('.col-3').remove();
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

if($('.digitalizovano_nasledje_sections').length){
    var fixHelper = function(e, ui) {
        ui.children().each(function() {
            $(this).width($(this).width());
        });
        return ui;
    };
    $(".digitalizovano_nasledje_sections").sortable({
        helper: fixHelper,
        handle: ".handle",
        stop: function(event, ui) {
            var post_data = {
                "model": 'InitiativesSectionsModel',
                "sorting": []
            };
            $(this).children().each(function(i) {
                var section_id = $(this).data("rowid");
                var pom = {
                    id: section_id,
                    sort: i + 1
                };
                $(".digitalizovano_nasledje_sections [data-rowid=" + section_id + "]").find('[name*="[sort]"]').val(i+1);
                post_data.sorting.push(pom);
            });
            console.log(post_data);
            $.ajax({
                type: "POST",
                url: "admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>digitalizovano_nasledje/sort_table",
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
    $(".digitalizovano_nasledje_sections").each(function(){
        var post_data = {
            "model": 'InitiativesSectionsModel',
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
            url: "admin/<?php echo $menu2 == 'en' ? "en/" : ''; ?>digitalizovano_nasledje/sort_table",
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
// if($('#gallery_fields').length){
    var fixHelper = function(e, ui) {
        ui.children().each(function() {
            $(this).width($(this).width());
        });
        return ui;
    };
    setTimeout(function(){
        $("#gallery_fields").sortable({
            helper: fixHelper,
            handle: ".gal-img-wrap",
            stop: function(event, ui) {
                var post_data = {
                    "model": 'InitiativesGalleriesModel',
                    "sorting": []
                };
                $(this).children().each(function(i) {
                    var section_id = $(this).data("rowid");
                    var pom = {
                        id: section_id,
                        sort: i + 1
                    };
                    $("#gallery_fields [data-rowid=" + section_id + "]").find('[name*="image_sort"]').val(i+1);
                    post_data.sorting.push(pom);
                });
                console.log(post_data);
                $.ajax({
                    type: "POST",
                    url: "admin/digitalizovano_nasledje_postovi/sort_table",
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
    },1000);
// }
</script>
</body>
</html>