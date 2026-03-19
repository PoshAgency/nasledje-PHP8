<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('account/templates/head.php'); ?>
<style>
.lead {
	font-size: 18px !important;
	line-height: 28px;
    margin-bottom: 25px !important;
}
p {
	margin-top: 0;
	margin-bottom: 1rem;
}
.documents_list {
	font-size: 12px;
	padding: 10px 0;
	display: flex;
	flex-direction: column;
	gap: 10px;
}
.document_item {
	display: flex;
	align-items: center;
	justify-content: space-between;
}
.remove_document {
	color: red;
	font-size: 18px;
	line-height: 1;
	cursor: pointer;
}
.filename img {
	width: 20px;
}
.filename a {
	display: flex;
	align-items: center;
	gap: 5px;
}
.profile-info-div {
	border: 1px solid #f0f0f0;
	border-radius: 10px;
}
.instructor-basic-info:last-of-type {
    border-bottom: none;
}
.instructor-basic-info div {
    font-size: 14px;
    line-height: 1.2 !important;
    position: relative;
    top: 1px;
}
.instructor-basic-info {
	display: grid;
	border-bottom: 1px solid #f0f0f0;
	grid-template-columns: 40% 60%;
	font-size: 14px;
	min-height: 40px;
	align-items: center;
	padding: 5px 20px;
}
.popup.application-popup {
	max-width: 1000px;
	padding: 0px;
	border-radius: 20px;
}
#application_doc[type="file"] {
	position: absolute;
	top: 0;
	width: 100%;
	height: 100%;
	left: 0;
	z-index: 1;
	opacity: 0;
	cursor: pointer;
}
#additional_doc[type="file"] {
	position: absolute;
	top: 0;
	width: 100%;
	height: 100%;
	left: 0;
	z-index: 1;
	opacity: 0;
	cursor: pointer;
}
.konkurs_image {
	max-height: 400px;
	overflow: hidden;
	margin-bottom: 30px;
}
.konkurs_image img {
	width: 100%;
	object-fit: cover;
	object-position: center center;
}
.txt-editor-content p {
	margin-bottom: 1.5rem !important;
}
.avatar-200 {
	width: 200px;
	height: auto;
	object-fit: scale-down;
	border: 5px solid lightgray;
	padding: 10px;
	aspect-ratio: 1/1;
}
.txt-editor-content ul {
	list-style: disc;
	padding-left: 20px;
}
</style>
</head>
<body class="transparent logged">

