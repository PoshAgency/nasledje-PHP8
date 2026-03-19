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
    margin-bottom: 20px;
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
</style>
</head>
<body class="transparent logged">

<main id="site-root">
    <?php echo view('account/templates/left-menu.php'); ?>
    <div class="main-content pt-2">
        <div class="container p-5 white-bg">
            <div class="row mb-5">
                <div class="col-12 main-text">
                    <div class="flex aic jcsb mb-0 flex-mob-column" style="gap: 50px">
                        <div>
                            <h1 class="h3">Пројекат: <?php echo (isset($current['title']) AND $current['title'] != '') ? $current['title'] : ''; ?></h1>
                        </div>
                        <span class="ml-auto text-right f-12" style="white-space: nowrap;">
                            <?php if(isset($current['konkurs_asignee_date']) AND $current['konkurs_asignee_status'] == 0){ ?>
                                <small>Пријавили сте се за конкурс.</small> <br><?php echo (isset($current['konkurs_asignee_date']) AND $current['konkurs_asignee_date'] != '') ? srb_date($current['konkurs_asignee_date']) : ''; ?>                                
                            <?php }else if($current['konkurs_asignee_date'] AND $current['konkurs_asignee_status'] == 1){ ?>
                                <small>Ваша пријава је одбијена.</small>
                            <?php }else{ ?>
                                <small>Рок за пријаву до:</small>                                
                                <?php 
                                if(active_round($current) == 'first_round'){
                                    echo '<br><span class="textGreen">Први круг:' . srb_date($current['first_round']) . '</span>';
                                }else if(active_round($current == 'first_round')){
                                    echo '<br>Први круг завршен: ' . srb_date($current['first_round']);
                                    echo (isset($current['second_round']) AND $current['second_round'] != '') ? "<br><span class='textGreen'>Други круг: " . srb_date($current['second_round']) . '</span>' : '';
                                }
                                ?>
                            <?php } ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-9 main-text">
                    <?php if(isset($current['image']) AND $current['image'] != ''){ ?>
                    <div class="konkurs_image">
                        <img src="<?php  echo $current['image']; ?>" alt="" class="img-fluid" />
                    </div>
                    <?php } ?>
                    <p class="f-14 lead"><?php echo (isset($current['description']) AND $current['description'] != '') ? $current['description'] : ''; ?></p>
                    <?php echo (isset($current['content']) AND $current['content'] != '') ? $current['content'] : ''; ?>
                </div>
                <div class="col-3 main-text">
                    <h3 class="f-18 mb-2">Документација</h3>
                    <div class="documents_list">
                        <?php 
                        if(isset($documents) AND is_array($documents) AND count($documents) > 0){
                            foreach($documents as $single){
                                $extension = pathinfo($single['url'], PATHINFO_EXTENSION);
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
                                    default:
                                        $icon = '/admin_assets_new/images/file.png';
                                        break;
                                }

                        ?>
                            <div class="document_item">
                                <input type="hidden" name="documents[]" value="<?php echo $single['url']; ?>">
                                <span class="filename">                                        
                                    <a href="<?php echo (isset($single['url']) AND $single['url'] != '') ? $single['url'] : ''; ?>" target="_blank" rel="noreferrer">
                                        <img src="<?php echo $icon; ?>" alt="" class="img-fluid" />
                                        <?php echo urldecode(basename($single['url'])); ?>
                                    </a>
                                </span>
                            </div>
                        <?php
                            }
                        }else{
                            echo '<span class="no-docs">Нема документације.</span>';
                        }
                        ?>
                    </div>
                    <div class="mob-sticky-bottom">
                        <?php if($current['konkurs_asignee_status'] == NULL){ ?>
                            <h3 class="f-18 mb-2 mt-3">Пријава</h3>
                            <button class="btn black-bg white w100" data-popup="application-popup">Аплицирај</button>
                        <?php }else if($current['konkurs_asignee_status'] == 0){ ?>
                            <h3 class="f-18 mb-2 mt-3">Статус</h3>
                            <p class="f-14">Ваша пријава је успешно послата. Чека се одобрење.</p>
                        <?php }else if($current['konkurs_asignee_status'] == 1){ ?>
                            <p class="darkRed bottom-border top-border py-2 mt-2" style="border-color: #BF2828 !important">Ваша пријава је одбијена.</p>
                        <?php }else if($current['konkurs_asignee_status'] == 2){ ?>
                            <!-- <h3 class="f-18 mb-2 mt-3 textGreen">Status</h3> -->
                            <p class="textGreen bottom-border top-border py-2 mt-2" style="border-color: #27D76B !important">Ваша пријава је одобрена.</p>
                        <?php } ?>
                    </div>
                    <?php if(isset($current['konkurs_asignee_note']) AND $current['konkurs_asignee_note'] != ''){ ?>
                        <h3 class="f-18 mb-2 mt-3">Интерна напомена</h3>
                        <p class="f-14"><?php echo $current['konkurs_asignee_note']; ?>.</p>                        
                    <?php } ?>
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