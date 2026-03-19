<!DOCTYPE html>
<html lang="en">
<head>

<?php echo view('account/templates/head.php'); ?>
<style>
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
#url[type="file"] {
	position: absolute;
	top: 0;
	width: 100%;
	height: 100%;
	left: 0;
	z-index: 1;
	opacity: 0;
	cursor: pointer;
}

</style>
</head>
<body class="transparent logged">

<main id="site-root">
    <?php echo view('account/templates/left-menu.php'); ?>
    <div class="main-content pb-6">
        <div class="container py-6">
            <div class="flex aic jcsb">
                <h1 class="h3">Рокови и статус извештаја</h1>
            </div>
        </div>
        <div class="container pb-6">
<?php
if(isset($my_konkursi_active) AND is_array($my_konkursi_active) AND count($my_konkursi_active) > 0){
?>
            <h4 class="mb-2">Конкурси</h4>
                <div class="row big-gap">
<?php
    foreach($my_konkursi_active as $konkurs){
?>
                <div class="col-12 mb-2 white-bg py-2">
                    <h4 class="mb-2"><?php echo $konkurs['title']; ?></h4>
                    <div class="table sortable-konkursi">
                        <div class="table-row">
        <?php 
        if(is_granted($konkurs, session('user_id'))){
            foreach($konkurs['izvestaji'] as $k => $single){ 
        ?>
                            <div class="class-item flex aic py-2 py-1 bottom-border white-bg">
                                <div class="flex flex-column">
                                    <h4 class="most-title f-14 mb-0">
                                        <span class="semibold"><?php echo (isset($single['title']) AND $single['title'] != '') ? $single['title'] : ''; ?></span>
                                        <br>
                                        <?php if(isset($single['submited']) AND $single['submited'] != NULL) { ?>
                                        <small class="f-12 normal">Извештај послат <?php echo srb_date($single['submited']['created_at']); ?> у <?php echo date("H:i", strtotime($single['submited']['created_at'])); ?></small>
                                        <?php }else{ ?>
                                        <small class="f-12 normal">Рок за слање извештаја: <?php echo srb_date($single['date_to']); ?> до 23:59:59</small>
                                        <?php } ?>
                                    </h4>
                                </div>
                                <div class="flex aic jcr ml-auto pr-0 table-options">
                                    <?php if(isset($single['submited']) AND is_array($single['submited']) AND count($single['submited']) > 0) { ?>
                                        <span class="textGreen mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3" style="white-space: nowrap;">
                                            Послато
                                        </span>
                                    <?php } else { ?>
                                        <a href="javascript:;" class="white opacity-hover green-bg mb-0 f-10 text-uppercase medium ml-auto py-05 px-1 lh-1 rounded-3" data-popup="send-report-popup" onclick="send_report('<?php echo $konkurs['title']; ?>', '<?php echo $single['title']; ?>', <?php echo $konkurs['id']; ?>, <?php echo $single['id']; ?>, <?php echo session('user_id'); ?>)" style="white-space: nowrap;">
                                            Пошаљи извештај
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
<?php
            }
        }else{
?>
                <p class="f-14">Извештаји за овај конкурс се приказују само за одобрене учеснике (грантисте).</p>
<?php
        }
?>
                        </div>
                    </div>
                </div>
<?php
    }
}else{
?>
                <p class="flex flex-column">
                    <span class="most-title f-14 bold mb-0 midGray">
                        Нема активних извештаја
                    </span>
                </p>
            </div>
        </div>
<?php
}
?>
    </div>
</main>

<?php echo view('front/templates/popups.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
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
$('#url').on('change', function(){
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
    $('#izvestaj_url_name').html('<p class="flex aic jcl p-1 f-12 lightGray-bg"><img height="30" src="' + icon + '" alt="" class="img-fluid mr-1" />' + this.files[0].name + '<span class="remove_document ml-auto" onclick="$(\'#url\').val(\'\');$(this).parent().remove();$(\'.izvestaj_url_wrap\').show()">×</span></p>');
    $('.izvestaj_url_wrap').hide();
});    	
function send_report(title = '', izvestaj_title = '', konkurs_id = 0, izvestaj_id = 0, user_id = 0){
    if(title == 0 || konkurs_id == 0 || izvestaj_id == 0 || user_id == 0){
        app_msg('Грешка!, Учитајте страницу поново.', 'danger', 2500);
        return false;
    }
    $('#send_report_form .konkurs_title_popup').text(title);
    $('#send_report_form .izvestaj_title_popup').text(izvestaj_title);
    $('#send_report_form input[name=konkurs_id]').val(konkurs_id);
    $('#send_report_form input[name=izvestaj_id]').val(izvestaj_id);
    $('#send_report_form input[name=user_id]').val(user_id);
}
$('#send_report_form').on('submit', function (e) {
    e.preventDefault();
    console.log('send_report_form');
    var form = $(this);
    var url = form.attr('action');
    var formData = new FormData(this);
    var button = form.find('button[type=submit]');
    button.addClass('btn--loading');
    if($('#url').val() == ''){
        app_msg('Молим вас, изаберите документ.', 'danger', 3500);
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
                app_msg('Успешно сте послали извештај.', 'success', 3500);
                setTimeout(function(){
                    button.removeClass('btn--loading');
                    // window.location.reload();
                },800);
                close_all();
            } else {
                console.log('NO SUCCESS');
                if(data.message){
                    app_msg(data.message, 'danger', 3500);
                }
                if(data.json){
                    $.each(data.json, function(key, val){
                        $('#send_report_form [name=' + key + "]").addClass('error');
                        $('#send_report_form [name=' + key + "]").parent().find('.span-error').remove();
                        $('#send_report_form [name=' + key + "]").parent().append('<span class="span-error">' + val + '</span>');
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
            $('.login-error').text('Десила се грешка. Молимо покушајте касније.').parent().slideDown();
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