<main id="site-root">
    <?php echo view('account/templates/left-menu.php'); ?>
    <div class="main-content pt-2">
        <div class="container p-5 white-bg">
            <div class="row mb-5">
                <div class="col-12 main-text">
                    <div class="flex aic jcsb mb-0" style="gap: 50px">
                        <div>
                            <h1 class="h3"><?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h1>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row jcc">
                <div class="col-12 mb-4">
                    <div class="single_image">
                        <img src="<?php echo (isset($current['image']) AND $current['image'] != '') ? $current['image'] : ''; ?>" alt="">
                    </div>
                </div>
                <div class="col-8 txt-editor-content">
                    <?php echo (isset($current['content']) AND $current['content'] != '') ? $current['content'] : ''; ?>
                    <?php
                    if($gallery){
                    ?>
                    <div class="swiper gallery-slider">
                        <div class="swiper-wrapper wow fadeIn" data-wow-delay=".25s">
                            <?php
                            foreach($gallery as $single){
                            ?>
                            <a class="swiper-slide" href="<?php echo (isset($single['url']) AND $single['url'] != '') ? $single['url'] : ''; ?>" data-fancybox="gallery" data-caption="ProTok 21">
                                <img width="600" height="400" src="<?php echo (isset($single['url']) AND $single['url'] != '') ? $single['url'] : ''; ?>" />
                            </a>
                            <?php
                            }
                            ?>
                        </div>
                        <div class="gallery-slider-navigation">
                            <div class="gallery-slider-navigation-content">
                                <div class="custom-slider-navigation swiper-button-prev"></div>
                                <div class="custom-slider-navigation swiper-button-next"></div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                    <div class="entry-author-container pt-5 mt-5 top-border">
                        <div class="row <?php echo(isset($current['author_title']) AND $current['author_title'] != '') ? '' : 'aic' ?>">
                            <div class="col-4">
                                <div class="author-image">
                                    <?php if(isset($current['author_image']) AND $current['author_image'] != ''){ ?>
                                        <img class="rounded-circle avatar mb-0 photo" alt="Amjad Ali" src="<?php echo $current['author_image']; ?>" srcset="<?php echo $current['author_image']; ?> 2x" height="200" width="200" style="width: 100%;height: auto;border-radius: 0% !important;">
                                    <?php }else{ ?>
                                        <img class="rounded-circle avatar mb-0 avatar-200 photo" alt="Amjad Ali" src="./files/Untitled-1%20(3).jpg" srcset="./files/Untitled-1%20(3).jpg 2x" height="200" width="200">
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-8">
                                <small class="caps midGray">Иницијатор</small>
                                <?php if(isset($current['author_title']) AND $current['author_title'] != ''){ ?>
                                    <h5 class="mb-2 medium"><?php echo (isset($current['author_title']) AND $current['author_title'] != '') ? $current['author_title'] : ''; ?></h5>
                                    <p><?php echo (isset($current['author_content']) AND $current['author_content'] != '') ? nl2br($current['author_content']) : ''; ?></p>
                                <?php }else if(isset($current['user_id']) AND $current['user_id'] != ''){ ?>
                                    <h5 class="mb-2 f-20"><?php echo isset($current['subscriber_name']) ? $current['subscriber_name'] : '' ?></h5>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php echo view('front/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="assets/js/lozad.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/aos.js"></script>
<script src="assets/js/flickity.pkgd.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/jquery.countdown.js"></script>
<script src="assets/js/jquery.countTo.js"></script>
<script src="assets/js/global.js"></script>
<script>
$('#application_doc').on('change', function(){
    var icon = '';
    switch (this.files[0].type) {
        case 'application/pdf':
            icon = '/admin_assets_new/images/pdf.png';
            break;
        case 'application/msword':
            icon = '/admin_assets_new/images/doc.png';
            break;
        case 'application/vnd.openxmlformats-officedocument.wordprocessingml.document':
            icon = '/admin_assets_new/images/doc.png';
            break;
        default:
            icon = '/admin_assets_new/images/file.png';
            break;
    }
    $('#application_doc_name').html('<p class="flex aic jcl p-1 lightGray-bg"><img height="30" src="' + icon + '" alt="" class="img-fluid mr-1" />' + this.files[0].name + '<span class="remove_document ml-auto" onclick="$(\'#application_doc\').val(\'\');$(this).parent().remove();$(\'.application_doc_wrap\').show()">×</span></p>');
    $('.application_doc_wrap').hide();
});    	
$('#additional_doc').on('change', function(){
    var icon = '';
    switch (this.files[0].type) {
        case 'application/pdf':
            icon = '/admin_assets_new/images/pdf.png';
            break;
        case 'application/msword':
            icon = '/admin_assets_new/images/doc.png';
            break;
        case 'application/vnd.openxmlformats-officedocument.wordprocessingml.document':
            icon = '/admin_assets_new/images/doc.png';
            break;
        default:
            icon = '/admin_assets_new/images/file.png';
            break;
    }
    $('#additional_doc_name').html('<p class="flex aic jcl p-1 lightGray-bg"><img height="30" src="' + icon + '" alt="" class="img-fluid mr-1" />' + this.files[0].name + '<span class="remove_document ml-auto" onclick="$(\'#additional_doc\').val(\'\');$(this).parent().remove();$(\'.additional_doc_wrap\').show()">×</span></p>');
    $('.additional_doc_wrap').hide();
});    	
$('#application-form').on('submit', function (e) {
    e.preventDefault();
    console.log('application-form');
    var form = $(this);
    var url = form.attr('action');
    var formData = new FormData(this);
    var button = form.find('button[type=submit]');
    button.addClass('btn--loading');
    if($('#application_doc').val() == ''){
        app_msg('Molimo Vas da dodate konkursnu dokumentaciju.', 'danger', 3500);
        setTimeout(function(){
            button.removeClass('btn--loading');
        },800);
        return;
    }
    $.ajax({
        type: "POST",
        url: url,
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(data){
            console.log('SUCCESS');
            console.log(data);
            if(data.success){
                app_msg('Uspešno ste se prijavili za konkurs. Proverite vaš email.', 'success', 3500);
                setTimeout(function(){
                    button.removeClass('btn--loading');
                    window.location.reload();
                },800);
                close_all();
            } else {
                console.log('NO SUCCESS');
                if(data.message){
                    app_msg(data.message, 'danger', 3500);
                }
                if(data.json){
                    $.each(data.json, function(key, val){
                        $('#application-form [name=' + key + "]").addClass('error');
                        $('#application-form [name=' + key + "]").parent().find('.span-error').remove();
                        $('#application-form [name=' + key + "]").parent().append('<span class="span-error">' + val + '</span>');
                    });
                }
                setTimeout(function(){
                    button.removeClass('btn--loading');
                },800);
            }
        },
        error: function(result, data, row){
            console.log('ERROR WITH PHP');
            console.log(result);
            // console.log(data);
            // console.log(row);
            $('body .login-popup h2').addClass('mb-3');
            $('.login-error').text('Problem connecting server. Please, try later').parent().slideDown();
            // app_msg("Problem connecting server. Please, try later");
            setTimeout(function(){
                button.removeClass('btn--loading');
            },800);
        }
    });
});

</script>
</body>
</html>