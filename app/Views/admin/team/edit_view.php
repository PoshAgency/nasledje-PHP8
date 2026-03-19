<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('admin/templates/head.php'); ?>

</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content pb-5">
        <div class="container pt-100">
            <div class="flex aic jcsb">
                <h1 class="h3"><?php echo isset($current['id']) ? '' : 'New' ?> Team Member</h1>
                <div>
                    <a href="admin/team/edit" class="btn black-bg white mr-2" title="New Team">New Member</a>
                    <a href="admin/team" class="btn btn-border white-bg black" title="Cancel"><?php echo isset($current['id']) ? 'Back' : 'Cancel' ?></a>
                </div>
            </div>
            <hr class="mt-80 mb-4">
        </div>
        <form action="admin/team/save" method="post" enctype="multipart/form-data" class="default_submit container border-bottom" id="main_form">
            <div class="row">
                <div class="col-8 pr-5">
                    <div class="row mb-0">
                        <div class="col-12">
                            <h4 class="mb-3">Full name</h4>
                            <div class="input-container" id="title_container">
                                <input type="text" name="title" class="line-input f-16 bold black red" placeholder="Enter" value="<?php echo isset($current['title']) ? $current['title'] : '' ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row mb-0">
                        <div class="col-12">
                            <h4 class="mb-3">Function</h4>
                            <div class="input-container" id="function_container">
                                <input type="text" name="function" class="line-input f-14" placeholder="Enter" value="<?php echo isset($current['function']) ? $current['function'] : '' ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row mb-0">
                        <div class="col-12">
                            <h4 class="mb-3">Email</h4>
                            <div class="input-container" id="email_container">
                                <input type="text" name="email" class="line-input f-14" placeholder="Enter" value="<?php echo isset($current['email']) ? $current['email'] : '' ?>" />
                            </div>
                        </div>
                    </div>
                    <hr class="my-5">
                    <div class="row mb-0">
                        <div class="col-12">
                            <h4 class="mb-3">Linkedin</h4>
                            <div class="input-container" id="function_container">
                                <input type="text" name="linkedin" class="line-input f-14" placeholder="Enter" value="<?php echo isset($current['linkedin']) ? $current['linkedin'] : '' ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row mb-0">
                        <div class="col-12">
                            <h4 class="mb-3">Twitter</h4>
                            <div class="input-container" id="twitter_container">
                                <input type="text" name="twitter" class="line-input f-14" placeholder="Enter" value="<?php echo isset($current['twitter']) ? $current['twitter'] : '' ?>" />
                            </div>
                        </div>
                    </div>
                    <hr class="my-5">
                    <div class="row mb-0">
                        <div class="col-12">
                            <h4 class="flex aic mb-3">Description</h4>
                            <div class="input-container" id="title_container">
                                <textarea id="description" name="description" class="line-input cke_insert" placeholder="Enter description"><?php echo isset($current['description']) ? $current['description'] : '' ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4 pl-5">
                    <h4 class="mb-3">Member's image</h4>
                    <!-- <p class="midGray mb-5">Select or upload a photo that shows on teacher’s bio page.</p> -->
                    <div class="cover_image_container add_image flex aic">
                        <div class="upload-image big-uplad-image mob_cover_image_size mr-0">
                            <img src="<?php echo empty($current['image']) ? 'admin_assets_new/images/upload-icon.svg' : $current['image']; ?>" alt="" class="image_preview <?php echo empty($current['image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['image']) ? 0.3 : 1; ?>">
                            <input type="hidden" name="image" id="image" value="<?php echo empty($current['image']) ? '' : $current['image']; ?>">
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
            </div>
            <hr class="my-5">
            <div class="row">
                <div class="col-6 for_submit">
                    <input type="hidden" name="id" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                    <button type="submit" class="btn btn-wide btn-tall red-bg white">Save Member</button>
                </div>
            </div>
        </form>
    </div>
</main>

<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/vendor/ckeditor/ckeditor.js"></script>
<script src="admin_assets_new/js/vendor/ckfinder/ckfinder.js"></script>
<script src="admin_assets_new/js/app.js?v=90"></script>
<script>
$(document).ready(function(){
    check_for_cke();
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