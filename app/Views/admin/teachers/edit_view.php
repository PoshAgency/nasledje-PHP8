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
                <h1 class="h3"><?php echo isset($current['id']) ? '' : 'New' ?> Teacher</h1>
                <a href="admin/teachers" class="btn btn-border white-bg black" title="Cancel"><?php echo isset($current['id']) ? 'Back' : 'Cancel' ?></a>
            </div>
            <hr class="mt-80 mb-4">
        </div>
        <form action="admin/teachers/save" method="post" enctype="multipart/form-data" class="default_submit container border-bottom" id="main_form">
            <div class="row mb-5">
                <div class="col-8">
                    <h3 class="mb-3">Teacher Name</h3>
                    <div class="input-container" id="firstname_container">
                        <input type="text" name="firstname" class="line-input f-3 bold black red make_name_slug" data-slug_target="#slug" placeholder="Enter" value="<?php echo isset($current['firstname']) ? $current['firstname'] : '' ?>" />
                    </div>
                    <div class="input-container" id="lastname_container">
                        <input type="text" name="lastname" class="line-input f-3 bold black red make_name_slug" data-slug_target="#slug" placeholder="Enter" value="<?php echo isset($current['lastname']) ? $current['lastname'] : '' ?>" />
                    </div>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-8">
                    <h3 class="flex aic mb-3">Page URL</h3>
                    <div class="input-container" id="title_container">
                        <input type="text" name="slug" id="slug" class="line-input" value="<?php echo isset($current['slug']) ? $current['slug'] : '' ?>" style="padding-left: 245px;">
                        <span class="base_url">www.lagreeod.com/teachers/</span>
                    </div>
                </div>
            </div>
            <h3 class="mb-3">Profile Photo</h3>
            <div class="image_container flex aic">
                <div class="upload-image profile-photo">
                    <input type="file" name="image" id="image">
                    <img src="<?php echo empty($current['image']) ? 'admin_assets_new/images/upload-icon.svg' : $current['image']; ?>" alt="" class="image_preview <?php echo empty($current['image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['image']) ? 0.3 : 1; ?>">
                </div>
                <div class="image_container flex flex-column midGray f-14">
                    <div class="flex flex-column mb-2 image_options <?php echo empty($current['image']) ? 'hide' : ''; ?>">
                        <a href="javascript:;" class="link link-black black text-underline replace_image">Replace Current</a>
                        <a href="javascript:;" class="link link-midGray midGray text-underline remove_image">Remove</a>
                    </div>
                    <span class="black mb-2">If is empty, initials will be automatically generated from teacher's name.</span>
                    <span>Max. file size is 2mb. Supported formats: PNG/JPG.<br>Desirable size: 1080px x 1080px.</span>
                </div>
            </div>
            <hr class="my-5">
            <h3 class="mb-3">Cover Photo</h3>
            <p class="midGray mb-5">Select or upload a photo that shows on teacher’s bio page.</p>
            <div class="cover_image_container flex aic">
                <div class="upload-image big-uplad-image cover_image_size">
                    <input type="file" name="cover_image" id="cover_image">
                    <img src="<?php echo empty($current['cover_image']) ? 'admin_assets_new/images/upload-icon.svg' : $current['cover_image']; ?>" alt="" class="image_preview <?php echo empty($current['cover_image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['cover_image']) ? 0.3 : 1; ?>">
                </div>
                <div class="midGray f-14">
                    <div class="flex flex-column mb-2 image_options <?php echo empty($current['cover_image']) ? 'hide' : ''; ?>">
                        <a href="javascript:;" class="link link-black black text-underline replace_cover_image">Replace Current</a>
                        <a href="javascript:;" class="link link-midGray midGray text-underline remove_cover_image">Remove</a>
                    </div>
                    <span>Max. file size is 5mb. Supported formats: PNG/JPG.<br>Desirable size: 1920px x 600px.</span>
                </div>
            </div>
            <hr class="my-5">
            <h3 class="mb-3">Cover Photo (mobile)</h3>
            <p class="midGray mb-5">Select or upload a photo that shows what's in your collection.</p>
            <div class="mob_cover_image_container flex aic">
                <div class="upload-image big-uplad-image mob_cover_image_size" id="image_container">
                    <input type="file" name="mob_cover_image" id="mob_cover_image">
                    <img src="<?php echo empty($current['mob_cover_image']) ? 'admin_assets_new/images/upload-icon.svg' : $current['mob_cover_image']; ?>" alt="" class="image_preview <?php echo empty($current['mob_cover_image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['mob_cover_image']) ? 0.3 : 1; ?>">
                </div>
                <div class="midGray f-14">
                    <div class="flex flex-column mb-2 image_options <?php echo empty($current['mob_cover_image']) ? 'hide' : ''; ?>">
                        <a href="javascript:;" class="link link-black black text-underline replace_mob_cover_image">Replace Current</a>
                        <a href="javascript:;" class="link link-midGray midGray text-underline remove_mob_cover_image">Remove</a>
                    </div>
                    <span>Max. file size is 5mb. Supported formats: PNG/JPG.<br>Desirable size: 640px x 600px.</span>
                </div>
            </div>
            <hr class="my-5">
            <div class="row">
                <div class="col-12">
                    <h3 class="mb-3">Bio</h3>
                    <div class="input-container" id="content_container">
                        <textarea type="text" name="content" class="line-input" placeholder="Tell us about you"><?php echo isset($current['content']) ? $current['content'] : '' ?></textarea>
                    </div>
                </div>
            </div>
            <hr class="my-5">
            <div class="row">
                <div class="col-6">
                    <h3 class="mb-6">Is This Teacher Certified?</h3>
                    <div class="checkbox mb-2">
                        <input type="checkbox"  id="certified_check" <?php echo $current['certified'] == 1 ? 'checked' : '' ?> onchange="$(this).is(':checked') ? $('#certified').val(1) : $('#certified').val(0)">
                        <label for="certified_check" class="f-16">Yes</label>
                        <input type="hidden" name="certified" id="certified" value="<?php echo $current['certified']; ?>">
                    </div>
                </div>
            </div>
            <hr class="my-5">
            <div class="row mb-5">
                <div class="col-6">
                    <h3 class="mb-3">Social Networks</h3>
                    <div class="input-container mb-2">
                        <input type="text" name="facebook" class="line-input" placeholder="Facebook URL" value="<?php echo isset($current['facebook']) ? $current['facebook'] : '' ?>" />
                    </div>
                    <div class="input-container">
                        <input type="text" name="instagram" class="line-input" placeholder="Instagram URL" value="<?php echo isset($current['instagram']) ? $current['instagram'] : '' ?>" />
                    </div>
                </div>
            </div>
            <hr class="my-5">
            <div class="row mb-5">
                <div class="col-6">
                    <h3 class="mb-3">Credentials</h3>
                    <div class="input-container mb-5">
                        <input type="email" class="line-input" placeholder="Email" id="Email" name="email" value="<?php echo (isset($current['email']) AND $current['email'] != '') ? $current['email'] : ''; ?>" />
                        <span class="input-label">Email</span>
                        <span id="email_error" class="input-error"></span>
                    </div>
                    <div class="input-container mb-5">
                        <span class="reveal_password">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="10.227" viewBox="0 0 15 10.227">
                                <path id="eye" d="M8.5,4.5A8.064,8.064,0,0,0,1,9.614a8.057,8.057,0,0,0,15,0A8.064,8.064,0,0,0,8.5,4.5Zm0,8.523a3.409,3.409,0,1,1,3.409-3.409A3.41,3.41,0,0,1,8.5,13.023Zm0-5.455a2.045,2.045,0,1,0,2.045,2.045A2.043,2.043,0,0,0,8.5,7.568Z" transform="translate(-1 -4.5)" fill="#e5e5e5"/>
                            </svg>
                        </span>
                        <input type="password" autocomplete="new-password" class="line-input" placeholder="<?php echo isset($current['id']) ? 'Enter password only if you want to change current' : 'Password' ?>" id="Password" name="password"/>
                        <span class="input-label">Password</span>
                        <span id="password_error" class="input-error"></span>
                    </div>
                    <div class="checkbox mb-2">
                        <input type="checkbox" id="super_admin" <?php echo $current['super_admin'] == 1 ? 'checked' : '' ?> onchange="$(this).is(':checked') ? $('#super_admin_val').val(1) : $('#super_admin_val').val(0)">
                        <label for="super_admin" class="f-16">Super Admin</label>
                        <input type="hidden" name="super_admin" id="super_admin_val" value="<?php echo $current['super_admin']; ?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-6 for_submit">
                    <input type="hidden" name="image_removed" id="image_removed" value="0">
                    <input type="hidden" name="cover_image_removed" id="cover_image_removed" value="0">
                    <input type="hidden" name="mob_cover_image_removed" id="mob_cover_image_removed" value="0">
                    <input type="hidden" name="id" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                    <button type="submit" class="btn btn-wide btn-tall red-bg white">Publish Teacher</button>
                </div>
            </div>
        </form>
    </div>
</main>

<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/app.js?v=48"></script>
</body>
</html>