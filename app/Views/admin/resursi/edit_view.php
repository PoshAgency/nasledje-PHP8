<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('admin/templates/head.php'); ?>

</head>
<body class="homepage transparent">

<main id="site-root">
    <?php echo view('admin/templates/left-menu.php'); ?>
    <div class="main-content pb-5">
        <div class="container pt-6">
            <div class="flex aic jcsb">
                <h1 class="h3">Users</h1>
                <a href="admin/subscribers" class="btn btn-border white-bg black" title="Go Back">Go Back</a>
            </div>
            <hr class="mt-6 mb-4">
            <form action="admin/subscribers/save" method="post" enctype="multipart/form-data" class="default_submit container border-bottom" id="main_form">
                <div class="row">
                    <div class="col-2">
                        <div class="single-subscriber">
                            <div class="upload-image single-subscriber-image" id="image_container">
                                <input type="file" name="image" id="image">
                                <img src="<?php echo empty($current['image']) ? 'admin_assets_new/images/upload-icon.svg' : $current['image']; ?>" alt="" class="image_preview bigger-avatar <?php echo empty($current['image']) ? '' : 'has_image'; ?> no-img" style="opacity: <?php echo empty($current['image']) ? 0.3 : 1; ?>">
                            </div>
                            <?php if(isset($current['id']) AND $current['id'] != ''){ ?>
                            <!-- <div><div><span class="btn btn-sm red-bg white remove-class remove_image">×</span></div></div> -->
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-10 pl-75">
                        <div class="mt-2 mb-5">
                            <h1 class="h2"><?php echo (isset($current['firstname']) AND $current['firstname'] != '') ? $current['firstname'] : ''; ?> <?php echo (isset($current['lastname']) AND $current['lastname'] != '') ? $current['lastname'] : ''; ?></h1>
                            <!-- <p class="mt-3"><?php // echo (isset($current['subscription_type']) AND $current['subscription_type'] != '') ? $current['subscription_type'] : ''; ?></p> -->
                            <p class="midGray mt-2"><?php echo (isset($current['created_at']) AND $current['created_at'] != '') ? 'Joined: ' . date('m/d/Y', strtotime($current['created_at'])) : ''; ?></p>
                        </div>
                        <div class="row mt-3">
                            <div class="col-9">
                                <div class="row">
                                    <div class="col-6">
                                        <h3 class="mb-3">Name</h3>
                                        <div class="input-container mb-0" id="firstname_container">
                                            <input type="text" class="line-input make_name_slug" data-slug_target="#slug" placeholder="First Name" name="firstname" value="<?php echo (isset($current['firstname']) AND $current['firstname'] != '') ? $current['firstname'] : ''; ?>" />
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <h3 class="mb-3">&nbsp;</h3>
                                        <div class="input-container mb-0" id="lastname_container">
                                            <input type="text" class="line-input make_name_slug" data-slug_target="#slug" placeholder="Last Name" name="lastname" value="<?php echo (isset($current['lastname']) AND $current['lastname'] != '') ? $current['lastname'] : ''; ?>" />
                                        </div>
                                    </div>
                                </div>
                                <h3 class="mt-5 mb-3">Email</h3>
                                <div class="input-container" id="email_container">
                                    <input type="email" class="line-input" placeholder="Email address" name="email" value="<?php echo (isset($current['email']) AND $current['email'] != '') ? $current['email'] : ''; ?>" />
                                </div>
                            </div>
                        </div>
                        <hr class="my-3">
                        <div class="row mt-3">
                            <div class="col-6">
                                <h4 class="mb-2 mt-5">Status</h4>
                                <div class="input-container" id="author_container">
                                    <select name="status" id="status" class="line-select f-14">
                                        <option value="0" <?php echo (isset($current['status']) AND $current['status'] == 0) ? "SELECTED " : ""; ?>>Registered, waiting for email verification</option>
                                        <option value="1" <?php echo (isset($current['status']) AND $current['status'] == 1) ? "SELECTED " : ""; ?>>Email verified</option>
                                        <option value="2" <?php echo (isset($current['status']) AND $current['status'] == 2) ? "SELECTED " : ""; ?>>Approved</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <h4 class="mb-2 mt-5">&nbsp;</h4>
                                <div class="input-container" id="author_container">
                                    <a href="javascript:;" class="btn black-bg white send_verification_link">SEND VERIFICATION LINK</a>
                                </div>
                            </div>
                        </div>
                        <hr class="my-3">
                        <div class="row mt-3">
                            <div class="col-6">
                                <input type="hidden" name="slug" id="slug" value="<?php echo isset($current['slug']) ? $current['slug'] : 0 ?>">
                                <input type="hidden" name="id" id="id" value="<?php echo isset($current['id']) ? $current['id'] : 0 ?>">
                                <input type="hidden" name="old_status" id="old_status" value="<?php echo isset($current['status']) ? $current['status'] : 0 ?>">
                                <button type="submit" class="btn black-bg white">Save</button>
                                <?php if(isset($current['id']) AND $current['id'] != ''){ ?>
                                <div class="flex flex-column mt-5">
                                    <a href="javascript:;" class="link link-black black text-underline mb-2" title="Reset Password" data-popup="reset-pass-popup">Reset Password</a>
                                    <a href="javascript:;" class="link link-red red text-underline delete_record" title="Delete Subscriber" data-table="subscribers" data-id="<?php echo (isset($current['id']) AND $current['id'] != '') ? $current['id'] : ''; ?>" data-popup="delete-popup">Delete Subscriber</a>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<?php echo view('admin/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="admin_assets_new/js/app.js?v=48"></script>
<script>
$('.send_verification_link').on('click', function(){
    var btn = $(this);
    btn.addClass('btn--loading');
    
    $.ajax({
        type: 'POST',
        url: 'admin/subscribers/send_verification_link/<?php echo (isset($current['id']) AND $current['id'] != '') ? $current['id'] : ''; ?>',
        dataType: 'json',
        success: function (data) {
            console.log(data);
            console.log('Success');
            if(data.success){
                app_msg('Verification email sent', 'success');
            }
            btn.removeClass('btn--loading');
        },
        error: function (request, status, error) {
            console.log('PHP Error');
            btn.removeClass('btn--loading');
        }
    });    
});
</script>
</body>
</html>